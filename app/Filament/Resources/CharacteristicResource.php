<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CharacteristicResource\Pages;
use App\Filament\Resources\CharacteristicResource\RelationManagers;
use App\Models\Characteristic;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CharacteristicResource extends Resource
{
    protected static ?string $model = Characteristic::class;

    protected static ?string $navigationIcon = 'heroicon-o-adjustments-horizontal';

    protected static ?string $navigationLabel = 'Характеристики';

    protected static ?string $modelLabel = 'Характеристика';

    protected static ?string $pluralModelLabel = 'Характеристики';

    protected static ?int $navigationSort = 3;

    // Fixed characteristic keys from the spec
    public const KEYS = [
        'brand'        => 'Виробник',
        'country'      => 'Країна виробник',
        'product_type' => 'Вид виробу',
        'fit'          => 'Силует',
        'collar_type'  => 'Фасон вирізу горловини',
        'sleeve_type'  => 'Тип сорочкового коміра',
        'closure'      => 'Застібка',
        'fabric_type'  => 'Тип тканини',
        'style'        => 'Стиль',
        'color'        => 'Колір',
        'pattern'      => 'Візерунки і принти',
    ];

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('key')
                    ->label('Ключ')
                    ->options(self::KEYS)
                    ->required()
                    ->unique(Characteristic::class, 'key', ignoreRecord: true)
                    ->live()
                    ->afterStateUpdated(function (Forms\Set $set, ?string $state) {
                        if ($state && isset(self::KEYS[$state])) {
                            $set('label', self::KEYS[$state]);
                        }
                    }),

                Forms\Components\TextInput::make('label')
                    ->label('Назва')
                    ->required()
                    ->maxLength(100),

                Forms\Components\TextInput::make('sort_order')
                    ->label('Порядок сортування')
                    ->numeric()
                    ->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('label')
                    ->label('Назва')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('key')
                    ->label('Ключ')
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('values_count')
                    ->label('Значень')
                    ->counts('values'),

                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Порядок')
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ValuesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListCharacteristics::route('/'),
            'create' => Pages\CreateCharacteristic::route('/create'),
            'edit'   => Pages\EditCharacteristic::route('/{record}/edit'),
        ];
    }
}
