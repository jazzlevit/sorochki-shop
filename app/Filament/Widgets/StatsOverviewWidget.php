<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ProductResource;
use App\Models\Order;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $ordersToday = Order::whereDate('created_at', today())->count();
        $revenueMonth = Order::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('status', '!=', 'cancelled')
            ->sum('total');
        $lowStockCount = Product::where('stock', '<=', 5)->where('is_active', true)->count();

        return [
            Stat::make('Замовлення сьогодні', $ordersToday)
                ->description('Нових замовлень за сьогодні')
                ->color('success')
                ->icon('heroicon-o-shopping-cart'),

            Stat::make('Виручка за місяць', number_format($revenueMonth / 100, 2) . ' ₴')
                ->description('Поточний місяць (без скасованих)')
                ->color('primary')
                ->icon('heroicon-o-banknotes'),

            Stat::make('Мало на складі', $lowStockCount)
                ->description('Продуктів із залишком ≤ 5 шт')
                ->color($lowStockCount > 0 ? 'danger' : 'success')
                ->icon('heroicon-o-exclamation-triangle')
                ->url(ProductResource::getUrl('index', ['tableFilters' => ['low_stock' => ['isActive' => true]]])),
        ];
    }
}
