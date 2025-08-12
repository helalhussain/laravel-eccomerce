<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Stock;
use App\Models\Product;
use Yajra\DataTables\Facades\DataTables;

class StockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(request()->ajax()){
            return DataTables::eloquent(Stock::query())
            ->addIndexColumn()
            ->addColumn('action', fn () => '')
            ->toJson();
        }

        return view('admin.stock.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

         return view('admin.stock.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:150',
            'quantity' => 'required'
        ]);
        $store = new Stock();
        $store->product_id = $request->name;
        $store->quantity = $request->quantity;
        $store->save();
        return response()->json([
            'message' => 'Stock added successfully'
        ]);


        // $request->validate([
        //     'name'=>'required',
        //     'quantity'=>'required|numeric'
        // ]);
        //    $product = Product::where('title','=',$request->name)->first();
        //     if($product){
        //         // $store = new Stock();
        //         // $store->product_id = $product->id;
        //         // $store->quantity = $request->input('quantity');
        //         // $store->save();
        //         //  return redirect()->route('admin.stock.index')->with('success','Product added successfully');

        //          $data = Stock::insert([
        //             'product_id'=>$product->id,
        //             'quantity'=>$request->quantity
        //         ]);
        //         return response()->json($data);

        //     }else{
        //         return redirect()->route('admin.stock.create')->with('fail','Product not found');
        //     }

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
    public function edit(Stock $stock)
    {
        return view('admin.stock.form',compact('stock'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Stock $stock)
    {

        $request->validate([
            'name' => 'required|max:150',
        ]);
        $stock->update([
                'product_id'=>$request->name,
                'quantity'=>$request->quantity,
        ]);
        return response()->json(['message' => 'Stock updated successful']);
    }
    public function search_product_stock(Request $request){

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Stock $stock)
    {
        $stock->delete();
        return response()->json([
            'message'=>'Stock deleted successful'
        ]);
    }

}
