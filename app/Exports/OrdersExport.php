<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class OrdersExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        // Export only new/unread orders
        return Order::join('users', 'orders.user_id', '=', 'users.id')->get([
            'orders.id',
            'orders.user_id',
            'users.name as user_name',
            'users.email as user_email',
            'orders.shipping_address',
            'orders.status',
            'orders.total_amount',
            'orders.created_at',
        ]);
    }

    public function headings(): array
    {
        return [
            'ID',
            'User ID',
            'User Name',
            'User Email',
            'Shipping Address',
            'Status',
            'Total Amount',
            'Created At',
        ];
    }

    public function map($order): array
{
    return [
        $order->id,
        $order->user_id,
        $order->user->name ?? 'N/A',
        $order->user->email ?? 'N/A',
        $order->shipping_address,
        $order->status,
        number_format($order->total_amount, 0, '.', ',') . ' DZ', // 👉 formatted with separator
        $order->created_at->format('Y-m-d H:i:s'),
    ];
}
}
