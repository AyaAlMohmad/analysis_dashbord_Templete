<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('project_budgets', function (Blueprint $table) {
            $table->id();
            
            // معلومات المشروع الأساسية
            $table->string('project_name');
            $table->integer('villa_count')->default(0);
            $table->integer('townhouse_count')->default(0);
            $table->integer('apartment_count')->default(0);
            $table->integer('total_units')->default(0);
            $table->decimal('villa_avg_price', 15, 2)->default(0);
            $table->decimal('townhouse_avg_price', 15, 2)->default(0);
            $table->decimal('apartment_avg_price', 15, 2)->default(0);
            $table->decimal('total_project_value', 15, 2)->default(0);
            $table->integer('total_sale_months')->default(0);
            $table->decimal('planned_cost_percentage', 5, 2)->default(0);
            
            // تكاليف التسويق
            $table->decimal('fixed_marketing_cost', 15, 2)->default(0);
            $table->decimal('periodic_marketing_cost', 15, 2)->default(0);
            $table->decimal('staff_consultant_cost', 15, 2)->default(0);
            $table->decimal('general_expenses_cost', 15, 2)->default(0);
            $table->decimal('total_cost_before_commissions', 15, 2)->default(0);
            $table->decimal('sales_commissions', 15, 2)->default(0);
            $table->decimal('total_cost', 15, 2)->default(0);
            
            // النسب المئوية
            $table->decimal('fixed_marketing_percentage', 5, 2)->default(0);
            $table->decimal('periodic_marketing_percentage', 5, 2)->default(0);
            $table->decimal('staff_consultant_percentage', 5, 2)->default(0);
            $table->decimal('general_expenses_percentage', 5, 2)->default(0);
            $table->decimal('total_before_commissions_percentage', 5, 2)->default(0);
            $table->decimal('commissions_percentage', 5, 2)->default(0);
            $table->decimal('total_cost_percentage', 5, 2)->default(0);
            
            // التكاليف الشهرية
            $table->decimal('avg_monthly_marketing_cost', 15, 2)->default(0);
            $table->decimal('avg_monthly_staff_cost', 15, 2)->default(0);
            $table->decimal('avg_monthly_general_cost', 15, 2)->default(0);
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('project_budgets');
    }
};