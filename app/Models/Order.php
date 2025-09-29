<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = "orders";
    protected $fillable = [
        'user_id',
        'status',          
        'total_amount',
        'item_count',
        'shipping_address',
        'is_read',
    ];

     public function user()
{
    return $this->belongsTo(User::class);
}
public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    

   public static function getStatuses()
    {
        return ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
    }
}
