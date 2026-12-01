<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;
    protected $fillable=[
        'client',
        'wo_id',
        'invoice_id',
        'invoice_date',
        'due_date',
        'total',
        'discount',
        'status',
        'parent_id',
        'notes',
    ];

    public static function status(){
        return[
        'unpaid'=> __('Unpaid'),
        'paid'=> __('Paid'),
    ];
    }

    public function clients()
    {
        return $this->hasOne('App\Models\User','id','client');
    }

    public function payments()
    {
        return $this->hasOne('App\Models\InvoicePayment','invoice_id','id');
    }

    public function workorders()
    {
        return $this->hasOne('App\Models\WorkOrder','id','wo_id');
    }
}
