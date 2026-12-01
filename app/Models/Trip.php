<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'trip_id',
        'workorder_id',
        'user_id',
        'start_time',
        'end_time',
        'distance',
        'description',
        'parent_id',
    ];

    public function workOrders(){
        return $this->hasOne('App\Models\WorkOrder','id','workorder_id');
    }

    public function users(){
        return $this->hasOne('App\Models\User','id','user_id');
    }

}
