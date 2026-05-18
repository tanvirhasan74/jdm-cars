<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CarResource;
use App\Http\Resources\CarSummaryResource;
use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $query = Car::query()
            ->with('images')
            ->whereIn('status', ['imported', 'listed', 'reserved']);

        if ($q = $request->string('q')->trim()->value()) {
            $query->where(function ($w) use ($q) {
                $w->where('manufacturer', 'ilike', "%{$q}%")
                  ->orWhere('model', 'ilike', "%{$q}%")
                  ->orWhere('stock_no', 'ilike', "%{$q}%");
            });
        }

        foreach (['manufacturer', 'transmission', 'fuel_type'] as $field) {
            if ($value = $request->input($field)) {
                $query->where($field, $value);
            }
        }

        if ($yearMin = $request->integer('year_min')) {
            $query->where('year', '>=', $yearMin);
        }
        if ($yearMax = $request->integer('year_max')) {
            $query->where('year', '<=', $yearMax);
        }
        if ($priceMax = $request->input('price_max')) {
            $query->where('price', '<=', $priceMax);
        }

        $sort = $request->input('sort', '-created_at');
        $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';
        $column = ltrim($sort, '-');
        if (in_array($column, ['created_at', 'price', 'year', 'mileage'], true)) {
            $query->orderBy($column, $direction);
        }

        $perPage = min((int) $request->input('per_page', 12), 60);

        return CarSummaryResource::collection($query->paginate($perPage));
    }

    public function show(Car $car)
    {
        $car->load(['images', 'auctionInformation']);

        return new CarResource($car);
    }
}
