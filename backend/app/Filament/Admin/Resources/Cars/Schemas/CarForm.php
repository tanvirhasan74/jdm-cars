<?php

namespace App\Filament\Admin\Resources\Cars\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CarForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identity')
                    ->columns(2)
                    ->schema([
                        TextInput::make('stock_no')->required()->unique(ignoreRecord: true),
                        TextInput::make('chassis_no'),
                        TextInput::make('manufacturer')->required(),
                        TextInput::make('model')->required(),
                        TextInput::make('year')->numeric()->minValue(1950)->maxValue(2100)->required(),
                        TextInput::make('color'),
                    ]),

                Section::make('Specs')
                    ->columns(2)
                    ->schema([
                        TextInput::make('mileage')->numeric()->suffix('km'),
                        TextInput::make('engine')->placeholder('e.g. 2.0L Turbo'),
                        Select::make('transmission')->options([
                            'automatic' => 'Automatic',
                            'manual' => 'Manual',
                            'cvt' => 'CVT',
                            'semi-automatic' => 'Semi-automatic',
                        ]),
                        Select::make('fuel_type')->options([
                            'petrol' => 'Petrol',
                            'diesel' => 'Diesel',
                            'hybrid' => 'Hybrid',
                            'electric' => 'Electric',
                            'lpg' => 'LPG',
                        ]),
                        TextInput::make('auction_grade')->placeholder('e.g. 4.5'),
                        TextInput::make('location')->placeholder('e.g. Yokohama'),
                    ]),

                Section::make('Listing')
                    ->columns(2)
                    ->schema([
                        TextInput::make('price')->numeric()->prefix('USD'),
                        Select::make('status')->options([
                            'imported' => 'Imported',
                            'listed' => 'Listed',
                            'reserved' => 'Reserved',
                            'sold' => 'Sold',
                            'shipping' => 'Shipping',
                            'delivered' => 'Delivered',
                        ])->default('listed')->required(),
                        Textarea::make('description')->columnSpanFull()->rows(4),
                    ]),

                Section::make('Images')
                    ->schema([
                        Repeater::make('images')
                            ->relationship()
                            ->schema([
                                FileUpload::make('image_url')
                                    ->image()
                                    ->directory('cars')
                                    ->disk('public')
                                    ->required(),
                                TextInput::make('sort_order')->numeric()->default(0),
                            ])
                            ->columns(2)
                            ->orderColumn('sort_order')
                            ->reorderable()
                            ->collapsible()
                            ->defaultItems(0),
                    ]),
            ]);
    }
}
