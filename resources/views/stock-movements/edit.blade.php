<x-app-layout>
	<x-slot name="header">
			<div class="flex justify-between items-center">
					<h2 class="font-semibold text-xl text-gray-800 leading-tight">
							{{ __('Edit Stock Movement') }}
					</h2>
					<div class="flex space-x-2">
							<a href="{{ route('stock-movements.show', $stockMovement) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
									View Movement
							</a>
							<a href="{{ route('stock-movements.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
									Back to Movements
							</a>
					</div>
			</div>
	</x-slot>

	<div class="py-12">
			<div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
					<!-- Warning Notice -->
					<div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
							<div class="flex">
									<div class="flex-shrink-0">
											<svg class="h-5 w-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
													<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
											</svg>
									</div>
									<div class="ml-3">
											<h3 class="text-sm font-medium text-yellow-800">Limited Editing</h3>
											<div class="mt-2 text-sm text-yellow-700">
													<p>For audit trail integrity, only notes can be edited. Product, quantity, and type cannot be changed. This movement was recorded {{ $stockMovement->created_at->diffForHumans() }}.</p>
											</div>
									</div>
							</div>
					</div>

					<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
							<div class="p-6">
									<form method="POST" action="{{ route('stock-movements.update', $stockMovement) }}" class="space-y-6">
											@csrf
											@method('PUT')

											<!-- Read-only Movement Information -->
											<div>
													<h3 class="text-lg font-medium text-gray-900 mb-4">Movement Information (Read-only)</h3>
													
													<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
															<!-- Product Info -->
															<div>
																	<label class="block text-sm font-medium text-gray-700">Product</label>
																	<div class="mt-1 p-3 bg-gray-50 rounded-md border border-gray-200">
																			<div class="flex items-center">
																					<div class="flex-shrink-0 h-8 w-8">
																							<div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center">
																									<svg class="h-4 w-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																											<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"></path>
																									</svg>
																							</div>
																					</div>
																					<div class="ml-3">
																							<p class="text-sm font-medium text-gray-900">{{ $stockMovement->product->name }}</p>
																							<p class="text-sm text-gray-500">SKU: {{ $stockMovement->product->sku }}</p>
																					</div>
																			</div>
																	</div>
															</div>

															<!-- Movement Type & Quantity -->
															<div>
																	<label class="block text-sm font-medium text-gray-700">Movement Details</label>
																	<div class="mt-1 p-3 bg-gray-50 rounded-md border border-gray-200">
																			<div class="flex items-center justify-between">
																					<div>
																							@if($stockMovement->type === 'in')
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
																					</div>
																					<div class="text-right">
																							<p class="text-lg font-bold text-gray-900">{{ number_format($stockMovement->quantity) }}</p>
																							<p class="text-sm text-gray-500">{{ $stockMovement->product->unit ?? 'pcs' }}</p>
																					</div>
																			</div>
																	</div>
															</div>

															<!-- User & Date -->
															<div>
																	<label class="block text-sm font-medium text-gray-700">Recorded By</label>
																	<div class="mt-1 p-3 bg-gray-50 rounded-md border border-gray-200">
																			<div class="flex items-center">
																					<div class="flex-shrink-0 h-6 w-6">
																							<div class="h-6 w-6 rounded-full bg-blue-100 flex items-center justify-center">
																									<svg class="h-3 w-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																											<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
																									</svg>
																							</div>
																					</div>
																					<div class="ml-3">
																							<p class="text-sm font-medium text-gray-900">{{ $stockMovement->user->name }}</p>
																							<p class="text-sm text-gray-500">{{ $stockMovement->created_at->format('M d, Y g:i A') }}</p>
																					</div>
																			</div>
																	</div>
															</div>

															<!-- Current Stock -->
															<div>
																	<label class="block text-sm font-medium text-gray-700">Current Product Stock</label>
																	<div class="mt-1 p-3 bg-blue-50 rounded-md border border-blue-200">
																			<div class="text-center">
																					<p class="text-lg font-bold text-blue-900">{{ number_format($stockMovement->product->stock_quantity) }}</p>
																					<p class="text-sm text-blue-700">{{ $stockMovement->product->unit ?? 'pcs' }} available</p>
																			</div>
																	</div>
															</div>
													</div>
											</div>

											<!-- Editable Notes -->
											<div>
													<h3 class="text-lg font-medium text-gray-900 mb-4">Editable Information</h3>
													
													<div>
															<label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
															<textarea id="notes" name="notes" rows="4"
																				class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('notes') border-red-300 @enderror"
																				placeholder="Enter notes about this movement (e.g., supplier, reason, reference number)...">{{ old('notes', $stockMovement->notes) }}</textarea>
															@error('notes')
																	<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
															@enderror
															<p class="mt-1 text-sm text-gray-500">Add or update any relevant details about this stock movement.</p>
													</div>
											</div>

											<!-- Form Actions -->
											<div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
													<a href="{{ route('stock-movements.show', $stockMovement) }}" 
														 class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
															Cancel
													</a>
													<button type="submit" 
																	class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
															Update Notes
													</button>
											</div>
									</form>
							</div>
					</div>

					<!-- Audit Trail Info -->
					<div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
							<h4 class="text-sm font-medium text-blue-900 mb-2">Audit Trail Policy:</h4>
							<div class="text-sm text-blue-700 space-y-1">
									<p>• Movement details (product, quantity, type) cannot be changed to maintain data integrity</p>
									<p>• Only notes can be edited within 24 hours of creation</p>
									<p>• Movements can only be deleted within 30 minutes of creation</p>
									<p>• All changes are logged for accountability</p>
							</div>
					</div>
			</div>
	</div>
</x-app-layout>