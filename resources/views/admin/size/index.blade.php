@extends('layouts.admin.app')
@section('content')
    <x-admin.top pageName="Size">
        {{-- <a href="{{ route('admin.size.create') }}" class="btn btn-success">Add Size</a> --}}

        <a href="{{ route('admin.size.create') }}" class="btn btn-success" id="addBtn">Add size</a>
        <!-- sample modal content -->
    </x-admin.top>

    <x-admin.table pageTitle="Size" :headers="['No', 'Name', 'Action']" />

    {{-- <x-admin.confirmation /> --}}
@endsection
