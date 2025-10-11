<?php

namespace App\Filament\Resources\ErpRegistrationDetails;

use App\Filament\Resources\ErpRegistrationDetails\Pages\CreateErpRegistrationDetail;
use App\Filament\Resources\ErpRegistrationDetails\Pages\EditErpRegistrationDetail;
use App\Filament\Resources\ErpRegistrationDetails\Pages\ListErpRegistrationDetails;
use App\Filament\Resources\ErpRegistrationDetails\Schemas\ErpRegistrationDetailForm;
use App\Filament\Resources\ErpRegistrationDetails\Tables\ErpRegistrationDetailsTable;
use App\Models\ErpRegistrationDetail;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ErpRegistrationDetailResource extends Resource
{
    protected static ?string $model = ErpRegistrationDetail::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'App\Models\ErpRegistrationDetail';

    public static function form(Schema $schema): Schema
    {
        return ErpRegistrationDetailForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ErpRegistrationDetailsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListErpRegistrationDetails::route('/'),
            'create' => CreateErpRegistrationDetail::route('/create'),
            'edit' => EditErpRegistrationDetail::route('/{record}/edit'),
        ];
    }
}
