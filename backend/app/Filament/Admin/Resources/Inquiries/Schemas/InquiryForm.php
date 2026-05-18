<?php

namespace App\Filament\Admin\Resources\Inquiries\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class InquiryForm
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
                    ->placeholder('Guest inquiry'),
                TextInput::make('guest_name'),
                TextInput::make('guest_email')->email(),
                TextInput::make('guest_phone'),
                TextInput::make('guest_country'),
                Textarea::make('message')->required()->rows(4)->columnSpanFull(),
                Select::make('status')->options([
                    'new' => 'New',
                    'in_progress' => 'In progress',
                    'quoted' => 'Quoted',
                    'closed' => 'Closed',
                ])->default('new')->required(),
            ]);
    }
}
