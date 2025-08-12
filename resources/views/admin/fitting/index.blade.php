@extends('layouts.admin.app')
@section('content')
    <x-admin.top pageName="Fitting">
        <a href="{{ route('admin.fitting.create') }}" class="btn btn-success" id="addBtn">Add fitting</a>
    </x-admin.top>

    <x-admin.table pageTitle="Fitting" :headers="['No', 'Name', 'Action']" />
@endsection
