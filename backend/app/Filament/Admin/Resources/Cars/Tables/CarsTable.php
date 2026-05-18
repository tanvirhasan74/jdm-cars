<?php

namespace App\Filament\Admin\Resources\Cars\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CarsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('stock_no')->searchable()->sortable(),
                TextColumn::make('manufacturer')->searchable()->sortable(),
                TextColumn::make('model')->searchable()->sortable(),
                TextColumn::make('year')->sortable(),
                TextColumn::make('mileage')->numeric()->suffix(' km')->sortable(),
                TextColumn::make('price')->money('USD')->sortable(),
                TextColumn::make('status')->badge()->colors([
                    'gray' => 'imported',
                    'info' => 'listed',
                    'warning' => 'reserved',
                    'success' => 'sold',
                    'primary' => 'shipping',
                    'success' => 'delivered',
                ]),
                TextColumn::make('location')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->dateTime()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'imported' => 'Imported',
                    'listed' => 'Listed',
                    'reserved' => 'Reserved',
                    'sold' => 'Sold',
                    'shipping' => 'Shipping',
                    'delivered' => 'Delivered',
                ]),
                SelectFilter::make('manufacturer'),
            ])
            ->defaultSort('created_at', 'desc')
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
