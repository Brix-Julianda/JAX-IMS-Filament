<?php

namespace App\Filament\Resources\Branches\Pages;

use App\Filament\Resources\Branches\BranchResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBranch extends EditRecord
{
    protected static string $resource = BranchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['products'] = $this->record->products->map(function ($product) {
            return [
                'product_id' => $product->id,
                'stock' => $product->pivot->stock ?? 0,
            ];
        })->toArray();

        return $data;
    }

    protected function afterSave(): void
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
