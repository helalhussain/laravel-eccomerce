@extends('layouts.admin.app')

@section('title', isset($role) ? 'Update Role' : 'Add Role')

@section('content')
    <x-admin.top :pageName="isset($role) ? 'Update Role' : 'Add Role'">
        @can('create_user')
            <x-admin.page-button icon="back" title="Back to role" :href="route('admin.role.index')" />
        @endcan
    </x-admin.top>

    <!-- end page title -->


    <div class="col-xl-8 mx-auto">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">{{ isset($role) ? 'Update Role' : 'Add Role' }}</h4>

                <form id="submit" class="custom-validation" action="{{ isset($role) ? route('admin.role.update', $role->id) : route('admin.role.store') }}" method="post" data-redirect="{{ route('admin.role.index') }}">
                    @csrf
                    @isset($role) @method('PUT') @endisset
                    <div class="row gy-3">
                        <x-admin.form-group label="name" placeholder="Enter role name" :value="$role->name ?? ''" />

                        <div class="col-12 mt-4">
                            <h5>Role Permissions</h5>
                            <!-- Permission table -->
                            <div class="table-responsive">
                                <table class="table table-flush-spacing">
                                    <tbody>
                                        <tr>
                                            <td class="text-nowrap fw-semibold">
                                                Administrator Access
                                                <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top" title="Allows a full access to the system"></i>
                                            </td>
                                            <td>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="selectAll" />
                                                    <label class="form-check-label" for="selectAll"> Select All </label>
                                                </div>
                                            </td>
                                        </tr>
                                        @foreach ($modules as $module)
                                            <tr>
                                                <td class="text-nowrap fw-semibold">{{ $module->name }}</td>
                                                <td>
                                                    <div class="d-flex">
                                                        @foreach ($module->permissions as $permission)
                                                            <div class="form-check me-3 me-lg-5 w-25">
                                                                <input class="form-check-input permission-checkbox" type="checkbox" name="permissions[]" id="permissions_{{ $permission->slug }}" value="{{ $permission->slug }}" @isset($role) @foreach($role->permissions as $rolePermission) @checked($permission->slug == $rolePermission) @endforeach @endisset />
                                                                <label class="form-check-label" for="permissions_{{ $permission->slug }}">{{ $permission->name }}</label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                        <div class="mb-0">
                            <x-admin.submit-button :text="isset($role) ? 'Update':'Submit'" />
                        </div>
                    </div>
                </form>
                <!-- end form -->
            </div>
        </div>
    </div> <!-- end col -->
@endsection
