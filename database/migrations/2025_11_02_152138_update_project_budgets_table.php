<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('project_budgets', function (Blueprint $table) {
            // إذا كنت تحتاج هذه الحقول، أضفها:
            $table->decimal('villa_total', 15, 2)->default(0)->after('apartment_avg_price');
            $table->decimal('townhouse_total', 15, 2)->default(0)->after('villa_total');
            $table->decimal('apartment_total', 15, 2)->default(0)->after('townhouse_total');
            
            // الحقول الأخرى التي قد تكون ناقصة
            $table->text('fixed_marketing_notes')->nullable()->after('planned_cost_percentage');
            $table->text('periodic_marketing_notes')->nullable()->after('fixed_marketing_notes');
            $table->text('staff_consultant_notes')->nullable()->after('periodic_marketing_notes');
            $table->text('general_expenses_notes')->nullable()->after('staff_consultant_notes');
        });
    }

    public function down()
    {
        Schema::table('project_budgets', function (Blueprint $table) {
            $table->dropColumn([
                'villa_total',
                'townhouse_total', 
                'apartment_total',
                'fixed_marketing_notes',
                'periodic_marketing_notes',
                'staff_consultant_notes',
                'general_expenses_notes'
            ]);
        });
    }
};