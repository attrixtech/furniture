<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->string('product_name');
            $table->text('description')->nullable();
            $table->string('custom_dimensions')->nullable(); // e.g. 72"L x 36"W x 30"H
            $table->string('material')->nullable(); // Teak, Sheesham, Plywood etc
            $table->string('colour')->nullable();
            $table->string('finish')->nullable();
            $table->string('design_image')->nullable();
            $table->decimal('agreed_price', 12, 2)->default(0);
            $table->decimal('advance_amount', 12, 2)->default(0);
            $table->decimal('balance_amount', 12, 2)->default(0);
            $table->date('expected_completion_date')->nullable();
            $table->date('actual_completion_date')->nullable();
            $table->string('status')->default('received'); // received, design_approved, in_production, polishing_finishing, quality_check, ready, delivered, cancelled
            $table->integer('progress_percentage')->default(0);
            $table->text('production_notes')->nullable();
            $table->foreignId('user_id')->constrained('users');
            $table->timestamps();
        });

        Schema::create('custom_order_progress_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('custom_order_id')->constrained()->cascadeOnDelete();
            $table->string('status');
            $table->integer('progress_percentage')->default(0);
            $table->text('notes')->nullable();
            $table->foreignId('updated_by_user_id')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_order_progress_logs');
        Schema::dropIfExists('custom_orders');
    }
};
