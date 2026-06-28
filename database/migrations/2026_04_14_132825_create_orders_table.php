<?php

use App\Models\Order;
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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->enum('type',Order::TYPES)->default(Order::TYPE_PRODUCT);
            $table->foreignId('hotel_id')->nullable()->constrained('hotels')->nullOnDelete();
            $table->json('hotel_name');
            $table->float('cost')->default(0.0);
            $table->float('total')->default(0.0);
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users','id')
                ->nullOnDelete();
            $table->string('room_name');
            $table->foreignId('delivery_id')->nullable()->constrained('users','id')
                ->nullOnDelete();
            $table->string('delivery_name')->nullable()->default(Order::UNASSIGNED_ORDER);
            $table->enum('status',Order::STATUSES)->default(Order::STATUS_PENDING);
            $table->foreignId('service_id')->nullable()->constrained('services','id')
                ->nullOnDelete();
            $table->json('service_name')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
