<x-app-layout>
	<x-slot name="header">
			<div class="flex justify-between items-center">
					<h2 class="font-semibold text-xl text-gray-800 leading-tight">
							{{ __('Stock Movement Report') }}
					</h2>
					<div class="flex space-x-2">
							<a href="{{ route('reports.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
									Back to Reports
							</a>
					</div>
					<a href="{{ route('reports.export.movements', request()->query()) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
						<svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
						</svg>
						Export CSV
				</a>
			</div>
	</x-slot>

	<div class="py-12">
			<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
					<!-- Summary Cards -->
					<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
									<div class="p-6">
											<div class="flex items-center">
													<div class="p-3 rounded-full bg-green-100 text-green-600">
															<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
															</svg>
													</div>
													<div class="ml-4">
															<p class="text-sm font-medium text-gray-600">Total Stock In</p>
															<p class="text-2xl font-bold text-gray-900">{{ number_format($summary->total_in ?? 0) }}</p>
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
															<p class="text-sm font-medium text-gray-600">Total Stock Out</p>
															<p class="text-2xl font-bold text-gray-900">{{ number_format($summary->total_out ?? 0) }}</p>
													</div>
											</div>
									</div>
							</div>

							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
									<div class="p-6">
											<div class="flex items-center">
													<div class="p-3 rounded-full bg-blue-100 text-blue-600">
															<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
															</svg>
													</div>
													<div class="ml-4">
															<p class="text-sm font-medium text-gray-600">Net Movement</p>
															<p class="text-2xl font-bold {{ ($summary->total_in ?? 0) - ($summary->total_out ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }}">
																	{{ number_format(($summary->total_in ?? 0) - ($summary->total_out ?? 0)) }}
															</p>
													</div>
											</div>
									</div>
							</div>

							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
									<div class="p-6">
											<div class="flex items-center">
													<div class="p-3 rounded-full bg-purple-100 text-purple-600">
															<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
															</svg>
													</div>
													<div class="ml-4">
															<p class="text-sm font-medium text-gray-600">Total Movements</p>
															<p class="text-2xl font-bold text-gray-900">{{ number_format($summary->total_movements ?? 0) }}</p>
													</div>
											</div>
									</div>
							</div>
					</div>

					<!-- Filters -->
					<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
							<div class="p-6">
									<h3 class="text-lg font-medium text-gray-900 mb-4">Filters</h3>
									
									<form method="GET" action="{{ route('reports.movements') }}" class="space-y-4">
											<div class="grid grid-cols-1 md:grid-cols-5 gap-4">
													<!-- Date Range -->
													<div>
															<label for="date_from" class="block text-sm font-medium text-gray-700">From Date</label>
															<input type="date" name="date_from" id="date_from" value="{{ $dateFrom }}" 
																		 class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
													</div>

													<div>
															<label for="date_to" class="block text-sm font-medium text-gray-700">To Date</label>
															<input type="date" name="date_to" id="date_to" value="{{ $dateTo }}" 
																		 class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
													</div>

													<!-- Movement Type -->
													<div>
															<label for="type" class="block text-sm font-medium text-gray-700">Movement Type</label>
															<select name="type" id="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
																	<option value="">All Types</option>
																	<option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>Stock In</option>
																	<option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Stock Out</option>
															</select>
													</div>

													<!-- Product Filter -->
													<div>
															<label for="product_id" class="block text-sm font-medium text-gray-700">Product</label>
															<select name="product_id" id="product_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
																	<option value="">All Products</option>
																	@foreach($products as $product)
																			<option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
																					{{ $product->name }} ({{ $product->sku }})
																			</option>
																	@endforeach
															</select>
													</div>

													<!-- User Filter -->
													<div>
															<label for="user_id" class="block text-sm font-medium text-gray-700">User</label>
															<select name="user_id" id="user_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
																	<option value="">All Users</option>
																	@foreach($users as $user)
																			<option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
																					{{ $user->name }}
																			</option>
																	@endforeach
															</select>
													</div>
											</div>

											<div class="flex justify-between items-center">
													<div class="flex space-x-2">
															<button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
																	Apply Filters
															</button>
															<a href="{{ route('reports.movements') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
																	Reset
															</a>
													</div>
													
													<div class="text-sm text-gray-500">
															Period: {{ \Carbon\Carbon::parse($dateFrom)->format('M d, Y') }} - {{ \Carbon\Carbon::parse($dateTo)->format('M d, Y') }}
													</div>
											</div>
									</form>
							</div>
					</div>

					<!-- Daily Breakdown Chart -->
					@if($dailyBreakdown->count() > 0)
							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
									<div class="p-6">
											<h3 class="text-lg font-medium text-gray-900 mb-4">Daily Movement Breakdown</h3>
											<div class="h-64 flex items-end justify-between space-x-1">
													@foreach($dailyBreakdown as $day)
															<div class="flex flex-col items-center flex-1">
																	<div class="flex flex-col items-center space-y-1 mb-2">
																			@if($day->in_quantity > 0)
																					<div class="bg-green-500 rounded-t" 
																							 style="height: {{ min(($day->in_quantity / max($dailyBreakdown->max('in_quantity'), 1)) * 200, 200) }}px; width: 12px;"
																							 title="Stock In: {{ number_format($day->in_quantity) }}"></div>
																			@endif
																			@if($day->out_quantity > 0)
																					<div class="bg-red-500 rounded-b" 
																							 style="height: {{ min(($day->out_quantity / max($dailyBreakdown->max('out_quantity'), 1)) * 200, 200) }}px; width: 12px;"
																							 title="Stock Out: {{ number_format($day->out_quantity) }}"></div>
																			@endif
																	</div>
																	<span class="text-xs text-gray-500 transform rotate-45 origin-left">
																			{{ \Carbon\Carbon::parse($day->date)->format('M d') }}
																	</span>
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
					@endif

					<!-- Movement History Table -->
					<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
							<div class="p-6">
									<div class="flex justify-between items-center mb-4">
											<h3 class="text-lg font-medium text-gray-900">Movement History</h3>
											<div class="text-sm text-gray-500">
													Showing {{ $movements->firstItem() ?? 0 }} to {{ $movements->lastItem() ?? 0 }} of {{ $movements->total() }} results
											</div>
									</div>

									@if($movements->count() > 0)
											<div class="overflow-x-auto">
													<table class="min-w-full divide-y divide-gray-200">
															<thead class="bg-gray-50">
																	<tr>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reason</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Notes</th>
																	</tr>
															</thead>
															<tbody class="bg-white divide-y divide-gray-200">
																	@foreach($movements as $movement)
																			<tr class="hover:bg-gray-50">
																					<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
																							<div>
																									<div class="font-medium">{{ $movement->created_at->format('M d, Y') }}</div>
																									<div class="text-gray-500">{{ $movement->created_at->format('H:i') }}</div>
																							</div>
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap">
																							<div>
																									<div class="text-sm font-medium text-gray-900">{{ $movement->product->name }}</div>
																									<div class="text-sm text-gray-500">SKU: {{ $movement->product->sku }}</div>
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
																							{{ number_format($movement->quantity) }}
																							@if($movement->product->unit)
																									<span class="text-gray-500">{{ $movement->product->unit }}</span>
																							@endif
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
																							{{ $movement->user->name }}
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap">
																							@if($movement->reason)
																									<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
																											{{ ucfirst($movement->reason) }}
																									</span>
																							@else
																									<span class="text-gray-400">-</span>
																							@endif
																					</td>
																					<td class="px-6 py-4 text-sm text-gray-900">
																							@if($movement->notes)
																									<div class="max-w-xs truncate" title="{{ $movement->notes }}">
																											{{ $movement->notes }}
																									</div>
																							@else
																									<span class="text-gray-400">-</span>
																							@endif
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
															<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
													</svg>
													<h3 class="mt-2 text-sm font-medium text-gray-900">No movements found</h3>
													<p class="mt-1 text-sm text-gray-500">Try adjusting your filters or date range.</p>
													<div class="mt-6">
															<a href="{{ route('stock-movements.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
																	<svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																			<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
																	</svg>
																	Add Movement
															</a>
													</div>
											</div>
									@endif
							</div>
					</div>
			</div>
	</div>
</x-app-layout>