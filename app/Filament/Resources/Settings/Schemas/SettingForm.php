<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Schema;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('site_name')
                    ->default(null),
                Textarea::make('description')
                    ->default(null)
                    ->columnSpanFull(),
                FileUpload::make('logo')
                ->label('Site Logo')
                ->image() // only allows image upload
                ->directory('settings') // optional: uploads to storage/app/public/settings
                ->visibility('public') // required if you want to access via URL
                ->maxSize(2048), // 2 MB limit
                TextInput::make('phone')
                    ->tel()
                    ->default(null),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->default(null),
                Textarea::make('address')
                    ->default(null)
                    ->columnSpanFull(),
               Repeater::make('social_links')
    ->label('Social Media Links')
    ->schema([
        TextInput::make('platform')->label('Platform')->required(),
        TextInput::make('url')->label('URL')->url()->required(),
    ])
    ->columns(2)
    ->minItems(1)
    ->default([
        ['platform' => 'Facebook', 'url' => 'https://facebook.com/'],
        ['platform' => 'Instagram', 'url' => 'https://instagram.com/'],
    ])
            ]);
    }
}
