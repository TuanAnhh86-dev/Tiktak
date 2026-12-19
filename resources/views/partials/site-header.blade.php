<header class="sticky top-0 z-40 border-b border-[color:var(--border-subtle)] bg-[#0B0D12]/90 text-[#F5F7FA] shadow-lg shadow-black/30 backdrop-blur-xl">
    <div class="mx-auto flex min-h-[76px] max-w-[1800px] flex-wrap items-center gap-4 px-5 py-3 xl:flex-nowrap xl:px-8">
        <a href="{{ route('dashboard') }}" class="relative block h-12 w-[142px] shrink-0 overflow-hidden" aria-label="Tixtak">
            <img src="{{ asset('images/logo_web.png') }}" alt="Tixtak" class="absolute left-1/2 top-1/2 h-[160px] w-[160px] max-w-none -translate-x-1/2 -translate-y-1/2 object-contain">
        </a>

        <form role="search" action="{{ route('dashboard') }}" method="GET" class="order-3 flex h-12 w-full items-center overflow-hidden rounded-xl border border-white/10 bg-[#171923] transition-colors focus-within:border-[color:var(--accent-primary)] xl:order-none xl:ml-6 xl:max-w-[540px]" data-search-form>
            <label for="event-search" class="sr-only">Tìm sự kiện</label>
            <svg class="ml-4 size-5 shrink-0 text-[#6B7280]" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="2.2" />
                <path d="m16 16 4.2 4.2" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" />
            </svg>
            <input id="event-search" name="q" type="search" value="{{ request('q') }}" autocomplete="off" spellcheck="false" placeholder="Bạn tìm sự kiện nào hôm nay?" class="search-input h-full min-w-0 flex-1 border-0 bg-transparent px-4 text-sm text-[#F5F7FA] outline-none placeholder:text-[#6B7280] focus:ring-0" data-event-search>
            <button type="submit" class="h-full shrink-0 border-l border-white/10 bg-white/[0.03] px-5 text-sm font-semibold text-[#F5F7FA] transition-colors duration-200 hover:bg-[color:var(--accent-primary)]">Tìm kiếm</button>
        </form>

        <nav class="ml-auto flex items-center gap-1 sm:gap-3" aria-label="Điều hướng chính">
            <a href="{{ route('my-tickets') }}" class="inline-flex h-11 items-center gap-2 rounded-full border border-transparent px-3 text-sm font-semibold text-[#F5F7FA] transition-colors duration-200 hover:border-white/10 hover:bg-[#1E2230] sm:px-4">
                <svg class="size-5 text-[color:var(--accent-amber)]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7.5A2.5 2.5 0 0 0 6.5 5h11A2.5 2.5 0 0 0 20 7.5v2a2.5 2.5 0 0 0 0 5v2a2.5 2.5 0 0 0-2.5 2.5h-11A2.5 2.5 0 0 0 4 16.5v-2a2.5 2.5 0 0 0 0-5v-2Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9 8v2m0 2v2m0 2v1" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                <span class="hidden sm:inline">Vé của tôi</span>
            </a>

            <details class="group relative" data-user-menu>
                <summary class="flex h-11 cursor-pointer list-none items-center gap-2 rounded-full px-2 transition-colors duration-200 hover:bg-[#1E2230] [&::-webkit-details-marker]:hidden">
                    <span class="grid size-9 place-items-center rounded-full bg-[color:var(--accent-primary)] text-sm font-bold text-white shadow-[0_0_16px_var(--accent-primary-glow)]" aria-hidden="true">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="3.4" stroke="currentColor" stroke-width="1.8"/><path d="M5.5 20a6.5 6.5 0 0 1 13 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    </span>
                    <span class="hidden max-w-32 truncate text-sm font-medium text-[#F5F7FA] md:inline">{{ auth()->user()->name }}</span>
                    <svg class="size-4 text-[#9CA3AF] transition-transform duration-200 group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.2 7.4a.75.75 0 0 1 1.06 0L10 11.14l3.74-3.74a.75.75 0 1 1 1.06 1.06l-4.27 4.27a.75.75 0 0 1-1.06 0L5.2 8.46a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
                </summary>
                <div class="absolute right-0 top-12 z-50 hidden w-64 rounded-2xl border border-white/10 bg-[#1E2230] p-2 text-sm text-[#F5F7FA] shadow-2xl shadow-black/60 group-open:block">
                    <div class="border-b border-white/10 px-3 py-2.5">
                        <p class="truncate font-semibold text-[#F5F7FA]">{{ auth()->user()->name }}</p>
                        <p class="mt-0.5 truncate text-xs text-[#9CA3AF]">{{ auth()->user()->email }}</p>
                    </div>
                    <a href="{{ route('my-tickets') }}" class="mt-1 block rounded-xl px-3 py-2 text-[#F5F7FA] transition-colors hover:bg-white/10">Vé của tôi</a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="block rounded-xl px-3 py-2 font-semibold text-[color:var(--accent-amber)] transition-colors hover:bg-[color:var(--accent-amber-soft)]">Trang quản trị</a>
                    @endif
                    <a href="{{ route('transactions.index') }}" class="block rounded-xl px-3 py-2 text-[#F5F7FA] transition-colors hover:bg-white/10">Lịch sử giao dịch</a>
                    <div class="my-1 border-t border-white/10"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-xl px-3 py-2 text-left font-medium text-rose-300 transition-colors hover:bg-rose-500/10">Đăng xuất</button>
                    </form>
                </div>
            </details>
        </nav>
    </div>
</header>
<script>
    (() => {
        const menu = document.querySelector('[data-user-menu]');
        if (!menu || menu.dataset.bound === 'true') return;
        menu.dataset.bound = 'true';
        document.addEventListener('click', (event) => {
            if (menu.open && !menu.contains(event.target)) {
                menu.open = false;
            }
        });
    })();
</script>
