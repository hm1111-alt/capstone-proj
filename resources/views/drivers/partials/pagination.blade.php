@php
    $current = $drivers->currentPage();
    $last = $drivers->lastPage();
    $start = max($current - 1, 1);
    $end = min($current + 1, $last);
@endphp

@if ($drivers->onFirstPage())
    <span class="disabled">Prev</span>
@else
    <a href="{{ $drivers->previousPageUrl() }}">Prev</a>
@endif

@for ($page = $start; $page <= $end; $page++)
    @if ($page == $current)
        <span class="active">{{ $page }}</span>
    @else
        <a href="{{ $drivers->url($page) }}">{{ $page }}</a>
    @endif
@endfor

@if ($drivers->hasMorePages())
    <a href="{{ $drivers->nextPageUrl() }}">Next</a>
@else
    <span class="disabled">Next</span>
@endif
