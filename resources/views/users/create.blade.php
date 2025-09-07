<x-app-layout>
	<x-slot name="header">
			<h2 class="font-semibold text-xl text-gray-800 leading-tight">
					{{ __('Buat Akun Admin Baru') }}
			</h2>
	</x-slot>

	<div class="py-12 max-w-lg mx-auto">
			<form method="POST" action="{{ route('users.store') }}" class="bg-white p-6 rounded shadow">
					@csrf
					<div class="mb-4">
							<label class="block text-gray-700">Nama</label>
							<input type="text" name="name" class="form-input w-full" required>
					</div>
					<div class="mb-4">
							<label class="block text-gray-700">Email</label>
							<input type="email" name="email" class="form-input w-full" required>
					</div>
					<div class="mb-4">
							<label class="block text-gray-700">Password</label>
							<input type="password" name="password" class="form-input w-full" required>
					</div>
					<div class="mb-4">
							<label class="block text-gray-700">Role</label>
							<select name="role" class="form-select w-full">
									<option value="admin">Admin</option>
									<option value="user">User Biasa</option>
							</select>
					</div>
					<button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Buat Akun</button>
			</form>
	</div>
</x-app-layout>