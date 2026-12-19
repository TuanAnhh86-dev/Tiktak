<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $event->title }} | Tixtak</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="cinema-canvas min-h-screen antialiased [overflow-x:clip]">
    @include('partials.site-header')

    @php($isAuraEvent = $event->slug === 'the-aura-khong-the-thay-the-nov-2026')
    @php($categoryLabels = ['music' => 'Nhạc sống', 'festival' => 'Lễ hội', 'theatre' => 'Sân khấu', 'experience' => 'Trải nghiệm'])

    <section class="cinema-ambient-container border-b border-[color:var(--border-subtle)]" aria-labelledby="event-title">
        <img src="{{ asset($event->cover_image) }}" alt="" aria-hidden="true" class="cinema-ambient-poster">
        <div class="cinema-ambient-mask"></div>

        <div class="mx-auto max-w-[1040px] px-4 py-6 sm:px-6 sm:py-8">
            <a href="{{ route('dashboard') }}" class="cinema-pill mb-5 inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold">
                <span aria-hidden="true">&larr;</span> Trở về
            </a>

            <div class="relative grid overflow-hidden rounded-[22px] border border-white/10 bg-[#121216]/90 shadow-2xl shadow-black/70 backdrop-blur lg:min-h-[280px] lg:grid-cols-[36%_64%]">
                <span aria-hidden="true" class="pointer-events-none absolute left-[36%] top-0 z-30 hidden size-12 -translate-x-1/2 -translate-y-1/2 rounded-full border border-white/10 bg-[#0B0D12] lg:block"></span>
                <span aria-hidden="true" class="pointer-events-none absolute bottom-0 left-[36%] z-30 hidden size-12 -translate-x-1/2 translate-y-1/2 rounded-full border border-white/10 bg-[#0B0D12] lg:block"></span>

                <div class="relative z-10 flex flex-col justify-between border-b-2 border-dashed border-white/15 p-5 lg:border-b-0 lg:border-r-2 lg:p-6">
                    <div>
                        <span class="inline-flex items-center rounded-full border border-[color:var(--accent-amber)]/35 bg-[color:var(--accent-amber-soft)] px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-[color:var(--accent-amber)]">
                            {{ $categoryLabels[$event->category] ?? $event->category }}
                        </span>
                        <h1 id="event-title" class="mt-3 text-lg font-bold leading-tight text-[#F5F7FA] sm:text-xl">{{ $event->title }}</h1>
                        <div class="mt-4 space-y-2.5 text-sm font-medium text-[#9CA3AF]">
                            <p class="flex items-start gap-2.5">
                                <svg class="mt-0.5 size-4 shrink-0 text-[color:var(--accent-amber)]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M7.5 3v4M16.5 3v4M3.5 9h17" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                                <span class="font-semibold text-[#F5F7FA]">{{ $event->starts_at->format('H:i, d/m/Y') }}</span>
                            </p>
                            <p class="flex items-start gap-2.5">
                                <svg class="mt-0.5 size-4 shrink-0 text-[#6B7280]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.7"/></svg>
                                <span>
                                    <span class="font-semibold text-[#F5F7FA]">{{ $event->venue }}</span>
                                    <span class="block pt-0.5 text-xs text-[#9CA3AF]">{{ $event->city }}</span>
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 border-t border-white/10 pt-4">
                        <p class="flex flex-wrap items-baseline justify-between gap-2 text-sm text-[#9CA3AF]">
                            <span>Giá vé từ</span>
                            <span class="text-xl font-bold text-[color:var(--accent-amber)]">{{ number_format($event->ticketTypes->min('price') ?? 0, 0, ',', '.') }} ₫</span>
                        </p>
                        <a href="{{ route('ticket-detail', ['event' => $event->slug]) }}" class="cinema-btn-primary mt-3 flex h-11 w-full items-center justify-center rounded-xl px-4 text-sm font-bold">
                            Đặt vé ngay
                        </a>
                    </div>
                </div>

                <div class="group cinema-poster-wrap relative min-h-52 {{ $isAuraEvent ? 'bg-[#171923]' : 'bg-[#0B0D12]' }} lg:min-h-[280px]">
                    <img src="{{ asset($event->cover_image) }}" alt="{{ $event->title }}" class="cinema-poster-img absolute inset-0 size-full object-cover {{ $isAuraEvent ? 'object-right' : 'object-center' }}">
                </div>
            </div>
        </div>
    </section>

    <main class="mx-auto max-w-[1040px] px-4 py-8 sm:px-6">
        <section class="grid gap-6 lg:grid-cols-[1.15fr_0.85fr]" aria-label="Giới thiệu và thông tin vé">
            <article class="cinema-surface rounded-2xl p-5 sm:p-7" aria-labelledby="event-introduction-heading">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[color:var(--accent-amber)]">{{ $event->starts_at->format('d/m/Y') }} &middot; {{ $event->city }}</p>
                <h2 id="event-introduction-heading" class="mt-2 text-2xl font-bold text-[#F5F7FA]">Về sự kiện</h2>
                <p class="mt-4 whitespace-pre-line text-sm leading-7 text-[#9CA3AF] sm:text-base">{{ $event->introduction ?: 'Thông tin giới thiệu sự kiện đang được cập nhật.' }}</p>
                @if ($introductionImages->isNotEmpty())
                    <div class="mt-5 space-y-4">
                        @foreach ($introductionImages as $image)
                            <img src="{{ asset($image) }}" alt="{{ $event->title }}" loading="lazy" class="h-auto w-full rounded-xl border border-white/10 object-cover">
                        @endforeach
                    </div>
                @endif
            </article>

            <section class="cinema-surface flex flex-col justify-between rounded-2xl p-5 sm:p-7" aria-labelledby="ticket-options-heading">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[color:var(--accent-amber)]">{{ $event->ticketTypes->count() }} hạng vé</p>
                    <h2 id="ticket-options-heading" class="mt-2 text-2xl font-bold text-[#F5F7FA]">Thông tin vé</h2>
                    <p class="mt-3 text-sm leading-6 text-[#9CA3AF]">Giá vé hiển thị theo từng hạng. Chọn hạng vé và số lượng ở bước tiếp theo.</p>

                    <div class="mt-5 space-y-2.5">
                        @foreach ($event->ticketTypes->sortBy('price') as $ticketType)
                            @php($isVip = \Illuminate\Support\Str::contains(\Illuminate\Support\Str::lower($ticketType->name), ['vip', 'svip', 'vvip', 'gold', 'platinum', 'diamond', 'fanzone']))
                            <div class="flex items-center justify-between gap-3 rounded-xl border {{ $isVip ? 'border-[color:var(--accent-amber)]/40 bg-[#2A2418]/70' : 'border-white/[0.08] bg-[#171923]' }} px-3.5 py-3 text-sm">
                                <div class="flex min-w-0 items-center gap-2">
                                    @if ($isVip)
                                        <span class="shrink-0 rounded-md bg-[color:var(--accent-amber-soft)] px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-[color:var(--accent-amber)]">VIP</span>
                                    @endif
                                    <span class="truncate font-semibold text-[#F5F7FA]">{{ $ticketType->name }}</span>
                                </div>
                                <span class="shrink-0 font-bold text-[color:var(--accent-amber)]">{{ number_format($ticketType->price, 0, ',', '.') }} ₫</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('ticket-detail', ['event' => $event->slug]) }}" class="cinema-btn-primary mt-6 inline-flex min-h-12 w-full items-center justify-center rounded-full px-5 py-3 text-sm font-bold">
                    Chọn hạng vé <span class="ml-2" aria-hidden="true">&rarr;</span>
                </a>
            </section>
        </section>
    </main>
</body>
</html>
