<div class="pagination">
    @php
        $current = $vehicles->currentPage();
        $last = $vehicles->lastPage();
        $start = 1;
        $end = min(3, $last); // always max 3 pages
    @endphp

    {{-- Previous --}}
    @if ($vehicles->onFirstPage())
        <span class="disabled">Prev</span>
    @else
        <a href="{{ $vehicles->previousPageUrl() }}">Prev</a>
    @endif

    {{-- Page Numbers --}}
    @for ($page = $start; $page <= $end; $page++)
        @if ($page == $current)
            <span class="active">{{ $page }}</span>
        @else
            <a href="{{ $vehicles->url($page) }}">{{ $page }}</a>
        @endif
    @endfor

    {{-- Next --}}
    @if ($vehicles->hasMorePages())
        <a href="{{ $vehicles->nextPageUrl() }}">Next</a>
    @else
        <span class="disabled">Next</span>
    @endif
</div>
