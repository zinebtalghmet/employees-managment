<?php

namespace App\Filament\Resources\DepartementsResource\Pages;

use App\Filament\Resources\DepartementsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDepartements extends EditRecord
{
    protected static string $resource = DepartementsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
