@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">
        <div class="flex justify-center items-center py-8">
            <h2 class="text-3xl font-bold text-gray-800 border-b-4 border-blue-600 pb-2">
                Dashboard
            </h2>
        </div>

        <div class="flex items-center space-x-4">
            <!-- My Cart Button -->
            <a href="{{ route('cart.index') }}"
                class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                My Cart
            </a>
            <a href="{{ route('myorder.index') }}"
                class="relative bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                My Orders
                @php
                    $statusChangedOrders = \App\Models\Order::where('user_id', auth()->id())
                        ->where('is_status_changed', true)
                        ->count();
                @endphp
                @if ($statusChangedOrders > 0)
                    <span
                        class="absolute ml-2 -top-2 -right-3 bg-red-600 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                        {{ $statusChangedOrders }}
                    </span>

                @endif
            </a>

            <!-- Logout Button -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                    Logout
                </button>
            </form>
        </div>
    </div>


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h3 class="text-lg font-semibold mb-6">Available Products</h3>


            <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap gap-4 mb-6">
                <!-- Search by name -->
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..."
                    class="border rounded px-3 py-2 w-60">

                <!-- Category -->
                <select name="type" class="border rounded px-3 py-2">
                    <option value="">All Categories</option>
                    <option value="Electronics" {{ request('type') == 'Electronics' ? 'selected' : '' }}>Electronics</option>
                    <option value="Clothes" {{ request('type') == 'Clothes' ? 'selected' : '' }}>Clothes</option>
                    <option value="Food" {{ request('type') == 'Food' ? 'selected' : '' }}>Food</option>
                    <option value="Cosmetic" {{ request('type') == 'Cosmetic' ? 'selected' : '' }}>Cosmetic</option>
                    <!-- Add your categories -->
                </select>

                <!-- Price Range -->
                <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min Price"
                    class="border rounded px-3 py-2 w-32">
                <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max Price"
                    class="border rounded px-3 py-2 w-32">

                <!-- Stock Availability -->
                <select name="stock" class="border rounded px-3 py-2">
                    <option value="">All Stock</option>
                    <option value="in" {{ request('stock') == 'in' ? 'selected' : '' }}>In Stock</option>
                    <option value="out" {{ request('stock') == 'out' ? 'selected' : '' }}>Out of Stock</option>
                </select>

                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                    Filter
                </button>
            </form>
        </div>
        @if($products->isEmpty())
            <p class="text-center text-gray-500">No products found.</p>
        @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                    @foreach($products as $product)
                        <div
                            class="relative bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition w-80 mx-auto flex flex-col">
                            <!-- Type badge -->
                            <span
                                class="absolute top-3 left-3 bg-blue-500 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">
                                {{ $product->type ?? 'Uncategorized' }}
                            </span>
                            @if ($product->stock <= 5 && $product->stock > 0)
                                <span
                                    class="absolute top-3 right-3 bg-orange-700 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">
                                    Low Stock
                                </span>
                            @elseif ($product->stock == 0)
                                <span
                                    class="absolute top-3 right-3 bg-gray-500 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">
                                    Out of Stock
                                </span>
                            @elseif ($product->stock > 5 && $product->stock <= 20)
                                <span
                                    class="absolute top-3 right-3 bg-yellow-500 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">
                                    Limited Stock
                                </span>
                            @else
                                <span
                                    class="absolute top-3 right-3 bg-green-500 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">
                                    In Stock
                                </span>
                            @endif

                            <!-- Image -->
                            <div class="w-full h-64 flex items-center justify-center bg-gray-100">
                                <img src="{{ $product->image ?? 'https://via.placeholder.com/400x300?text=No+Image' }}"
                                    alt="{{ $product->name }}" class="max-h-full max-w-full object-contain">
                            </div>

                            <!-- Info -->
                            <div class="p-4 text-center flex flex-col justify-between flex-grow">
                                <h2 class="text-xl font-bold text-gray-800">{{ $product->name }}</h2>

                                <div class="mt-3">
                                    <p class="text-gray-600 text-lg font-semibold">
                                        <span class="text-green-800 font-bold">DZ</span> {{ number_format($product->price, 2) }}
                                    </p>
                                    <p class="text-gray-500 mt-1">Stock: {{ $product->stock }}</p>
                                </div>

                                <!-- Add to Cart -->
                                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-4"
                                    onsubmit="return checkStock({{ $product->stock }})">
                                    @csrf
                                    <button type="submit"
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 w-40 mx-auto rounded-lg text-sm font-medium transition">
                                        Add to Cart
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-6">
                {{ $products->links() }} <!-- Laravel pagination -->
            </div>


        @endif
    </div>
    </div>

    <script>
        function checkStock(stock) {
            if (stock <= 0) {
                alert("❌ Out of Stock!");
                return false; // stop form submission
            }
            return true; // continue if stock available
        }
    </script>
@endsection