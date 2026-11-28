@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}">

        <div class="flex gap-2 items-center justify-between sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center h-8 px-3 text-[12px] font-medium text-[#85858b] bg-[#141415] border border-white/[0.08] cursor-not-allowed rounded-lg opacity-50">
                    {!! __('pagination.previous') !!}
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center h-8 px-3 text-[12px] font-medium text-[#ededed] bg-[#141415] border border-white/[0.08] rounded-lg hover:bg-[#232325] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f59e0b]/60 transition-colors duration-150">
                    {!! __('pagination.previous') !!}
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center h-8 px-3 text-[12px] font-medium text-[#ededed] bg-[#141415] border border-white/[0.08] rounded-lg hover:bg-[#232325] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f59e0b]/60 transition-colors duration-150">
                    {!! __('pagination.next') !!}
                </a>
            @else
                <span class="inline-flex items-center h-8 px-3 text-[12px] font-medium text-[#85858b] bg-[#141415] border border-white/[0.08] cursor-not-allowed rounded-lg opacity-50">
                    {!! __('pagination.next') !!}
                </span>
            @endif
        </div>

        <div class="hidden sm:flex-1 sm:flex sm:gap-3 sm:items-center sm:justify-between">
            <div>
                <p class="text-[12px] text-[#85858b] font-mono tabular-nums">
                    {!! __('Showing') !!}
                    @if ($paginator->firstItem())
                        <span class="text-[#ededed]">{{ $paginator->firstItem() }}</span>
                        {!! __('to') !!}
                        <span class="text-[#ededed]">{{ $paginator->lastItem() }}</span>
                    @else
                        {{ $paginator->count() }}
                    @endif
                    {!! __('of') !!}
                    <span class="text-[#ededed]">{{ $paginator->total() }}</span>
                    {!! __('results') !!}
                </p>
            </div>

            <div>
                <span class="inline-flex items-center gap-1 rtl:flex-row-reverse font-mono tabular-nums">

                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                            <span class="inline-flex items-center justify-center w-8 h-8 text-[#85858b] bg-[#141415] border border-white/[0.08] cursor-not-allowed rounded-lg opacity-50" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path d="m15 18-6-6 6-6" />
                                </svg>
                            </span>
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center justify-center w-8 h-8 text-[#a1a1a6] bg-[#141415] border border-white/[0.08] rounded-lg hover:bg-[#232325] hover:text-[#ededed] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f59e0b]/60 transition-colors duration-150" aria-label="{{ __('pagination.previous') }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                        </a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <span aria-disabled="true">
                                <span class="inline-flex items-center justify-center h-8 px-2 text-[12px] text-[#85858b] cursor-default">{{ $element }}</span>
                            </span>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page">
                                        <span class="inline-flex items-center justify-center min-w-8 h-8 px-2.5 text-[12px] font-medium text-[#141415] bg-[#ededed] rounded-lg cursor-default">{{ $page }}</span>
                                    </span>
                                @else
                                    <a href="{{ $url }}" class="inline-flex items-center justify-center min-w-8 h-8 px-2.5 text-[12px] font-medium text-[#a1a1a6] bg-[#141415] border border-white/[0.08] rounded-lg hover:bg-[#232325] hover:text-[#ededed] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f59e0b]/60 transition-colors duration-150" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center justify-center w-8 h-8 text-[#a1a1a6] bg-[#141415] border border-white/[0.08] rounded-lg hover:bg-[#232325] hover:text-[#ededed] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f59e0b]/60 transition-colors duration-150" aria-label="{{ __('pagination.next') }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </a>
                    @else
                        <span aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                            <span class="inline-flex items-center justify-center w-8 h-8 text-[#85858b] bg-[#141415] border border-white/[0.08] cursor-not-allowed rounded-lg opacity-50" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </span>
                        </span>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif
