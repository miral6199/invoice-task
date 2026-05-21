<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = ['name', 'rate', 'gst_rate_id'];
    public function gstRate()
    {
        return $this->belongsTo(GstRate::class);
    }
}
