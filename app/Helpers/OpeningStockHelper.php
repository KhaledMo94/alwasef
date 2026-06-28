<?php

namespace App\Helpers;

use App\Models\Product;
use Illuminate\Support\Collection;

class OpeningStockHelper
{
    public static function calculatePurchaseAndSellingPricesForOpeningStocksFromItems(
        Collection $collection,
        ?Collection $products = null
    ) {
        $productIds = $collection->pluck('product_id')->unique();

        if (! $products) {
            $products = Product::whereIn('id', $productIds)
                ->get(['id', 'purchase_price', 'default_price'])
                ->keyBy('id');
        } else {
            $products = $products->keyBy('id');
        }

        $purchase_price = 0;
        $default_price = 0;

        foreach ($collection as $item) {
            $product = $products->get($item['product_id']);

            if (! $product) {
                continue; // skip missing products
            }

            $purchase_price += $product->purchase_price * $item['quantity'];
            $default_price += $product->default_price * $item['quantity'];
        }

        return [
            'purchase_price' => $purchase_price,
            'default_price' => $default_price,
        ];
    }
}
