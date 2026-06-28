<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories','id')->nullOnDelete();
            $table->json('name');
            $table->json('description')->nullable();
            $table->float('purchase_price')->default(0.00);
            $table->float('default_price')->default(0.00);
            $table->string('image')->nullable();
            $table->text('searchable_name')->nullable();
            $table->text('searchable_description')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->integer('alert_quantity')->nullable();
            $table->timestamps();
            $table->fullText(['searchable_name', 'searchable_description']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
