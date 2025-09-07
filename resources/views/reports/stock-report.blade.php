<x-app-layout>
	<x-slot name="header">
			<div class="flex justify-between items-center">
					<h2 class="font-semibold text-xl text-gray-800 leading-tight">
							{{ __('Stock Report') }}
					</h2>
					<div class="flex space-x-2">
						<a href="{{ route('reports.export.stock', request()->query()) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
							<svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
							</svg>
							Export CSV
					</a>
							<a href="{{ route('reports.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
									Back to Reports
							</a>
					</div>
			</div>
	</x-slot>

	<div class="py-12">
			<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
					<!-- Summary Cards -->
					<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
									<div class="p-6">
											<div class="flex items-center">
													<div class="p-3 rounded-full bg-blue-100 text-blue-600">
															<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"></path>
															</svg>
													</div>
													<div class="ml-4">
															<p class="text-sm font-medium text-gray-600">Total Items</p>
															<p class="text-2xl font-bold text-gray-900">{{ number_format($totalItems) }}</p>
													</div>
											</div>
									</div>
							</div>

							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
									<div class="p-6">
											<div class="flex items-center">
													<div class="p-3 rounded-full bg-green-100 text-green-600">
															<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
															</svg>
													</div>
													<div class="ml-4">
															<p class="text-sm font-medium text-gray-600">Total Value</p>
															<p class="text-2xl font-bold text-gray-900">Rp {{ number_format($totalValue, 0, ',', '.') }}</p>
													</div>
											</div>
									</div>
							</div>

							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
									<div class="p-6">
											<div class="flex items-center">
													<div class="p-3 rounded-full bg-purple-100 text-purple-600">
															<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
															</svg>
													</div>
													<div class="ml-4">
															<p class="text-sm font-medium text-gray-600">Products Showing</p>
															<p class="text-2xl font-bold text-gray-900">{{ $products->count() }}</p>
													</div>
											</div>
									</div>
							</div>
					</div>

					<!-- Filters -->
					<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
							<div class="p-6">
									<h3 class="text-lg font-medium text-gray-900 mb-4">Filters</h3>
									
									<form method="GET" action="{{ route('reports.stock') }}" class="space-y-4">
											<div class="grid grid-cols-1 md:grid-cols-4 gap-4">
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

													<!-- Stock Status Filter -->
													<div>
															<label for="stock_status" class="block text-sm font-medium text-gray-700">Stock Status</label>
															<select name="stock_status" id="stock_status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
																	<option value="">All Stock Levels</option>
																	<option value="good" {{ request('stock_status') == 'good' ? 'selected' : '' }}>Good Stock</option>
																	<option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Low Stock</option>
																	<option value="out" {{ request('stock_status') == 'out' ? 'selected' : '' }}>Out of Stock</option>
															</select>
													</div>

													<!-- Search -->
													<div>
															<label for="search" class="block text-sm font-medium text-gray-700">Search</label>
															<input type="text" name="search" id="search" value="{{ request('search') }}" 
																		 placeholder="Product name or SKU" 
																		 class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
													</div>

													<!-- Sort -->
													<div>
															<label for="sort_by" class="block text-sm font-medium text-gray-700">Sort By</label>
															<select name="sort_by" id="sort_by" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
																	<option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>Product Name</option>
																	<option value="stock" {{ request('sort_by') == 'stock' ? 'selected' : '' }}>Stock Quantity</option>
																	<option value="value" {{ request('sort_by') == 'value' ? 'selected' : '' }}>Stock Value</option>
															</select>
													</div>
											</div>

											<div class="flex justify-between items-center">
													<div class="flex space-x-2">
															<button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
																	Apply Filters
															</button>
															<a href="{{ route('reports.stock') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
																	Reset
															</a>
													</div>
													
													<div class="flex items-center space-x-2">
															<label for="sort_order" class="text-sm font-medium text-gray-700">Order:</label>
															<select name="sort_order" id="sort_order" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
																	<option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>Ascending</option>
																	<option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>Descending</option>
															</select>
													</div>
											</div>
									</form>
							</div>
					</div>

					<!-- Stock Table -->
					<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
							<div class="p-6">
									<div class="flex justify-between items-center mb-4">
											<h3 class="text-lg font-medium text-gray-900">Stock Inventory</h3>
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
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Min Stock</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Price</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock Value</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
																	</tr>
															</thead>
															<tbody class="bg-white divide-y divide-gray-200">
																	@foreach($products as $product)
																			<tr class="hover:bg-gray-50">
																					<td class="px-6 py-4 whitespace-nowrap">
																							<div>
																									<div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
																									<div class="text-sm text-gray-500">SKU: {{ $product->sku }}</div>
																							</div>
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
																							{{ $product->category->name ?? '-' }}
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
																							<span class="font-medium">{{ number_format($product->stock_quantity) }}</span>
																							@if($product->unit)
																									<span class="text-gray-500">{{ $product->unit }}</span>
																							@endif
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
																							{{ number_format($product->minimum_stock) }}
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
																							@if($product->price)
																									Rp {{ number_format($product->price, 0, ',', '.') }}
																							@else
																									<span class="text-gray-400">-</span>
																							@endif
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
																							@if($product->price)
																									<span class="font-medium">Rp {{ number_format($product->stock_quantity * $product->price, 0, ',', '.') }}</span>
																							@else
																									<span class="text-gray-400">-</span>
																							@endif
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap">
																							@if($product->stock_quantity == 0)
																									<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
																											Out of Stock
																									</span>
																							@elseif($product->stock_quantity <= $product->minimum_stock)
																									<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
																											Low Stock
																									</span>
																							@else
																									<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
																											Good Stock
																									</span>
																							@endif
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
																							<div class="flex space-x-2">
																									<a href="{{ route('products.show', $product) }}" class="text-indigo-600 hover:text-indigo-900">View</a>
																									<a href="{{ route('products.edit', $product) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
																									@if($product->stock_quantity <= $product->minimum_stock)
																											<a href="{{ route('stock-movements.create', ['product_id' => $product->id, 'type' => 'in']) }}" 
																												 class="text-green-600 hover:text-green-900">Restock</a>
																									@endif
																							</div>
																					</td>
																			</tr>
																	@endforeach
															</tbody>
													</table>
											</div>

											<!-- Pagination -->
											<div class="mt-6">
													{{ $products->links() }}
											</div>
									@else
											<div class="text-center py-12">
													<svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
															<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m13-8h-2M4 5h2"></path>
													</svg>
													<h3 class="mt-2 text-sm font-medium text-gray-900">No products found</h3>
													<p class="mt-1 text-sm text-gray-500">Try adjusting your filters or search criteria.</p>
													<div class="mt-6">
															<a href="{{ route('products.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
																	<svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																			<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
																	</svg>
																	Add Product
															</a>
													</div>
											</div>
									@endif
							</div>
					</div>
			</div>
	</div>
</x-app-layout>