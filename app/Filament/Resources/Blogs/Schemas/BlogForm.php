<?php

namespace App\Filament\Resources\Blogs\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BlogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                // Textarea::make('description')
                //     ->default(null)
                //     ->columnSpanFull(),
                RichEditor::make('description')
                    ->label('Content')
                    ->toolbarButtons([
                        'bold',
                        'italic',
                        'strike',
                        'bulletList',
                        'orderedList',
                        'link',
                        'blockquote',
                        'codeBlock',
                        'h2',
                        'h3',
                        'undo',
                        'redo',
                    ])
                    ->fileAttachmentsDisk('public') // optional for uploads
                    ->fileAttachmentsDirectory('blogs')
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->image(),
                Toggle::make('status')
                    ->required(),
            ]);
    }
}
