<?php

namespace App\Services;

use App\Models\ApiLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Сервис для работы с API WB
 */
class WbApiService
{
    protected ?string $baseUrl;
    protected ?string $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('services.wb_api.base_url');
        $this->apiKey = config('services.wb_api.key');
    }

    /**
     * Выполнение запроса к API с логированием
     * 
     * @param string $endpoint Эндпоинт API
     * @param string $method HTTP метод
     * @param array $params Параметры запроса (будут добавлены в query string)
     */
    protected function makeRequest(string $endpoint, string $method = 'GET', array $params = []): array
    {
        $startTime = microtime(true);
        
        $params['key'] = $this->apiKey;
        
        $apiLog = ApiLog::create([
            'endpoint' => $endpoint,
            'method' => $method,
            'request_params' => json_encode($params),
            'started_at' => now(),
        ]);

        try {
            $url = $this->baseUrl . $endpoint;
            
            $response = Http::timeout(30)
                ->accept('application/json')
                ->{strtolower($method)}($url, $params);

            $duration = (int)((microtime(true) - $startTime) * 1000);
            
            $responseBody = $response->body();
            if (strlen($responseBody) > 60000) {
                $responseBody = substr($responseBody, 0, 60000) . '... (truncated)';
            }

            $apiLog->update([
                'status_code' => $response->status(),
                'response_body' => $responseBody,
                'finished_at' => now(),
                'duration_ms' => $duration,
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                    'status' => $response->status(),
                ];
            }

            return [
                'success' => false,
                'error' => $response->body(),
                'status' => $response->status(),
            ];
        } catch (\Exception $e) {
            $duration = (int)((microtime(true) - $startTime) * 1000);
            
            $apiLog->update([
                'error_message' => $e->getMessage(),
                'finished_at' => now(),
                'duration_ms' => $duration,
            ]);

            Log::error('WB API Error: ' . $e->getMessage(), [
                'endpoint' => $endpoint,
                'method' => $method,
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'status' => 500,
            ];
        }
    }

    /**
     * Получение заказов из API
     * 
     * Параметры согласно документации API:
     * @param string|null $dateFrom Дата начала выборки (Y-m-d)
     * @param string|null $dateTo Дата окончания выборки (Y-m-d)
     * @param int $page Номер страницы для пагинации
     * @param int $limit Количество записей на странице (по умолчанию 500)
     */
    public function fetchOrders(?string $dateFrom = null, ?string $dateTo = null, int $page = 1, int $limit = 500): array
    {
        $params = [
            'dateFrom' => $dateFrom ?? date('Y-m-d', strtotime('-30 days')),
            'dateTo' => $dateTo ?? date('Y-m-d'),
            'page' => $page,
            'limit' => $limit,
        ];
        
        return $this->makeRequest('/api/orders', 'GET', $params);
    }

    /**
     * Получение остатков на складах из API
     * Согласно документации: выгрузка только за текущий день
     * 
     * @param string|null $dateFrom Дата выборки (Y-m-d)
     * @param int $page Номер страницы для пагинации
     * @param int $limit Количество записей на странице
     */
    public function fetchStocks(?string $dateFrom = null, int $page = 1, int $limit = 500): array
    {
        $params = [
            'dateFrom' => $dateFrom ?? date('Y-m-d'),
            'page' => $page,
            'limit' => $limit,
        ];
        
        return $this->makeRequest('/api/stocks', 'GET', $params);
    }

    /**
     * Получение продаж из API
     * 
     * @param string|null $dateFrom Дата начала выборки (Y-m-d)
     * @param string|null $dateTo Дата окончания выборки (Y-m-d)
     * @param int $page Номер страницы для пагинации
     * @param int $limit Количество записей на странице
     */
    public function fetchSales(?string $dateFrom = null, ?string $dateTo = null, int $page = 1, int $limit = 500): array
    {
        $params = [
            'dateFrom' => $dateFrom ?? date('Y-m-d', strtotime('-30 days')),
            'dateTo' => $dateTo ?? date('Y-m-d'),
            'page' => $page,
            'limit' => $limit,
        ];
        
        return $this->makeRequest('/api/sales', 'GET', $params);
    }

    /**
     * Получение доходов из API
     * 
     * @param string|null $dateFrom Дата начала выборки (Y-m-d)
     * @param string|null $dateTo Дата окончания выборки (Y-m-d)
     * @param int $page Номер страницы для пагинации
     * @param int $limit Количество записей на странице
     */
    public function fetchIncomes(?string $dateFrom = null, ?string $dateTo = null, int $page = 1, int $limit = 500): array
    {
        $params = [
            'dateFrom' => $dateFrom ?? date('Y-m-d', strtotime('-30 days')),
            'dateTo' => $dateTo ?? date('Y-m-d'),
            'page' => $page,
            'limit' => $limit,
        ];
        
        return $this->makeRequest('/api/incomes', 'GET', $params);
    }

    /**
     * Получение всех данных из нескольких эндпоинтов
     * 
     * @param string|null $dateFrom Дата начала выборки
     * @param string|null $dateTo Дата окончания выборки
     */
    public function fetchAllData(?string $dateFrom = null, ?string $dateTo = null): array
    {
        return [
            'orders' => $this->fetchOrders($dateFrom, $dateTo),
            'stocks' => $this->fetchStocks($dateFrom),
            'sales' => $this->fetchSales($dateFrom, $dateTo),
            'incomes' => $this->fetchIncomes($dateFrom, $dateTo),
        ];
    }
}


