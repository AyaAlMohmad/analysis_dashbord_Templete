<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BudgetItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'section',
        'title',
        'notes',
        'payment_method',
        'unit_amount',
        'monthly_amount',
        'total_amount',
        'quantity',
        'order'
    ];

    protected $casts = [
        'unit_amount' => 'decimal:2',
        'monthly_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
