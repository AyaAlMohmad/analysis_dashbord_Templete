<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

    public function up()
{
    Schema::create('projects', function (Blueprint $table) {
        $table->id();
        $table->string('code')->nullable();
        $table->string('name');
        $table->string('site')->nullable(); // اسم الموقع/الفرع: e.g. 'dhahran'
        $table->string('currency')->default('SAR');
        $table->integer('units_total')->nullable();
        $table->decimal('project_value', 20, 2)->nullable();
        $table->integer('selling_months')->nullable();
        $table->json('meta')->nullable(); // أي بيانات إضافية
        $table->timestamps();
    });

 Schema::create('budget_items', function (Blueprint $table) {
    $table->id();

    $table->foreignId('project_id')->constrained()->cascadeOnDelete();

    $table->string('section');
    $table->string('title');
    $table->string('payment_method')->nullable();
    $table->text('notes')->nullable();

    // رواتب أو عمولات
    $table->integer('quantity')->nullable();
    $table->decimal('unit_amount', 20, 2)->default(0);

    // بنود شهرية
    $table->decimal('monthly_amount', 20, 2)->default(0);

    // إجمالي المبالغ
    $table->decimal('total_amount', 20, 2)->default(0);

    $table->integer('order')->default(0);

    $table->timestamps();
});


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
        Schema::dropIfExists('budget_items');

    }
};
