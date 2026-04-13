@if ($paginator->hasPages())
<nav>
    <ul class="pagination justify-content-center">

        {{-- FIRST --}}
        <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}">
            <a class="page-link" href="{{ $paginator->url(1) }}">First</a>
        </li>

        {{-- PREVIOUS --}}
        <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}">
            <a class="page-link" href="{{ $paginator->previousPageUrl() }}">&laquo;</a>
        </li>

        {{-- PAGE NUMBERS --}}
        {{-- PAGE NUMBERS (LIMIT TO 3) --}}
@php
    $current = $paginator->currentPage();
    $last = $paginator->lastPage();

    $start = max($current - 1, 1);
    $end = min($start + 2, $last);

    // Adjust start if we're near the end
    if ($end - $start < 2) {
        $start = max($end - 2, 1);
    }
@endphp

@for ($page = $start; $page <= $end; $page++)
    <li class="page-item {{ $page == $current ? 'active' : '' }}">
        <a class="page-link" href="{{ $paginator->url($page) }}">
            {{ $page }}
        </a>
    </li>
@endfor

        {{-- NEXT --}}
        <li class="page-item {{ !$paginator->hasMorePages() ? 'disabled' : '' }}">
            <a class="page-link" href="{{ $paginator->nextPageUrl() }}">&raquo;</a>
        </li>

        {{-- LAST --}}
        <li class="page-item {{ !$paginator->hasMorePages() ? 'disabled' : '' }}">
            <a class="page-link" href="{{ $paginator->url($paginator->lastPage()) }}">Last</a>
        </li>

    </ul>
</nav>
@endif