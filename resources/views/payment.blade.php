<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán {{ $order->code }} | Tixtak</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="cinema-canvas min-h-screen antialiased [overflow-x:clip]">
    @include('partials.site-header')

    <main class="mx-auto max-w-2xl px-4 py-10 sm:px-6">
        <a href="{{ route('my-tickets') }}" class="cinema-pill inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold">&larr; Vé của tôi</a>

        <section class="cinema-surface mt-5 rounded-3xl p-6 shadow-2xl shadow-black/50 sm:p-8">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[color:var(--accent-amber)]">Thanh toán đơn vé</p>
            <h1 class="mt-2 text-2xl font-bold text-[#F5F7FA]">Đơn {{ $order->code }}</h1>

            @if (session('status'))
                <p class="mt-4 rounded-xl border border-white/10 bg-[#171923] p-3.5 text-sm text-[#F5F7FA]" role="status">{{ session('status') }}</p>
            @endif

            <div class="mt-6 divide-y divide-[color:var(--border-subtle)] border-y border-[color:var(--border-subtle)]">
                @foreach ($order->items as $item)
                    <div class="flex justify-between gap-4 py-3.5 text-sm">
                        <span class="text-[#F5F7FA]">{{ $item->ticket_name }} <span class="text-[#9CA3AF]">&times; {{ $item->quantity }}</span></span>
                        <span class="font-medium text-[#F5F7FA]">{{ number_format($item->subtotal, 0, ',', '.') }} ₫</span>
                    </div>
                @endforeach
                <div class="flex justify-between gap-4 py-4 text-base font-bold">
                    <span class="text-[#F5F7FA]">Tổng thanh toán</span>
                    <span class="text-xl text-[color:var(--accent-amber)]">{{ number_format($order->total, 0, ',', '.') }} ₫</span>
                </div>
            </div>

            @if ($order->paymentTransactions->isNotEmpty())
                <section class="mt-6 rounded-2xl border border-[color:var(--border-subtle)] bg-[#171923] p-4" aria-label="Lịch sử giao dịch VNPay">
                    <h2 class="text-sm font-semibold text-[#F5F7FA]">Lịch sử giao dịch VNPay</h2>
                    <div class="mt-3 space-y-3">
                        @foreach ($order->paymentTransactions as $transaction)
                            <div class="rounded-xl border border-white/10 bg-[#0B0D12]/60 p-3 text-sm">
                                <p class="font-medium text-[#F5F7FA]">{{ $transaction->callback_type === 'ipn' ? 'IPN' : 'Return URL' }} &middot; {{ $transaction->created_at->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i:s') }}</p>
                                <p class="mt-1 text-[#9CA3AF]">Mã giao dịch: {{ $transaction->transaction_no ?? '—' }} &middot; Mã phản hồi: {{ $transaction->response_code ?? '—' }} &middot; Trạng thái: {{ $transaction->transaction_status ?? '—' }}</p>
                                <p class="mt-1 text-xs text-[#6B7280]">Chữ ký {{ $transaction->signature_valid ? 'hợp lệ' : 'không hợp lệ' }}{{ $transaction->bank_code ? ' · Ngân hàng: '.$transaction->bank_code : '' }}</p>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($order->status === 'pending')
                <div class="mt-6 rounded-2xl border border-[color:var(--accent-amber)]/30 bg-[color:var(--accent-amber-soft)] p-4" role="status">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="font-semibold text-amber-100">Đơn được giữ vé trong tối đa 10 phút</h2>
                        @if ($order->expires_at)
                            <span data-hold-countdown="{{ $order->expires_at->toIso8601String() }}" class="rounded-full bg-[#0B0D12]/70 px-3 py-1 text-xs font-bold tabular-nums text-[color:var(--accent-amber)]">--:--</span>
                        @endif
                    </div>
                    <p class="mt-2 text-sm leading-6 text-amber-100/85">Hoàn tất thanh toán trước {{ $order->expires_at?->timezone('Asia/Ho_Chi_Minh')->format('H:i:s d/m/Y') }}. Đơn sẽ tự hủy khi hết hạn.</p>
                </div>

                <div class="mt-6 flex flex-wrap justify-between gap-3">
                    <form method="POST" action="{{ route('orders.cancel', $order) }}" class="flex flex-wrap gap-2">
                        @csrf
                        <button class="rounded-full border border-rose-400/30 bg-rose-500/10 px-5 py-3 text-sm font-semibold text-rose-200 transition-colors hover:bg-rose-500/20">Hủy đơn chưa thanh toán</button>
                    </form>
                    @if ($vnpayConfigured)
                        <form method="POST" action="{{ route('payment.vnpay.start', $order) }}">
                            @csrf
                            <button data-vnpay-submit class="cinema-btn-primary rounded-full px-6 py-3 text-sm font-bold">Thanh toán qua VNPay Sandbox</button>
                        </form>
                    @else
                        <p class="self-center text-sm text-rose-300">Chưa cấu hình VNPAY_TMN_CODE và VNPAY_HASH_SECRET.</p>
                    @endif
                </div>
            @elseif ($order->status === 'confirmed')
                <div class="mt-6 rounded-2xl border border-emerald-400/25 bg-emerald-500/10 p-4">
                    <h2 class="font-semibold text-emerald-200">Đơn đã thanh toán</h2>
                    <p class="mt-1.5 text-sm text-emerald-100/80">Vé đã được xác nhận. Bạn có thể mở mục Vé của tôi để xem mã QR check-in.</p>
                </div>
            @else
                <div class="mt-6 rounded-2xl border border-white/10 bg-[#171923] p-4">
                    <h2 class="font-semibold text-[#F5F7FA]">Đơn đã hủy</h2>
                    <p class="mt-1.5 text-sm text-[#9CA3AF]">Đơn chưa thanh toán này đã bị hủy.</p>
                </div>
            @endif
        </section>
    </main>

    <script>
        (() => {
            const badge = document.querySelector('[data-hold-countdown]');
            if (!badge) return;
            const expiresAt = Date.parse(badge.dataset.holdCountdown);
            const vnpayBtn = document.querySelector('[data-vnpay-submit]');

            const tick = () => {
                const remainingSec = Math.max(0, Math.floor((expiresAt - Date.now()) / 1000));
                const mins = String(Math.floor(remainingSec / 60)).padStart(2, '0');
                const secs = String(remainingSec % 60).padStart(2, '0');
                badge.textContent = remainingSec > 0 ? `Còn ${mins}:${secs}` : 'Đã hết hạn';
                if (remainingSec === 0 && vnpayBtn) {
                    vnpayBtn.disabled = true;
                }
            };

            tick();
            const timer = window.setInterval(() => {
                tick();
                if (Date.now() >= expiresAt) window.clearInterval(timer);
            }, 1000);
        })();
    </script>
</body>
</html>
