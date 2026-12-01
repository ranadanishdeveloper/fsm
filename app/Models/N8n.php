<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class N8n extends Model
{
    use HasFactory;

    public static function method()
    {
        return [
            'GET' => __('GET'),
            'POST' => __('POST'),
            'PATCH' => __('PATCH'),
            'PUT' => __('PUT'),
            'HEAD' => __('HEAD')
        ];
    }

    public static function module()
    {
        return [
            'create_user' => __('Create User'),
            'client_create' => __('New Client'),
            'wo_request_create' => __('New WO Request'),
            'wo_request_assign' => __('WO Request Assign'),
            'estimate_create' => __('New Estimate'),
            'work_order_create' => __('New Work Order'),
            'work_order_assign' => __('Work Order Assign'),
            'invoice_create' => __('New Invoice'),
        ];
    }
}
