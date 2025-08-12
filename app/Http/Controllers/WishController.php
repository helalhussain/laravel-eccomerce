<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wish;
use App\Models\Product;

class WishController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $wish_views = session()->get('wish');
        return view('wish',compact('wish_views'));
    }
    public function add_wish(Request $request)
    {
        $product =Product::where('id',$request->product_id)->first();
        $wish = session()->has('wish') ? session()->get('wish') : [];
        $wish[$product->id] = (object) [
            'id' => $product->id,
            'qty'=>$request->qty,
            'category'=>$request->category,
            'size'=>$request->size,
            'fitting'=>$request->fitting
        ];
        session()->put('wish', $wish);

        return response()->json([
            'message' => 'Wish added successfully'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
    public function destroy(string $id)
    {
        //
    }
}
