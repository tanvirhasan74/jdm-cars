<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CarResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'stock_no' => $this->stock_no,
            'chassis_no' => $this->chassis_no,
            'manufacturer' => $this->manufacturer,
            'model' => $this->model,
            'year' => $this->year,
            'mileage' => $this->mileage,
            'engine' => $this->engine,
            'transmission' => $this->transmission,
            'fuel_type' => $this->fuel_type,
            'auction_grade' => $this->auction_grade,
            'color' => $this->color,
            'price' => $this->price !== null ? (float) $this->price : null,
            'status' => $this->status,
            'location' => $this->location,
            'description' => $this->description,
            'images' => $this->images->map(fn ($img) => [
                'id' => $img->id,
                'url' => asset('storage/' . $img->image_url),
                'sort_order' => $img->sort_order,
            ]),
            'auction_information' => $this->whenLoaded('auctionInformation', function () {
                if (!$this->auctionInformation) {
                    return null;
                }
                return [
                    'auction_house' => $this->auctionInformation->auction_house,
                    'auction_date' => optional($this->auctionInformation->auction_date)->toDateString(),
                    'inspection_grade' => $this->auctionInformation->inspection_grade,
                    'repair_history' => $this->auctionInformation->repair_history,
                ];
            }),
        ];
    }
}
