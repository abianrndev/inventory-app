<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <!-- Total Products -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Total Barang Dan Peralatan</p>
                                <p class="text-2xl font-bold text-gray-900">{{ number_format($totalProducts) }}</p>
                                <p class="text-xs text-green-600">+{{ $newProductsThisMonth }} this month</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Stock Value -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-green-100 text-green-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Total Stock Value</p>
                                <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($totalStockValue) }}</p>
                                <p class="text-xs text-blue-600">Across all products</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Low Stock Alerts -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Stok Rendah</p>
                                <p class="text-2xl font-bold text-yellow-600">{{ number_format($lowStockCount) }}</p>
                                <p class="text-xs text-red-600">{{ $outOfStockCount }} Stok habis</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Movements -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Pengiriman hari ini</p>
                                <p class="text-2xl font-bold text-purple-600">{{ number_format($todayMovements) }}</p>
                                <p class="text-xs text-gray-600">Stock transactions</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Progress Bars for Stock Status -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-6">Status Stok</h3>
                    
                    @php
                        $totalStock = $goodStockCount + $lowStockCount + $outOfStockCount;
                        $goodPercent = $totalStock > 0 ? ($goodStockCount / $totalStock) * 100 : 0;
                        $lowPercent = $totalStock > 0 ? ($lowStockCount / $totalStock) * 100 : 0;
                        $outPercent = $totalStock > 0 ? ($outOfStockCount / $totalStock) * 100 : 0;
                    @endphp
                    
                    <div class="space-y-4">
                        <!-- Good Stock -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-4 h-4 bg-green-500 rounded mr-3"></div>
                                <span class="text-sm font-medium text-gray-700">Good Stock</span>
                            </div>
                            <span class="text-sm text-gray-600">{{ $goodStockCount }} products ({{ number_format($goodPercent, 1) }}%)</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full" style="width: {{ $goodPercent }}%"></div>
                        </div>
                        
                        <!-- Low Stock -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-4 h-4 bg-yellow-500 rounded mr-3"></div>
                                <span class="text-sm font-medium text-gray-700">Stok Rendah</span>
                            </div>
                            <span class="text-sm text-gray-600">{{ $lowStockCount }} products ({{ number_format($lowPercent, 1) }}%)</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-yellow-500 h-2 rounded-full" style="width: {{ $lowPercent }}%"></div>
                        </div>
                        
                        <!-- Out of Stock -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-4 h-4 bg-red-500 rounded mr-3"></div>
                                <span class="text-sm font-medium text-gray-700">Stok habis</span>
                            </div>
                            <span class="text-sm text-gray-600">{{ $outOfStockCount }} products ({{ number_format($outPercent, 1) }}%)</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-red-500 h-2 rounded-full" style="width: {{ $outPercent }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stock by Category Table -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Stok per kategori</h3>
                        <div class="overflow-hidden">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Stock</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($stockByCategory as $category)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $category->name }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ number_format($category->total_quantity) }} items
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Top Products by Value -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Top Products by Stock Value</h3>
                        <div class="space-y-3">
                            @foreach($topProducts as $index => $product)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-semibold mr-3">
                                            {{ $index + 1 }}
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">{{ $product['name'] }}</span>
                                    </div>
                                    <span class="text-sm font-semibold text-blue-600">
                                        Rp {{ number_format($product['stock_value']) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions & Recent Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                
                <!-- Quick Actions -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h3>
                        <div class="space-y-3">
                            <a href="{{ route('products.create') }}" class="flex items-center w-full px-4 py-3 text-left text-sm text-gray-700 hover:bg-gray-100 rounded-md transition-colors">
                                <svg class="w-4 h-4 mr-3 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Add New Product
                            </a>
                            <a href="{{ route('products.index') }}" class="flex items-center w-full px-4 py-3 text-left text-sm text-gray-700 hover:bg-gray-100 rounded-md transition-colors">
                                <svg class="w-4 h-4 mr-3 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                                </svg>
                                Manage Products
                            </a>
                            <a href="{{ route('reports.low-stock') }}" class="flex items-center w-full px-4 py-3 text-left text-sm text-gray-700 hover:bg-gray-100 rounded-md transition-colors">
                                <svg class="w-4 h-4 mr-3 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                                View Low Stock Alerts
                            </a>
                            <a href="{{ route('reports.index') }}" class="flex items-center w-full px-4 py-3 text-left text-sm text-gray-700 hover:bg-gray-100 rounded-md transition-colors">
                                <svg class="w-4 h-4 mr-3 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                                Generate Reports
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Recent Activities -->
                <div class="lg:col-span-2 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Pergerakan barang waktu terdekat</h3>
                        
                        @if($recentMovements->count() > 0)
                            <div class="space-y-3">
                                @foreach($recentMovements as $movement)
                                    <div class="flex items-center justify-between py-3 border-b border-gray-100">
                                        <div class="flex items-center">
                                            @if($movement->type === 'in')
                                                <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                            @else
                                                <div class="w-3 h-3 bg-red-500 rounded-full mr-3"></div>
                                            @endif
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">{{ $movement->product->name }}</p>
                                                <p class="text-xs text-gray-500">
                                                    {{ ucfirst($movement->type) }} • {{ $movement->user->name }} • {{ $movement->created_at->diffForHumans() }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-medium {{ $movement->type === 'in' ? 'text-green-600' : 'text-red-600' }}">
                                                {{ $movement->type === 'in' ? '+' : '-' }}{{ number_format($movement->quantity) }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            
                            <div class="mt-4 text-center">
                                <a href="{{ route('reports.movements') }}" class="text-sm text-blue-600 hover:text-blue-800">
                                    Lihat semua pergerakan →
                                </a>
                            </div>
                        @else
                            <div class="text-center py-8 text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                                <p class="mt-2">No recent stock movements</p>
                                <p class="text-xs">Start by adding some stock movements</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>