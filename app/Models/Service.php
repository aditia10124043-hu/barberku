<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = ['name', 'price', 'duration_minutes'];

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }
}
