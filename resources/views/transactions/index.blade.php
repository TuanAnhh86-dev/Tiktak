<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch sử giao dịch | Tixtak</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="cinema-canvas min-h-screen antialiased [overflow-x:clip]">
    @include('partials.site-header')

    <main class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        <a href="{{ route('dashboard') }}" class="cinema-pill inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold">&larr; Quay lại sự kiện</a>
        <div class="mb-8 mt-5">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[color:var(--accent-amber)]">Đơn đặt vé</p>
            <h1 class="mt-2 text-3xl font-bold text-[#F5F7FA]">Lịch sử giao dịch</h1>
            <p class="mt-2 text-sm text-[#9CA3AF]">Theo dõi vé đã đặt, thanh toán và đơn đã hủy.</p>
        </div>

        @if ($orders->isEmpty())
            <div class="cinema-surface w-full rounded-2xl border-dashed px-5 py-14 text-center text-[#9CA3AF]">
                <p class="text-lg font-semibold text-[#F5F7FA]">Bạn chưa có giao dịch nào</p>
                <p class="mt-2 text-sm">Các giao dịch sẽ xuất hiện tại đây sau khi bạn đặt vé.</p>
                <a href="{{ route('dashboard') }}" class="cinema-btn-primary mt-5 inline-flex rounded-full px-6 py-2.5 text-sm font-bold">Khám phá sự kiện</a>
            </div>
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($orders as $order)
                    @php
                        $eventNames = $order->items->pluck('event_title')->filter()->unique()->values();
                        $event = $order->items->first()?->ticketType?->event;
                        $statusStyles = ['pending' => 'border-[color:var(--accent-amber)]/25 bg-[#121216]', 'confirmed' => 'border-emerald-400/20 bg-[#121216]', 'cancelled' => 'border-rose-400/20 bg-[#121216]'];
                        $statusLabels = ['pending' => 'Chưa thanh toán', 'confirmed' => 'Đã thanh toán', 'cancelled' => 'Đã hủy'];
                        $statusText = ['pending' => 'bg-[color:var(--accent-amber-soft)] text-[color:var(--accent-amber)]', 'confirmed' => 'bg-emerald-400/15 text-emerald-300', 'cancelled' => 'bg-rose-400/15 text-rose-300'];
                    @endphp
                    <article class="group cinema-card overflow-hidden rounded-2xl border {{ $statusStyles[$order->status] ?? 'border-[color:var(--border-subtle)] bg-[#121216]' }}">
                        <div class="cinema-poster-wrap relative h-48">
                            @if ($event?->cover_image)
                                <img src="{{ asset($event->cover_image) }}" alt="{{ $eventNames->join(', ') ?: 'Vé sự kiện' }}" class="cinema-poster-img h-full w-full object-cover">
                            @else
                                <div class="grid h-full place-items-center text-[#6B7280]">Chưa có hình sự kiện</div>
                            @endif
                            <span class="absolute left-3 top-3 rounded-full px-3 py-1 text-xs font-bold backdrop-blur {{ $statusText[$order->status] ?? 'bg-white/10 text-[#9CA3AF]' }}">{{ $statusLabels[$order->status] ?? $order->status }}</span>
                        </div>
                        <div class="p-5">
                            <div class="flex min-h-16 items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h2 class="line-clamp-2 text-lg font-bold text-[#F5F7FA]">{{ $eventNames->isNotEmpty() ? $eventNames->join(', ') : 'Vé sự kiện' }}</h2>
                                    <p class="mt-1 text-xs text-[#9CA3AF]">{{ $order->created_at->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i') }}</p>
                                </div>
                                <p class="shrink-0 text-right font-bold text-[color:var(--accent-amber)]">{{ number_format($order->total, 0, ',', '.') }} ₫</p>
                            </div>
                            <div class="mt-3 space-y-1 border-t border-[color:var(--border-subtle)] pt-3 text-sm text-[#9CA3AF]">
                                @foreach ($order->items as $item)
                                    <p>{{ $item->ticket_name }} &times; {{ $item->quantity }}</p>
                                @endforeach
                            </div>
                            <p class="mt-2 text-xs text-[#6B7280]">Mã đơn: {{ $order->code }}</p>
                            @if ($order->status === 'pending')
                                <form method="POST" action="{{ route('payment.vnpay.start', $order) }}" class="mt-5">
                                    @csrf
                                    <button type="submit" class="cinema-btn-primary w-full rounded-full px-4 py-2.5 text-sm font-bold">Thanh toán qua VNPay</button>
                                </form>
                            @elseif ($order->status === 'cancelled' && $event)
                                @php
                                    $ticketsToRepurchase = $order->items
                                        ->filter(fn ($item) => $item->ticketType && $item->ticketType->event_id === $event->id)
                                        ->mapWithKeys(fn ($item) => [$item->ticket_type_id => $item->quantity])
                                        ->all();
                                @endphp
                                @if ($ticketsToRepurchase)
                                    <a href="{{ route('ticket-detail', ['event' => $event->slug, 'tickets' => $ticketsToRepurchase]) }}" class="cinema-btn-primary mt-5 flex w-full items-center justify-center rounded-full px-4 py-2.5 text-sm font-bold">Mua lại</a>
                                @endif
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
        <div class="mt-6">{{ $orders->links() }}</div>
    </main>
</body>
</html>
