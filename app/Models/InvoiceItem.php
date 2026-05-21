<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    protected $fillable = ['invoice_id', 'item_id', 'qty', 'rate', 'discount', 'gst', 'total'];
    public function invoice()
    {
        return $this->belongsTo(invoice::class);
    }
}
