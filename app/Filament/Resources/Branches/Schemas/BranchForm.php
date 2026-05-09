<?php

namespace App\Filament\Resources\Branches\Schemas;

use App\Models\Product;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BranchForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('branch_name')
                    ->required()
                    ->unique(ignoreRecord: true),

                Repeater::make('products')
                    ->schema([

                        Select::make('product_id')
                            ->label('Product')
                            ->options(Product::pluck('product_name', 'id'))
                            ->searchable()
                            ->required()
                            ->distinct(),

                        TextInput::make('stock')
                            ->numeric()
                            ->required()
                            ->default(0)
                            ->minValue(0),
                    ])
                    ->columns(2),

            ]);

    }
}
