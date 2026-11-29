<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barber extends Model
{
    protected $fillable = ['name', 'phone', 'is_active'];

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }
}
