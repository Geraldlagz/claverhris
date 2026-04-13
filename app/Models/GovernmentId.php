<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernmentId extends Model
{
   protected $table = 'government_ids';

    

    protected $fillable = [
        'employee_id',
        'tin',
        'philhealth',
        'gsis',
        'pagibig'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
