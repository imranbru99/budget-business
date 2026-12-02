<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BizBudget extends Model
{
    protected $table = 'biz_budgets';

    protected $fillable = ['department', 'month', 'cap', 'actual'];

    protected $casts = ['cap' => 'decimal:2', 'actual' => 'decimal:2'];
}
