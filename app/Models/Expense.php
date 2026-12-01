<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;
    protected $fillable=[
        'title',
        'type',
        'date',
        'amount',
        'receipt',
        'notes',
        'parent_id',
        'created_by',
    ];

    public function types()
    {
        return $this->hasOne('App\Models\ExpenseType','id','type');
    }

    public function createdBy()
    {
        return$this->hasOne(User::class, 'id', 'created_by');
    }
}
