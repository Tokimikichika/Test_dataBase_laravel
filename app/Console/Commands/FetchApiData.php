<?php

namespace App\Console\Commands;

use App\Services\WbApiService;
use App\Services\DataProcessorService;
use Illuminate\Console\Command;

/**
 * Класс для получения данных из WB API и сохранения их в базу данных
 * 
 * Команда позволяет получать данные о товарах, заказах, остатках и продажах
 * из внешнего API и сохранять их в локальную MySQL базу данных
 */
class FetchApiData extends Command
{
    /**
     * Сигнатура и название консольной команды
     * 
     * Использование:
     * php artisan wb:fetch-all                  - получить все данные
     * php artisan wb:fetch-all --type=orders    - получить только заказы
     * php artisan wb:fetch-all --type=stocks    - получить только остатки
     * php artisan wb:fetch-all --type=sales     - получить только продажи
     * php artisan wb:fetch-all --type=incomes   - получить только доходы
     *
     * @var string
     */
    protected $signature = 'wb:fetch-all {--type=all : Тип данных для получения (all, orders, stocks, sales, incomes)}';

    /**
     * Описание консольной команды
     *
     * @var string
     */
    protected $description = 'Получение данных из WB API и сохранение в базу данных';

    /** @var WbApiService Сервис для работы с WB API */
    protected WbApiService $apiService;
    
    /** @var DataProcessorService Сервис для обработки и сохранения данных */
    protected DataProcessorService $dataProcessor;

    /**
     * Конструктор команды
     * 
     * Инициализирует сервисы для работы с API и обработки данных
     * через dependency injection
     *
     * @param WbApiService $apiService Сервис для работы с API
     * @param DataProcessorService $dataProcessor Сервис обработки данных
     */
    public function __construct(WbApiService $apiService, DataProcessorService $dataProcessor)
    {
        parent::__construct();
        $this->apiService = $apiService;
        $this->dataProcessor = $dataProcessor;
    }

    /**
     * Выполнение консольной команды
     * 
     * Основной метод, который вызывается при запуске команды.
     * Определяет тип запрашиваемых данных и вызывает соответствующие методы.
     *
     * @return int Код возврата (0 - успех, 1 - ошибка)
     */
    public function handle(): int
    {
        $type = $this->option('type');

        $this->info("Начинаем получение данных: {$type}");
        $this->newLine();

        try {
            switch ($type) {
                case 'orders':
                    $this->fetchOrders();
                    break;
                case 'stocks':
                    $this->fetchStocks();
                    break;
                case 'sales':
                    $this->fetchSales();
                    break;
                case 'incomes':
                    $this->fetchIncomes();
                    break;
                case 'all':
                default:
                    $this->fetchOrders();
                    $this->fetchStocks();
                    $this->fetchSales();
                    $this->fetchIncomes();
                    break;
            }

            $this->newLine();
            $this->info('✓ Получение данных успешно завершено!');
            
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('✗ Ошибка: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }

    /**
     * Получение и обработка доходов
     * 
     * Метод получает данные о доходах из API, проверяет ответ,
     * обрабатывает различные форматы данных и сохраняет в БД
     *
     * @return void
     */
    protected function fetchIncomes(): void
    {
        $this->info('Получение доходов...');
        
        $response = $this->apiService->fetchIncomes();
        
        if (!$response['success']) {
            $this->warn('Не удалось получить доходы: ' . ($response['error'] ?? 'Неизвестная ошибка'));
            return;
        }

        $data = $response['data'] ?? [];
        
        if (empty($data)) {
            $this->warn('API не вернул данных о доходах');
            return;
        }

        $items = isset($data['data']) ? $data['data'] : (isset($data['incomes']) ? $data['incomes'] : $data);
        
        if (!is_array($items)) {
            $items = [$items];
        }

        // TODO: Создать процессор для incomes когда будет известна структура
        $this->info("✓ Получено записей о доходах: " . count($items));
    }

    /**
     * Получение и обработка заказов
     * 
     * Метод получает список заказов из API, проверяет ответ,
     * обрабатывает различные форматы данных и сохраняет в БД
     *
     * @return void
     */
    protected function fetchOrders(): void
    {
        $this->info('Получение заказов...');
        
        $response = $this->apiService->fetchOrders();
        
        if (!$response['success']) {
            $this->warn('Не удалось получить заказы: ' . ($response['error'] ?? 'Неизвестная ошибка'));
            return;
        }

        $data = $response['data'] ?? [];
        
        if (empty($data)) {
            $this->warn('API не вернул данных о заказах');
            return;
        }

        $items = isset($data['data']) ? $data['data'] : (isset($data['orders']) ? $data['orders'] : $data);
        
        if (!is_array($items)) {
            $items = [$items];
        }

        $count = $this->dataProcessor->processOrders($items);
        $this->info("✓ Обработано заказов: {$count}");
    }

    /**
     * Получение и обработка остатков на складах
     * 
     * Метод получает данные об остатках товаров на складах из API,
     * проверяет ответ, обрабатывает различные форматы данных и сохраняет в БД
     *
     * @return void
     */
    protected function fetchStocks(): void
    {
        $this->info('Получение остатков...');
        
        $response = $this->apiService->fetchStocks();
        
        if (!$response['success']) {
            $this->warn('Не удалось получить остатки: ' . ($response['error'] ?? 'Неизвестная ошибка'));
            return;
        }

        $data = $response['data'] ?? [];
        
        if (empty($data)) {
            $this->warn('API не вернул данных об остатках');
            return;
        }

        $items = isset($data['data']) ? $data['data'] : (isset($data['stocks']) ? $data['stocks'] : $data);
        
        if (!is_array($items)) {
            $items = [$items];
        }

        $count = $this->dataProcessor->processStocks($items);
        $this->info("✓ Обработано записей об остатках: {$count}");
    }

    /**
     * Получение и обработка продаж
     * 
     * Метод получает данные о продажах из API, проверяет ответ,
     * обрабатывает различные форматы данных и сохраняет в БД
     *
     * @return void
     */
    protected function fetchSales(): void
    {
        $this->info('Получение продаж...');
        
        $response = $this->apiService->fetchSales();
        
        if (!$response['success']) {
            $this->warn('Не удалось получить продажи: ' . ($response['error'] ?? 'Неизвестная ошибка'));
            return;
        }

        $data = $response['data'] ?? [];
        
        if (empty($data)) {
            $this->warn('API не вернул данных о продажах');
            return;
        }

        $items = isset($data['data']) ? $data['data'] : (isset($data['sales']) ? $data['sales'] : $data);
        
        if (!is_array($items)) {
            $items = [$items];
        }

        $count = $this->dataProcessor->processSales($items);
        $this->info("✓ Обработано продаж: {$count}");
    }
}


