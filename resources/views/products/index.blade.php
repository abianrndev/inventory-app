<x-app-layout>
	<x-slot name="header">
			<div class="flex justify-between items-center">
					<h2 class="font-semibold text-xl text-gray-800 leading-tight">
							{{ __('Products Management') }}
					</h2>
					<a href="{{ route('products.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
							Add New Product
					</a>
			</div>
	</x-slot>

	<div class="py-12">
			<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
					<!-- Success Message -->
					@if(session('success'))
							<div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
									<span class="block sm:inline">{{ session('success') }}</span>
							</div>
					@endif

					<!-- Stats Cards -->
					<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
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
															<p class="text-2xl font-bold text-gray-900">{{ $products->total() }}</p>
													</div>
											</div>
									</div>
							</div>

							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
									<div class="p-6">
											<div class="flex items-center">
													<div class="p-3 rounded-full bg-green-100 text-green-600">
															<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
															</svg>
													</div>
													<div class="ml-4">
															<p class="text-sm font-medium text-gray-600">In Stock</p>
															<p class="text-2xl font-bold text-gray-900">{{ $products->where('stock_quantity', '>', 0)->count() }}</p>
													</div>
											</div>
									</div>
							</div>

							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
									<div class="p-6">
											<div class="flex items-center">
													<div class="p-3 rounded-full bg-red-100 text-red-600">
															<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
															</svg>
													</div>
													<div class="ml-4">
															<p class="text-sm font-medium text-gray-600">Low Stock</p>
															<p class="text-2xl font-bold text-gray-900">{{ $products->filter(fn($p) => $p->stock_quantity <= $p->minimum_stock)->count() }}</p>
													</div>
											</div>
									</div>
							</div>
					</div>

					<!-- Search & Filter -->
					<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
							<div class="p-6">
									<form method="GET" action="{{ route('products.index') }}" class="flex flex-col md:flex-row gap-4">
											<div class="flex-1">
													<input type="text" name="search" value="{{ request('search') }}" 
																 placeholder="Search products by name, SKU, or description..." 
																 class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
											</div>
											<div class="md:w-48">
													<select name="category" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
															<option value="">All Categories</option>
															@foreach($categories as $category)
																	<option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
																			{{ $category->name }}
																	</option>
															@endforeach
													</select>
											</div>
											<div class="flex gap-2">
													<button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
															Search
													</button>
													<a href="{{ route('products.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
															Clear
													</a>
											</div>
									</form>
							</div>
					</div>

					<!-- Products Table -->
					<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
							<div class="p-6">
									@if($products->count() > 0)
											<div class="overflow-x-auto">
													<table class="min-w-full table-auto">
															<thead>
																	<tr class="bg-gray-50">
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SKU</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
																	</tr>
															</thead>
															<tbody class="bg-white divide-y divide-gray-200">
																	@foreach($products as $product)
																			<tr class="hover:bg-gray-50">
																					<td class="px-6 py-4 whitespace-nowrap">
																							<div class="flex items-center">
																									<div class="flex-shrink-0 h-10 w-10">
																											<div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
																													<svg class="h-6 w-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																															<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"></path>
																													</svg>
																											</div>
																									</div>
																									<div class="ml-4">
																											<div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
																											<div class="text-sm text-gray-500">{{ Str::limit($product->description, 50) }}</div>
																									</div>
																							</div>
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
																							{{ $product->sku }}
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
																							<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
																									{{ $product->category->name ?? 'Uncategorized' }}
																							</span>
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
																							<div class="flex items-center">
																									<span class="font-medium">{{ $product->stock_quantity }}</span>
																									@if($product->stock_quantity <= $product->minimum_stock)
																											<svg class="ml-1 h-4 w-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																													<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
																											</svg>
																									@endif
																							</div>
																							<div class="text-xs text-gray-500">Min: {{ $product->minimum_stock }}</div>
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
																							{{ ucfirst($product->unit ?? 'pcs') }}
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap">
																							@if($product->stock_quantity > $product->minimum_stock)
																									<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
																											In Stock
																									</span>
																							@elseif($product->stock_quantity > 0)
																									<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
																											Low Stock
																									</span>
																							@else
																									<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
																											Out of Stock
																									</span>
																							@endif
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
																							<div class="flex space-x-2">
																									<a href="{{ route('products.show', $product) }}" class="text-blue-600 hover:text-blue-900">View</a>
																									<a href="{{ route('products.edit', $product) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
																									<form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this product?')">
																											@csrf
																											@method('DELETE')
																											<button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
																									</form>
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
													<svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
															<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"></path>
													</svg>
													<h3 class="mt-2 text-sm font-medium text-gray-900">No products found</h3>
													<p class="mt-1 text-sm text-gray-500">Get started by creating a new product.</p>
													<div class="mt-6">
															<a href="{{ route('products.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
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