<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('open_stock_items', function (Blueprint $table) {
            $table->unique(['open_stock_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::table('open_stock_items', function (Blueprint $table) {
            $table->dropUnique(['open_stock_id', 'product_id']);
        });
    }
};
