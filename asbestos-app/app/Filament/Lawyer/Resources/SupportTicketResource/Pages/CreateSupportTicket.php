<?php

namespace App\Filament\Lawyer\Resources\SupportTicketResource\Pages;

use App\Filament\Lawyer\Resources\SupportTicketResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateSupportTicket extends CreateRecord
{
    protected static string $resource = SupportTicketResource::class;
    
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['lawyer_id'] = Auth::guard('lawyer')->id();
        return $data;
    }
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
