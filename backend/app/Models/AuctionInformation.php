<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuctionInformation extends Model
{
    protected $table = 'auction_information';

    protected $fillable = [
        'car_id',
        'auction_house',
        'auction_date',
        'hammer_price',
        'inspection_grade',
        'repair_history',
    ];

    protected function casts(): array
    {
        return [
            'auction_date' => 'date',
            'hammer_price' => 'decimal:2',
        ];
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }
}
