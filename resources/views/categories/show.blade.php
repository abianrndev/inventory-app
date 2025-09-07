<x-app-layout>
	<x-slot name="header">
			<div class="flex justify-between items-center">
					<h2 class="font-semibold text-xl text-gray-800 leading-tight">
							{{ __('Category: ') . $category->name }}
					</h2>
					<div class="flex space-x-2">
							<a href="{{ route('categories.edit', $category) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
									Edit Category
							</a>
							<a href="{{ route('categories.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
									Back to Categories
							</a>
					</div>
			</div>
	</x-slot>

	<div class="py-12">
			<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
					<!-- Category Information -->
					<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
							<div class="p-6">
									<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
											<!-- Category Details -->
											<div>
													<h3 class="text-lg font-semibold text-gray-900 mb-4">Category Details</h3>
													<dl class="space-y-3">
															<div>
																	<dt class="text-sm font-medium text-gray-500">Name</dt>
																	<dd class="text-sm text-gray-900">{{ $category->name }}</dd>
															</div>
															<div>
																	<dt class="text-sm font-medium text-gray-500">Description</dt>
																	<dd class="text-sm text-gray-900">{{ $category->description ?: 'No description provided' }}</dd>
															</div>
															<div>
																	<dt class="text-sm font-medium text-gray-500">Created</dt>
																	<dd class="text-sm text-gray-900">{{ $category->created_at->format('F d, Y g:i A') }}</dd>
															</div>
															<div>
																	<dt class="text-sm font-medium text-gray-500">Last Updated</dt>
																	<dd class="text-sm text-gray-900">{{ $category->updated_at->format('F d, Y g:i A') }}</dd>
															</div>
													</dl>
											</div>

											<!-- Category Statistics -->
											<div>
													<h3 class="text-lg font-semibold text-gray-900 mb-4">Statistics</h3>
													<div class="grid grid-cols-2 gap-4">
															<div class="bg-blue-50 p-4 rounded-lg">
																	<div class="flex items-center">
																			<div class="p-2 rounded-full bg-blue-100 text-blue-600">
																					<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"></path>
																					</svg>
																			</div>
																			<div class="ml-3">
																					<p class="text-sm font-medium text-blue-600">Total Products</p>
																					<p class="text-2xl font-bold text-blue-900">{{ $category->products()->count() }}</p>
																			</div>
																	</div>
															</div>

															<div class="bg-green-50 p-4 rounded-lg">
																	<div class="flex items-center">
																			<div class="p-2 rounded-full bg-green-100 text-green-600">
																					<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
																					</svg>
																			</div>
																			<div class="ml-3">
																					<p class="text-sm font-medium text-green-600">In Stock</p>
																					<p class="text-2xl font-bold text-green-900">{{ $category->products()->where('stock_quantity', '>', 0)->count() }}</p>
																			</div>
																	</div>
															</div>
													</div>
											</div>
									</div>
							</div>
					</div>

					<!-- Products in this Category -->
					<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
							<div class="p-6">
									<div class="flex justify-between items-center mb-4">
											<h3 class="text-lg font-semibold text-gray-900">Products in this Category</h3>
											<a href="{{ route('products.create', ['category' => $category->id]) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
													Add Product to Category
											</a>
									</div>

									@if($category->products->count() > 0)
											<div class="overflow-x-auto">
													<table class="min-w-full table-auto">
															<thead>
																	<tr class="bg-gray-50">
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SKU</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
																	</tr>
															</thead>
															<tbody class="bg-white divide-y divide-gray-200">
																	@foreach($category->products as $product)
																			<tr class="hover:bg-gray-50">
																					<td class="px-6 py-4 whitespace-nowrap">
																							<div class="flex items-center">
																									<div class="flex-shrink-0 h-8 w-8">
																											<div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center">
																													<svg class="h-4 w-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																															<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"></path>
																													</svg>
																											</div>
																									</div>
																									<div class="ml-4">
																											<div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
																											<div class="text-sm text-gray-500">{{ Str::limit($product->description, 30) }}</div>
																									</div>
																							</div>
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
																							{{ $product->sku }}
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
																							</div>
																					</td>
																			</tr>
																	@endforeach
															</tbody>
													</table>
											</div>
									@else
											<div class="text-center py-12">
													<svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
															<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"></path>
													</svg>
													<h3 class="mt-2 text-sm font-medium text-gray-900">No products in this category</h3>
													<p class="mt-1 text-sm text-gray-500">Get started by adding products to this category.</p>
													<div class="mt-6">
															<a href="{{ route('products.create', ['category' => $category->id]) }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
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