<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmationMail;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Mail;

class HomeController extends Controller
{
    private $categories, $products, $product, $bestSellerProducts;

//    public function sendMail()
//    {
////        Mail::to('arifuzzamanrasel07@gmail.com')->send(new OrderConfirmationMail());
//        $data = [
//            'name' => 'BITM',
//            'city' => 'Dhaka'
//        ];
//        Mail::to('ismailhossain600@gmail.com')->send(new OrderConfirmationMail($data));
//        return 'success';
//    }

    public function index()
    {
        $this->products = Product::where('status', 1)->orderBy('id', 'desc')->take(8)->get();
        $this->bestSellerProducts = Product::orderBy('sales_count', 'desc')->take(3)->get(['id', 'name', 'image', 'selling_price']);
        return view('website.home.index', [
            'products'              => $this->products,
            'best_seller_products'  => $this->bestSellerProducts
        ]);
    }

    public function categoryProduct($id)
    {
        $this->products = Product::where('category_id', $id)->orderBy('id', 'desc')->get();
        return view('website.category.index', ['products' => $this->products]);
    }

    public function subCategoryProduct($id)
    {
        $this->products = Product::where('sub_category_id', $id)->orderBy('id', 'desc')->get();
        return view('website.category.index', ['products' => $this->products]);
    }

    public function productDetail($id)
    {
        $this->product              = Product::find($id);
        $this->product->hit_count   = $this->product->hit_count + 1;
        $this->product->save();
        return view('website.detail.index', ['product' => Product::find($id)]);
    }
}
