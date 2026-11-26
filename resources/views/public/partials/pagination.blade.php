@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="page-item disabled"><span class="page-link">&laquo;</span></span>
        @else
            <a class="page-item" href="{{ $paginator->previousPageUrl() }}" rel="prev"><span class="page-link">&laquo;</span></a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="page-item disabled"><span class="page-link">{{ $element }}</span></span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="page-item active"><span class="page-link">{{ $page }}</span></span>
                    @else
                        <a class="page-item" href="{{ $url }}"><span class="page-link">{{ $page }}</span></a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="page-item" href="{{ $paginator->nextPageUrl() }}" rel="next"><span class="page-link">&raquo;</span></a>
        @else
            <span class="page-item disabled"><span class="page-link">&raquo;</span></span>
        @endif
    </nav>
@endif
