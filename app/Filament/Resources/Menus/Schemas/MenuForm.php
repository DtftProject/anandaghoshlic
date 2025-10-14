<?php

namespace App\Filament\Resources\Menus\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use App\Models\Menu;
use App\Models\MenuCategory;

class MenuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('url')
                    ->url()
                    ->default(null),
                 Select::make('parent_id')
                ->label('Parent Menu')
                ->options(
                    Menu::query()
                        ->pluck('title', 'id')
                )
                ->searchable()
                ->nullable(),
                Select::make('menu_category_id')
                ->label('Category')
                ->options(MenuCategory::pluck('name', 'id'))
                ->searchable()
                ->required(),

                TextInput::make('order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
