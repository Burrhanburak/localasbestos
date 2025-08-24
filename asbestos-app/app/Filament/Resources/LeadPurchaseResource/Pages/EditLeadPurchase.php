<?php

namespace App\Filament\Resources\LeadPurchaseResource\Pages;

use App\Filament\Resources\LeadPurchaseResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLeadPurchase extends EditRecord
{
    protected static string $resource = LeadPurchaseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
