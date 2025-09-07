<x-app-layout>
	<x-slot name="header">
		<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Before/After</th>
			<div class="flex justify-between items-center">
					<h2 class="font-semibold text-xl text-gray-800 leading-tight">
							{{ __('Stock Movements') }}
					</h2>
					<a href="{{ route('stock-movements.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
							Record Movement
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

					<!-- Error Message -->
					@if($errors->any())
							<div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
									@foreach($errors->all() as $error)
											<span class="block sm:inline">{{ $error }}</span>
									@endforeach
							</div>
					@endif

					<!-- Summary Stats -->
					<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
									<div class="p-6">
											<div class="flex items-center">
													<div class="p-3 rounded-full bg-blue-100 text-blue-600">
															<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
															</svg>
													</div>
													<div class="ml-4">
															<p class="text-sm font-medium text-gray-600">Total Movements</p>
															<p class="text-2xl font-bold text-gray-900">{{ $movements->total() }}</p>
													</div>
											</div>
									</div>
							</div>

							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
									<div class="p-6">
											<div class="flex items-center">
													<div class="p-3 rounded-full bg-green-100 text-green-600">
															<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
															</svg>
													</div>
													<div class="ml-4">
															<p class="text-sm font-medium text-gray-600">Stock In</p>
															<p class="text-2xl font-bold text-gray-900">{{ number_format($totalIn) }}</p>
													</div>
											</div>
									</div>
							</div>

							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
									<div class="p-6">
											<div class="flex items-center">
													<div class="p-3 rounded-full bg-red-100 text-red-600">
															<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
															</svg>
													</div>
													<div class="ml-4">
															<p class="text-sm font-medium text-gray-600">Stock Out</p>
															<p class="text-2xl font-bold text-gray-900">{{ number_format($totalOut) }}</p>
													</div>
											</div>
									</div>
							</div>

							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
									<div class="p-6">
											<div class="flex items-center">
													<div class="p-3 rounded-full bg-purple-100 text-purple-600">
															<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
															</svg>
													</div>
													<div class="ml-4">
															<p class="text-sm font-medium text-gray-600">Net Movement</p>
															<p class="text-2xl font-bold text-gray-900">{{ number_format($totalIn - $totalOut) }}</p>
													</div>
											</div>
									</div>
							</div>
					</div>

					<!-- Filter & Search -->
					<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
							<div class="p-6">
									<form method="GET" action="{{ route('stock-movements.index') }}" class="space-y-4">
											<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
													<!-- Search -->
													<div class="lg:col-span-2">
															<input type="text" name="search" value="{{ request('search') }}" 
																		 placeholder="Search by product name, SKU, or notes..." 
																		 class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
													</div>
													
													<!-- Product Filter -->
													<div>
															<select name="product" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
																	<option value="">All Products</option>
																	@foreach($products as $product)
																			<option value="{{ $product->id }}" {{ request('product') == $product->id ? 'selected' : '' }}>
																					{{ $product->name }} ({{ $product->sku }})
																			</option>
																	@endforeach
															</select>
													</div>
													
													<!-- Type Filter -->
													<div>
															<select name="type" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
																	<option value="">All Types</option>
																	<option value="in" {{ request('type') === 'in' ? 'selected' : '' }}>Stock In</option>
																	<option value="out" {{ request('type') === 'out' ? 'selected' : '' }}>Stock Out</option>
															</select>
													</div>
													
													<!-- Date From -->
													<div>
															<input type="date" name="date_from" value="{{ request('date_from') }}" 
																		 class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
													</div>
											</div>
											
											<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
													<!-- Date To -->
													<div>
															<input type="date" name="date_to" value="{{ request('date_to') }}" 
																		 class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
													</div>
													
													<!-- Actions -->
													<div class="lg:col-span-4 flex gap-2">
															<button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
																	Filter
															</button>
															<a href="{{ route('stock-movements.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
																	Clear
															</a>
													</div>
											</div>
									</form>
							</div>
					</div>

					<!-- Movements Table -->
					<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
							<div class="p-6">
									@if($movements->count() > 0)
											<div class="overflow-x-auto">
													<table class="min-w-full table-auto">
															<thead>
																	<tr class="bg-gray-50">
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Time</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Notes</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
																	</tr>
															</thead>
															<tbody class="bg-white divide-y divide-gray-200">
																	@foreach($movements as $movement)
																			<tr class="hover:bg-gray-50">
																					<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
																							<div>
																									<div class="font-medium">{{ $movement->created_at->format('M d, Y') }}</div>
																									<div class="text-gray-500">{{ $movement->created_at->format('g:i A') }}</div>
																							</div>
																					</td>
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
																											<div class="text-sm font-medium text-gray-900">{{ $movement->product->name }}</div>
																											<div class="text-sm text-gray-500">{{ $movement->product->sku }}</div>
																									</div>
																							</div>
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap">
																							@if($movement->type === 'in')
																									<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
																											<svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																													<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
																											</svg>
																											Stock In
																									</span>
																							@else
																									<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
																											<svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																													<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
																											</svg>
																											Stock Out
																									</span>
																							@endif
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
																							{{ number_format($movement->quantity) }} {{ $movement->product->unit ?? 'pcs' }}
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
																							{{ $movement->user->name }}
																					</td>
																					<td class="px-6 py-4 text-sm text-gray-900">
																							{{ Str::limit($movement->notes, 30) ?: '-' }}
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
																							<div class="flex space-x-2">
																									<a href="{{ route('stock-movements.show', $movement) }}" class="text-blue-600 hover:text-blue-900">View</a>
																									@if($movement->created_at->diffInHours(now()) <= 24)
																											<a href="{{ route('stock-movements.edit', $movement) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
																									@endif
																									@if($movement->created_at->diffInMinutes(now()) <= 30)
																											<form action="{{ route('stock-movements.destroy', $movement) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure? This will reverse the stock change.')">
																													@csrf
																													@method('DELETE')
																													<button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
																											</form>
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
													{{ $movements->appends(request()->query())->links() }}
											</div>
									@else
											<div class="text-center py-12">
													<svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
															<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
													</svg>
													<h3 class="mt-2 text-sm font-medium text-gray-900">No stock movements found</h3>
													<p class="mt-1 text-sm text-gray-500">Get started by recording your first stock movement.</p>
													<div class="mt-6">
															<a href="{{ route('stock-movements.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
																	<svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																			<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
																	</svg>
																	Record Movement
															</a>
													</div>
											</div>
									@endif
							</div>
					</div>
			</div>
	</div>
</x-app-layout>