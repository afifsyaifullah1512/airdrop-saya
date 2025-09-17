<?php

namespace App\Filament\Resources\AirdropResource\Pages;

use App\Filament\Resources\AirdropResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateAirdrop extends CreateRecord
{
    protected static string $resource = AirdropResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();

        return $data;
    }
}
