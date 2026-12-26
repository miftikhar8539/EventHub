@props(['list'])
@if ($list->hasPages())
    <nav class="pages" aria-label="Pages">
        @if ($list->previousPageUrl())<a class="btn line small" href="{{ $list->previousPageUrl() }}" rel="prev">Previous</a>@else<span></span>@endif
        <span class="num">Page {{ $list->currentPage() }} of {{ $list->lastPage() }}</span>
        @if ($list->nextPageUrl())<a class="btn line small" href="{{ $list->nextPageUrl() }}" rel="next">Next</a>@else<span></span>@endif
    </nav>
@endif
