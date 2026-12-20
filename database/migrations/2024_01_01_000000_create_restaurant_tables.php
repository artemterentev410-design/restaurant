<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 150);
            $table->string('phone', 40)->nullable();
            $table->timestamps();
        });

        Schema::create('dishes', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 150);
            $table->decimal('price', 10, 2);
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('client_id')->constrained()->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('dish_order', function (Blueprint $table): void {
            $table->foreignId('dish_id')->constrained()->restrictOnDelete();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->primary(['dish_id', 'order_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dish_order');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('dishes');
        Schema::dropIfExists('clients');
    }
};
