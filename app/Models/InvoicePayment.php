<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoicePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'date',
        'amount',
        'transaction_id',
        'payment_type',
        'receipt',
        'parent_id',
    ];

    public function invoices()
    {
        return $this->hasOne('App\Models\Invoice', 'id', 'invoice_id');
    }

    public static function addPayment($data)
    {
         $payment = new InvoicePayment();
        $payment->invoice_id = $data['invoice_id'];
        $payment->date = now();
        $payment->amount = $data['amount'];
        $payment->payment_type = $data['payment_type'];
        $payment->transaction_id = $data['transaction_id'];
        $payment->receipt = !empty($data['receipt']) ? $data['receipt'] : '';
        $payment->parent_id = parentId();
        $invoice = Invoice::find($data['invoice_id']);
        if ($data['payment_type'] == 'Bank Transfer') {
            $invoice->status = 'In Process';
        } else {
            $invoice->status = 'paid';
        }
        $invoice->save();
        $payment->save();
    }
}
