@extends('layouts.app') {{-- Assuming you have an admin layout --}}

@section('title', 'Products List')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <div class="flex justify-between items-center mb-6">
            <div class="flex justify-center items-center py-8">
                <h2 class="text-3xl font-bold text-gray-800 border-b-4 border-blue-600 pb-2">
                    Product List
                </h2>
            </div>
            <button onclick="openModal()"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded shadow">
                + Add New Product
            </button>
        </div>


        @if($products->isEmpty())
            <p class="text-gray-500">No products found.</p>
        @else
                <div class="flex flex-wrap justify-center gap-8 max-w-7xl mx-auto">
                    @foreach($products as $product)
                        <div
                            class="relative bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition w-80 flex flex-col">
                            <!-- Category badge -->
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


                            <!-- Image wrapper -->
                            <div class="w-full h-64 flex items-center justify-center bg-gray-100">
                                <img src="{{ $product->image ?? 'https://via.placeholder.com/400x300?text=No+Image' }}"
                                    alt="{{ $product->name }}" class="max-h-full max-w-full object-contain">
                            </div>


                            <!-- Product info -->
                            <div class="p-4 text-center flex flex-col justify-between flex-grow">
                                <h2 class="text-xl font-bold text-gray-800">{{ $product->name }}</h2>

                                <div class="mt-3">
                                    <p class="text-gray-600 text-lg font-semibold"><span class="text-green-800 font-bold">DZ</span>
                                        {{ number_format($product->price, 2) }}</p>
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
                    @endforeach
                </div>

            </div>
        @endif


    <div class="flex flex-col items-center space-y-2 mb-4">
        <!-- Import -->
        <form action="{{ route('products.import') }}" method="POST" enctype="multipart/form-data" class="flex space-x-2">
            @csrf
            <input type="file" name="file" class="border p-2 rounded">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Import</button>
        </form>
    </div>
    </div>
    <!-- Modal -->
    <div id="productModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative"> <!-- Close --> <button
                onclick="closeModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">&times;</button>
            <h2 class="text-xl font-bold mb-4">Add New Product</h2>
            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700">Name</label>
                    <input type="text" name="name" class="w-full border rounded px-3 py-2" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Price</label>
                    <input type="number" name="price" step="0.01" class="w-full border rounded px-3 py-2" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Stock</label>
                    <input type="number" name="stock" class="w-full border rounded px-3 py-2" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Type</label>
                    <input type="text" name="type" class="w-full border rounded px-3 py-2" required>
                </div>


                <!-- OR image URL -->
                <div class="mb-4">
                    <label class="block text-gray-700">Image URL</label>
                    <input type="url" name="image" placeholder="https://example.com/image.jpg"
                        class="w-full border rounded px-3 py-2">
                </div>

                <div class="flex justify-end">
                    <button type="button" onclick="closeModal()"
                        class="mr-2 bg-gray-400 text-white px-4 py-2 rounded">Cancel</button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Save</button>
                </div>
            </form>
        </div>
    </div>


    <!-- JS -->
    <script>
        function openModal() {
            document.getElementById('productModal').classList.remove('hidden');
        }
        function closeModal() {
            document.getElementById('productModal').classList.add('hidden');
        }
    </script>

    <div id="deleteModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
            <!-- Close -->
            <button onclick="closeDeleteModal()"
                class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">&times;</button>

            <h2 class="text-xl font-bold mb-4 text-red-600">Confirm Deletion</h2>
            <p class="mb-6">Are you sure you want to delete this product?</p>

            <!-- Delete Form -->
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex justify-end">
                    <button type="button" onclick="closeDeleteModal()"
                        class="mr-2 bg-gray-400 text-white px-4 py-2 rounded">Cancel</button>
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">Delete</button>
                </div>
            </form>
        </div>


        <script>
            function openDeleteModal(productId) {
                // Set the form action dynamically
                let form = document.getElementById('deleteForm');
                form.action = '/products/' + productId;

                // Show modal
                document.getElementById('deleteModal').classList.remove('hidden');
            }

            function closeDeleteModal() {
                document.getElementById('deleteModal').classList.add('hidden');
            }
        </script>
        <!-- Validation Errors Modal -->
        @if ($errors->any())
            <div id="errorModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
                    <button onclick="closeErrorModal()"
                        class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">&times;</button>

                    <h2 class="text-xl font-bold mb-4 text-red-600">Validation Error</h2>

                    <ul class="list-disc list-inside text-sm text-gray-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                    <div class="flex justify-end mt-4">
                        <button onclick="closeErrorModal()" class="bg-gray-400 text-white px-4 py-2 rounded">Close</button>
                    </div>
                </div>
            </div>
        @endif

        <script>
            function closeErrorModal() {
                document.getElementById('errorModal').style.display = 'none';
            }
        </script>



@endsection