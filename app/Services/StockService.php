<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderStatusTimestamp;
use App\Models\Product;
use App\Models\Scopes\CountryScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use RuntimeException;

class StockService
{
    /**
     * Apply stock changes based on order status.
     */
    public function applyForStatus(OrderStatusTimestamp $statusTimestamp): void
    {
        $statusTimestamp->loadMissing(
            'status',
            'order.orderItems.product.stocks'
        );

        $order = $statusTimestamp->order;
        $status = optional($statusTimestamp->status)->name ?? '';

        if (!$order || !$status) {
            Log::warning('StockService: Missing order or status', [
                'status_timestamp_id' => $statusTimestamp->id
            ]);
            return;
        }

        // ─────────────────────────────
        // RESOLVE PREVIOUS STATUS
        // ─────────────────────────────
        $previousStatus = $order->statusTimestamps()
            ->where('id', '<', $statusTimestamp->id)
            ->latest('id')
            ->value('status_id');

        $previousStatusName = $previousStatus
            ? \App\Models\Status::find($previousStatus)?->name
            : null;

        // ─────────────────────────────
        // WRAP ENTIRE LOOP IN ONE TRANSACTION
        // ─────────────────────────────
        DB::transaction(function () use ($status, $order, $statusTimestamp, $previousStatusName) {

            // foreach ($order->orderItems as $item) {

            //     // ─────────────────────────────
            //     // SCOPE STOCK TO WAREHOUSE + LOCK
            //     // ─────────────────────────────
            //     $stock = $item->product
            //         ->stocks()
            //         // old line not filtering by warehouse, which could lead to wrong stock adjustments
            //         ->where('warehouse_id', $order->warehouse_id)
            //         ->lockForUpdate()
            //         ->first();

            //     if (!$stock) {
            //         Log::warning('StockService: No stock record found', [
            //             'product_id'   => $item->product_id,
            //             'order_id'     => $item->order_id,
            //             'warehouse_id' => $order->warehouse_id,
            //         ]);
            //         continue;
            //     }


            // new line 


            foreach ($order->orderItems as $item) {

                // Retrieve product without the active user's country scope
                // $product = Product::withoutGlobalScope(CountryScope::class)
                // $product = Product::where('id', $item->product_id)
                //     ->where('country_id', $order->country_id)
                //     ->first();


                $product = Product::withoutGlobalScope(CountryScope::class)
                    ->where('id', $item->product_id)
                    ->where('country_id', $order->country_id)
                    ->where('vendor_id', $order->vendor_id)
                    ->first();

                log::info('Product retrieved for stock processing', [
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                ]);

                if (!$product) {
                    Log::error('Product not found for stock processing', [
                        'order_id' => $order->id,
                        'product_id' => $item->product_id,
                        'order_country_id' => $order->country_id,
                    ]);

                    throw new \RuntimeException(
                        "Product ID {$item->product_id} not found for order {$order->id}"
                    );
                }

                // Retrieve stock for the order's warehouse
                $stock = $product->stocks()
                    ->where('warehouse_id', $order->warehouse_id)
                    ->where('country_id', $order->country_id)
                    ->lockForUpdate()
                    ->first();

                if (!$stock) {
                    Log::warning('Product stock not found', [
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'warehouse_id' => $order->warehouse_id,
                        'country_id' => $order->country_id,
                    ]);

                    continue;
                }

                // Keep your existing match ($status) logic here


                match ($status) {

                    // Reserve stock when scheduled
                    'Scheduled' =>
                    $stock->commitStock($item->quantity),

                    // Only release if stock was actually committed (prev status was Scheduled)
                    'Cancelled', 'Pending' =>
                    $previousStatusName === 'Scheduled'
                        ? $stock->releaseCommittedStock($item->quantity)
                        : null,

                    // Final sale — use delivered_quantity for partial deliveries
                    'Delivered' =>
                    $stock->markAsDelivered($item->quantity),

                    // Stock returned in good condition
                    'Returned' =>
                    $stock->markAsReturned($item->quantity),


                    // Undispatched orders release committed stock
                    // item returned to warehouse and made available for other orders
                    'Undispatched' =>
                    $stock->releaseCommittedStock($item->quantity),

                    // Rescheduled  no changes on stock 


                    default => null,
                };
            }
        });
    }



    /**
     * Reverse stock adjustments when an order moves
     * from Delivered back to In transit.
     */
    // public function reverseDelivery(Order $order): void
    // {
    //     DB::transaction(function () use ($order) {

    //         $order->loadMissing('orderItems');

    //         foreach ($order->orderItems as $item) {

    //             $product = Product::withoutGlobalScope(CountryScope::class)
    //                 ->where('id', $item->product_id)
    //                 ->where('country_id', $order->country_id)
    //                 ->where('vendor_id', $order->vendor_id)
    //                 ->first();

    //             if (!$product) {
    //                 throw new RuntimeException(
    //                     "Product ID {$item->product_id} not found "
    //                         . "for order {$order->order_no}."
    //                 );
    //             }

    //             $stock = $product->stocks()
    //                 ->where('warehouse_id', $order->warehouse_id)
    //                 ->where('country_id', $order->country_id)
    //                 ->lockForUpdate()
    //                 ->first();

    //             if (!$stock) {
    //                 throw new RuntimeException(
    //                     "Stock record not found for product "
    //                         . "{$item->product_id} in order {$order->order_no}."
    //                 );
    //             }

    //             $quantity = (int) $item->quantity;

    //             if ($quantity <= 0) {
    //                 throw new RuntimeException(
    //                     "Invalid quantity for product {$item->product_id}."
    //                 );
    //             }

    //             if ($stock->stock_delivered < $quantity) {
    //                 throw new RuntimeException(
    //                     "Insufficient delivered stock for product "
    //                         . "{$item->product_id}."
    //                 );
    //             }

    //             // Capture previous stock values
    //             $previousStock = [
    //                 'current_stock'   => $stock->current_stock,
    //                 'committed_stock' => $stock->committed_stock,
    //                 'stock_delivered' => $stock->stock_delivered,
    //             ];

    //             // Reverse stock adjustments
    //             $stock->committed_stock += $quantity;
    //             $stock->stock_delivered -= $quantity;

    //             $stock->save();

    //             // Capture updated stock values
    //             $currentStock = [
    //                 'current_stock'   => $stock->current_stock,
    //                 'committed_stock' => $stock->committed_stock,
    //                 'stock_delivered' => $stock->stock_delivered,
    //             ];

    //             // Record stock activity
    //             activity()
    //                 ->performedOn($stock)
    //                 ->withProperties([
    //                     'order_id'     => $order->id,
    //                     'order_no'     => $order->order_no,
    //                     'product_id'   => $item->product_id,
    //                     'quantity'     => $quantity,
    //                     'warehouse_id' => $order->warehouse_id,
    //                     'country_id'   => $order->country_id,
    //                     'previous'     => $previousStock,
    //                     'current'      => $currentStock,
    //                 ])
    //                 ->log(
    //                     "Reversed {$quantity} delivered stock "
    //                         . "for order {$order->order_no}"
    //                 );

    //             Log::info('Delivery stock successfully reversed', [
    //                 'order_id'     => $order->id,
    //                 'order_no'     => $order->order_no,
    //                 'product_id'   => $item->product_id,
    //                 'quantity'     => $quantity,
    //                 'warehouse_id' => $order->warehouse_id,
    //                 'country_id'   => $order->country_id,
    //                 'previous'     => $previousStock,
    //                 'current'      => $currentStock,
    //                 'user_id'      => auth()->id(),
    //             ]);
    //         }
    //     });
    // }



    /**
     * Reverse delivered stock when an order moves from Delivered to In transit.
     *
     * Business rules:
     * - Only merchants subscribed to warehousing services require stock adjustments.
     * - Non-warehousing merchants are excluded from inventory processing.
     * - Current stock remains unchanged.
     * - Committed stock increases by the reversed quantity.
     * - Delivered stock decreases by the reversed quantity.
     * - Missing stock records for warehousing merchants trigger a rollback.
     *
     * @param Order $order
     * @return void
     * @throws RuntimeException
     */
    public function reverseDelivery(Order $order): void
    {
        $order->loadMissing('vendor');

        $vendor = $order->vendor;

        if (!$vendor) {
            throw new RuntimeException(
                "Vendor not found for order {$order->order_no}."
            );
        }

        // Skip inventory processing for merchants without warehousing.
        // DispatchService will continue updating the order status.
        if (!$vendor->hasService('warehousing')) {

            Log::info('Delivery stock reversal skipped: No warehousing service', [
                'order_id'  => $order->id,
                'order_no'  => $order->order_no,
                'vendor_id' => $order->vendor_id,
                'user_id'   => auth()->id(),
            ]);

            return;
        }

        DB::transaction(function () use ($order) {

            $order->loadMissing('orderItems');

            foreach ($order->orderItems as $item) {

                $product = Product::withoutGlobalScope(CountryScope::class)
                    ->where('id', $item->product_id)
                    ->where('country_id', $order->country_id)
                    ->where('vendor_id', $order->vendor_id)
                    ->first();

                if (!$product) {
                    throw new RuntimeException(
                        "Product ID {$item->product_id} not found "
                            . "for order {$order->order_no}."
                    );
                }

                $stock = $product->stocks()
                    ->where('warehouse_id', $order->warehouse_id)
                    ->where('country_id', $order->country_id)
                    ->lockForUpdate()
                    ->first();

                // Warehousing merchants must have valid stock records.
                if (!$stock) {
                    throw new RuntimeException(
                        "Stock record not found for product "
                            . "{$item->product_id} in order {$order->order_no}."
                    );
                }

                $quantity = (int) $item->quantity;

                if ($quantity <= 0) {
                    throw new RuntimeException(
                        "Invalid quantity for product {$item->product_id}."
                    );
                }

                if ($stock->stock_delivered < $quantity) {
                    throw new RuntimeException(
                        "Insufficient delivered stock for product "
                            . "{$item->product_id}."
                    );
                }

                // Capture previous stock values.
                $previousStock = [
                    'current_stock'   => $stock->current_stock,
                    'committed_stock' => $stock->committed_stock,
                    'stock_delivered' => $stock->stock_delivered,
                ];

                // Transfer delivered stock back to committed stock.
                // Current stock must remain unchanged because the
                // product is still assigned to the original order.
                $stock->committed_stock += $quantity;
                $stock->stock_delivered -= $quantity;

                $stock->save();

                // Capture updated stock values.
                $currentStock = [
                    'current_stock'   => $stock->current_stock,
                    'committed_stock' => $stock->committed_stock,
                    'stock_delivered' => $stock->stock_delivered,
                ];

                // Record stock activity.
                activity()
                    ->performedOn($stock)
                    ->withProperties([
                        'order_id'     => $order->id,
                        'order_no'     => $order->order_no,
                        'product_id'   => $item->product_id,
                        'quantity'     => $quantity,
                        'warehouse_id' => $order->warehouse_id,
                        'country_id'   => $order->country_id,
                        'previous'     => $previousStock,
                        'current'      => $currentStock,
                    ])
                    ->log(
                        "Reversed {$quantity} delivered stock "
                            . "for order {$order->order_no}"
                    );

                Log::info('Delivery stock successfully reversed', [
                    'order_id'     => $order->id,
                    'order_no'     => $order->order_no,
                    'product_id'   => $item->product_id,
                    'quantity'     => $quantity,
                    'warehouse_id' => $order->warehouse_id,
                    'country_id'   => $order->country_id,
                    'previous'     => $previousStock,
                    'current'      => $currentStock,
                    'user_id'      => auth()->id(),
                ]);
            }
        });
    }

    // undispatchOrder


    
}
