<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WOServiceAppointment extends Model
{
    use HasFactory;
    protected $fillable=[
        'wo_id',
        'start_date',
        'start_time',
        'end_date',
        'end_time',
        'status',
        'notes',
        'parent_id',
    ];

    public static function status(){
        return [
            'pending'=> __('Pending'),
            'schedule'=> __('Schedule'),
            'dispatched'=> __('Dispatched'),
            'on_hold'=> __('On Hold'),
            'completed'=> __('Completed'),
            'cancelled'=>  __('Cancelled'),
            'reschedule'=> __('Reschedule'),
        ];
    }
}
