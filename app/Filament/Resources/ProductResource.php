<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Category;
use App\Models\Characteristic;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?string $navigationLabel = 'Продукти';

    protected static ?string $modelLabel = 'Продукт';

    protected static ?string $pluralModelLabel = 'Продукти';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Tabs')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Деталі')
                            ->schema([
                                Forms\Components\Select::make('category_id')
                                    ->label('Категорія')
                                    ->options(function () {
                                        $options = [];
                                        $parents = Category::whereNull('parent_id')
                                            ->orderBy('name')
                                            ->with(['children' => fn ($q) => $q->orderBy('name')])
                                            ->get();

                                        foreach ($parents as $parent) {
                                            if ($parent->children->isEmpty()) {
                                                $options[$parent->id] = $parent->name;
                                            } else {
                                                $group = [];
                                                foreach ($parent->children as $child) {
                                                    $group[$child->id] = '— ' . $child->name;
                                                }
                                                $options[$parent->name] = $group;
                                            }
                                        }

                                        return $options;
                                    })
                                    ->nullable()
                                    ->searchable(),

                                Forms\Components\TextInput::make('name')
                                    ->label('Назва')
                                    ->required()
                                    ->maxLength(200)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (Forms\Set $set, ?string $state) => $set('slug', Str::slug($state))),

                                Forms\Components\TextInput::make('slug')
                                    ->label('Slug')
                                    ->required()
                                    ->maxLength(200)
                                    ->unique(Product::class, 'slug', ignoreRecord: true),

                                Forms\Components\RichEditor::make('description')
                                    ->label('Опис')
                                    ->columnSpanFull(),

                                Forms\Components\TextInput::make('price')
                                    ->label('Ціна')
                                    ->required()
                                    ->numeric()
                                    ->suffix('₴')
                                    ->step(0.01)
                                    ->minValue(0)
                                    ->formatStateUsing(fn ($state) => $state ? round($state / 100, 2) : null)
                                    ->dehydrateStateUsing(fn ($state) => $state ? (int) round((float) $state * 100) : 0),

                                Forms\Components\TextInput::make('stock')
                                    ->label('Залишок')
                                    ->required()
                                    ->numeric()
                                    ->default(0),

                                Forms\Components\TextInput::make('pack_quantity')
                                    ->label('Кількість у пачці')
                                    ->required()
                                    ->integer()
                                    ->minValue(1)
                                    ->default(1)
                                    ->suffix('шт'),

                                Forms\Components\CheckboxList::make('sizes')
                                    ->label('Розміри')
                                    ->options([
                                        'XS-L' => 'XS-L',

                                        'S-2XL' => 'S-2XL',
                                        'S-3XL' => 'S-3XL',

                                        'M-2XL' => 'M-2XL',
                                        'M-3XL' => 'M-3XL',
                                        'M-4XL' => 'M-4XL',

                                        'L-3XL' => 'L-3XL',

                                        'XL-5XL' => 'XL-5XL',
                                        'XL-6XL' => 'XL-6XL',

                                        '2XL-6XL' => '2XL-6XL',
                                        '3XL-5XL' => '3XL-5XL',
                                        '3XL-6XL' => '3XL-6XL',
                                        '4XL-7XL' => '4XL-7XL',
                                        '6XL-10XL' => '6XL-10XL',

                                        '39-46p' => '39-46p',
                                        '47-52p' => '47-52p',
                                    ])
                                    ->columns(6),

                                Forms\Components\Toggle::make('is_active')
                                    ->label('Активний')
                                    ->default(true),

                                Forms\Components\Toggle::make('is_featured')
                                    ->label('Популярний')
                                    ->default(false),
                            ])
                            ->columns(2),

                        Forms\Components\Tabs\Tab::make('Зображення')
                            ->schema([
                                Forms\Components\Repeater::make('images')
                                    ->relationship()
                                    ->schema([
                                        Forms\Components\FileUpload::make('path')
                                            ->label('Зображення')
                                            ->image()
                                            ->disk('public')
                                            ->directory('products')
                                            ->required(),

                                        Forms\Components\TextInput::make('sort_order')
                                            ->label('Порядок')
                                            ->numeric()
                                            ->default(0),
                                    ])
                                    ->columns(2)
                                    ->orderColumn('sort_order')
                                    ->label('Зображення продукту'),
                            ]),

                        Forms\Components\Tabs\Tab::make('Характеристики')
                            ->schema(function () {
                                return Characteristic::with('values')
                                    ->orderBy('sort_order')
                                    ->get()
                                    ->map(fn (Characteristic $char) =>
                                        Forms\Components\CheckboxList::make('char_' . $char->key)
                                            ->label($char->label)
                                            ->options($char->values->sortBy('sort_order')->pluck('value', 'id'))
                                            ->columns(4)
                                            ->gridDirection('row')
                                            ->dehydrated(false)
                                    )
                                    ->toArray();
                            }),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('images.path')
                    ->label('Фото')
                    ->disk('public')
                    ->getStateUsing(fn (Product $record): ?string => $record->images->first()?->path)
                    ->size(60),

                Tables\Columns\TextColumn::make('name')
                    ->label('Назва')
                    ->searchable()
                    ->sortable(),

//                Tables\Columns\TextColumn::make('category.name')
//                    ->label('Категорія')
//                    ->sortable(),

                Tables\Columns\TextColumn::make('price')
                    ->label('Ціна')
                    ->formatStateUsing(fn (int $state): string => number_format($state / 100, 2) . ' ₴')
                    ->sortable(),

                Tables\Columns\TextColumn::make('stock')
                    ->label('Залишок')
                    ->sortable()
                    ->color(fn (int $state): string => $state === 0 ? 'danger' : ($state <= 5 ? 'warning' : 'success')),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Активний')
                    ->boolean(),

                Tables\Columns\IconColumn::make('is_featured')
                    ->label('Популярний')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Категорія')
                    ->options(function () {
                        $options = [];
                        $parents = Category::whereNull('parent_id')
                            ->orderBy('name')
                            ->with(['children' => fn ($q) => $q->orderBy('name')])
                            ->get();

                        foreach ($parents as $parent) {
                            if ($parent->children->isEmpty()) {
                                $options[$parent->id] = $parent->name;
                            } else {
                                $group = [];
                                foreach ($parent->children as $child) {
                                    $group[$child->id] = '— ' . $child->name;
                                }
                                $options[$parent->name] = $group;
                            }
                        }

                        return $options;
                    }),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Активний'),

                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('Популярний'),

                Tables\Filters\Filter::make('low_stock')
                    ->label('Мало на складі (≤ 5)')
                    ->query(fn ($query) => $query->where('stock', '<=', 5)),
            ])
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
