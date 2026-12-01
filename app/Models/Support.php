<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Support extends Model
{
    protected $fillable = [
        'subject',
        'assign_user',
        'priority',
        'status',
        'attachment',
        'created_id',
        'parent_id',
        'description',
    ];

    public static function priority()
    {
        return [
            'low' => __('Low'),
            'medium' => __('Medium'),
            'high' => __('High'),
            'critical' => __('Critical'),
        ];
    }

    public static  function status()
    {
        return  [
            'pending' => __('Pending'),
            'open' => __('Open'),
            'close' => __('Close'),
            'on_hold' => __('On Hold'),
        ];
    }

    public function createdUser()
    {
        return $this->hasOne('App\Models\user', 'id', 'created_id');
    }

    public function assignUser()
    {
        return $this->hasOne('App\Models\user', 'id', 'assign_user');
    }

    public function reply()
    {
        return $this->hasMany('App\Models\SupportReply', 'support_id', 'id');
    }
}
