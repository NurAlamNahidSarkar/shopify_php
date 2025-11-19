<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use App\Mail\OrderConfirmationMail;
use Session;
use Cart;
use Mail;

class CheckoutController extends Controller
{
    private $customer, $order, $orderDetail, $data;

    public function index()
    {
        return view('website.checkout.index');
    }

    public function confirmOrder(Request $request)
    {
        if (Session::get('customer_id'))
        {
            $this->customer = Customer::find(Session::get('customer_id'));
        }
        else
        {
            $this->customer = Customer::newCustomer($request);
            Session::put('customer_id', $this->customer->id);
            Session::put('customer_name', $this->customer->name);
            Session::put('customer_email', $this->customer->email);
            Session::put('customer_mobile', $this->customer->mobile);
        }

        if ($request->payment_method == 1)
        {
            $this->order = Order::newOrder($request, $this->customer);
            OrderDetail::newOrderDetail($this->order);

            foreach (Cart::getContent() as $item)
            {
                Cart::remove($item->id);
            }

            Session::forget('totalPayable');
            Session::forget('tax');
            Session::forget('shipping');

            /* === send Mail == */
            $this->data = [
                'message' => 'Welcome '.$this->customer->name.'. Congratulation for your. you can track your order by login your account with bellow credential..',
                'login_url' => 'http://localhost/ecom-batch4/public/customer-login',
                'user_name' => $this->customer->email,
                'password' => $this->customer->mobile
            ];
            Mail::to($this->customer->email)->send(new OrderConfirmationMail($this->data));
            /* === send Mail == */


            return redirect('/complete-order')->with('message', 'Congratulation your order submit successfully. Please wait, we will contact with you soon.');
        }
        else
        {
            return view('exampleHosted', [
                'customer' => $this->customer,
                'address' => $request->address,
                'cart_products' => Cart::getContent()
            ]);
        }


    }

    public function completeOrder()
    {
        return view('website.checkout.complete-order');
    }
}
