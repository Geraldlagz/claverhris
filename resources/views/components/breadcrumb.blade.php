@if(isset($breadcrumbs))
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">

        <li class="breadcrumb-item">
            <a href="{{ url('/') }}">
                <i class="bi bi-house"></i> Home
            </a>
        </li>

        @foreach($breadcrumbs as $breadcrumb)

            @if(isset($breadcrumb['url']))
                <li class="breadcrumb-item">
                    <a href="{{ $breadcrumb['url'] }}">
                        {{ $breadcrumb['label'] }}
                    </a>
                </li>
            @else
                <li class="breadcrumb-item active">
                    {{ $breadcrumb['label'] }}
                </li>
            @endif

        @endforeach

    </ol>
</nav>
@endif