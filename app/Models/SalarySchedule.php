<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalarySchedule extends Model
{
    protected $table = 'salary_schedule';

    protected $fillable = [
        'salary_grade','step','salary_amount','effective_date'
    ];
}
