@extends('layouts.admin.app')
@section('content')
    <x-admin.top pageName="Category">
        <a href="{{ route('admin.category.create') }}" class="btn btn-success" id="addBtn">Add category</a>
    </x-admin.top>

    <x-admin.table pageTitle="Category" :headers="['No', 'Image', 'Name', 'Action']" />
@endsection
