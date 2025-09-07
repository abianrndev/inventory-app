<x-app-layout>
	<x-slot name="header">
			<div class="flex justify-between items-center">
					<h2 class="font-semibold text-xl text-gray-800 leading-tight">
							{{ __('Low Stock Alert Report') }}
					</h2>
					<div class="flex space-x-2">
							<a href="{{ route('reports.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
									Back to Reports
							</a>
					</div>
					<a href="{{ route('reports.export.low-stock', request()->query()) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
						<svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
						</svg>
						Export CSV
				</a>
			</div>
	</x-slot>

	<div class="py-12">
			<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
					<!-- Alert Summary Cards -->
					<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-red-500">
									<div class="p-6">
											<div class="flex items-center">
													<div class="p-3 rounded-full bg-red-100 text-red-600">
															<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
															</svg>
													</div>
													<div class="ml-4">
															<p class="text-sm font-medium text-gray-600">Critical (Out of Stock)</p>
															<p class="text-2xl font-bold text-red-600">{{ number_format($critical) }}</p>
															<p class="text-xs text-gray-500">Immediate action required</p>
													</div>
											</div>
									</div>
							</div>

							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-yellow-500">
									<div class="p-6">
											<div class="flex items-center">
													<div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
															<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
															</svg>
													</div>
													<div class="ml-4">
															<p class="text-sm font-medium text-gray-600">Low Stock</p>
															<p class="text-2xl font-bold text-yellow-600">{{ number_format($low) }}</p>
															<p class="text-xs text-gray-500">Below minimum threshold</p>
													</div>
											</div>
									</div>
							</div>

							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-blue-500">
									<div class="p-6">
											<div class="flex items-center">
													<div class="p-3 rounded-full bg-blue-100 text-blue-600">
															<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
															</svg>
													</div>
													<div class="ml-4">
															<p class="text-sm font-medium text-gray-600">Total Alerts</p>
															<p class="text-2xl font-bold text-blue-600">{{ number_format($critical + $low) }}</p>
															<p class="text-xs text-gray-500">Products need attention</p>
													</div>
											</div>
									</div>
							</div>
					</div>

					<!-- Quick Actions -->
					@if(($critical + $low) > 0)
							<div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-8">
									<div class="flex items-start">
											<div class="flex-shrink-0">
													<svg class="h-6 w-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
															<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
													</svg>
											</div>
											<div class="ml-3 flex-1">
													<h3 class="text-lg font-medium text-yellow-800">Stock Alert Notice</h3>
													<div class="mt-2 text-sm text-yellow-700">
															<p>You have {{ number_format($critical + $low) }} products that need attention:</p>
															<ul class="mt-2 list-disc list-inside space-y-1">
																	@if($critical > 0)
																			<li><strong>{{ number_format($critical) }} products</strong> are completely out of stock</li>
																	@endif
																	@if($low > 0)
																			<li><strong>{{ number_format($low) }} products</strong> are below minimum stock level</li>
																	@endif
															</ul>
													</div>
													<div class="mt-4">
															<div class="flex space-x-3">
																	<a href="{{ route('stock-movements.create') }}" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded text-sm">
																			Add Stock Movement
																	</a>
																	<a href="{{ route('products.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
																			Add New Product
																	</a>
															</div>
													</div>
											</div>
									</div>
							</div>
					@endif

					<!-- Filters -->
					<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
							<div class="p-6">
									<h3 class="text-lg font-medium text-gray-900 mb-4">Filters</h3>
									
									<form method="GET" action="{{ route('reports.low-stock') }}" class="space-y-4">
											<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
													<!-- Category Filter -->
													<div>
															<label for="category_id" class="block text-sm font-medium text-gray-700">Category</label>
															<select name="category_id" id="category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
																	<option value="">All Categories</option>
																	@foreach($categories as $category)
																			<option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
																					{{ $category->name }}
																			</option>
																	@endforeach
															</select>
													</div>

													<!-- Alert Level Filter -->
													<div>
															<label for="alert_level" class="block text-sm font-medium text-gray-700">Alert Level</label>
															<select name="alert_level" id="alert_level" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
																	<option value="">All Alerts</option>
																	<option value="critical" {{ request('alert_level') == 'critical' ? 'selected' : '' }}>Critical (Out of Stock)</option>
																	<option value="low" {{ request('alert_level') == 'low' ? 'selected' : '' }}>Low Stock Only</option>
															</select>
													</div>

													<!-- Actions -->
													<div class="flex items-end">
															<div class="flex space-x-2 w-full">
																	<button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded flex-1">
																			Apply Filters
																	</button>
																	<a href="{{ route('reports.low-stock') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
																			Reset
																	</a>
															</div>
													</div>
											</div>
									</form>
							</div>
					</div>

					<!-- Low Stock Products Table -->
					<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
							<div class="p-6">
									<div class="flex justify-between items-center mb-4">
											<h3 class="text-lg font-medium text-gray-900">Products Requiring Attention</h3>
											<div class="text-sm text-gray-500">
													Showing {{ $products->firstItem() ?? 0 }} to {{ $products->lastItem() ?? 0 }} of {{ $products->total() }} results
											</div>
									</div>

									@if($products->count() > 0)
											<div class="overflow-x-auto">
													<table class="min-w-full divide-y divide-gray-200">
															<thead class="bg-gray-50">
																	<tr>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Current Stock</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Minimum Stock</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Shortage</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Priority</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
																	</tr>
															</thead>
															<tbody class="bg-white divide-y divide-gray-200">
																	@foreach($products as $product)
																			@php
																					$shortage = max(0, $product->minimum_stock - $product->stock_quantity);
																					$isCritical = $product->stock_quantity == 0;
																					$urgencyLevel = $isCritical ? 'critical' : ($shortage > 0 ? 'low' : 'warning');
																			@endphp
																			<tr class="hover:bg-gray-50 {{ $isCritical ? 'bg-red-50' : 'bg-yellow-50' }}">
																					<td class="px-6 py-4 whitespace-nowrap">
																							<div class="flex items-center">
																									@if($isCritical)
																											<div class="flex-shrink-0 h-3 w-3 bg-red-500 rounded-full mr-3"></div>
																									@else
																											<div class="flex-shrink-0 h-3 w-3 bg-yellow-500 rounded-full mr-3"></div>
																									@endif
																									<div>
																											<div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
																											<div class="text-sm text-gray-500">SKU: {{ $product->sku }}</div>
																									</div>
																							</div>
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
																							{{ $product->category->name ?? '-' }}
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap">
																							<div class="text-sm">
																									<div class="font-medium {{ $isCritical ? 'text-red-600' : 'text-yellow-600' }}">
																											{{ number_format($product->stock_quantity) }}
																											@if($product->unit)
																													<span class="text-gray-500">{{ $product->unit }}</span>
																											@endif
																									</div>
																							</div>
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
																							{{ number_format($product->minimum_stock) }}
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap">
																							@if($shortage > 0)
																									<span class="text-sm font-medium text-red-600">
																											{{ number_format($shortage) }} needed
																									</span>
																							@else
																									<span class="text-sm text-gray-500">-</span>
																							@endif
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap">
																							@if($isCritical)
																									<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
																											<svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																													<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
																											</svg>
																											CRITICAL
																									</span>
																							@else
																									<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
																											<svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																													<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
																											</svg>
																											LOW
																									</span>
																							@endif
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
																							<div class="flex space-x-2">
																									<a href="{{ route('stock-movements.create', ['product_id' => $product->id, 'type' => 'in']) }}" 
																										 class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs font-medium">
																											Restock
																									</a>
																									<a href="{{ route('products.edit', $product) }}" 
																										 class="text-blue-600 hover:text-blue-900 text-xs">
																											Edit
																									</a>
																									<a href="{{ route('products.show', $product) }}" 
																										 class="text-indigo-600 hover:text-indigo-900 text-xs">
																											View
																									</a>
																							</div>
																					</td>
																			</tr>
																	@endforeach
															</tbody>
													</table>
											</div>

											<!-- Pagination -->
											<div class="mt-6">
													{{ $products->appends(request()->query())->links() }}
											</div>
									@else
											<div class="text-center py-12">
													<svg class="mx-auto h-12 w-12 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
															<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
													</svg>
													<h3 class="mt-2 text-sm font-medium text-gray-900">All stock levels are healthy!</h3>
													<p class="mt-1 text-sm text-gray-500">No products are currently below minimum stock levels.</p>
													<div class="mt-6">
															<a href="{{ route('reports.stock') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
																	<svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																			<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
																	</svg>
																	View Full Stock Report
															</a>
													</div>
											</div>
									@endif
							</div>
					</div>
			</div>
	</div>
</x-app-layout>