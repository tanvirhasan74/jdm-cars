<?php

namespace App\Filament\Admin\Resources\Shippings\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ShippingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('car_id')
                    ->relationship('car', 'stock_no')
                    ->searchable()
                    ->required(),
                Select::make('customer_id')
                    ->relationship('customer', 'name')
                    ->searchable()
                    ->required(),
                TextInput::make('destination_country')->required(),
                TextInput::make('destination_port'),
                TextInput::make('vessel_name'),
                DatePicker::make('etd')->label('ETD'),
                DatePicker::make('eta')->label('ETA'),
                Select::make('status')->options([
                    'pending' => 'Pending',
                    'booked' => 'Booked',
                    'in_transit' => 'In transit',
                    'arrived' => 'Arrived',
                    'delivered' => 'Delivered',
                ])->default('pending')->required(),
            ]);
    }
}
