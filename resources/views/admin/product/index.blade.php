@extends('layouts.admin.app')
@section('content')
    <x-admin.top pageName="Product">
        {{-- <a href="{{ route('admin.size.create') }}" class="btn btn-success">Add Size</a> --}}

        <a href="{{ route('admin.product.create') }}" class="btn btn-success" id="addProductBtn">Add Product</a>

    </x-admin.top>
    <x-admin.table pageTitle="Product" :headers="['No','title','Description','Action']" />

@endsection

