<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Fitting;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class FittingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->ajax()) {
            return DataTables::eloquent(Fitting::query())
                ->addIndexColumn()
                ->addColumn('action', fn () => '')
                ->toJson();
        }
        return view('admin.fitting.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.fitting.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:fittings|max:150',
        ]);
        $store = new Fitting();
        $store->name = $request->name;
        $store->slug = generate_slug($request->name);
        $store->save();

        return response()->json([
            'message' => 'Fitting added successfully'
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
    public function edit(Fitting $fitting)
    {
        return view('admin.fitting.form',compact('fitting'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Fitting $fitting)
    {

        $request->validate([
            'name' => 'required|max:150',
        ]);
        $fitting->update([
                'name'=>$request->name,
                'slut'=>generate_slug($request->name)
        ]);
        return response()->json(['message' => 'Fitting updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Fitting $fitting)
    {
        $fitting->delete();
        return response()->json([
            'message'=>'Fitting deleted successfylly'
        ]);
    }
}
