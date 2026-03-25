<?php

namespace App\Filament\Tenant\Widgets;

use App\Models\Tenants\SellingDetail;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\DB;

class TodaysBestSellingProduct extends BaseWidget
{
    use \Filament\Widgets\Concerns\InteractsWithPageFilters;

    public function table(Table $table): Table
    {
        $startDate = $this->filters['startDate'] ?? null;
        $endDate = $this->filters['endDate'] ?? null;

        $startDate = $startDate ? \Illuminate\Support\Carbon::parse($startDate)->startOfDay()->setTimezone(\App\Models\Tenants\Profile::get()->timezone ?? 'UTC') : today()->startOfDay();
        $endDate = $endDate ? \Illuminate\Support\Carbon::parse($endDate)->endOfDay()->setTimezone(\App\Models\Tenants\Profile::get()->timezone ?? 'UTC') : today()->endOfDay();

        $bestSellingProduct = SellingDetail::query()
            ->select(
                DB::raw('MIN(id) as id'),
                'product_id',
                DB::raw('SUM(qty) as total_qty')
            )
            ->whereHas('selling', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('date', [$startDate, $endDate]);
            })
            ->limit(5)
            ->groupBy('product_id')
            ->orderBy('total_qty', 'desc')
            ->with('product', 'selling');

        return $table
            ->query(
                $bestSellingProduct
            )
            ->columns([
                TextColumn::make('product.name')
                    ->translateLabel(),
                TextColumn::make('total_qty')
                    ->translateLabel(),
            ])
            ->paginated(false);
    }
}
