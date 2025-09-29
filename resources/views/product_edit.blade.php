@extends('layouts.app')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gray-900">
        <div class="w-full max-w-lg bg-gray-800 p-8 rounded-2xl shadow-lg">
            <h2 class="text-2xl font-bold text-center text-white mb-6">✏️ Edit Product</h2>

            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Name -->
                <div class="mb-4">
                    <label class="block text-gray-300 mb-1">Name</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}"
                        class="w-full border border-gray-600 rounded-lg px-3 py-2 bg-gray-700 text-white focus:ring-2 focus:ring-blue-500"
                        required>
                </div>

                <!-- Price -->
                <div class="mb-4">
                    <label class="block text-gray-300 mb-1">Price</label>
                    <input type="number" name="price" step="0.01" value="{{ old('price', $product->price) }}"
                        class="w-full border border-gray-600 rounded-lg px-3 py-2 bg-gray-700 text-white focus:ring-2 focus:ring-blue-500"
                        required>
                </div>

                <!-- Stock -->
                <div class="mb-4">
                    <label class="block text-gray-300 mb-1">Stock</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
                        class="w-full border border-gray-600 rounded-lg px-3 py-2 bg-gray-700 text-white focus:ring-2 focus:ring-blue-500"
                        required>
                </div>

                <!-- Type -->
                <div class="mb-4">
                    <label class="block text-gray-300 mb-1">Type</label>
                    <input type="text" name="type" value="{{ old('type', $product->type) }}"
                        class="w-full border border-gray-600 rounded-lg px-3 py-2 bg-gray-700 text-white focus:ring-2 focus:ring-blue-500"
                        required>
                </div>

                <!-- Image -->
                <div class="mb-6">
                    <label class="block text-gray-300 mb-1">Image URL</label>
                    <input type="url" name="image" value="{{ old('image', $product->image) }}"
                        class="w-full border border-gray-600 rounded-lg px-3 py-2 bg-gray-700 text-white focus:ring-2 focus:ring-blue-500"
                        placeholder="https://example.com/image.jpg">

                    @if($product->image)
                        <img src="{{ $product->image }}" alt="Current Image"
                            class="mt-3 h-32 rounded-lg mx-auto border border-gray-600 shadow-md">
                    @endif
                </div>

                <!-- Buttons -->
                <div class="flex justify-between">
                    <a href="{{ route('products.index') }}"
                        class="bg-gray-600 hover:bg-gray-500 text-white px-4 py-2 rounded-lg transition">
                        Cancel
                    </a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white px-6 py-2 rounded-lg transition">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection