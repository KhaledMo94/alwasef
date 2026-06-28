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
        Schema::create('service_categories', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->json('description')->nullable();
            $table->string('image')->nullable();
            $table->text('searchable_name')->nullable();
            $table->text('searchable_description')->nullable();
            $table->timestamps();
            // MySQL max identifier length is 64; Laravel's auto-generated fulltext name exceeds it.
            $table->fullText(['searchable_name', 'searchable_description'], 'svc_cat_search_fulltext');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_categories');
    }
};
