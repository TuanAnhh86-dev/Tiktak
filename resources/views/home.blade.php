<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sự kiện sắp diễn ra | Tixtak</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="cinema-canvas min-h-screen antialiased [overflow-x:clip]">
    @include('partials.site-header')

    @php
        $categoryLabels = ['music' => 'Nhạc sống', 'festival' => 'Lễ hội', 'theatre' => 'Sân khấu', 'experience' => 'Trải nghiệm'];
        $heroEvent = $featuredEvents->first();
    @endphp

    @if ($heroEvent)
        <section class="cinema-ambient-container border-b border-[color:var(--border-subtle)]" aria-label="Sự kiện nổi bật">
            <img
                src="{{ asset($heroEvent->cover_image) }}"
                alt=""
                aria-hidden="true"
                class="cinema-ambient-poster"
                data-hero-ambient
            >
            <div class="cinema-ambient-mask"></div>

            <div class="mx-auto max-w-[1800px] px-5 py-8 sm:px-8 sm:py-11">
                <div class="grid items-center gap-7 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)]">
                    <div class="min-w-0">
                        <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-[#171923]/85 px-3.5 py-1.5 text-xs font-semibold tracking-wide text-[color:var(--accent-amber)] backdrop-blur">
                            <span class="size-2 rounded-full bg-[color:var(--accent-primary)] shadow-[0_0_8px_var(--accent-primary-glow)]"></span>
                            <span data-hero-category>{{ $categoryLabels[$heroEvent->category] ?? $heroEvent->category }}</span>
                            <span class="text-[#6B7280]">&middot;</span>
                            <span data-hero-city class="text-[#F5F7FA]">{{ $heroEvent->city }}</span>
                        </div>

                        <h1 data-hero-title class="mt-4 line-clamp-2 text-2xl font-bold leading-tight tracking-tight text-[#F5F7FA] sm:text-4xl lg:text-[42px]">
                            {{ $heroEvent->title }}
                        </h1>

                        <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-[#9CA3AF]">
                            <span class="inline-flex items-center gap-2">
                                <svg class="size-4 shrink-0 text-[color:var(--accent-amber)]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M7.5 3v4M16.5 3v4M3.5 9h17" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                                <span data-hero-date>{{ $heroEvent->starts_at->format('H:i · d/m/Y') }}</span>
                            </span>
                            <span class="inline-flex items-center gap-2">
                                <svg class="size-4 shrink-0 text-[#6B7280]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.7"/></svg>
                                <span data-hero-venue>{{ $heroEvent->venue }}</span>
                            </span>
                        </div>

                        <div class="mt-6 flex flex-wrap items-center gap-4">
                            <a href="{{ route('select-ticket', ['event' => $heroEvent->slug]) }}" data-hero-cta class="cinema-btn-primary inline-flex h-12 items-center gap-2 rounded-full px-7 text-sm font-bold">
                                Đặt vé ngay
                                <svg class="size-4" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m0 0-4.5-4.5M16 10l-4.5 4.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                            <div class="rounded-2xl border border-white/10 bg-[#171923]/80 px-4 py-2.5 backdrop-blur">
                                <span class="block text-[11px] uppercase tracking-wider text-[#6B7280]">Giá vé từ</span>
                                <span data-hero-price class="text-base font-bold text-[color:var(--accent-amber)]">{{ number_format($heroEvent->ticketTypes->min('price') ?? 0, 0, ',', '.') }} ₫</span>
                            </div>
                        </div>

                        @if ($featuredEvents->count() > 1)
                            <div class="mt-6 flex flex-wrap items-center gap-2" role="tablist" aria-label="Chuyển sự kiện nổi bật">
                                @foreach ($featuredEvents->take(5) as $index => $featured)
                                    <button
                                        type="button"
                                        data-hero-switch
                                        data-title="{{ $featured->title }}"
                                        data-category="{{ $categoryLabels[$featured->category] ?? $featured->category }}"
                                        data-city="{{ $featured->city }}"
                                        data-date="{{ $featured->starts_at->format('H:i · d/m/Y') }}"
                                        data-venue="{{ $featured->venue }}"
                                        data-price="{{ number_format($featured->ticketTypes->min('price') ?? 0, 0, ',', '.') }} ₫"
                                        data-poster="{{ asset($featured->cover_image) }}"
                                        data-url="{{ route('select-ticket', ['event' => $featured->slug]) }}"
                                        class="cinema-pill {{ $index === 0 ? 'is-active' : '' }} rounded-full px-3.5 py-1.5 text-xs font-semibold"
                                    >
                                        {{ $featured->starts_at->format('d/m') }} &middot; {{ \Illuminate\Support\Str::limit($featured->title, 24) }}
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="group cinema-poster-wrap relative aspect-[16/9] w-full min-w-0 rounded-2xl border border-white/10 shadow-2xl shadow-black/70">
                        <img
                            src="{{ asset($heroEvent->cover_image) }}"
                            alt="{{ $heroEvent->title }}"
                            class="cinema-poster-img size-full object-cover transition-opacity duration-500"
                            data-hero-poster
                        >
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#0B0D12]/60 via-transparent to-transparent"></div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <main class="mx-auto max-w-[1800px] px-5 pb-16 pt-8 sm:px-8 sm:pt-10 [overflow-x:clip]">
        @if (session('status'))
            <div class="mb-6 rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200" role="status">
                {{ session('status') }}
            </div>
        @endif

        <div class="flex flex-col gap-5 border-b border-[color:var(--border-subtle)] pb-7 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[color:var(--accent-amber)]">Khám phá sự kiện</p>
                <h2 class="mt-2 text-2xl font-bold tracking-tight text-[#F5F7FA] sm:text-3xl">Tất cả sự kiện</h2>
                <p class="mt-1.5 text-sm text-[#9CA3AF]">Chọn sự kiện và tìm hạng vé phù hợp với bạn.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3 rounded-2xl border border-[color:var(--border-subtle)] bg-[#121216] p-3 shadow-xl shadow-black/30">
                <label class="sr-only" for="date-filter">Thời gian</label>
                <select id="date-filter" class="h-11 cursor-pointer rounded-xl border border-white/10 bg-[#171923] px-4 text-sm font-semibold text-[#F5F7FA] outline-none transition-colors hover:border-white/20 focus:border-[color:var(--accent-primary)]" data-date-filter>
                    <option class="bg-[#171923] text-[#F5F7FA]" value="all">Tất cả ngày</option>
                    <option class="bg-[#171923] text-[#F5F7FA]" value="30">30 ngày tới</option>
                    <option class="bg-[#171923] text-[#F5F7FA]" value="90">90 ngày tới</option>
                </select>
                <label class="sr-only" for="category-filter">Thể loại</label>
                <select id="category-filter" class="h-11 cursor-pointer rounded-xl border border-[color:var(--accent-amber)]/35 bg-[color:var(--accent-amber-soft)] px-4 text-sm font-semibold text-[#F5F7FA] outline-none transition-colors hover:border-[color:var(--accent-amber)] focus:border-[color:var(--accent-primary)]" data-category-filter>
                    <option class="bg-[#171923] text-[#F5F7FA]" value="all">Tất cả thể loại</option>
                    <option class="bg-[#171923] text-[#F5F7FA]" value="music">Nhạc sống</option>
                    <option class="bg-[#171923] text-[#F5F7FA]" value="festival">Lễ hội</option>
                    <option class="bg-[#171923] text-[#F5F7FA]" value="theatre">Sân khấu</option>
                    <option class="bg-[#171923] text-[#F5F7FA]" value="experience">Trải nghiệm</option>
                </select>
                <label class="sr-only" for="city-filter">Thành phố</label>
                <select id="city-filter" class="h-11 cursor-pointer rounded-xl border border-white/10 bg-[#171923] px-4 text-sm font-semibold text-[#F5F7FA] outline-none transition-colors hover:border-white/20 focus:border-[color:var(--accent-primary)]" data-city-filter>
                    <option class="bg-[#171923] text-[#F5F7FA]" value="all">Mọi địa điểm</option>
                    @foreach ($cityOptions as $cityOption)
                        <option class="bg-[#171923] text-[#F5F7FA]" value="{{ $cityOption->city_key }}">{{ $cityOption->city }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        @if ($featuredEvents->isNotEmpty())
            <section class="mt-8 rounded-3xl border border-[color:var(--border-subtle)] bg-[#121216] px-5 py-7 sm:px-7" data-carousel-section aria-labelledby="year-end-heading">
                <div class="mb-5 flex items-center justify-between gap-4">
                    <div>
                        <h2 id="year-end-heading" class="text-xl font-semibold text-[#F5F7FA] sm:text-2xl">Sự kiện sắp diễn ra</h2>
                        <div class="mt-2 h-1 w-24 rounded-full bg-[color:var(--accent-primary)] shadow-[0_0_12px_var(--accent-primary-glow)]"></div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="hidden text-sm text-[#9CA3AF] sm:inline">{{ $featuredEvents->count() }} sự kiện</span>
                        <button type="button" data-carousel-prev aria-label="Cuộn sự kiện sang trái" class="cinema-pill grid size-10 place-items-center rounded-full">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m14.5 5-7 7 7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <button type="button" data-carousel-next aria-label="Cuộn sự kiện sang phải" class="cinema-pill grid size-10 place-items-center rounded-full">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m9.5 5 7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                    </div>
                </div>
                <div data-event-carousel class="-mx-1 flex snap-x snap-mandatory gap-5 overflow-x-auto px-1 pb-3 [scrollbar-width:thin] [scrollbar-color:#E50914_#171923]">
                    @foreach ($featuredEvents as $event)
                        <article class="group cinema-card w-[min(82vw,360px)] shrink-0 snap-start overflow-hidden rounded-2xl bg-[#171923]" data-event-card data-carousel-card data-category="{{ $event->category }}" data-city="{{ $event->city_key }}" data-date="{{ $event->starts_at->format('Y-m-d') }}" data-search="{{ \Illuminate\Support\Str::lower($event->title.' '.$event->category.' '.$event->city.' '.$event->venue) }}">
                            <div class="cinema-poster-wrap">
                                <img src="{{ asset($event->cover_image) }}" alt="{{ $event->title }}" loading="lazy" class="cinema-poster-img aspect-[16/9] w-full object-cover">
                            </div>
                            <div class="p-4">
                                <p class="text-xs font-semibold uppercase tracking-wide text-[color:var(--accent-amber)]">Tháng {{ $event->starts_at->format('m/Y') }}</p>
                                <h3 class="mt-2 line-clamp-2 min-h-12 text-base font-bold leading-6 text-[#F5F7FA]">{{ $event->title }}</h3>
                                <p class="mt-3 font-bold text-[color:var(--accent-amber)]">Từ {{ number_format($event->ticketTypes->min('price') ?? 0, 0, ',', '.') }} ₫</p>
                                <div class="mt-3 flex items-center justify-between gap-3 text-sm text-[#9CA3AF]">
                                    <span>{{ $event->starts_at->format('d/m/Y') }}</span>
                                    <a href="{{ route('select-ticket', ['event' => $event->slug]) }}" class="cinema-btn-primary inline-flex shrink-0 items-center rounded-full px-4 py-1.5 text-xs font-bold">Đặt vé</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <section id="events" class="pt-8" aria-labelledby="events-heading">
            <div class="mb-5 flex items-center justify-between">
                <h2 id="events-heading" class="text-xl font-semibold text-[#F5F7FA] sm:text-2xl">Sự kiện sắp tới</h2>
                <span class="text-xs text-[#6B7280] sm:text-sm" data-event-count>{{ $events->count() }} sự kiện</span>
            </div>

            @if ($events->isEmpty())
                <div class="rounded-2xl border border-dashed border-white/15 px-5 py-14 text-center text-[#9CA3AF]">
                    Hiện chưa có sự kiện sắp diễn ra.
                </div>
            @else
                <div class="grid grid-cols-1 gap-x-5 gap-y-8 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4" data-event-grid>
                    @foreach ($events as $event)
                        <article
                            class="group cinema-card min-w-0 overflow-hidden rounded-2xl"
                            data-event-card
                            data-category="{{ $event->category }}"
                            data-city="{{ $event->city_key }}"
                            data-date="{{ $event->starts_at->format('Y-m-d') }}"
                            data-search="{{ \Illuminate\Support\Str::lower($event->title.' '.$event->category.' '.$event->city.' '.$event->venue) }}"
                        >
                            <div class="cinema-poster-wrap relative aspect-[16/10]">
                                <img src="{{ asset($event->cover_image) }}" alt="{{ $event->title }}" loading="lazy" class="cinema-poster-img size-full object-cover">
                                <span class="absolute left-3 top-3 rounded-full border border-white/10 bg-[#0B0D12]/80 px-3 py-1 text-xs font-semibold text-[#F5F7FA] backdrop-blur">{{ $categoryLabels[$event->category] ?? $event->category }}</span>
                                <span class="absolute bottom-3 left-3 rounded-lg border border-white/15 bg-[#0B0D12]/85 px-3 py-1.5 text-xs font-medium text-[#F5F7FA] backdrop-blur">{{ $event->ticketTypes->first()?->name ?? 'Vé sự kiện' }}</span>
                            </div>
                            <div class="p-4 sm:p-5">
                                <h3 class="line-clamp-2 min-h-12 text-base font-semibold leading-6 text-[#F5F7FA] sm:text-lg">{{ $event->title }}</h3>
                                <div class="mt-3 flex items-end justify-between gap-3 rounded-xl border border-white/[0.08] bg-[#171923] px-3.5 py-3">
                                    <div>
                                        <p class="text-[11px] font-medium uppercase tracking-wider text-[#6B7280]">Giá vé từ</p>
                                        <p class="mt-0.5 text-base font-bold text-[color:var(--accent-amber)]">{{ number_format($event->ticketTypes->min('price') ?? 0, 0, ',', '.') }} ₫</p>
                                    </div>
                                    <a href="{{ route('select-ticket', ['event' => $event->slug]) }}" class="cinema-btn-primary inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-xs font-bold" aria-label="Đặt vé {{ $event->title }}">
                                        Đặt vé <svg class="size-3.5" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M7 4h9v9M16 4 8 12M14 11v4a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </a>
                                </div>
                                <div class="mt-4 space-y-2 text-sm text-[#9CA3AF]">
                                    <p class="flex items-center gap-2">
                                        <svg class="size-4 shrink-0 text-[#6B7280]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M7.5 3v4M16.5 3v4M3.5 9h17" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                                        {{ $event->starts_at->format('d/m/Y · H:i') }}
                                    </p>
                                    <p class="flex items-center gap-2">
                                        <svg class="size-4 shrink-0 text-[#6B7280]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.7"/></svg>
                                        <span class="truncate">{{ $event->venue }} · {{ $event->city }}</span>
                                    </p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="hidden rounded-2xl border border-dashed border-white/15 px-5 py-12 text-center text-sm text-[#9CA3AF]" data-no-results>
                    <p>Không tìm thấy sự kiện phù hợp. Hãy thử đổi từ khóa hoặc bộ lọc.</p>
                    <button type="button" data-reset-filters class="cinema-pill mt-4 rounded-full px-5 py-2 text-xs font-semibold">Đặt lại bộ lọc</button>
                </div>
            @endif
        </section>
    </main>

    <script>
        (() => {
            const heroAmbient = document.querySelector('[data-hero-ambient]');
            const heroPoster = document.querySelector('[data-hero-poster]');
            const heroSwitches = [...document.querySelectorAll('[data-hero-switch]')];
            if (heroSwitches.length && heroAmbient && heroPoster) {
                const heroFields = {
                    title: document.querySelector('[data-hero-title]'),
                    category: document.querySelector('[data-hero-category]'),
                    city: document.querySelector('[data-hero-city]'),
                    date: document.querySelector('[data-hero-date]'),
                    venue: document.querySelector('[data-hero-venue]'),
                    price: document.querySelector('[data-hero-price]'),
                    cta: document.querySelector('[data-hero-cta]'),
                };
                let switchTimer = null;
                heroSwitches.forEach((button) => {
                    button.addEventListener('click', () => {
                        heroSwitches.forEach((item) => item.classList.toggle('is-active', item === button));
                        heroAmbient.style.opacity = '0.08';
                        heroPoster.style.opacity = '0.5';
                        window.clearTimeout(switchTimer);
                        switchTimer = window.setTimeout(() => {
                            heroAmbient.src = button.dataset.poster;
                            heroPoster.src = button.dataset.poster;
                            heroPoster.alt = button.dataset.title;
                            if (heroFields.title) heroFields.title.textContent = button.dataset.title;
                            if (heroFields.category) heroFields.category.textContent = button.dataset.category;
                            if (heroFields.city) heroFields.city.textContent = button.dataset.city;
                            if (heroFields.date) heroFields.date.textContent = button.dataset.date;
                            if (heroFields.venue) heroFields.venue.textContent = button.dataset.venue;
                            if (heroFields.price) heroFields.price.textContent = button.dataset.price;
                            if (heroFields.cta) heroFields.cta.href = button.dataset.url;
                            heroAmbient.style.opacity = '0.35';
                            heroPoster.style.opacity = '1';
                        }, 180);
                    });
                });
            }

            const searchForm = document.querySelector('[data-search-form]');
            const searchInput = document.querySelector('[data-event-search]');
            const dateFilter = document.querySelector('[data-date-filter]');
            const categoryFilter = document.querySelector('[data-category-filter]');
            const cityFilter = document.querySelector('[data-city-filter]');
            const cards = [...document.querySelectorAll('[data-event-card]')];
            const noResults = document.querySelector('[data-no-results]');
            const eventCount = document.querySelector('[data-event-count]');
            const carousel = document.querySelector('[data-event-carousel]');
            const carouselSection = document.querySelector('[data-carousel-section]');
            const resetFiltersBtn = document.querySelector('[data-reset-filters]');

            document.querySelector('[data-carousel-prev]')?.addEventListener('click', () => carousel?.scrollBy({ left: -380, behavior: 'smooth' }));
            document.querySelector('[data-carousel-next]')?.addEventListener('click', () => carousel?.scrollBy({ left: 380, behavior: 'smooth' }));

            searchForm?.addEventListener('submit', event => event.preventDefault());

            const filterEvents = () => {
                const query = (searchInput?.value || '').trim().toLocaleLowerCase('vi');
                const days = dateFilter.value === 'all' ? Infinity : Number(dateFilter.value);
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                let visibleCount = 0;
                let visibleCarouselCount = 0;

                cards.forEach(card => {
                    const daysUntilEvent = (new Date(`${card.dataset.date}T00:00:00`) - today) / 86400000;
                    const matchesDate = dateFilter.value === 'all' || (daysUntilEvent >= 0 && daysUntilEvent <= days);
                    const visible = card.dataset.search.includes(query)
                        && (categoryFilter.value === 'all' || card.dataset.category === categoryFilter.value)
                        && (cityFilter.value === 'all' || card.dataset.city === cityFilter.value)
                        && matchesDate;

                    card.classList.toggle('hidden', !visible);
                    if (visible) {
                        if (card.hasAttribute('data-carousel-card')) visibleCarouselCount++;
                        else visibleCount++;
                    }
                });

                carouselSection?.classList.toggle('hidden', visibleCarouselCount === 0);
                noResults?.classList.toggle('hidden', visibleCount > 0);
                eventCount.textContent = `${visibleCount} sự kiện`;
            };

            resetFiltersBtn?.addEventListener('click', () => {
                if (searchInput) searchInput.value = '';
                dateFilter.value = 'all';
                categoryFilter.value = 'all';
                cityFilter.value = 'all';
                filterEvents();
            });

            searchInput?.addEventListener('input', filterEvents);
            dateFilter.addEventListener('change', filterEvents);
            categoryFilter.addEventListener('change', filterEvents);
            cityFilter.addEventListener('change', filterEvents);
            filterEvents();
        })();
    </script>
</body>
</html>
