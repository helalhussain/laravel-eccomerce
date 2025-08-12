<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\Admin;
use App\Models\Role;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     */
    public function index()
    {
        $this->authorize('show_user');
        if(request()->ajax()) {
            $admin = Admin::query()->with('role:id,name');
            return $this->datatableInitilize($admin)->toJson();
        }
        return view('admin.user.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     */
    public function create()
    {
        $this->authorize('create_user');
        $roles = Role::orderBy('name', 'DESC')->get(['id', 'name']);
        return view('admin.user.form', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\Admin\UserRequest  $request
     */
    public function store(UserRequest $request)
    {
        $this->authorize('create_user');
        $request->saved();
        return response()->json(['message' => translate('added_message', ['text' => 'user'])]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Admin  $user
     */
    public function edit(Admin $user)
    {
        $this->authorize('edit_user');
        $roles = Role::orderBy('name', 'DESC')->get(['id', 'name']);
        return view('admin.user.form', compact('roles', 'user'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\Admin\UserRequest  $request
     * @param  \App\Models\Admin  $user
     */
    public function update(UserRequest $request, Admin $user)
    {
        $this->authorize('edit_user');
        $request->saved($user);
        return response()->json(['message' => translate('updated_message', ['text' => 'User'])]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Admin  $user
     */
    public function destroy(Admin $user)
    {
        $this->authorize('delete_user');
        $user->delete();
        return response()->json(['message' => translate('deleted_message', ['text' => 'User'])]);
    }
}
