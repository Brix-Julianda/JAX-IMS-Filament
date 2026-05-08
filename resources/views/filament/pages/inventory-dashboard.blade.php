<x-filament-panels::page>

  <style>
    .dashboard-header {
      margin-bottom: 24px;
    }

    .dashboard-title {
      font-size: 22px;
      font-weight: 700;
      margin: 0;
    }

    .dashboard-subtitle {
      color: #6b7280;
      font-size: 14px;
      margin-top: 4px;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
      margin-bottom: 24px;
    }

    .stats-icon {
      font-size: 28px;
    }

    .stats-value {
      font-size: 28px;
      font-weight: 700;
    }

    .stats-label {
      font-size: 13px;
      color: #6b7280;
    }

    .insights-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }

    .row {
      display: flex;
      justify-content: space-between;
      font-size: 13px;
      margin-bottom: 10px;
    }

    .text-red {
      color: #dc2626;
      font-weight: 700;
    }

    .text-green {
      color: #16a34a;
      font-weight: 700;
    }

    .chart-placeholder {
      height: 160px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #9ca3af;
    }

    /* responsive */
    @media (max-width: 1024px) {
      .stats-grid {
        grid-template-columns: 1fr;
      }

      .insights-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>

  {{-- HEADER --}}
  <div class="dashboard-header">
    {{-- <h1 class="dashboard-title">Inventory Dashboard</h1> --}}
    <p class="dashboard-subtitle">
      Overview of products, branches, and stock levels
    </p>
  </div>

  {{-- STATS --}}
  <div class="stats-grid">

    <x-filament::card>
      <div style="display:flex; justify-content:space-between; align-items:center;">
        <div>
          <div class="stats-label">Total Products</div>
          <div class="stats-value">{{ $totalProducts }}</div>
        </div>
        <div class="stats-icon">📦</div>
      </div>
    </x-filament::card>

    <x-filament::card>
      <div style="display:flex; justify-content:space-between; align-items:center;">
        <div>
          <div class="stats-label">Total Branches</div>
          <div class="stats-value">{{ $totalBranches }}</div>
        </div>
        <div class="stats-icon">🏢</div>
      </div>
    </x-filament::card>

    <x-filament::card>
      <div style="display:flex; justify-content:space-between; align-items:center;">
        <div>
          <div class="stats-label">System Status</div>
          <div class="stats-value text-green">Active</div>
        </div>
        <div class="stats-icon">⚡</div>
      </div>
    </x-filament::card>

  </div>

  {{-- INSIGHTS --}}
  <div class="insights-grid">

    <x-filament::card>
      <h2 style="font-size:16px; font-weight:600; margin-bottom:12px;">
        Quick Insights
      </h2>

      <div class="row">
        <span>Low Stock Items</span>
        <span class="text-red">--</span>
      </div>

      <div class="row">
        <span>Out of Stock</span>
        <span class="text-red">--</span>
      </div>

      <div class="row">
        <span>Active Branches</span>
        <span style="font-weight:700;">{{ $totalBranches }}</span>
      </div>
    </x-filament::card>

    <x-filament::card>
      <h2 style="font-size:16px; font-weight:600; margin-bottom:12px;">
        Stock Overview
      </h2>

      <div>
        @livewire(\App\Filament\Widgets\InventoryChart::class)
      </div>
    </x-filament::card>

  </div>

</x-filament-panels::page>