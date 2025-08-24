<?php

namespace App\Filament\Resources\LeadPurchaseResource\Pages;

use App\Filament\Resources\LeadPurchaseResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLeadPurchases extends ListRecords
{
    protected static string $resource = LeadPurchaseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
