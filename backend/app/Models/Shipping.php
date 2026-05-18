<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shipping extends Model
{
    protected $table = 'shipping';

    protected $fillable = [
        'car_id',
        'customer_id',
        'destination_country',
        'destination_port',
        'vessel_name',
        'etd',
        'eta',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'etd' => 'date',
            'eta' => 'date',
        ];
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
}
