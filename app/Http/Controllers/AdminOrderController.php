<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use PDF;

class AdminOrderController extends Controller
{
    private $order, $product;

    public function manage()
    {
        return view('admin.order.manage', [
            'orders' => Order::orderBy('id', 'desc')->get(),
        ]);
    }

    public function orderDetail($id)
    {
        return view('admin.order.detail', [
            'order' => Order::find($id),
        ]);
    }

    public function orderInvoice($id)
    {
        return view('admin.order.view-invoice', [
            'order' => Order::find($id),
        ]);
    }

    public function downloadInvoice($id)
    {
        $pdf = PDF::loadView('admin.order.download-invoice',  [
            'order' => Order::find($id),
        ]);
        return $pdf->stream('invoice.pdf');
    }

    public function edit($id)
    {
        return view('admin.order.edit', [
            'order' => Order::find($id),
        ]);
    }

    public function update(Request $request, $id)
    {
        Order::updateOrder($request, $id);
        return redirect('/admin/order-manage')->with('message', 'Order info update successfully.');
    }

    public function delete($id)
    {
        $this->order = Order::find($id);
        $this->order->delete();

        foreach ($this->order->orderDetails as $orderDetail)
        {
            $orderDetail->delete();
        }
        return redirect('/admin/order-manage')->with('message', 'Order info delete successfully.');
    }
}
