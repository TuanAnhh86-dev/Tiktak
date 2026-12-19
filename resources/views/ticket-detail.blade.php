<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chọn vé | {{ $event->title }} | Tixtak</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="cinema-canvas min-h-screen antialiased [overflow-x:clip]">
    @include('partials.site-header')

    <main class="mx-auto max-w-[1600px] px-4 py-6 sm:px-6 lg:px-8">
        <div class="mb-5 flex items-center justify-between gap-4">
            <a href="{{ route('select-ticket', ['event' => $event->slug]) }}" class="cinema-pill inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold">&larr; Trở về</a>
            <div class="text-right">
                <p class="font-bold text-[color:var(--accent-amber)]">Chọn hạng vé</p>
                <p class="text-xs text-[#9CA3AF]">{{ $event->ticketTypes->count() }} hạng vé</p>
            </div>
        </div>

        <div class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_400px]">
            <section class="cinema-ambient-container flex flex-col overflow-hidden rounded-3xl border border-[color:var(--border-subtle)] bg-[#121216]" aria-label="Sơ đồ và hạng vé">
                <img src="{{ asset($event->cover_image) }}" alt="" aria-hidden="true" class="cinema-ambient-poster opacity-25">
                <div class="cinema-ambient-mask"></div>

                <!-- Cinema Screen / Stage Light Cast -->
                <div class="relative px-6 pt-6 sm:px-10">
                    <div class="mx-auto max-w-xl">
                        <div class="cinema-screen-arc w-full"></div>
                        <p class="mt-2 text-center text-[11px] font-semibold uppercase tracking-[0.28em] text-[#9CA3AF]">Sân khấu / Màn hình</p>
                    </div>
                    <div class="cinema-screen-beam mx-auto h-10 max-w-2xl"></div>
                </div>

                @if ($seatMapImage)
                    <div class="flex flex-1 items-center justify-center px-4 pb-4 sm:px-8 sm:pb-6">
                        <div data-map-zoom-area class="group relative mx-auto max-h-[72vh] w-full overflow-hidden rounded-2xl border border-white/10 bg-[#0B0D12]/80">
                            <img data-map-source src="{{ asset($seatMapImage) }}" alt="Sơ đồ khu vực {{ $event->title }}" class="mx-auto block max-h-[72vh] w-full object-contain" />
                            <span data-map-zoom-label class="pointer-events-none absolute right-3 top-3 rounded-full border border-white/10 bg-[#0B0D12]/85 px-3 py-1.5 text-xs font-semibold text-[#F5F7FA]">100%</span>
                            <p class="pointer-events-none absolute bottom-3 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-full border border-white/10 bg-[#0B0D12]/85 px-3 py-1.5 text-xs text-[#9CA3AF]">Chuột trái: phóng to &middot; Chuột phải: thu nhỏ</p>
                        </div>
                    </div>
                    <div class="border-t border-[color:var(--border-subtle)] bg-[#0B0D12]/70 px-5 py-4 text-center text-sm text-[#9CA3AF]">Sơ đồ khu vực sử dụng để tham khảo hạng vé. Chọn số lượng từ danh sách bên cạnh.</div>
                @else
                    <div class="flex flex-1 flex-col justify-center px-5 pb-8 pt-2 sm:px-10">
                        <div class="mx-auto w-full max-w-2xl">
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[color:var(--accent-amber)]">{{ $event->city }}</p>
                            <h1 class="mt-2 text-2xl font-bold leading-tight text-[#F5F7FA] sm:text-4xl">{{ $event->title }}</h1>
                            <p class="mt-3 text-sm text-[#9CA3AF] sm:text-base">Chọn khu vực / hạng vé bên dưới hoặc điều chỉnh số lượng ở bảng bên phải.</p>

                            <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3" data-seat-preview-grid>
                                @foreach ($event->ticketTypes->sortBy('price') as $ticketType)
                                    @php
                                        $available = max(0, $ticketType->quantity - $ticketType->sold - ($reservedQuantities[$ticketType->id] ?? 0));
                                        $isVip = \Illuminate\Support\Str::contains(\Illuminate\Support\Str::lower($ticketType->name), ['vip', 'svip', 'vvip', 'gold', 'platinum', 'diamond', 'fanzone']);
                                    @endphp
                                    <button
                                        type="button"
                                        data-seat-chip="{{ $ticketType->id }}"
                                        data-vip="{{ $isVip ? 'true' : 'false' }}"
                                        @disabled($available === 0)
                                        class="cinema-seat-chip {{ $available === 0 ? 'cinema-seat-chip--sold' : ($isVip ? 'cinema-seat-chip--vip' : '') }} flex flex-col items-start rounded-xl px-3.5 py-3 text-left"
                                    >
                                        <span class="flex w-full items-center justify-between gap-2">
                                            <span class="truncate text-xs font-bold text-[#F5F7FA]">{{ $ticketType->name }}</span>
                                            @if ($available === 0)
                                                <span class="text-xs font-bold text-[#6B7280]">&times;</span>
                                            @elseif ($isVip)
                                                <span class="rounded bg-[color:var(--accent-amber-soft)] px-1.5 py-0.5 text-[10px] font-bold text-[color:var(--accent-amber)]">VIP</span>
                                            @endif
                                        </span>
                                        <span class="mt-1.5 text-xs font-semibold text-[color:var(--accent-amber)]">{{ number_format($ticketType->price, 0, ',', '.') }} ₫</span>
                                        <span class="mt-0.5 text-[11px] text-[#9CA3AF]">{{ $available ? "Còn {$available}" : 'Đã bán hết' }}</span>
                                    </button>
                                @endforeach
                            </div>

                            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                                <div class="rounded-2xl border border-white/10 bg-[#171923]/80 p-4">
                                    <p class="text-xs uppercase tracking-wide text-[#6B7280]">Thời gian</p>
                                    <p class="mt-1 font-semibold text-[#F5F7FA]">{{ $event->starts_at->format('H:i, d/m/Y') }}</p>
                                </div>
                                <div class="rounded-2xl border border-white/10 bg-[#171923]/80 p-4">
                                    <p class="text-xs uppercase tracking-wide text-[#6B7280]">Địa điểm</p>
                                    <p class="mt-1 font-semibold text-[#F5F7FA]">{{ $event->venue }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Seat/Tier State Legend -->
                <div class="flex flex-wrap items-center justify-center gap-x-5 gap-y-2 border-t border-[color:var(--border-subtle)] bg-[#0B0D12]/80 px-5 py-3 text-xs text-[#9CA3AF]">
                    <span class="inline-flex items-center gap-2"><span class="size-3.5 rounded border border-white/15 bg-[#232736]"></span>Còn chỗ</span>
                    <span class="inline-flex items-center gap-2"><span class="size-3.5 rounded border border-[color:var(--accent-amber)]/60 bg-[#2A2418]"></span>Hạng VIP</span>
                    <span class="inline-flex items-center gap-2"><span class="size-3.5 rounded bg-[color:var(--accent-primary)] shadow-[0_0_8px_var(--accent-primary-glow)]"></span>Đang chọn</span>
                    <span class="inline-flex items-center gap-2"><span class="grid size-3.5 place-items-center rounded border border-white/10 bg-[#15171F] text-[9px] text-[#6B7280]">&times;</span>Hết vé</span>
                </div>
            </section>

            <aside class="flex max-h-[calc(100vh-7rem)] flex-col overflow-hidden rounded-3xl border border-[color:var(--border-subtle)] bg-[#121216] shadow-2xl shadow-black/50 xl:sticky xl:top-24" aria-label="Chọn hạng vé">
                <div class="border-b border-[color:var(--border-subtle)] bg-[#171923] p-5">
                    <h1 class="text-lg font-bold leading-snug text-[#F5F7FA]">{{ $event->title }}</h1>
                    <p class="mt-3 text-sm font-semibold text-[color:var(--accent-amber)]">{{ $event->starts_at->format('H:i, d/m/Y') }}</p>
                    <p class="mt-1 text-sm text-[#9CA3AF]">{{ $event->venue }} &middot; {{ $event->city }}</p>
                </div>

                <div class="flex-1 space-y-2.5 overflow-y-auto p-4" data-ticket-list>
                    <h2 class="mb-3 px-1 text-xs font-bold uppercase tracking-[0.18em] text-[#9CA3AF]">Hạng vé và giá</h2>
                    @forelse ($event->ticketTypes->sortBy('price') as $ticketType)
                        @php
                            $available = max(0, $ticketType->quantity - $ticketType->sold - ($reservedQuantities[$ticketType->id] ?? 0));
                            $isVip = \Illuminate\Support\Str::contains(\Illuminate\Support\Str::lower($ticketType->name), ['vip', 'svip', 'vvip', 'gold', 'platinum', 'diamond', 'fanzone']);
                        @endphp
                        <article
                            class="cinema-seat {{ $available === 0 ? 'cinema-seat--sold' : ($isVip ? 'cinema-seat--vip' : '') }} flex items-center justify-between gap-3 rounded-2xl p-3.5"
                            data-ticket-row
                            data-ticket-id="{{ $ticketType->id }}"
                            data-price="{{ $ticketType->price }}"
                            data-available="{{ $available }}"
                            data-vip="{{ $isVip ? 'true' : 'false' }}"
                            data-prefill-quantity="{{ data_get(request()->query('tickets', []), $ticketType->id, 0) }}"
                        >
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    @if ($isVip)
                                        <span class="shrink-0 rounded bg-[color:var(--accent-amber-soft)] px-1.5 py-0.5 text-[10px] font-bold uppercase text-[color:var(--accent-amber)]">VIP</span>
                                    @endif
                                    <h3 class="truncate font-semibold leading-5 text-[#F5F7FA]">{{ $ticketType->name }}</h3>
                                </div>
                                <p class="mt-1 text-sm font-bold text-[color:var(--accent-amber)]">{{ number_format($ticketType->price, 0, ',', '.') }} ₫</p>
                                <p data-stock-label class="mt-1 text-xs {{ $available ? 'text-[#9CA3AF]' : 'font-semibold text-rose-300' }}">{{ $available ? 'Còn '.$available.' vé' : 'Hết vé' }}</p>
                            </div>
                            <div class="flex shrink-0 items-center gap-1.5 rounded-xl border border-white/10 bg-[#0B0D12] p-1">
                                <button type="button" data-ticket-step="-1" aria-label="Giảm số lượng" class="grid size-8 place-items-center rounded-lg text-[#9CA3AF] transition-colors hover:bg-white/10 hover:text-white disabled:opacity-35" disabled>&minus;</button>
                                <output data-ticket-quantity class="min-w-7 text-center text-sm font-bold tabular-nums text-[#F5F7FA]">0</output>
                                <button type="button" data-ticket-step="1" aria-label="Tăng số lượng" class="cinema-btn-primary grid size-8 place-items-center rounded-lg text-sm font-bold" {{ $available === 0 ? 'disabled' : '' }}>+</button>
                            </div>
                        </article>
                    @empty
                        <p class="rounded-2xl border border-dashed border-white/15 p-5 text-sm text-[#9CA3AF]">Chưa có hạng vé cho sự kiện này.</p>
                    @endforelse
                </div>

                <div class="border-t border-[color:var(--border-subtle)] bg-[#0B0D12] p-4 sm:p-5">
                    <div class="mb-4 flex items-center justify-between gap-3">
                        <div>
                            <p class="font-semibold text-[#F5F7FA]"><span data-ticket-total-count>0</span> vé đã chọn</p>
                            <p class="mt-1 text-xs text-[#9CA3AF]">Tổng tạm tính</p>
                        </div>
                        <p class="text-xl font-bold text-[color:var(--accent-amber)]"><span data-ticket-total-price>0</span> ₫</p>
                    </div>
                    <button type="button" data-ticket-checkout class="cinema-btn-primary w-full rounded-full px-5 py-3.5 text-sm font-bold" disabled>Thanh toán</button>
                    <p data-ticket-message class="mt-3 hidden rounded-xl bg-amber-400/10 px-3 py-2 text-center text-sm text-amber-200">Vui lòng chọn ít nhất một vé.</p>
                    <p class="mt-3 text-center text-xs leading-5 text-[#6B7280]">Vé được giữ tối đa 10 phút khi tạo đơn để bạn hoàn tất thanh toán.</p>
                </div>
            </aside>
        </div>
    </main>

    <script>
        const mapZoomArea = document.querySelector('[data-map-zoom-area]');
        if (mapZoomArea) {
            const mapSource = mapZoomArea.querySelector('[data-map-source]');
            const mapLabel = mapZoomArea.querySelector('[data-map-zoom-label]');
            let mapZoom = 1;

            const focusZoomAt = (clientX, clientY) => {
                const bounds = mapZoomArea.getBoundingClientRect();
                const x = Math.max(0, Math.min(bounds.width, clientX - bounds.left));
                const y = Math.max(0, Math.min(bounds.height, clientY - bounds.top));
                mapSource.style.transformOrigin = `${(x / bounds.width) * 100}% ${(y / bounds.height) * 100}%`;
            };
            const setMapZoom = (nextZoom, clientX, clientY) => {
                mapZoom = Math.max(1, Math.min(5, nextZoom));
                focusZoomAt(clientX, clientY);
                mapSource.style.transform = `scale(${mapZoom})`;
                mapSource.style.cursor = mapZoom > 1 ? 'zoom-in' : 'default';
                mapLabel.textContent = `${Math.round(mapZoom * 100)}%`;
            };

            mapZoomArea.addEventListener('click', (event) => {
                if (event.button !== 0) return;
                setMapZoom(mapZoom + 0.5, event.clientX, event.clientY);
            });
            mapZoomArea.addEventListener('contextmenu', (event) => {
                event.preventDefault();
                setMapZoom(mapZoom - 0.5, event.clientX, event.clientY);
            });
            mapZoomArea.addEventListener('wheel', (event) => {
                event.preventDefault();
                setMapZoom(mapZoom + (event.deltaY < 0 ? 0.25 : -0.25), event.clientX, event.clientY);
            }, { passive: false });
        }

        const ticketList = document.querySelector('[data-ticket-list]');
        if (ticketList) {
            let idempotencyKey = crypto.randomUUID();
            const totalCount = document.querySelector('[data-ticket-total-count]');
            const totalPrice = document.querySelector('[data-ticket-total-price]');
            const checkout = document.querySelector('[data-ticket-checkout]');
            const message = document.querySelector('[data-ticket-message]');
            const formatPrice = (amount) => new Intl.NumberFormat('vi-VN').format(amount);

            const syncRowVisual = (row, quantity) => {
                const available = Number(row.dataset.available);
                const chip = document.querySelector(`[data-seat-chip="${row.dataset.ticketId}"]`);
                row.classList.toggle('cinema-seat--selected', quantity > 0);
                row.classList.toggle('cinema-seat--sold', available === 0);
                if (chip) {
                    chip.classList.toggle('cinema-seat-chip--selected', quantity > 0);
                    chip.classList.toggle('cinema-seat-chip--sold', available === 0);
                    chip.disabled = available === 0;
                }
            };

            const prefillTickets = () => {
                ticketList.querySelectorAll('[data-ticket-row]').forEach((row) => {
                    const output = row.querySelector('[data-ticket-quantity]');
                    const max = Math.min(10, Number(row.dataset.available));
                    const quantity = Math.max(0, Math.min(max, Number(row.dataset.prefillQuantity) || 0));
                    output.textContent = quantity;
                    row.querySelector('[data-ticket-step="-1"]').disabled = quantity === 0;
                    row.querySelector('[data-ticket-step="1"]').disabled = quantity >= max;
                    syncRowVisual(row, quantity);
                });
            };

            const updateTotals = () => {
                let count = 0;
                let price = 0;
                ticketList.querySelectorAll('[data-ticket-row]').forEach((row) => {
                    const quantity = Number(row.querySelector('[data-ticket-quantity]').textContent);
                    count += quantity;
                    price += quantity * Number(row.dataset.price);
                    syncRowVisual(row, quantity);
                });
                totalCount.textContent = count;
                totalPrice.textContent = formatPrice(price);
                checkout.disabled = count === 0;
                message.classList.add('hidden');
            };

            document.querySelector('[data-seat-preview-grid]')?.addEventListener('click', (event) => {
                const chip = event.target.closest('[data-seat-chip]');
                if (!chip || chip.disabled) return;
                const row = ticketList.querySelector(`[data-ticket-id="${chip.dataset.seatChip}"]`);
                const plusBtn = row?.querySelector('[data-ticket-step="1"]');
                if (plusBtn && !plusBtn.disabled) {
                    plusBtn.click();
                } else {
                    row?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            });

            ticketList.addEventListener('click', (event) => {
                const button = event.target.closest('[data-ticket-step]');
                if (!button) return;
                const row = button.closest('[data-ticket-row]');
                const output = row.querySelector('[data-ticket-quantity]');
                const max = Math.min(10, Number(row.dataset.available));
                const quantity = Math.max(0, Math.min(max, Number(output.textContent) + Number(button.dataset.ticketStep)));
                output.textContent = quantity;
                row.querySelector('[data-ticket-step="-1"]').disabled = quantity === 0;
                row.querySelector('[data-ticket-step="1"]').disabled = quantity >= max;
                updateTotals();
            });

            prefillTickets();
            updateTotals();

            checkout.addEventListener('click', async (event) => {
                event.stopImmediatePropagation();
                const tickets = {};
                ticketList.querySelectorAll('[data-ticket-row]').forEach(row => {
                    const quantity = Number(row.querySelector('[data-ticket-quantity]').textContent);
                    if (quantity > 0) tickets[row.dataset.ticketId] = quantity;
                });
                checkout.disabled = true;
                checkout.textContent = 'Đang tạo đơn…';
                const showMessage = (text, success = false) => {
                    message.textContent = text;
                    message.className = `mt-3 rounded-xl px-3 py-2 text-center text-sm ${success ? 'bg-emerald-400/10 text-emerald-200' : 'bg-amber-400/10 text-amber-200'}`;
                };
                try {
                    const response = await fetch(@json(route('orders.store', ['event' => $event->slug])), {
                        method: 'POST',
                        headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
                        body: JSON.stringify({tickets, idempotency_key: idempotencyKey})
                    });
                    const result = await response.json();
                    if (!response.ok) {
                        if (result.final) idempotencyKey = crypto.randomUUID();
                        if (result.stock) {
                            const row = ticketList.querySelector(`[data-ticket-id="${result.stock.id}"]`);
                            if (row) {
                                const available = Number(result.stock.available);
                                row.dataset.available = available;
                                const output = row.querySelector('[data-ticket-quantity]');
                                if (Number(output.textContent) > available) output.textContent = available;
                                row.querySelector('[data-stock-label]').textContent = available ? `Còn ${available} vé` : 'Hết vé';
                                row.querySelector('[data-stock-label]').className = `mt-1 text-xs ${available ? 'text-amber-200' : 'font-semibold text-rose-300'}`;
                                row.querySelector('[data-ticket-step="1"]').disabled = available === 0 || Number(output.textContent) >= Math.min(10, available);
                                row.querySelector('[data-ticket-step="-1"]').disabled = Number(output.textContent) === 0;
                            }
                            updateTotals();
                        }
                        showMessage(result.message || Object.values(result.errors || {}).flat()[0] || 'Không thể tạo đơn. Vui lòng thử lại.');
                        return;
                    }
                    if (result.payment_url) {
                        window.location.assign(result.payment_url);
                        return;
                    }
                    idempotencyKey = crypto.randomUUID();
                    ticketList.querySelectorAll('[data-ticket-row]').forEach(row => {
                        const count = Number(row.querySelector('[data-ticket-quantity]').textContent);
                        row.dataset.available = Math.max(0, Number(row.dataset.available) - count);
                        row.querySelector('[data-ticket-quantity]').textContent = '0';
                        row.querySelector('[data-ticket-step="-1"]').disabled = true;
                        row.querySelector('[data-ticket-step="1"]').disabled = Number(row.dataset.available) === 0;
                        row.querySelector('[data-stock-label]').textContent = Number(row.dataset.available) ? `Còn ${row.dataset.available} vé` : 'Hết vé';
                    });
                    updateTotals();
                    showMessage(`${result.message} Mã đơn: ${result.code}.`, true);
                } catch {
                    showMessage('Mạng không ổn định. Vui lòng thử lại.');
                } finally {
                    checkout.textContent = 'Thanh toán';
                    const currentMessage = message.textContent;
                    updateTotals();
                    if (currentMessage) {
                        message.textContent = currentMessage;
                        message.classList.remove('hidden');
                    }
                }
            });
        }
    </script>
</body>
</html>
