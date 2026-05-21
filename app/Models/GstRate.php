<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GstRate extends Model
{
    protected $fillable = ['rate', 'label'];
    public function items()
    {
        return $this->hasMany(Item::class);
    }
}
