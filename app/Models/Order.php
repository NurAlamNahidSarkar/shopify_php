<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Session;
class Order extends Model
{
    use HasFactory;
    public static $order, $product;

    public static function newOrder($request, $customer)
    {
        self::$order = new Order();
        self::$order->customer_id       = $customer->id;
        self::$order->order_total       = Session::get('totalPayable');
        self::$order->tax_total         = Session::get('tax');
        self::$order->shipping_total    = Session::get('shipping');
        self::$order->order_date        = date('Y-m-d');
        self::$order->order_timestamp   = strtotime(date('Y-m-d'));
        self::$order->payment_type      = $request->payment_method;
        self::$order->delivery_address  = $request->address;
        self::$order->save();
        return self::$order;
    }

    public static function updateOrder($request, $id)
    {
        self::$order            = Order::find($id);
        self::$order->order_status     = $request->order_status;
        self::$order->payment_status   = $request->order_status;
        self::$order->delivery_status  = $request->order_status;
        if ($request->order_status == 'Complete')
        {
            self::$order->payment_date          = date('Y-m-d');
            self::$order->payment_timestamp     = strtotime(date('Y-m-d'));
            self::$order->delivery_date         = date('Y-m-d');
            self::$order->delivery_timestamp    = strtotime(date('Y-m-d'));
            self::$order->payment_amount        = self::$order->order_total;

            foreach (self::$order->orderDetails as $orderDetail)
            {
                self::$product                  = Product::find($orderDetail->product_id);
                self::$product->stock_amount    = self::$product->stock_amount -  $orderDetail->product_qty;
                self::$product->sales_count     = self::$product->sales_count + 1;
                self::$product->save();
            }
        }
        self::$order->save();
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }
}
