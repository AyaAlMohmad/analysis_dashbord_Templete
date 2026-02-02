<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('budget_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_budget_id')->constrained()->onDelete('cascade');
            
            // نوع البند (fixed_marketing, periodic_marketing, etc.)
            $table->string('category');
            $table->string('item_name');
            $table->string('payment_method')->nullable();
            $table->text('notes')->nullable();
            $table->decimal('monthly_cost', 15, 2)->default(0);
            $table->decimal('unit_cost', 15, 2)->default(0);
            $table->integer('quantity')->default(0);
            $table->decimal('total_cost', 15, 2)->default(0);
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('budget_details');
    }
};