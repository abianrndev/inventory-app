<x-app-layout>
	<x-slot name="header">
			<div class="flex justify-between items-center">
					<h2 class="font-semibold text-xl text-gray-800 leading-tight">
							{{ __('Record Stock Movement') }}
					</h2>
					<a href="{{ route('stock-movements.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
							Back to Movements
					</a>
			</div>
	</x-slot>

	<div class="py-12">
			<div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
					<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
							<div class="p-6">
									<form method="POST" action="{{ route('stock-movements.store') }}" class="space-y-6" id="movementForm">
											@csrf

											<!-- Movement Information -->
											<div>
													<h3 class="text-lg font-medium text-gray-900 mb-4">Movement Information</h3>
													
													<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
															<!-- Product Selection -->
															<div>
																	<label for="product_id" class="block text-sm font-medium text-gray-700">Product *</label>
																	<select id="product_id" name="product_id" required
																					class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('product_id') border-red-300 @enderror">
																			<option value="">Select a product...</option>
																			@foreach($products as $product)
																					<option value="{{ $product->id }}" 
																									data-stock="{{ $product->stock_quantity }}"
																									data-unit="{{ $product->unit ?? 'pcs' }}"
																									{{ old('product_id') == $product->id ? 'selected' : '' }}>
																							{{ $product->name }} ({{ $product->sku }}) - Current: {{ $product->stock_quantity }} {{ $product->unit ?? 'pcs' }}
																					</option>
																			@endforeach
																	</select>
																	@error('product_id')
																			<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
																	@enderror
															</div>

															<!-- Movement Type -->
															<div>
																	<label for="type" class="block text-sm font-medium text-gray-700">Movement Type *</label>
																	<select id="type" name="type" required
																					class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('type') border-red-300 @enderror">
																			<option value="">Select movement type...</option>
																			<option value="in" {{ old('type') === 'in' ? 'selected' : '' }}>Stock In (Add to inventory)</option>
																			<option value="out" {{ old('type') === 'out' ? 'selected' : '' }}>Stock Out (Remove from inventory)</option>
																	</select>
																	@error('type')
																			<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
																	@enderror
															</div>

															<!-- Quantity -->
															<div>
																	<label for="quantity" class="block text-sm font-medium text-gray-700">Quantity *</label>
																	<input type="number" id="quantity" name="quantity" value="{{ old('quantity') }}" required min="1"
																				 class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('quantity') border-red-300 @enderror"
																				 placeholder="Enter quantity">
																	@error('quantity')
																			<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
																	@enderror
																	<div id="stockWarning" class="mt-1 text-sm text-red-600 hidden"></div>
															</div>

															<!-- Current Stock Display -->
															<div>
																	<label class="block text-sm font-medium text-gray-700">Current Stock</label>
																	<div id="currentStock" class="mt-1 p-3 bg-gray-50 rounded-md border border-gray-200">
																			<span class="text-sm text-gray-500">Select a product to see current stock</span>
																	</div>
															</div>
													</div>

													<!-- Notes -->
													<div class="mt-6">
															<label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
															<textarea id="notes" name="notes" rows="4"
																				class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('notes') border-red-300 @enderror"
																				placeholder="Enter notes about this movement (e.g., supplier, reason, reference number)...">{{ old('notes') }}</textarea>
															@error('notes')
																	<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
															@enderror
															<p class="mt-1 text-sm text-gray-500">Optional: Add any relevant details about this stock movement.</p>
													</div>
											</div>

											<!-- Preview Section -->
											<div id="previewSection" class="hidden bg-blue-50 border border-blue-200 rounded-lg p-4">
													<h4 class="text-sm font-medium text-blue-900 mb-2">Movement Preview:</h4>
													<div id="previewContent" class="text-sm text-blue-700"></div>
											</div>

											<!-- Form Actions -->
											<div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
													<a href="{{ route('stock-movements.index') }}" 
														 class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
															Cancel
													</a>
													<button type="submit" 
																	class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
															Record Movement
													</button>
											</div>
									</form>
							</div>
					</div>

					<!-- Quick Actions Guide -->
					<div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
							<h4 class="text-sm font-medium text-yellow-900 mb-2">Common Movement Types:</h4>
							<div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-yellow-700">
									<div>
											<strong>Stock In:</strong>
											<ul class="mt-1 list-disc list-inside space-y-1">
													<li>New purchases from suppliers</li>
													<li>Returns from customers</li>
													<li>Transfers from other locations</li>
													<li>Production completions</li>
											</ul>
									</div>
									<div>
											<strong>Stock Out:</strong>
											<ul class="mt-1 list-disc list-inside space-y-1">
													<li>Sales to customers</li>
													<li>Returns to suppliers</li>
													<li>Transfers to other locations</li>
													<li>Damaged/expired items</li>
											</ul>
									</div>
							</div>
					</div>
			</div>
	</div>

	<script>
			document.addEventListener('DOMContentLoaded', function() {
					const productSelect = document.getElementById('product_id');
					const typeSelect = document.getElementById('type');
					const quantityInput = document.getElementById('quantity');
					const currentStockDiv = document.getElementById('currentStock');
					const stockWarning = document.getElementById('stockWarning');
					const previewSection = document.getElementById('previewSection');
					const previewContent = document.getElementById('previewContent');

					function updateCurrentStock() {
							const selectedOption = productSelect.options[productSelect.selectedIndex];
							if (selectedOption.value) {
									const stock = selectedOption.dataset.stock;
									const unit = selectedOption.dataset.unit;
									currentStockDiv.innerHTML = `
											<div class="flex items-center">
													<span class="font-medium text-gray-900">${stock} ${unit}</span>
													<span class="ml-2 text-sm text-gray-500">available</span>
											</div>
									`;
							} else {
									currentStockDiv.innerHTML = '<span class="text-sm text-gray-500">Select a product to see current stock</span>';
							}
							checkStockAvailability();
							updatePreview();
					}

					function checkStockAvailability() {
							const selectedOption = productSelect.options[productSelect.selectedIndex];
							const type = typeSelect.value;
							const quantity = parseInt(quantityInput.value) || 0;

							stockWarning.classList.add('hidden');

							if (selectedOption.value && type === 'out' && quantity > 0) {
									const stock = parseInt(selectedOption.dataset.stock);
									if (quantity > stock) {
											stockWarning.textContent = `Cannot remove ${quantity} items. Only ${stock} available in stock.`;
											stockWarning.classList.remove('hidden');
									}
							}
					}

					function updatePreview() {
							const selectedOption = productSelect.options[productSelect.selectedIndex];
							const type = typeSelect.value;
							const quantity = parseInt(quantityInput.value) || 0;

							if (selectedOption.value && type && quantity > 0) {
									const productName = selectedOption.textContent.split(' (')[0];
									const unit = selectedOption.dataset.unit;
									const currentStock = parseInt(selectedOption.dataset.stock);
									const newStock = type === 'in' ? currentStock + quantity : currentStock - quantity;
									
									previewContent.innerHTML = `
											<strong>${productName}</strong> will have ${type === 'in' ? 'added' : 'removed'} <strong>${quantity} ${unit}</strong><br>
											Stock will change from <strong>${currentStock} ${unit}</strong> to <strong>${newStock} ${unit}</strong>
									`;
									previewSection.classList.remove('hidden');
							} else {
									previewSection.classList.add('hidden');
							}
					}

					productSelect.addEventListener('change', updateCurrentStock);
					typeSelect.addEventListener('change', function() {
							checkStockAvailability();
							updatePreview();
					});
					quantityInput.addEventListener('input', function() {
							checkStockAvailability();
							updatePreview();
					});

					// Initialize
					updateCurrentStock();
			});
	</script>
</x-app-layout>