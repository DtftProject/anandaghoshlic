<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                FileUpload::make('image')
                    ->image(),
                // Textarea::make('description')
                //     ->default(null)
                //     ->columnSpanFull(),
                // Textarea::make('description_points')
                //     ->default(null)
                //     ->columnSpanFull(),
                // Textarea::make('benefits')
                //     ->default(null)
                //     ->columnSpanFull(),
                RichEditor::make('description')
                ->label('Description')
                ->columnSpanFull()
                ->required(),

            RichEditor::make('description_points')
                ->label('Description Points')
                ->columnSpanFull()
                ->required(),

            RichEditor::make('benefits')
                ->label('Benefits')
                ->columnSpanFull()
                ->required(),

                TextInput::make('weight')
                    ->default(null),
                Select::make('category_id')
                ->label('Category')
                ->relationship('category', 'name')
                ->searchable()
                ->required()
                ->preload(),
                
            Toggle::make('status')
                ->label('Active')
                ->default(true),
            ]);
    }
}
