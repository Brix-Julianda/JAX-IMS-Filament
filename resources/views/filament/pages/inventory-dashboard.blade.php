<x-filament-panels::page>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <div class="p-6 bg-white rounded-xl shadow">
      <div class="text-gray-500">Total Products</div>
      <div class="text-3xl font-bold">{{ $totalProducts }}</div>
    </div>

    <div class="p-6 bg-white rounded-xl shadow">
      <div class="text-gray-500">Total Branches</div>
      <div class="text-3xl font-bold">{{ $totalBranches }}</div>
    </div>

    <div class="p-6 bg-white rounded-xl shadow">
      <div class="text-gray-500">Total Stocks</div>
      <div class="text-3xl font-bold">{{ $totalStocks }}</div>
    </div>

  </div>

</x-filament-panels::page>