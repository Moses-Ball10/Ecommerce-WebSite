<div class="relative bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition w-80 flex flex-col">

    <!-- Category badge -->
    <span class="absolute top-3 left-3 bg-blue-500 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">
        {{ $product->type ?? 'Uncategorized' }}
    </span>

    @if ($product->stock <= 5 && $product->stock > 0)
        <span class="absolute top-3 right-3 bg-orange-700 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">
            Low Stock
        </span>
    @elseif ($product->stock == 0)
        <span class="absolute top-3 right-3 bg-gray-500 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">
            Out of Stock
        </span>
    @elseif ($product->stock > 5 && $product->stock <= 20)
        <span class="absolute top-3 right-3 bg-yellow-500 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">
            Limited Stock
        </span>
    @else
        <span class="absolute top-3 right-3 bg-green-500 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">
            In Stock
        </span>
    @endif

    <!-- Image wrapper -->
    <div class="w-full h-64 flex items-center justify-center bg-gray-100">
        <img src="{{ $product->image ?? 'https://via.placeholder.com/400x300?text=No+Image' }}"
            alt="{{ $product->name }}" class="max-h-full max-w-full object-contain">
    </div>

    <!-- Product info -->
    <div class="p-4 text-center flex flex-col justify-between flex-grow">
        <h2 class="text-xl font-bold text-gray-800">{{ $product->name }}</h2>

        <div class="mt-3">
            <p class="text-gray-600 text-lg font-semibold">
                <span class="text-green-800 font-bold">DZ</span>
                {{ number_format($product->price, 2) }}
            </p>
            <p class="text-gray-500 mt-1">Stock: {{ $product->stock }}</p>
        </div>

        <div class="flex justify-center space-x-3 mt-4">
            <!-- Edit button -->
            <a href="{{ route('products.edit', $product->id) }}"
                class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-600 transition flex items-center justify-center">
                Edit
            </a>

            <!-- Delete button -->
            <button type="button" onclick="openDeleteModal({{ $product->id }})"
                class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-600 transition flex items-center justify-center">
                Delete
            </button>
        </div>
    </div>
</div>