<x-app-layout>
	<x-slot name="header">
			<h2 class="font-semibold text-xl text-gray-800 leading-tight">
					{{ __('Reports & Analytics') }}
			</h2>
	</x-slot>

	<div class="py-12">
			<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
					<!-- Summary Stats -->
					<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
									<div class="p-6">
											<div class="flex items-center">
													<div class="p-3 rounded-full bg-blue-100 text-blue-600">
															<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"></path>
															</svg>
													</div>
													<div class="ml-4">
															<p class="text-sm font-medium text-gray-600">Total Products</p>
															<p class="text-2xl font-bold text-gray-900">{{ number_format($totalProducts) }}</p>
													</div>
											</div>
									</div>
							</div>

							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
									<div class="p-6">
											<div class="flex items-center">
													<div class="p-3 rounded-full bg-green-100 text-green-600">
															<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
															</svg>
													</div>
													<div class="ml-4">
															<p class="text-sm font-medium text-gray-600">Categories</p>
															<p class="text-2xl font-bold text-gray-900">{{ number_format($totalCategories) }}</p>
													</div>
											</div>
									</div>
							</div>

							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
									<div class="p-6">
											<div class="flex items-center">
													<div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
															<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
															</svg>
													</div>
													<div class="ml-4">
															<p class="text-sm font-medium text-gray-600">Low Stock Items</p>
															<p class="text-2xl font-bold text-gray-900">{{ number_format($lowStockProducts) }}</p>
													</div>
											</div>
									</div>
							</div>

							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
									<div class="p-6">
											<div class="flex items-center">
													<div class="p-3 rounded-full bg-red-100 text-red-600">
															<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
															</svg>
													</div>
													<div class="ml-4">
															<p class="text-sm font-medium text-gray-600">Out of Stock</p>
															<p class="text-2xl font-bold text-gray-900">{{ number_format($outOfStockProducts) }}</p>
													</div>
											</div>
									</div>
							</div>
					</div>

					<!-- Quick Report Links -->
					<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
							<a href="{{ route('reports.stock') }}" class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition-shadow">
									<div class="p-6">
											<div class="flex items-center justify-between">
													<div>
															<h3 class="text-lg font-medium text-gray-900">Stock Report</h3>
															<p class="text-sm text-gray-500">Complete inventory overview</p>
													</div>
													<div class="p-2 bg-blue-100 rounded-full">
															<svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
															</svg>
													</div>
											</div>
									</div>
							</a>

							<a href="{{ route('reports.movements') }}" class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition-shadow">
									<div class="p-6">
											<div class="flex items-center justify-between">
													<div>
															<h3 class="text-lg font-medium text-gray-900">Movement Report</h3>
															<p class="text-sm text-gray-500">Track stock in/out history</p>
													</div>
													<div class="p-2 bg-green-100 rounded-full">
															<svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"></path>
															</svg>
													</div>
											</div>
									</div>
							</a>

							<a href="{{ route('reports.low-stock') }}" class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition-shadow">
									<div class="p-6">
											<div class="flex items-center justify-between">
													<div>
															<h3 class="text-lg font-medium text-gray-900">Low Stock Alert</h3>
															<p class="text-sm text-gray-500">Items needing restock</p>
													</div>
													<div class="p-2 bg-red-100 rounded-full">
															<svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
															</svg>
													</div>
											</div>
									</div>
							</a>
					</div>

					<!-- Stock Movement Trend Chart -->
					<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
							<div class="p-6">
									<h3 class="text-lg font-medium text-gray-900 mb-4">Stock Movement Trend (Last 30 Days)</h3>
									<div class="h-64 flex items-end justify-between space-x-1">
											@foreach($movementsTrend as $trend)
													<div class="flex flex-col items-center flex-1">
															<div class="flex flex-col items-center space-y-1 mb-2">
																	@if($trend->stock_in > 0)
																			<div class="bg-green-500 rounded-t" style="height: {{ min(($trend->stock_in / max($movementsTrend->max('stock_in'), 1)) * 200, 200) }}px; width: 12px;"></div>
																	@endif
																	@if($trend->stock_out > 0)
																			<div class="bg-red-500 rounded-b" style="height: {{ min(($trend->stock_out / max($movementsTrend->max('stock_out'), 1)) * 200, 200) }}px; width: 12px;"></div>
																	@endif
															</div>
															<span class="text-xs text-gray-500 transform rotate-45 origin-left">{{ \Carbon\Carbon::parse($trend->date)->format('M d') }}</span>
													</div>
											@endforeach
									</div>
									<div class="flex justify-center space-x-4 mt-4 text-sm">
											<div class="flex items-center">
													<div class="w-3 h-3 bg-green-500 rounded mr-2"></div>
													<span>Stock In</span>
											</div>
											<div class="flex items-center">
													<div class="w-3 h-3 bg-red-500 rounded mr-2"></div>
													<span>Stock Out</span>
											</div>
									</div>
							</div>
					</div>

					<!-- Recent Movements & Top Products -->
					<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
							<!-- Recent Movements -->
							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
									<div class="p-6">
											<div class="flex justify-between items-center mb-4">
													<h3 class="text-lg font-medium text-gray-900">Recent Movements</h3>
													<a href="{{ route('stock-movements.index') }}" class="text-blue-600 hover:text-blue-800 text-sm">View All</a>
											</div>
											
											@if($recentMovements->count() > 0)
													<div class="space-y-3">
															@foreach($recentMovements as $movement)
																	<div class="flex items-center justify-between p-3 bg-gray-50 rounded">
																			<div class="flex items-center">
																					@if($movement->type === 'in')
																							<div class="p-1 bg-green-100 rounded-full mr-3">
																									<svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																											<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
																									</svg>
																							</div>
																					@else
																							<div class="p-1 bg-red-100 rounded-full mr-3">
																									<svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																											<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
																									</svg>
																							</div>
																					@endif
																					<div>
																							<p class="text-sm font-medium text-gray-900">{{ $movement->product->name }}</p>
																							<p class="text-xs text-gray-500">{{ $movement->created_at->diffForHumans() }}</p>
																					</div>
																			</div>
																			<div class="text-right">
																					<p class="text-sm font-medium">{{ number_format($movement->quantity) }}</p>
																					<p class="text-xs text-gray-500">{{ $movement->user->name }}</p>
																			</div>
																	</div>
															@endforeach
													</div>
											@else
													<p class="text-gray-500 text-center py-4">No recent movements</p>
											@endif
									</div>
							</div>

							<!-- Top Active Products -->
							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
									<div class="p-6">
											<div class="flex justify-between items-center mb-4">
													<h3 class="text-lg font-medium text-gray-900">Most Active Products</h3>
													<span class="text-sm text-gray-500">Last 30 days</span>
											</div>
											
											@if($topProducts->count() > 0)
													<div class="space-y-3">
															@foreach($topProducts as $product)
																	<div class="flex items-center justify-between p-3 bg-gray-50 rounded">
																			<div class="flex items-center">
																					<div class="p-2 bg-blue-100 rounded-full mr-3">
																							<svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"></path>
																							</svg>
																					</div>
																					<div>
																							<p class="text-sm font-medium text-gray-900">{{ $product->name }}</p>
																							<p class="text-xs text-gray-500">{{ $product->sku }}</p>
																					</div>
																			</div>
																			<div class="text-right">
																					<p class="text-sm font-medium">{{ $product->movement_count }} movements</p>
																					<p class="text-xs text-gray-500">{{ $product->stock_quantity }} in stock</p>
																			</div>
																	</div>
															@endforeach
													</div>
											@else
													<p class="text-gray-500 text-center py-4">No movement data available</p>
											@endif	
									</div>
							</div>
					</div>
			</div>
	</div>
</x-app-layout>