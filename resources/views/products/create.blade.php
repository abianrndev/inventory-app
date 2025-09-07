<x-app-layout>
	<x-slot name="header">
			<div class="flex justify-between items-center">
					<h2 class="font-semibold text-xl text-gray-800 leading-tight">
							{{ __('Add New Product') }}
					</h2>
					<a href="{{ route('products.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
							Back to Products
					</a>
			</div>
	</x-slot>

	<div class="py-12">
			<div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
					<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
							<div class="p-6">
									<form method="POST" action="{{ route('products.store') }}" class="space-y-6">
											@csrf

											<!-- Basic Information -->
											<div class="border-b border-gray-200 pb-6">
													<h3 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h3>
													
													<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
															<!-- Product Name -->
															<div>
																	<label for="name" class="block text-sm font-medium text-gray-700">Product Name *</label>
																	<input type="text" id="name" name="name" value="{{ old('name') }}" required
																				 class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-red-300 @enderror"
																				 placeholder="Enter product name">
																	@error('name')
																			<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
																	@enderror
															</div>

															<!-- SKU -->
															<div>
																	<label for="sku" class="block text-sm font-medium text-gray-700">SKU *</label>
																	<input type="text" id="sku" name="sku" value="{{ old('sku') }}" required
																				 class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('sku') border-red-300 @enderror"
																				 placeholder="e.g., PRD-001">
																	@error('sku')
																			<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
																	@enderror
															</div>

															<!-- Category -->
															<div>
																	<label for="category_id" class="block text-sm font-medium text-gray-700">Category *</label>
																	<select id="category_id" name="category_id" required
																					class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('category_id') border-red-300 @enderror">
																			<option value="">Select a category</option>
																			@foreach($categories as $category)
																					<option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
																							{{ $category->name }}
																					</option>
																			@endforeach
																	</select>
																	@error('category_id')
																			<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
																	@enderror
																	
																	<!-- Quick link to create category -->
																	<p class="mt-1 text-sm text-gray-500">
																			Don't see your category? 
																			<a href="{{ route('categories.create') }}" target="_blank" class="text-blue-600 hover:text-blue-800">Create a new one</a>
																	</p>
															</div>

															<!-- Price -->
													</div>

													<!-- Description -->
													<div class="mt-6">
															<label for="description" class="block text-sm font-medium text-gray-700">Description</label>
															<textarea id="description" name="description" rows="3"
																				class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('description') border-red-300 @enderror"
																				placeholder="Enter product description...">{{ old('description') }}</textarea>
															@error('description')
																	<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
															@enderror
													</div>
											</div>

											<!-- Stock Information -->
											<div>
													<h3 class="text-lg font-medium text-gray-900 mb-4">Stock Information</h3>
													
													<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
															<!-- Initial Stock -->
															<div>
																	<label for="stock_quantity" class="block text-sm font-medium text-gray-700">Initial Stock Quantity *</label>
																	<input type="number" id="stock_quantity" name="stock_quantity" value="{{ old('stock_quantity', 0) }}" required min="0"
																				 class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('stock_quantity') border-red-300 @enderror"
																				 placeholder="0">
																	@error('stock_quantity')
																			<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
																	@enderror
															</div>

															<!-- Minimum Stock -->
															<div>
																	<label for="minimum_stock" class="block text-sm font-medium text-gray-700">Minimum Stock Level *</label>
																	<input type="number" id="minimum_stock" name="minimum_stock" value="{{ old('minimum_stock', 5) }}" required min="0"
																				 class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('minimum_stock') border-red-300 @enderror"
																				 placeholder="5">
																	@error('minimum_stock')
																			<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
																	@enderror
																	<p class="mt-1 text-sm text-gray-500">Alert when stock falls below this level</p>
															</div>

															<!-- Unit -->
															<div>
																	<label for="unit" class="block text-sm font-medium text-gray-700">Unit</label>
																	<select id="unit" name="unit"
																					class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('unit') border-red-300 @enderror">
																			<option value="pcs" {{ old('unit') == 'pcs' ? 'selected' : '' }}>Pieces (pcs)</option>
																			<option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>Kilograms (kg)</option>
																			<option value="lbs" {{ old('unit') == 'lbs' ? 'selected' : '' }}>Pounds (lbs)</option>
																			<option value="box" {{ old('unit') == 'box' ? 'selected' : '' }}>Box</option>
																			<option value="pack" {{ old('unit') == 'pack' ? 'selected' : '' }}>Pack</option>
																			<option value="set" {{ old('unit') == 'set' ? 'selected' : '' }}>Set</option>
																			<option value="dozen" {{ old('unit') == 'dozen' ? 'selected' : '' }}>Dozen</option>
																			<option value="other" {{ old('unit') == 'other' ? 'selected' : '' }}>Other</option>
																	</select>
																	@error('unit')
																			<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
																	@enderror
															</div>
													</div>
											</div>

											<!-- Form Actions -->
											<div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
													<a href="{{ route('products.index') }}" 
														 class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
															Cancel
													</a>
													<button type="submit" 
																	class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
															Create Product
													</button>
											</div>
									</form>
							</div>
					</div>
			</div>
	</div>

	<!-- Auto-generate SKU Script -->
	<script>
			document.addEventListener('DOMContentLoaded', function() {
					const nameInput = document.getElementById('name');
					const skuInput = document.getElementById('sku');
					
					nameInput.addEventListener('input', function() {
							if (skuInput.value === '') {
									// Generate SKU from product name
									const name = this.value.trim();
									if (name) {
											const sku = 'PRD-' + name.toUpperCase()
													.replace(/[^A-Z0-9]/g, '')
													.substring(0, 6) + 
													'-' + Math.floor(Math.random() * 100).toString().padStart(2, '0');
											skuInput.value = sku;
									}
							}
					});
			});
	</script>
</x-app-layout>