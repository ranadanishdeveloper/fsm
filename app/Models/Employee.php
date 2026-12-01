<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'empoeey_id',
        'user_id',
        'address',
        'city',
        'state',
        'country',
        'zip_code',
        
    ];
}
