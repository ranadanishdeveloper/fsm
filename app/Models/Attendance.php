<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable=[
        'employee_id',
        'workorder_id',
        'start_time',
        'end_time',
        'parent_id',
    ];

    public function employees()
    {
        return $this->hasOne('App\Models\User','id','employee_id');
    }
}
