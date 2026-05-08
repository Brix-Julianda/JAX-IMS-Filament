<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),

                TextInput::make('email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true),

                TextInput::make('password')
                    ->password()
                    ->required(fn ($context) => $context === 'create')
                    ->dehydrated(fn ($state) => filled($state))
                    ->dehydrateStateUsing(fn ($state) => bcrypt($state)),

                Select::make('roles')
                    ->relationship('roles', 'role_name')
                    ->multiple()
                    ->preload(),

                Select::make('branch_id')
                    ->label('Branch')
                    ->relationship('branch', 'branch_name')
                    ->searchable()
                    ->preload()
                    ->required(),
            ]);
    }
}
