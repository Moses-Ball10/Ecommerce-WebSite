@extends('layouts.app')
@section('title', 'My Orders')
@section('content')
   <div class="flex justify-center items-center py-8">
    <h2 class="text-3xl font-bold text-gray-800 border-b-4 border-blue-600 pb-2">
        My Orders
    </h2>
</div>

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-md rounded-lg p-6">
            @if($orders->isEmpty())
                <p class="text-gray-500">You have no orders yet.</p>
            @else
                <table class="min-w-full border">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-4 py-2 border">#</th>
                            <th class="px-4 py-2 border">Date</th>
                            <th class="px-4 py-2 border">Items</th>
                            <th class="px-4 py-2 border">Total</th>
                            <th class="px-4 py-2 border">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td class="px-4 py-2 border">{{ $order->id }}</td>
                                <td class="px-4 py-2 border">{{ $order->created_at->format('d M Y') }}</td>
                                <td class="px-4 py-2 border">
                                    <ul class="list-disc pl-5">
                                        @foreach($order->items as $item)
                                            <li>{{ $item->product->name }} (x{{ $item->quantity }})</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="px-4 py-2 border">${{ number_format($order->total_amount, 2) }}</td>
                                <td class="px-4 py-2 border">
                                    <span class="px-2 py-1 rounded 
                                                        @if($order->status === 'pending') bg-yellow-100 text-yellow-800 
                                                        @elseif($order->status === 'delivered') bg-green-200 text-green-800 
                                                        @elseif($order->status === 'cancelled') bg-red-200 text-red-800 
                                                        @elseif($order->status === 'processing' || $order->status === 'shipped') bg-blue-100 text-blue-800
                                                        @else bg-gray-100 text-gray-800
                                                        @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                    @if(strtolower($order->status) === 'pending')
        <form action="{{ route('user.orders.cancel', $order->id) }}" method="POST" class="inline-block ml-2">
            @csrf
            <button type="submit" 
                class="bg-red-500 hover:bg-red-600 text-white text-xs px-2 py-1 rounded">
                Cancel
            </button>
        </form>
    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

@endsection