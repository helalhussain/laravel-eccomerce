<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Cart;
use App\Models\Wish;

class HomeController extends Controller
{
    public function home()
    {
        $logo = Setting::first();
        $categories = Category::all();
        $setting =Setting::first();
        $popular_categories = Category::latest()->limit(6)->get();
        $new_categories = Category::latest()->limit(6)->get();
        // $products = Product::select("*",DB::category()->groupBy('id'))->get();
        $products = Product::latest()->limit(9)->get();
        // $products = DB::table('products')->get();
        return view('welcome',compact('logo','popular_categories','new_categories','products','setting'));
    }


    public function checkout()
    {
        return view('products.checkout');
    }

    public function cart()
    {
        return view('products.cart');
    }

}
