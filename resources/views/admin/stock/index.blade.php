@extends('layouts.admin.app')
@section('content')
    <x-admin.top pageName="Stock">
        @can('create_user')
            <x-admin.page-button icon="add" title="Add stock" :href="route('admin.stock.create')" id="addBtn" />
        @endcan

    </x-admin.top>
    <x-admin.table pageTitle="Stock" :headers="['No', 'Qunatity', 'Action']" />

@endsection

