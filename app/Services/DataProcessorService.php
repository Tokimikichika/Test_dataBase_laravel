<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Order;
use App\Models\Stock;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Сервис для обработки и сохранения данных из API WB
 */
class DataProcessorService
{
    /**
     * Обработка и сохранение данных о товарах
     */
    public function processProducts(array $data): int
    {
        $processed = 0;

        DB::beginTransaction();
        try {
            foreach ($data as $item) {
                $productData = $this->mapProductData($item);
                
                Product::updateOrCreate(
                    ['external_id' => $productData['external_id']],
                    $productData
                );
                
                $processed++;
            }
            
            DB::commit();
            Log::info("Processed {$processed} products");
            
            return $processed;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error processing products: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Обработка и сохранение данных о заказах
     */
    public function processOrders(array $data): int
    {
        $processed = 0;

        DB::beginTransaction();
        try {
            foreach ($data as $item) {
                $orderData = $this->mapOrderData($item);
                
                Order::updateOrCreate(
                    ['external_id' => $orderData['external_id']],
                    $orderData
                );
                
                $processed++;
            }
            
            DB::commit();
            Log::info("Processed {$processed} orders");
            
            return $processed;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error processing orders: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Обработка и сохранение данных о остатках
     */
    public function processStocks(array $data): int
    {
        $processed = 0;

        DB::beginTransaction();
        try {
            foreach ($data as $item) {
                $stockData = $this->mapStockData($item);
                
                Stock::updateOrCreate(
                    ['external_id' => $stockData['external_id']],
                    $stockData
                );
                
                $processed++;
            }
            
            DB::commit();
            Log::info("Processed {$processed} stocks");
            
            return $processed;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error processing stocks: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Обработка и сохранение данных о продажах
     */
    public function processSales(array $data): int
    {
        $processed = 0;

        DB::beginTransaction();
        try {
            foreach ($data as $item) {
                $saleData = $this->mapSaleData($item);
                
                Sale::updateOrCreate(
                    ['external_id' => $saleData['external_id']],
                    $saleData
                );
                
                $processed++;
            }
            
            DB::commit();
            Log::info("Processed {$processed} sales");
            
            return $processed;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error processing sales: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Преобразование данных о товарах из API в структуру для базы данных
     */
    protected function mapProductData(array $item): array
    {
        return [
            'external_id' => $item['id'] ?? $item['external_id'] ?? uniqid('prod_'),
            'name' => $item['name'] ?? $item['title'] ?? 'Unknown',
            'description' => $item['description'] ?? null,
            'price' => $item['price'] ?? 0,
            'quantity' => $item['quantity'] ?? $item['stock'] ?? 0,
            'barcode' => $item['barcode'] ?? null,
            'article' => $item['article'] ?? $item['sku'] ?? null,
            'brand' => $item['brand'] ?? null,
            'category' => $item['category'] ?? null,
            'images' => isset($item['images']) ? (is_array($item['images']) ? $item['images'] : [$item['images']]) : null,
            'raw_data' => $item,
        ];
    }

    /**
     * Преобразование данных о заказах из API в структуру для базы данных
     * Маппинг согласно реальной структуре WB API
     */
    protected function mapOrderData(array $item): array
    {
        return [
            'external_id' => $item['g_number'] ?? $item['id'] ?? uniqid('order_'),
            'order_number' => $item['g_number'] ?? null,
            'total_amount' => $item['total_price'] ?? 0,
            'status' => ($item['is_cancel'] ?? false) ? 'cancelled' : 'active',
            'customer_name' => $item['oblast'] ?? null,
            'customer_phone' => null,
            'customer_email' => null,
            'delivery_address' => $item['warehouse_name'] ?? null,
            'order_date' => isset($item['date']) ? date('Y-m-d H:i:s', strtotime($item['date'])) : now(),
            'items' => [
                'supplier_article' => $item['supplier_article'] ?? null,
                'barcode' => $item['barcode'] ?? null,
                'nm_id' => $item['nm_id'] ?? null,
                'subject' => $item['subject'] ?? null,
                'category' => $item['category'] ?? null,
                'brand' => $item['brand'] ?? null,
            ],
            'raw_data' => $item,
        ];
    }

    /**
     * Преобразование данных о остатках из API в структуру для базы данных
     * Маппинг согласно реальной структуре WB API
     */
    protected function mapStockData(array $item): array
    {
        return [
            'external_id' => ($item['nm_id'] ?? uniqid('stock_')) . '_' . ($item['warehouse_name'] ?? 'unknown'),
            'product_external_id' => $item['nm_id'] ?? null,
            'warehouse' => $item['warehouse_name'] ?? null,
            'quantity' => $item['quantity'] ?? 0,
            'reserved_quantity' => $item['in_way_to_client'] ?? 0,
            'available_quantity' => $item['quantity_full'] ?? 0,
            'last_update' => isset($item['last_change_date']) ? date('Y-m-d H:i:s', strtotime($item['last_change_date'])) : now(),
            'raw_data' => $item,
        ];
    }

    /**
     * Преобразование данных о продажах из API в структуру для базы данных
     * Маппинг согласно реальной структуре WB API
     */
    protected function mapSaleData(array $item): array
    {
        return [
            'external_id' => $item['g_number'] ?? uniqid('sale_'),
            'product_external_id' => $item['nm_id'] ?? null,
            'order_external_id' => $item['odid'] ?? null,
            'price' => $item['total_price'] ?? 0,
            'quantity' => 1,
            'total_amount' => $item['total_price'] ?? 0,
            'commission' => ($item['total_price'] ?? 0) * ($item['discount_percent'] ?? 0) / 100,
            'sale_date' => isset($item['date']) ? date('Y-m-d H:i:s', strtotime($item['date'])) : now(),
            'raw_data' => $item,
        ];
    }
}


