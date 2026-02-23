<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('back')
                ->label('Назад')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(static::getResource()::getUrl('index')),
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $this->record->load('characteristicValues.characteristic');

        foreach ($this->record->characteristicValues->groupBy('characteristic.key') as $key => $values) {
            $data['char_' . $key] = $values->pluck('id')->map(fn ($id) => (string) $id)->toArray();
        }

        return $data;
    }

    protected function afterSave(): void
    {
        $ids = collect($this->data)
            ->filter(fn ($v, $k) => str_starts_with($k, 'char_') && is_array($v))
            ->flatten()
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->toArray();

        $this->record->characteristicValues()->sync($ids);
    }
}
