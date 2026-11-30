<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
    protected $fillable = [
    'customer_id', 'barber_id', 'service_id',
    'tanggal', 'jam', 'total_harga', 'status', 'catatan',
];

public function customer()
{
    return $this->belongsTo(Customer::class);
}

public function barber()
{
    return $this->belongsTo(Barber::class);
}

public function service()
{
    return $this->belongsTo(Service::class);
}
}
