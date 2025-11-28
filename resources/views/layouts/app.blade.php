<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inventory System') - Inventory Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-6">
                <h1 class="text-2xl font-bold">📦 Inventory System</h1>
                @auth
                    <a href="{{ route('dashboard') }}" class="hover:text-blue-200">Dashboard</a>
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('products.index') }}" class="hover:text-blue-200">Products</a>
                        <a href="{{ route('categories.index') }}" class="hover:text-blue-200">Categories</a>
                        <a href="{{ route('reports.index') }}" class="hover:text-blue-200">📊 Laporan</a>
                        <a href="{{ route('labels.print') }}" class="hover:text-blue-200">🏷️ Label</a>
                    @endif
                    @if(auth()->user()->role === 'cashier')
                        <a href="{{ route('outstock.create') }}" class="hover:text-blue-200">📤 Catat Barang Keluar</a>
                    @endif
                    @if(in_array(auth()->user()->role, ['cashier', 'gudang', 'admin']))
                        <a href="{{ route('transactions.scan') }}" class="hover:text-blue-200">📱 Scan</a>
                    @endif
                @endauth
            </div>

            <div class="flex items-center space-x-4">
                @guest
                    <a href="{{ route('login') }}" class="bg-white text-blue-600 px-3 py-1 rounded">Login</a>
                @else
                    <div class="text-sm text-white">
                        <div>{{ auth()->user()->name }}</div>
                        <div class="text-xs text-blue-200">{{ ucfirst(auth()->user()->role) }}</div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-white text-blue-600 px-3 py-1 rounded">Logout</button>
                    </form>
                @endguest
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <strong>Error:</strong>
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>

    <footer class="bg-gray-800 text-white text-center py-4 mt-8">
        <p>&copy; 2025 Inventory Management System. All rights reserved.</p>
    </footer>
</body>
</html>
