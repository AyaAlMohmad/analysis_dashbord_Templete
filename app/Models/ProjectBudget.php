<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectBudget extends Model
{
    use HasFactory;

    // استخدم guarded بدل fillable
    protected $guarded = [];

    public function details()
    {
        return $this->hasMany(BudgetDetail::class);
    }

    public function calculateTotals()
    {
        $this->total_units = $this->villa_count + $this->townhouse_count + $this->apartment_count;
        $this->total_project_value = 
            ($this->villa_count * $this->villa_avg_price) +
            ($this->townhouse_count * $this->townhouse_avg_price) +
            ($this->apartment_count * $this->apartment_avg_price);
        
        $this->total_cost_before_commissions = 
            $this->fixed_marketing_cost + 
            $this->periodic_marketing_cost + 
            $this->staff_consultant_cost + 
            $this->general_expenses_cost;
        
        $this->total_cost = $this->total_cost_before_commissions + $this->sales_commissions;
        
        // حساب النسب المئوية
        if ($this->total_project_value > 0) {
            $this->fixed_marketing_percentage = ($this->fixed_marketing_cost / $this->total_project_value) * 100;
            $this->periodic_marketing_percentage = ($this->periodic_marketing_cost / $this->total_project_value) * 100;
            $this->staff_consultant_percentage = ($this->staff_consultant_cost / $this->total_project_value) * 100;
            $this->general_expenses_percentage = ($this->general_expenses_cost / $this->total_project_value) * 100;
            $this->total_before_commissions_percentage = ($this->total_cost_before_commissions / $this->total_project_value) * 100;
            $this->commissions_percentage = ($this->sales_commissions / $this->total_project_value) * 100;
            $this->total_cost_percentage = ($this->total_cost / $this->total_project_value) * 100;
        }
        
        // حساب التكاليف الشهرية
        if ($this->total_sale_months > 0) {
            $this->avg_monthly_marketing_cost = $this->periodic_marketing_cost / $this->total_sale_months;
            $this->avg_monthly_staff_cost = $this->staff_consultant_cost / $this->total_sale_months;
            $this->avg_monthly_general_cost = $this->general_expenses_cost / $this->total_sale_months;
        }
    }
}