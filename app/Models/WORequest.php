<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WORequest extends Model
{
    use HasFactory;
    protected $fillable = [
        'request_detail',
        'client',
        'asset',
        'priority',
        'due_date',
        'status',
        'assign',
        'notes',
        'preferred_date',
        'preferred_time',
        'preferred_note',
        'parent_id',
        'archive',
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

    public static function status()
    {
        return [
            'pending' => __('Pending'),
            'in_progress' => __('In Progress'),
            'completed' => __('Completed'),
            'cancel' => __('Cancel'),
        ];
    }

    public static function  ime()
    {
        return [
            'any_time' => __('Any Time'),
            'morning' => __('Morning'),
            'afternoon' => __('Afternoon'),
            'evening' => __('Evening'),
        ];
    }

    public function clients()
    {
        return $this->hasOne('App\Models\User', 'id', 'client');
    }
    public function assigned()
    {
        return $this->hasOne('App\Models\User', 'id', 'assign');
    }
    public function assets()
    {
        return $this->hasOne('App\Models\Asset', 'id', 'asset');
    }
}
