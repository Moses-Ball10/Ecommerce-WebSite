@extends('layouts.app')

@section('title', 'My Cart')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <div class="flex justify-center items-center py-8">
            <h2 class="text-3xl font-bold text-gray-800 border-b-4 border-blue-600 pb-2">
                Checkout
            </h2>
        </div>

        <div class="mb-6 flex justify-end">
            <!-- Checkout Button -->
            @if($cart && $cart->items->count() > 0)
                <form action="{{ route('cart.checkout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded shadow">
                        Checkout
                    </button>
                </form>
            @endif
        </div>


        <div class="bg-white shadow rounded-lg overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">#</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Product
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Price
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Quantity
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Subtotal
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($cart->items ?? [] as $item)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $item->product->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ number_format($item->price, 2) }} DZD
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ $item->quantity }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ number_format($item->price * $item->quantity, 2) }} DZD
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">Your cart is empty.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($cart && $cart->items->count() > 0)
            <div class="mt-6 flex justify-end">
                <div class="text-right">
                    <p class="text-lg font-semibold text-gray-800">
                        Total: {{ number_format($cart->items->sum(fn($i) => $i->price * $i->quantity), 2) }} DZD
                    </p>
                </div>
            </div>
        @endif
    </div>
@endsection