@props([
    'label',
    'url' => 'javascript: void(0)',
    'icon' => null,
    'badge' => null,
    'items' => []
])
<li>
    <a href="{{ $url }}" @class(['waves-effect', 'has-arrow' => count($items)])>
        <i class="{{ $icon }}"></i>
        @if ($badge !== null)
            <span class="badge rounded-pill bg-info float-end">{{ $badge }}</span>
        @endif
        <span>{{ $label }}</span>
    </a>
    @if (count($items))
        <ul class="sub-menu" aria-expanded="false">
            @foreach ($items as $item)
                @can($item['permission'])
                    <li><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
                @endcan
            @endforeach
        </ul>
    @endif
</li>
