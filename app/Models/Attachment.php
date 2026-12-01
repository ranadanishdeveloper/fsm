<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    use HasFactory;
        protected $fillable = [
        'workorder_id',
        'user_id',
        'title',
        'attachment',
        'date',
        'notes',
        'parent_id',
    ];

    public function users()
    {
        return $this->hasOne('App\Models\User', 'id', 'user_id');
    }

    public function workOrders()
    {
        return $this->hasOne('App\Models\WorkOrder', 'id', 'workorder_id');
    }
}
