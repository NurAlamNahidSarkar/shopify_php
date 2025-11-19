<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cart;
class OrderDetail extends Model
{
    use HasFactory;
    public static $orderDetail;

    public static function newOrderDetail($id)
    {
        foreach (Cart::getContent() as $item)
        {
            self::$orderDetail = new OrderDetail();
            self::$orderDetail->order_id = $id;
            self::$orderDetail->product_id = $item->id;
            self::$orderDetail->product_name = $item->name;
            self::$orderDetail->product_price = $item->price;
            self::$orderDetail->product_qty = $item->quantity;
            self::$orderDetail->save();
        }
    }
}
