<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function afterCreate(): void
    {
        $ids = collect($this->data)
            ->filter(fn ($v, $k) => str_starts_with($k, 'char_') && is_array($v))
            ->flatten()
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->toArray();

        if ($ids) {
            $this->record->characteristicValues()->sync($ids);
        }
    }
}
