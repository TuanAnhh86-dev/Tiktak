@extends('admin.layout')
@section('title', 'Khách hàng')
@section('content')
    <div class="mb-7"><p class="text-xs font-semibold uppercase tracking-[.18em] text-[color:var(--accent-amber)]">Tài khoản</p><h1 class="mt-2 text-3xl font-bold text-[#F5F7FA]">Quản lý khách hàng</h1><p class="mt-2 text-sm text-[#9CA3AF]">Tra cứu khách hàng, số giao dịch và tổng tiền đã thanh toán.</p></div>
    <form method="GET" action="{{ route('admin.customers') }}" class="cinema-surface mb-5 flex flex-wrap gap-3 rounded-2xl p-4"><input type="search" name="q" value="{{ request('q') }}" placeholder="Tên hoặc email khách hàng" aria-label="Tìm khách hàng" class="cinema-input min-w-0 flex-1 px-4 py-2.5 text-sm"><button class="cinema-btn-primary rounded-xl px-5 py-2.5 text-sm font-semibold">Tìm khách hàng</button>@if (request()->has('q'))<a href="{{ route('admin.customers') }}" class="cinema-pill rounded-xl px-5 py-2.5 text-center text-sm">Xóa lọc</a>@endif</form>
    <p class="mb-3 text-sm text-[#9CA3AF]">{{ $customers->total() }} khách hàng</p>
    <div class="space-y-3">
        @forelse ($customers as $customer)
            <article class="cinema-card flex flex-wrap items-center justify-between gap-4 rounded-2xl p-5">
                <div class="min-w-0"><h2 class="font-bold text-[#F5F7FA]">{{ $customer->name }}</h2><p class="mt-1 break-all text-sm text-[#9CA3AF]">{{ $customer->email }}</p><p class="mt-2 text-xs text-[#6B7280]">Tham gia {{ $customer->created_at->format('d/m/Y') }} · {{ $customer->orders_count }} giao dịch · Gần nhất: {{ $customer->orders_max_created_at ? \Illuminate\Support\Carbon::parse($customer->orders_max_created_at)->format('d/m/Y') : 'Chưa có' }}</p></div>
                <div class="flex items-center gap-4"><div class="text-right"><p class="text-xs text-[#9CA3AF]">Đã thanh toán</p><p class="mt-1 font-bold text-[color:var(--accent-amber)]">{{ number_format($customer->paid_total ?? 0, 0, ',', '.') }} ₫</p></div><a href="{{ route('admin.orders', ['q' => $customer->email]) }}" class="cinema-pill rounded-full px-4 py-2 text-sm font-semibold">Xem giao dịch</a></div>
            </article>
        @empty<div class="cinema-surface rounded-2xl border-dashed p-12 text-center text-[#9CA3AF]">Không tìm thấy khách hàng.</div>@endforelse
    </div>
    <div class="mt-6">{{ $customers->links() }}</div>
@endsection
