@extends('admin.layout')
@section('title', 'Sự kiện')
@section('content')
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-xs font-semibold uppercase tracking-[.18em] text-[color:var(--accent-amber)]">Danh mục</p><h1 class="mt-2 text-3xl font-bold text-[#F5F7FA]">Sự kiện</h1><p class="mt-2 text-sm text-[#9CA3AF]">Lọc theo địa điểm, ngày, tháng và thể loại.</p></div>
        <a href="{{ route('admin.events.create') }}" class="cinema-btn-primary rounded-full px-5 py-3 text-sm font-bold">+ Tạo sự kiện</a>
    </div>

    <form method="GET" action="{{ route('admin.events') }}" class="cinema-surface mb-5 grid gap-3 rounded-2xl p-4 sm:grid-cols-2 xl:grid-cols-4">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Tên sự kiện, địa điểm..." aria-label="Tìm sự kiện" class="cinema-input px-4 py-2.5 text-sm">
        <select name="city" aria-label="Thành phố" class="cinema-input px-4 py-2.5 text-sm"><option value="">Tất cả thành phố</option>@foreach ($cities as $city)<option value="{{ $city }}" @selected(request('city') === $city)>{{ $city }}</option>@endforeach</select>
        <select name="venue" aria-label="Địa điểm" class="cinema-input px-4 py-2.5 text-sm"><option value="">Tất cả địa điểm</option>@foreach ($venues as $venue)<option value="{{ $venue }}" @selected(request('venue') === $venue)>{{ $venue }}</option>@endforeach</select>
        <select name="category" aria-label="Thể loại" class="cinema-input px-4 py-2.5 text-sm">
            <option value="">Tất cả thể loại</option>
            @foreach (['music' => 'Nhạc sống', 'festival' => 'Lễ hội', 'theatre' => 'Sân khấu', 'experience' => 'Trải nghiệm'] as $value => $label)<option value="{{ $value }}" @selected(request('category') === $value)>{{ $label }}</option>@endforeach
        </select>
        <label class="text-xs text-[#9CA3AF]">Ngày cụ thể<input type="date" name="date" value="{{ request('date') }}" data-event-date-filter class="cinema-input mt-1 block px-4 py-2.5 text-sm"></label>
        <label class="text-xs text-[#9CA3AF]">Hoặc chọn tháng<input type="month" name="month" value="{{ request('month') }}" data-event-month-filter class="cinema-input mt-1 block px-4 py-2.5 text-sm"></label>
        <button class="cinema-btn-primary self-end rounded-xl px-5 py-2.5 text-sm font-semibold">Lọc sự kiện</button>
        @if (request()->hasAny(['q', 'city', 'venue', 'category', 'date', 'month']))<a href="{{ route('admin.events') }}" class="cinema-pill self-end rounded-xl px-5 py-2.5 text-center text-sm">Xóa bộ lọc</a>@endif
    </form>

    <p class="mb-3 text-sm text-[#9CA3AF]">{{ $events->total() }} sự kiện</p>
    <div class="space-y-3">
        @forelse ($events as $event)
            <article class="cinema-card rounded-2xl p-4 sm:p-5">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="min-w-0"><h2 class="text-lg font-bold text-[#F5F7FA]">{{ $event->title }}</h2><p class="mt-1 text-sm text-[#9CA3AF]">{{ $event->city }} · {{ $event->venue }} · {{ $event->starts_at->format('d/m/Y H:i') }}</p><p class="mt-1 text-xs font-semibold text-[color:var(--accent-amber)]">{{ ['music' => 'Nhạc sống', 'festival' => 'Lễ hội', 'theatre' => 'Sân khấu', 'experience' => 'Trải nghiệm'][$event->category] ?? $event->category }}</p></div>
                    <div class="flex flex-wrap gap-2"><a href="{{ route('admin.events.edit', $event) }}" class="cinema-pill rounded-full px-4 py-2 text-sm">Chỉnh sửa</a><form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Xóa sự kiện này?')">@csrf @method('DELETE')<button class="rounded-full border border-rose-400/20 px-4 py-2 text-sm text-rose-300 transition-colors hover:bg-rose-400/10">Xóa</button></form></div>
                </div>
                <div class="mt-4 flex flex-wrap gap-2">@foreach ($event->ticketTypes as $ticket)<span class="rounded-xl border border-white/10 bg-[#171923] px-3 py-2 text-xs text-[#9CA3AF]">{{ $ticket->name }} · {{ number_format($ticket->price, 0, ',', '.') }} ₫ · còn {{ max(0, $ticket->quantity - $ticket->sold - ($reservedQuantities[$ticket->id] ?? 0)) }}/{{ $ticket->quantity }}</span>@endforeach</div>
            </article>
        @empty
            <div class="cinema-surface rounded-2xl border-dashed p-12 text-center text-[#9CA3AF]">Không tìm thấy sự kiện phù hợp.</div>
        @endforelse
    </div>
    <div class="mt-6">{{ $events->links() }}</div>
    <script>
        (() => {
            const dateFilter = document.querySelector('[data-event-date-filter]');
            const monthFilter = document.querySelector('[data-event-month-filter]');
            const syncFilters = (changedFilter) => {
                if (dateFilter.value && monthFilter.value) {
                    if (changedFilter === monthFilter) dateFilter.value = '';
                    else monthFilter.value = '';
                }
                dateFilter.disabled = Boolean(monthFilter.value);
                monthFilter.disabled = Boolean(dateFilter.value);
            };

            dateFilter.addEventListener('input', () => syncFilters(dateFilter));
            monthFilter.addEventListener('input', () => syncFilters(monthFilter));
            syncFilters(dateFilter);
        })();
    </script>
@endsection
