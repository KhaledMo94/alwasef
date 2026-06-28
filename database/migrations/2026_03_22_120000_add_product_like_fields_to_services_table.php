<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->float('purchase_price')->default(0)->after('image');
            $table->float('default_price')->default(0)->after('purchase_price');
            $table->enum('status', ['active', 'inactive'])->default('active')->after('default_price');
            $table->integer('alert_quantity')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['purchase_price', 'default_price', 'status', 'alert_quantity']);
        });
    }
};
