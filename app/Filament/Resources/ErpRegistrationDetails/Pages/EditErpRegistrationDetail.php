<?php

namespace App\Filament\Resources\ErpRegistrationDetails\Pages;

use App\Filament\Resources\ErpRegistrationDetails\ErpRegistrationDetailResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditErpRegistrationDetail extends EditRecord
{
    protected static string $resource = ErpRegistrationDetailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
