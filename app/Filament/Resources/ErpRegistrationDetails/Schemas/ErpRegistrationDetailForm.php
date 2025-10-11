<?php

namespace App\Filament\Resources\ErpRegistrationDetails\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ErpRegistrationDetailForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('packaging_material')
                    ->default(null),
                TextInput::make('registration_number')
                    ->default(null),
                TextInput::make('epr_registration_number')
                    ->default(null),
                TextInput::make('category_of_plastic_packaging')
                    ->default(null),
                TextInput::make('thickness')
                    ->default(null),
                TextInput::make('reg_no_of_compostable_biodegradable_plastic')
                    ->default(null),
                Toggle::make('status')
                    ->required(),
            ]);
    }
}
