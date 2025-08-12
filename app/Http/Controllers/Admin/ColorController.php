<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Color;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class ColorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->ajax()) {
            return DataTables::eloquent(Color::query())
                ->addIndexColumn()
                ->addColumn('action', fn () => '')
                ->toJson();
        }
        return view('admin.color.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.color.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:colors|max:150',
            'code' => 'required|unique:colors|max:150'

        ]);
        // $request->saved(Color::query());
        $store = new Color();
        $store->name = $request->name;
        $store->slug = generate_slug($request->name);
        $store->code = $request->code;
        $store->save();

        return response()->json([
            'message' => 'Color added successfully'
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
    public function edit(Color $color)
    {
        return view('admin.color.form', compact('color'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Color $color)
    {
        $request->validate([
            'name' => 'required|unique:colors|max:150',
            'code' => 'required|unique:colors|max:150'

        ]);
        $color->update([
            'name' => $request->name,
            'slug' => generate_slug($request->name),
            'code' => $request->code
        ]);

        //  $request->saved($color);
        return response()->json([
            'message' => 'Color updated successfully'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Color $color)
    {
        $color->delete();
        return response()->json([
            'message'=>'Color deleted successfylly'
        ]);
    }

}
