@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-between gap-4">
        <div class="flex flex-1 justify-between sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="relative inline-flex items-center rounded-xl border border-white/10 bg-[#121216] px-4 py-2 text-sm font-medium text-[#6B7280]">
                    &laquo; Trước
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="cinema-pill relative inline-flex items-center rounded-xl px-4 py-2 text-sm font-medium">
                    &laquo; Trước
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="cinema-pill relative ml-3 inline-flex items-center rounded-xl px-4 py-2 text-sm font-medium">
                    Sau &raquo;
                </a>
            @else
                <span class="relative ml-3 inline-flex items-center rounded-xl border border-white/10 bg-[#121216] px-4 py-2 text-sm font-medium text-[#6B7280]">
                    Sau &raquo;
                </span>
            @endif
        </div>

        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
            <div>
                <p class="text-xs text-[#9CA3AF]">
                    Hiển thị
                    @if ($paginator->firstItem())
                        <span class="font-semibold text-[#F5F7FA]">{{ $paginator->firstItem() }}</span>
                        –
                        <span class="font-semibold text-[#F5F7FA]">{{ $paginator->lastItem() }}</span>
                    @else
                        {{ $paginator->count() }}
                    @endif
                    / <span class="font-semibold text-[#F5F7FA]">{{ $paginator->total() }}</span> kết quả
                </p>
            </div>

            <div>
                <span class="relative z-0 inline-flex items-center gap-1 rounded-2xl border border-white/10 bg-[#121216] p-1 shadow-lg shadow-black/30">
                    @if ($paginator->onFirstPage())
                        <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}" class="inline-flex size-9 items-center justify-center rounded-xl text-sm text-[#6B7280]">
                            <svg class="size-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('pagination.previous') }}" class="inline-flex size-9 items-center justify-center rounded-xl text-sm text-[#9CA3AF] transition-colors hover:bg-[#1E2230] hover:text-[#F5F7FA]">
                            <svg class="size-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                        </a>
                    @endif

                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <span aria-disabled="true" class="inline-flex size-9 items-center justify-center text-sm text-[#6B7280]">{{ $element }}</span>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page" class="inline-flex size-9 items-center justify-center rounded-xl bg-[color:var(--accent-primary)] text-xs font-bold text-white shadow-[0_0_12px_var(--accent-primary-glow)]">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" aria-label="{{ __('Go to page :page', ['page' => $page]) }}" class="inline-flex size-9 items-center justify-center rounded-xl text-xs font-semibold text-[#9CA3AF] transition-colors hover:bg-[#1E2230] hover:text-[#F5F7FA]">{{ $page }}</a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('pagination.next') }}" class="inline-flex size-9 items-center justify-center rounded-xl text-sm text-[#9CA3AF] transition-colors hover:bg-[#1E2230] hover:text-[#F5F7FA]">
                            <svg class="size-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" /></svg>
                        </a>
                    @else
                        <span aria-disabled="true" aria-label="{{ __('pagination.next') }}" class="inline-flex size-9 items-center justify-center rounded-xl text-sm text-[#6B7280]">
                            <svg class="size-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" /></svg>
                        </span>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif
