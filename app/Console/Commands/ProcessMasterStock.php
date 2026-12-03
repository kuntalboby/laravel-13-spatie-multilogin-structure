<?php

namespace App\Console\Commands;

use App\Models\MasterStockTracker;
use App\Models\OrderDetail;
use App\Models\ProductPrice;
use App\Models\StockMovement;
use Illuminate\Console\Command;

class ProcessMasterStock extends Command
{
    protected $signature = 'stock:process-master';
    protected $description = 'Calculate daily opening, added, sold, damaged, and closing stock';

    public function handle(): int
    {
        $today = now()->toDateString();

        ProductPrice::chunkById(500, function ($variants) use ($today) {
            $variantIds = $variants->pluck('id');

            // 1. Fetch total SOLD quantities for today
           $soldQuantities = OrderDetail::whereIn('product_price_id', $variantIds)
                ->whereHas('order', function ($q) use ($today) {
                    $q->whereDate('order_date', $today)
                    ->whereIn('status_master_id', ['1', '2', '3', '6']);//pending,shipped,delivered,partially delivered
                })
                ->selectRaw('product_price_id, SUM(quantity) as total_sold')
                ->groupBy('product_price_id')
                ->pluck('total_sold', 'product_price_id');

            // 2. Fetch BOTH 'added' and 'damaged' stock for today using 'movement_date' in ONE query
            $movements = StockMovement::whereIn('product_price_id', $variantIds)
                ->whereDate('movement_date', $today)
                ->selectRaw('product_price_id, type, SUM(quantity) as total_qty')
                ->groupBy('product_price_id', 'type')
                ->get()
                ->groupBy('product_price_id');

            // 3. Loop through variants and update MasterStockTracker
            foreach ($variants as $variant) {
                $variantMovements = $movements->get($variant->id);

                $addedStock = $variantMovements
                    ? (int) $variantMovements->where('type', 'added')->sum('total_qty')
                    : 0;

                $damagedStock = $variantMovements
                    ? (int) $variantMovements->where('type', 'damaged')->sum('total_qty')
                    : 0;

                $soldStock = (int) ($soldQuantities[$variant->id] ?? 0);

                // Since ProductPrice->quantity reflects live stock changes:
                $closingStock = (int) $variant->quantity;
                $openingStock = $closingStock - $addedStock + $soldStock + $damagedStock;

                MasterStockTracker::updateOrCreate(
                    [
                        'product_price_id' => $variant->id,
                        'record_date'      => $today,
                    ],
                    [
                        'product_id'             => $variant->product_id,
                        'opening_stock_quantity' => $openingStock,
                        'add_stock_quantity'     => $addedStock,
                        'sold_stock_quantity'    => $soldStock,
                        'damaged_stock_quantity' => $damagedStock,
                        'closing_stock_quantity' => $closingStock,
                        'selling_price'          => $variant->selling_price,
                    ]
                );
            }
        });

        $this->info('Master stock tracker updated successfully.');

        return Command::SUCCESS;
    }
}
