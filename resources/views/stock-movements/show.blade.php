<x-app-layout>
	<x-slot name="header">
			<div class="flex justify-between items-center">
					<h2 class="font-semibold text-xl text-gray-800 leading-tight">
							{{ __('Stock Movement Details') }}
					</h2>
					<div class="flex space-x-2">
							@if($stockMovement->created_at->diffInHours(now()) <= 24)
									<a href="{{ route('stock-movements.edit', $stockMovement) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
											Edit Notes
									</a>
							@endif
							<a href="{{ route('stock-movements.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
									Back to Movements
							</a>
					</div>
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

					<!-- Movement Details -->
					<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
							<!-- Main Details -->
							<div class="lg:col-span-2 bg-white overflow-hidden shadow-sm sm:rounded-lg">
									<div class="p-6">
											<h3 class="text-lg font-semibold text-gray-900 mb-6">Movement Information</h3>
											
											<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
													<!-- Product Info -->
													<div>
															<h4 class="text-sm font-medium text-gray-500 mb-2">Product</h4>
															<div class="flex items-center">
																	<div class="flex-shrink-0 h-12 w-12">
																			<div class="h-12 w-12 rounded-full bg-gray-300 flex items-center justify-center">
																					<svg class="h-6 w-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"></path>
																					</svg>
																			</div>
																	</div>
																	<div class="ml-4">
																			<p class="text-lg font-medium text-gray-900">{{ $stockMovement->product->name }}</p>
																			<p class="text-sm text-gray-500">SKU: {{ $stockMovement->product->sku }}</p>
																			<p class="text-sm text-gray-500">
																					<a href="{{ route('products.show', $stockMovement->product) }}" class="text-blue-600 hover:text-blue-800">
																							View Product Details →
																					</a>
																			</p>
																	</div>
															</div>
													</div>

													<!-- Movement Type & Quantity -->
													<div>
															<h4 class="text-sm font-medium text-gray-500 mb-2">Movement Details</h4>
															<div class="space-y-2">
																	<div class="flex items-center">
																			@if($stockMovement->type === 'in')
																					<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
																							<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
																							</svg>
																							Stock In
																					</span>
																			@else
																					<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
																							<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
																							</svg>
																							Stock Out
																					</span>
																			@endif
																	</div>
																	<p class="text-2xl font-bold text-gray-900">
																			{{ number_format($stockMovement->quantity) }} {{ $stockMovement->product->unit ?? 'pcs' }}
																	</p>
															</div>
													</div>

													<!-- User Info -->
													<div>
															<h4 class="text-sm font-medium text-gray-500 mb-2">Recorded By</h4>
															<div class="flex items-center">
																	<div class="flex-shrink-0 h-8 w-8">
																			<div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center">
																					<svg class="h-4 w-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
																					</svg>
																			</div>
																	</div>
																	<div class="ml-3">
																			<p class="text-sm font-medium text-gray-900">{{ $stockMovement->user->name }}</p>
																			<p class="text-sm text-gray-500">{{ $stockMovement->user->email }}</p>
																	</div>
															</div>
													</div>

													<!-- Date & Time -->
													<div>
															<h4 class="text-sm font-medium text-gray-500 mb-2">Date & Time</h4>
															<div class="space-y-1">
																	<p class="text-sm font-medium text-gray-900">{{ $stockMovement->created_at->format('F d, Y') }}</p>
																	<p class="text-sm text-gray-500">{{ $stockMovement->created_at->format('g:i A') }}</p>
																	<p class="text-xs text-gray-400">{{ $stockMovement->created_at->diffForHumans() }}</p>
															</div>
													</div>
											</div>

											<!-- Notes -->
											@if($stockMovement->notes)
													<div class="mt-6 pt-6 border-t border-gray-200">
															<h4 class="text-sm font-medium text-gray-500 mb-2">Notes</h4>
															<div class="bg-gray-50 rounded-lg p-4">
																	<p class="text-sm text-gray-900">{{ $stockMovement->notes }}</p>
															</div>
													</div>
											@endif
									</div>
							</div>

							<!-- Current Stock Info -->
							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
									<div class="p-6">
											<h3 class="text-lg font-semibold text-gray-900 mb-4">Current Product Stock</h3>
											
											<div class="space-y-4">
													<!-- Current Stock -->
													<div class="text-center">
															<p class="text-3xl font-bold text-gray-900">{{ number_format($stockMovement->product->stock_quantity) }}</p>
															<p class="text-sm text-gray-500">{{ $stockMovement->product->unit ?? 'pcs' }} available</p>
													</div>

													<!-- Stock Status -->
													<div class="text-center">
															@if($stockMovement->product->stock_quantity > $stockMovement->product->minimum_stock)
																	<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
																			In Stock
																	</span>
															@elseif($stockMovement->product->stock_quantity > 0)
																	<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
																			Low Stock
																	</span>
															@else
																	<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
																			Out of Stock
																	</span>
															@endif
													</div>

													<!-- Minimum Stock -->
													<div class="text-center text-sm text-gray-500">
															Minimum: {{ $stockMovement->product->minimum_stock }} {{ $stockMovement->product->unit ?? 'pcs' }}
													</div>

													<!-- Quick Actions -->
													<div class="pt-4 border-t border-gray-200">
															<a href="{{ route('stock-movements.create') }}?product={{ $stockMovement->product->id }}" 
																 class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-center block">
																	Record New Movement
															</a>
													</div>
											</div>
									</div>
							</div>
					</div>

					<!-- Related Movements -->
					@if($relatedMovements->count() > 0)
							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
									<div class="p-6">
											<h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Movements for This Product</h3>
											
											<div class="overflow-x-auto">
													<table class="min-w-full table-auto">
															<thead>
																	<tr class="bg-gray-50">
																			<th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
																			<th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
																			<th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
																			<th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">User</th>
																			<th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Notes</th>
																			<th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
																	</tr>
															</thead>
															<tbody class="bg-white divide-y divide-gray-200">
																	@foreach($relatedMovements as $movement)
																			<tr class="hover:bg-gray-50">
																					<td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900">
																							{{ $movement->created_at->format('M d, Y g:i A') }}
																					</td>
																					<td class="px-4 py-2 whitespace-nowrap">
																							@if($movement->type === 'in')
																									<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
																											In
																									</span>
																							@else
																									<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
																											Out
																									</span>
																							@endif
																					</td>
																					<td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">
																							{{ number_format($movement->quantity) }}
																					</td>
																					<td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900">
																							{{ $movement->user->name }}
																					</td>
																					<td class="px-4 py-2 text-sm text-gray-900">
																							{{ Str::limit($movement->notes, 30) ?: '-' }}
																					</td>
																					<td class="px-4 py-2 whitespace-nowrap text-sm font-medium">
																							<a href="{{ route('stock-movements.show', $movement) }}" class="text-blue-600 hover:text-blue-900">View</a>
																					</td>
																			</tr>
																	@endforeach
															</tbody>
													</table>
											</div>
									</div>
							</div>
					@endif

					<!-- Actions -->
					@if($stockMovement->created_at->diffInMinutes(now()) <= 30)
							<div class="mt-6 bg-red-50 border border-red-200 rounded-lg p-4">
									<div class="flex">
											<div class="flex-shrink-0">
													<svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
															<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
													</svg>
											</div>
											<div class="ml-3">
													<h3 class="text-sm font-medium text-red-800">Delete Movement</h3>
													<div class="mt-2 text-sm text-red-700">
															<p>This movement was recorded recently and can still be deleted. This will reverse the stock change.</p>
													</div>
													<div class="mt-4">
															<form action="{{ route('stock-movements.destroy', $stockMovement) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure? This will reverse the stock change and delete this movement record.')">
																	@csrf
																	@method('DELETE')
																	<button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-sm">
																			Delete Movement
																	</button>
															</form>
													</div>
											</div>
									</div>
							</div>
					@endif
			</div>
	</div>
</x-app-layout>