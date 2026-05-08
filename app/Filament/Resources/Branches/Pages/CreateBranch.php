<?php

namespace App\Filament\Resources\Branches\Pages;

use App\Filament\Resources\Branches\BranchResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBranch extends CreateRecord
{
    protected static string $resource = BranchResource::class;

    protected function afterCreate(): void
    {
        $data = $this->form->getState();

        $sync = [];

        foreach ($data['products'] ?? [] as $item) {
            $sync[$item['product_id']] = [
                'stock' => $item['stock'] ?? 0,
            ];
        }

        $this->record->products()->sync($sync);
    }
}
