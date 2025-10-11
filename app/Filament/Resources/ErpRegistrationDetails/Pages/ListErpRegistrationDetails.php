<?php

namespace App\Filament\Resources\ErpRegistrationDetails\Pages;

use App\Filament\Resources\ErpRegistrationDetails\ErpRegistrationDetailResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListErpRegistrationDetails extends ListRecords
{
    protected static string $resource = ErpRegistrationDetailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
