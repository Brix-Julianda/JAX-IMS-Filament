<?php

namespace App\Filament\Resources\Branches\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BranchesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('branch_name')
                    ->label('Branch Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('products_list')
                    ->label('Products')
                    ->getStateUsing(function ($record) {
                        return $record->products
                            ->pluck('product_name')
                            ->toArray();
                    })
                    ->listWithLineBreaks()
                    ->badge()
                    ->bulleted(),

                TextColumn::make('stocks_list')
                    ->label('Stocks')
                    ->getStateUsing(function ($record) {
                        return $record->products
                            ->map(fn ($product) => $product->pivot->stock)
                            ->toArray();
                    })
                    ->listWithLineBreaks()
                    ->badge()
                    ->bulleted(),

                TextColumn::make('users.name')
                    ->label('Users Assigned')
                    ->badge(),
            ])
            ->filters([
                //
            ])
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
