<?php

namespace App\Filament\Resources\Banners\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use App\Models\Menu;

class BannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->default(null),
                TextInput::make('subtitle')
                    ->default(null),
                // FileUpload::make('image')
                //     ->image(),
                FileUpload::make('image')
                    ->image()
                    ->disk('public')   
                    ->directory('banners'),
                TextInput::make('button_text')
                    ->default(null),
                TextInput::make('button_link')
                    ->default(null),
                Select::make('menu_id')
                ->label('Assign to Menu')
                ->options(Menu::pluck('title', 'id'))
                ->searchable()
                ->nullable(),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
