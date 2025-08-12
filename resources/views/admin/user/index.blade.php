@extends('layouts.admin.app')
@section('title', 'User')

@section('content')
    <x-admin.top pageName="User">
        @can('create_user')
            <x-admin.page-button icon="add" title="Add User" :href="route('admin.user.create')" id="addBtn" />
        @endcan
    </x-admin.top>
    <x-admin.table pageTitle="User" :headers="['ID','Image','Role','Name','Email','Actions']" />
@endsection
