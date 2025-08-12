@props([
    'label',
    'for' => null,
    'required' => true,
    'isType' => 'input',
    'isLabel' => true,
    'column' => null,
    'question' => null,
])

@php
    $htmlFor = $for != null ? $for : $label;
    $attr    = $attributes->merge(['type' => 'text', 'class' => 'form-control rounded-0 py-2', 'name' => $htmlFor, 'id' => $htmlFor]);
@endphp

<div @class(['mb-3', $column => $column != null])>

    @if ($isLabel)
        <label for="{{ $htmlFor }}" class="fw-medium text-uppercase form-label">
            {{ ucfirst(str_replace('_', ' ', $label)) }}
            @if ($required)
                <span class="text-primary">*</span>
            @endif

            @if ($question != null)
                <span style="cursor: help" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-html="true" title="<div>{!! $question !!}</div>">
                    <i class="uil uil-question-circle"></i>
                </span>
            @endif

        </label>
    @endif

    @if ($isType === 'input')
        <input {{ $attr }} @required($required ? true : false) />
    @elseif($isType === 'textarea')
        <textarea {{ $attr }} @required($required ? true : false)>{{ $slot }}</textarea>
    @elseif($isType === 'select')
        <select {{ $attr }} @required($required ? true : false)>
            {{ $slot }}
        </select>
    @else
        {{ $slot }}
    @endif
    <div class="invalid-feedback" id="invalid_{{ $htmlFor }}"></div>
</div>
