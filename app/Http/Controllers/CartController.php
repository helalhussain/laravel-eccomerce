<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use Session;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // if(!request()->ajax()) {
        //     return view('cart');
        // }

        // $is_cart = (bool) request()->get('is_cart');
        // return view('frontend.includes.cart-data', compact('is_cart'));

        // $cart_views = Cart::all();
        $cart_views = session()->get('cart');
        return view('cart',compact('cart_views'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function add_cart(Request $request)
    {
        $product =Product::where('id',$request->product_id)->first();
        $cart = session()->has('cart') ? session()->get('cart') : [];
        $cart[$product->id] = (object) [
            'id' => $product->id,
            'qty'=>$request->qty,
            'category'=>$request->category,
            'size'=>$request->size,
            'fitting'=>$request->fitting
        ];
        session()->put('cart', $cart);

        return response()->json([
            'message' => 'Cart added successfully'
        ]);
    }

    public function destroy(Request $request,$id)
    {
        $cart = session()->get('cart');

        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        // if(count(session()->get('cart')) <= 0) {
        //     session()->forget('discount');
        // }
        return response()->json(['message' => 'Item removed successfully']);
    }
//   public function deleted($id)
//     {
//         $deletecart =Cart::find($id);
//         $deletecart->delete();
//         return redirect()->back();
//     }
}
