<?php

namespace App\Filament\Resources\AsbestosProductResource\Pages;

use App\Filament\Resources\AsbestosProductResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAsbestosProduct extends EditRecord
{
    protected static string $resource = AsbestosProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
