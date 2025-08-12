@props(['data' => null, 'name', 'value' => 'slug', 'title'])

<div class="accordion-item">
    <h2 class="accordion-header" id="{{ $name }}One">
        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $name }}" aria-expanded="true" aria-controls="{{ $name }}">
            {{ $title }}
        </button>
    </h2>
    <div id="{{ $name }}" class="accordion-collapse collapse show" aria-labelledby="{{ $name }}One">
        <div class="accordion-body">
            <div class="side-title">
                {{ $slot }}

                @if ($data !== null)
                    @foreach ($data as $item)
                        @php( $for = $name.'['.$item->{$value}.']')
                        <div class="form-check mt-2">
                            <input
                                name="{{ $name }}[]"
                                id="{{ $for }}"
                                value="{{ $item->{$value} }}"
                                type="checkbox"
                                class="form-check-input"
                                @checked(request()->has($name) && in_array($item->{$value}, request()->get($name)) ? true : false)
                            />
                            <label class="form-check-label ms-2 text-muted" for="{{ $for }}">{{ $item->name }}</label>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div><!-- end accordion-item -->
