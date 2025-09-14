@php
    $current = $vehicles->currentPage();
    $last = $vehicles->lastPage();
    $start = max($current - 1, 1);
    $end = min($current + 1, $last);
@endphp

@if ($vehicles->onFirstPage())
    <span class="disabled">Prev</span>
@else
    <a href="{{ $vehicles->previousPageUrl() }}">Prev</a>
@endif

@for ($page = $start; $page <= $end; $page++)
    @if ($page == $current)
        <span class="active">{{ $page }}</span>
    @else
        <a href="{{ $vehicles->url($page) }}">{{ $page }}</a>
    @endif
@endfor

@if ($vehicles->hasMorePages())
    <a href="{{ $vehicles->nextPageUrl() }}">Next</a>
@else
    <span class="disabled">Next</span>
@endif
