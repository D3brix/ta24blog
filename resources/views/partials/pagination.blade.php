@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="my-2">

        {{-- Mobile: previous / next only --}}
        <div class="join grid grid-cols-2 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="join-item btn btn-outline btn-disabled" aria-disabled="true">
                    {!! __('pagination.previous') !!}
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="join-item btn btn-outline">
                    {!! __('pagination.previous') !!}
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="join-item btn btn-outline">
                    {!! __('pagination.next') !!}
                </a>
            @else
                <span class="join-item btn btn-outline btn-disabled" aria-disabled="true">
                    {!! __('pagination.next') !!}
                </span>
            @endif
        </div>

        {{-- Desktop: result count + numbered pages --}}
        <div class="hidden sm:flex sm:gap-2 sm:items-center sm:justify-between">

            <p class="text-sm text-base-content/70">
                {!! __('Showing') !!}
                @if ($paginator->firstItem())
                    <span class="font-medium text-base-content">{{ $paginator->firstItem() }}</span>
                    {!! __('to') !!}
                    <span class="font-medium text-base-content">{{ $paginator->lastItem() }}</span>
                @else
                    {{ $paginator->count() }}
                @endif
                {!! __('of') !!}
                <span class="font-medium text-base-content">{{ $paginator->total() }}</span>
                {!! __('results') !!}
            </p>

            <div class="join">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <span class="join-item btn btn-disabled" aria-disabled="true"
                        aria-label="{{ __('pagination.previous') }}">
                        &laquo;
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="join-item btn"
                        aria-label="{{ __('pagination.previous') }}">
                        &laquo;
                    </a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <span class="join-item btn btn-disabled" aria-disabled="true">{{ $element }}</span>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span class="join-item btn btn-active btn-primary" aria-current="page">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" class="join-item btn"
                                    aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="join-item btn"
                        aria-label="{{ __('pagination.next') }}">
                        &raquo;
                    </a>
                @else
                    <span class="join-item btn btn-disabled" aria-disabled="true"
                        aria-label="{{ __('pagination.next') }}">
                        &raquo;
                    </span>
                @endif
            </div>
        </div>
    </nav>
@endif
