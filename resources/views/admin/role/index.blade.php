@extends('layouts.admin.app')
@section('title', 'Role')
@section('content')
    <x-admin.top pageName="Role">
        @can('create_user')
            <x-admin.page-button icon="add" title="Add role" :href="route('admin.role.create')" />
        @endcan
    </x-admin.top>
    <x-admin.table pageTitle="Role" :headers="['ID', 'Name', 'Permissions', 'Action']" />
@endsection
