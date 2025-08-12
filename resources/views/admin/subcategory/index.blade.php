@extends('layouts.admin.app')
@section('content')
    <x-admin.top pageName="Sub category">
        {{-- <a href="{{ route('admin.size.create') }}" class="btn btn-success">Add Size</a> --}}
        <a href="{{ route('admin.subcategory.create') }}" class="btn btn-success" id="addBtn">Add sub category</a>
        <!-- sample modal content -->
    </x-admin.top>

    <x-admin.table pageTitle="Sub category" :headers="['No', 'Name', 'Action']" />

    {{-- <x-admin.confirmation /> --}}
@endsection
