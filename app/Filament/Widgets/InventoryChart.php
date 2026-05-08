<?php

namespace App\Filament\Widgets;

use App\Models\Branch;
use Filament\Widgets\ChartWidget;

class InventoryChart extends ChartWidget
{
    protected ?string $heading = 'Stocks per Branch';

    protected function getData(): array
    {
        $branches = Branch::with('products')->get();

        return [
            'datasets' => [
                [
                    'label' => 'Total Stock',
                    'data' => $branches->map(function ($branch) {
                        return $branch->products->sum(function ($product) {
                            return $product->pivot->stock ?? 0;
                        });
                    }),
                ],
            ],
            'labels' => $branches->pluck('branch_name'),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
