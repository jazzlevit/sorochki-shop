<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-s-shopping-cart';

    protected static ?string $navigationLabel = 'Замовлення';

    protected static ?string $modelLabel = 'Замовлення';

    protected static ?string $pluralModelLabel = 'Замовлення';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('status')
                    ->label('Статус')
                    ->options([
                        'pending' => 'Очікує',
                        'processing' => 'В обробці',
                        'shipped' => 'Відправлено',
                        'completed' => 'Виконано',
                        'cancelled' => 'Скасовано',
                    ])
                    ->required(),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Інформація про замовлення')
                    ->schema([
                        Infolists\Components\TextEntry::make('id')
                            ->label('Номер замовлення'),

                        Infolists\Components\TextEntry::make('status')
                            ->label('Статус')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'pending' => 'warning',
                                'processing' => 'info',
                                'shipped' => 'primary',
                                'completed' => 'success',
                                'cancelled' => 'danger',
                                default => 'secondary',
                            })
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'pending' => 'Очікує',
                                'processing' => 'В обробці',
                                'shipped' => 'Відправлено',
                                'completed' => 'Виконано',
                                'cancelled' => 'Скасовано',
                                default => $state,
                            }),

                        Infolists\Components\TextEntry::make('total')
                            ->label('Сума')
                            ->formatStateUsing(fn (int $state): string => number_format($state / 100, 2) . ' ₴'),

                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Дата')
                            ->dateTime('d.m.Y H:i'),
                    ])
                    ->columns(4),

                Infolists\Components\Section::make('Клієнт')
                    ->schema([
                        Infolists\Components\TextEntry::make('customer_name')
                            ->label('Ім\'я'),

                        Infolists\Components\TextEntry::make('customer_email')
                            ->label('Email'),

                        Infolists\Components\TextEntry::make('customer_phone')
                            ->label('Телефон'),

                        Infolists\Components\TextEntry::make('shipping_address')
                            ->label('Адреса доставки')
                            ->columnSpanFull(),

                        Infolists\Components\TextEntry::make('notes')
                            ->label('Примітки')
                            ->columnSpanFull(),
                    ])
                    ->columns(3),

                Infolists\Components\Section::make('Товари')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('items')
                            ->label('')
                            ->schema([
                                Infolists\Components\TextEntry::make('product_name')
                                    ->label('Товар'),

                                Infolists\Components\TextEntry::make('size')
                                    ->label('Розмір'),

                                Infolists\Components\TextEntry::make('quantity')
                                    ->label('Кількість'),

                                Infolists\Components\TextEntry::make('product_price')
                                    ->label('Ціна')
                                    ->formatStateUsing(fn (int $state): string => number_format($state / 100, 2) . ' ₴'),

                                Infolists\Components\TextEntry::make('subtotal')
                                    ->label('Підсумок')
                                    ->formatStateUsing(fn (mixed $state, $record): string => number_format($record->product_price * $record->quantity / 100, 2) . ' ₴'),
                            ])
                            ->columns(5),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('#')
                    ->sortable(),

                Tables\Columns\TextColumn::make('customer_name')
                    ->label('Клієнт')
                    ->searchable(),

                Tables\Columns\TextColumn::make('customer_email')
                    ->label('Email')
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Статус')
                    ->colors([
                        'warning' => 'pending',
                        'info' => 'processing',
                        'primary' => 'shipped',
                        'success' => 'completed',
                        'danger' => 'cancelled',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'Очікує',
                        'processing' => 'В обробці',
                        'shipped' => 'Відправлено',
                        'completed' => 'Виконано',
                        'cancelled' => 'Скасовано',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('total')
                    ->label('Сума')
                    ->formatStateUsing(fn (int $state): string => number_format($state / 100, 2) . ' ₴')
                    ->sortable(),

                Tables\Columns\TextColumn::make('items_count')
                    ->label('Товарів')
                    ->counts('items'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Дата')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Статус')
                    ->options([
                        'pending' => 'Очікує',
                        'processing' => 'В обробці',
                        'shipped' => 'Відправлено',
                        'completed' => 'Виконано',
                        'cancelled' => 'Скасовано',
                    ]),

                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('created_from')->label('Від'),
                        Forms\Components\DatePicker::make('created_until')->label('До'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['created_from'], fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
                            ->when($data['created_until'], fn ($q, $date) => $q->whereDate('created_at', '<=', $date));
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('complete')
                    ->label('Виконано')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(fn (Order $record) => $record->update(['status' => 'completed']))
                    ->visible(fn (Order $record) => $record->status !== 'completed'),
            ])
            ->bulkActions([
                Tables\Actions\BulkAction::make('cancel')
                    ->label('Скасувати')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(fn ($records) => $records->each->update(['status' => 'cancelled'])),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
            'view' => Pages\ViewOrder::route('/{record}'),
        ];
    }
}
