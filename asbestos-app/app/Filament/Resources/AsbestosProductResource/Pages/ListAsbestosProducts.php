<?php

namespace App\Filament\Resources\AsbestosProductResource\Pages;

use App\Filament\Resources\AsbestosProductResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAsbestosProducts extends ListRecords
{
    protected static string $resource = AsbestosProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
