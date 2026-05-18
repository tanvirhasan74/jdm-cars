<?php

namespace App\Filament\Admin\Resources\Inquiries\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class InquiriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('car.stock_no')->label('Car')->searchable(),
                TextColumn::make('customer.name')->label('Customer')->placeholder('Guest')->searchable(),
                TextColumn::make('guest_name')->label('Guest name')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('guest_email')->label('Guest email')->searchable(),
                TextColumn::make('guest_country')->toggleable(),
                TextColumn::make('status')->badge()->colors([
                    'gray' => 'closed',
                    'info' => 'new',
                    'warning' => 'in_progress',
                    'success' => 'quoted',
                ]),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'new' => 'New',
                    'in_progress' => 'In progress',
                    'quoted' => 'Quoted',
                    'closed' => 'Closed',
                ]),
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
