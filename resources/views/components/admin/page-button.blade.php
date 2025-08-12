@props(['icon' => null, 'title'])

@php
    $disIcon = match($icon) {
        'add'      => 'dripicons-plus',
        'upload'   => 'fas fa-upload',
        'download' => 'fas fa-download',
        'back'     => 'dripicons-arrow-thin-left',
        'edit'     => 'fas fa-edit',
        'show'     => 'fas fa-eye',
        'delete'   => 'fas fa-trash-alt',
        'reload'   => 'fas fa-refresh',
        'print'    => 'fas fa-print'
    };
    $btnClass = match($icon) {
        'add'      => 'btn-success',
        'upload'   => 'btn-info',
        'download' => 'btn-warning',
        'back'     => 'btn-danger',
        'edit'     => 'btn-warning',
        'show'     => 'btn-warning',
        'delete'   => 'btn-warning',
        'reload'   => 'btn-warning',
        'print'    => 'btn-warning'
    };
@endphp

<a {{ $attributes->merge(['class' => "btn $btnClass", ]) }}>
    @if ($icon != null) <i class="{{ $disIcon }} me-1"></i> @endif
    {{ ucwords($title) }}
</a>
