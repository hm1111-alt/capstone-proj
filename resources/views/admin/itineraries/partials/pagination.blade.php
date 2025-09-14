@php
    $current = $itineraries->currentPage();
    $last = $itineraries->lastPage();
    $maxLinks = 10; // max number of page links

    $half = floor($maxLinks / 2);
    $start = max($current - $half, 1);
    $end = min($start + $maxLinks - 1, $last);

    // Adjust start if end is at the last page
    $start = max($end - $maxLinks + 1, 1);
@endphp


@if ($itineraries->onFirstPage())
    <span class="disabled">Prev</span>
@else
    <a href="{{ $itineraries->previousPageUrl() }}">Prev</a>
@endif

@for ($page = $start; $page <= $end; $page++)
    @if ($page == $current)
        <span class="active">{{ $page }}</span>
    @else
        <a href="{{ $itineraries->url($page) }}">{{ $page }}</a>
    @endif
@endfor

@if ($itineraries->hasMorePages())
    <a href="{{ $itineraries->nextPageUrl() }}">Next</a>
@else
    <span class="disabled">Next</span>
@endif
