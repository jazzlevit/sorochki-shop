<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationLabel = 'Категорії';

    protected static ?string $modelLabel = 'Категорія';

    protected static ?string $pluralModelLabel = 'Категорії';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('parent_id')
                    ->label('Батьківська категорія')
                    ->options(function (?Category $record) {
                        // Only top-level categories can be parents; exclude self
                        return Category::whereNull('parent_id')
                            ->when($record?->id, fn ($q) => $q->where('id', '!=', $record->id))
                            ->pluck('name', 'id');
                    })
                    ->nullable()
                    ->placeholder('— Верхній рівень —')
                    ->searchable(),

                Forms\Components\TextInput::make('name')
                    ->label('Назва')
                    ->required()
                    ->maxLength(100)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Forms\Set $set, ?string $state) => $set('slug', Str::slug($state))),

                Forms\Components\TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->maxLength(100)
                    ->unique(Category::class, 'slug', ignoreRecord: true),

                Forms\Components\Textarea::make('description')
                    ->label('Опис')
                    ->nullable()
                    ->columnSpanFull(),

                Forms\Components\FileUpload::make('photo')
                    ->label('Головне фото')
                    ->image()
                    ->disk('public')
                    ->directory('categories')
                    ->nullable()
                    ->columnSpanFull(),

                Forms\Components\Toggle::make('is_active')
                    ->label('Активна')
                    ->default(true),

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
                Tables\Columns\ImageColumn::make('photo')
                    ->label('Фото')
                    ->disk('public')
                    ->size(50),

                Tables\Columns\TextColumn::make('name')
                    ->label('Назва')
                    ->searchable()
                    ->description(fn (Category $record): ?string => $record->parent?->name),

                //                Tables\Columns\TextColumn::make('parent.name')
                //                    ->label('Батьківська')
                //                    ->placeholder('—')
                //                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Активна')
                    ->boolean(),

                Tables\Columns\TextColumn::make('products_count')
                    ->label('Продуктів')
                    ->counts('products'),

                Tables\Columns\TextColumn::make('children_count')
                    ->label('Підкатегорій')
                    ->counts('children'),

                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Порядок')
                    ->sortable(),

                //                Tables\Columns\TextColumn::make('created_at')
                //                    ->label('Створено')
                //                    ->dateTime('d.m.Y')
                //                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Активність'),

                Tables\Filters\SelectFilter::make('parent_id')
                    ->label('Батьківська категорія')
                    ->options(fn () => Category::whereNull('parent_id')->pluck('name', 'id'))
                    ->placeholder('Всі батьківські')
                    ->searchable(),

                Tables\Filters\Filter::make('top_level')
                    ->label('Тільки верхній рівень')
                    ->query(fn ($query) => $query->whereNull('parent_id')),

                Tables\Filters\Filter::make('subcategories')
                    ->label('Тільки підкатегорії')
                    ->query(fn ($query) => $query->whereNotNull('parent_id')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
