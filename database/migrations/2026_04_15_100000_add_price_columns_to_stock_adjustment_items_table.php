<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_adjustment_items', function (Blueprint $table) {
            $table->decimal('by_purchase_price', 12, 2)->default(0)->after('quantity');
            $table->decimal('by_sale_price', 12, 2)->default(0)->after('by_purchase_price');
        });
    }

    public function down(): void
    {
        Schema::table('stock_adjustment_items', function (Blueprint $table) {
            $table->dropColumn(['by_purchase_price', 'by_sale_price']);
        });
    }
};
