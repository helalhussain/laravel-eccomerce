<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\SubCategory;
use Yajra\DataTables\Facades\DataTables;

class SubCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(request()->ajax()){
            return DataTables::eloquent(SubCategory::query())
            ->addIndexColumn()
            ->addColumn('action', fn () => '')
            ->toJson();
        }
        return view('admin.subcategory.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.subcategory.form',compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
        ]);
        $store = new SubCategory();
        $store->category_id=$request->category;
        $store->name = $request->name;
        $store->slug = generate_slug($request->name);
        $store->save();
        // SubCategory::insert([
        //     'category_id'=>$request->category,
        //     'name'=>$request->name,
        //     'slug'=>generate_slug($request->name)
        // ]);
        return response()->json([
            'message'=>'Sub category added successfully'
        ]);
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
    public function edit(SubCategory $subCategory)
    {
        return view('admin.subcategory.form',compact($subCategory));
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
    public function destroy(SubCategory $subCategory)
    {
        $subCategory->delete();
        return response()->json([
            'message'=>'Sub category deleted successfylly'
        ]);
    }
}
