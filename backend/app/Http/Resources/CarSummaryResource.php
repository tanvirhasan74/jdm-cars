<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CarSummaryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $primaryImage = $this->images->first();

        return [
            'id' => $this->id,
            'stock_no' => $this->stock_no,
            'manufacturer' => $this->manufacturer,
            'model' => $this->model,
            'year' => $this->year,
            'mileage' => $this->mileage,
            'price' => $this->price !== null ? (float) $this->price : null,
            'status' => $this->status,
            'primary_image' => $primaryImage
                ? asset('storage/' . $primaryImage->image_url)
                : null,
        ];
    }
}
