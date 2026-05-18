<?php

namespace App\Filament\Admin\Resources\Shippings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ShippingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('car.stock_no')->label('Car')->searchable(),
                TextColumn::make('customer.name')->label('Customer')->searchable(),
                TextColumn::make('destination_country')->searchable(),
                TextColumn::make('destination_port')->toggleable(),
                TextColumn::make('vessel_name')->toggleable(),
                TextColumn::make('etd')->date()->label('ETD'),
                TextColumn::make('eta')->date()->label('ETA'),
                TextColumn::make('status')->badge()->colors([
                    'gray' => 'pending',
                    'info' => 'booked',
                    'warning' => 'in_transit',
                    'success' => ['arrived', 'delivered'],
                ]),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'pending' => 'Pending',
                    'booked' => 'Booked',
                    'in_transit' => 'In transit',
                    'arrived' => 'Arrived',
                    'delivered' => 'Delivered',
                ]),
            ])
            ->defaultSort('etd', 'desc')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
