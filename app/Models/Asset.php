<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;
    protected $fillable=[
        'name',
        'asset_number',
        'client_id',
        'giai',
        'order_date',
        'installation_date',
        'purchase_date',
        'warranty_expiration',
        'warranty_notes',
        'description',
        'assign',
        'parent_id',
    ];

    public function parts()
    {
        return $this->hasOne('App\Models\ServicePart','id','part');
    }
    public function parents()
    {
        return $this->hasOne('App\Models\Asset','id','parent_asset');
    }

    public function user(){
        return $this->belongsTo('App\Models\User','client_id','id');
    }

    public function employee(){
        return $this->belongsTo('App\Models\User','assign','id');
    }
}
