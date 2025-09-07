<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome | Inventory App</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">
    <div class="text-center">
        <h1 class="text-4xl font-bold text-blue-700 mb-4">Welcome di Satwiga Warehouse</h1>
        <p class="text-gray-700 mb-8">Silakan <a href="{{ route('login') }}" class="text-blue-500 underline">login</a> untuk melanjutkan.</p>
        <a href="{{ route('login') }}" class="bg-blue-600 text-white px-6 py-2 rounded shadow hover:bg-blue-700">Login</a>
    </div>
</body>
</html>