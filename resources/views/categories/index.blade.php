<x-app-layout>
	<x-slot name="header">
			<div class="flex justify-between items-center">
					<h2 class="font-semibold text-xl text-gray-800 leading-tight">
							{{ __('Categories Management') }}
					</h2>
					<a href="{{ route('categories.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
							Add New Category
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

					<!-- Stats Cards -->
					<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
									<div class="p-6">
											<div class="flex items-center">
													<div class="p-3 rounded-full bg-blue-100 text-blue-600">
															<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
															</svg>
													</div>
													<div class="ml-4">
															<p class="text-sm font-medium text-gray-600">Total Categories</p>
															<p class="text-2xl font-bold text-gray-900">{{ $categories->total() }}</p>
													</div>
											</div>
									</div>
							</div>

							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
									<div class="p-6">
											<div class="flex items-center">
													<div class="p-3 rounded-full bg-green-100 text-green-600">
															<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"></path>
															</svg>
													</div>
													<div class="ml-4">
															<p class="text-sm font-medium text-gray-600">Products in Categories</p>
															<p class="text-2xl font-bold text-gray-900">{{ $categories->sum('products_count') }}</p>
													</div>
											</div>
									</div>
							</div>

							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
									<div class="p-6">
											<div class="flex items-center">
													<div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
															<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																	<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
															</svg>
													</div>
													<div class="ml-4">
															<p class="text-sm font-medium text-gray-600">Empty Categories</p>
															<p class="text-2xl font-bold text-gray-900">{{ $categories->where('products_count', 0)->count() }}</p>
													</div>
											</div>
									</div>
							</div>
					</div>

					<!-- Search & Filter -->
					<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
							<div class="p-6">
									<form method="GET" action="{{ route('categories.index') }}" class="flex flex-col md:flex-row gap-4">
											<div class="flex-1">
													<input type="text" name="search" value="{{ request('search') }}" 
																 placeholder="Search categories by name or description..." 
																 class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
											</div>
											<div class="flex gap-2">
													<button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
															Search
													</button>
													<a href="{{ route('categories.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
															Clear
													</a>
											</div>
									</form>
							</div>
					</div>

					<!-- Categories Table -->
					<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
							<div class="p-6">
									@if($categories->count() > 0)
											<div class="overflow-x-auto">
													<table class="min-w-full table-auto">
															<thead>
																	<tr class="bg-gray-50">
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Products Count</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
																			<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
																	</tr>
															</thead>
															<tbody class="bg-white divide-y divide-gray-200">
																	@foreach($categories as $category)
																			<tr class="hover:bg-gray-50">
																					<td class="px-6 py-4 whitespace-nowrap">
																							<div class="flex items-center">
																									<div class="flex-shrink-0 h-10 w-10">
																											<div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
																													<svg class="h-6 w-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																															<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
																													</svg>
																											</div>
																									</div>
																									<div class="ml-4">
																											<div class="text-sm font-medium text-gray-900">{{ $category->name }}</div>
																											<div class="text-sm text-gray-500">{{ Str::limit($category->description, 50) ?: 'No description' }}</div>
																									</div>
																							</div>
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap">
																							<div class="flex items-center">
																									<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $category->products_count > 0 ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
																											{{ $category->products_count }} products
																									</span>
																							</div>
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
																							{{ $category->created_at->format('M d, Y') }}
																					</td>
																					<td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
																							<div class="flex space-x-2">
																									<a href="{{ route('categories.show', $category) }}" class="text-blue-600 hover:text-blue-900">View</a>
																									<a href="{{ route('categories.edit', $category) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
																									@if($category->products_count == 0)
																											<form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this category?')">
																													@csrf
																													@method('DELETE')
																													<button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
																											</form>
																									@else
																											<span class="text-gray-400 cursor-not-allowed" title="Cannot delete category with products">Delete</span>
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
													{{ $categories->appends(request()->query())->links() }}
											</div>
									@else
											<div class="text-center py-12">
													<svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
															<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
													</svg>
													<h3 class="mt-2 text-sm font-medium text-gray-900">No categories found</h3>
													<p class="mt-1 text-sm text-gray-500">Get started by creating a new category.</p>
													<div class="mt-6">
															<a href="{{ route('categories.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
																	<svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
																			<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
																	</svg>
																	Add Category
															</a>
													</div>
											</div>
									@endif
							</div>
					</div>
			</div>
	</div>
</x-app-layout>