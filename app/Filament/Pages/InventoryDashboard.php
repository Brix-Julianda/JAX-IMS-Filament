<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\InventoryChart;
use App\Models\Branch;
use App\Models\Product;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class InventoryDashboard extends Page
{
    protected static BackedEnum|string|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected string $view = 'filament.pages.inventory-dashboard';

    protected static ?string $title = 'Inventory Dashboard';

    public $totalProducts;

    public $totalBranches;

    public $totalStocks;

    public function mount(): void
    {
        $this->totalProducts = Product::count();
        $this->totalBranches = Branch::count();
    }

    protected function getWidgets(): array
    {
        return [
            InventoryChart::class,
        ];
    }
}
