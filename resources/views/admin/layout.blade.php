<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quản trị') | Tixtak</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="cinema-canvas min-h-screen antialiased [overflow-x:clip]">
    <div class="pointer-events-none fixed inset-0 -z-10 bg-[radial-gradient(ellipse_at_top,var(--accent-primary-soft),transparent_52%)]"></div>
    <header class="sticky top-0 z-30 border-b border-[color:var(--border-subtle)] bg-[#0B0D12]/90 shadow-2xl shadow-black/30 backdrop-blur-xl">
        <div class="mx-auto flex max-w-[1600px] flex-wrap items-center gap-4 px-4 py-3 sm:px-6 xl:flex-nowrap xl:px-8">
            <a href="{{ route('admin.dashboard') }}" class="mr-auto flex shrink-0 items-center gap-3">
                <span class="grid size-10 place-items-center rounded-xl bg-[color:var(--accent-primary)] text-lg font-black text-white shadow-[0_0_20px_var(--accent-primary-glow)]">T</span>
                <span><span class="block font-bold tracking-wide text-[#F5F7FA]">Tixtak</span><span class="block text-[11px] text-[#6B7280]">Khu vực quản trị</span></span>
            </a>
            <nav class="order-3 flex w-full gap-1 overflow-x-auto border-t border-white/5 pt-2 xl:order-none xl:w-auto xl:border-0 xl:pt-0" aria-label="Điều hướng quản trị">
                <a href="{{ route('admin.dashboard') }}" @class(['whitespace-nowrap rounded-xl px-3.5 py-2 text-sm transition-colors', 'bg-[color:var(--accent-primary-soft)] font-semibold text-[#F5F7FA] ring-1 ring-[color:var(--accent-primary)]/40' => request()->routeIs('admin.dashboard'), 'text-[#9CA3AF] hover:bg-[#1E2230] hover:text-[#F5F7FA]' => !request()->routeIs('admin.dashboard')])>Tổng quan</a>
                <a href="{{ route('admin.events') }}" @class(['whitespace-nowrap rounded-xl px-3.5 py-2 text-sm transition-colors', 'bg-[color:var(--accent-primary-soft)] font-semibold text-[#F5F7FA] ring-1 ring-[color:var(--accent-primary)]/40' => request()->routeIs('admin.events*'), 'text-[#9CA3AF] hover:bg-[#1E2230] hover:text-[#F5F7FA]' => !request()->routeIs('admin.events*')])>Sự kiện</a>
                <a href="{{ route('admin.orders') }}" @class(['whitespace-nowrap rounded-xl px-3.5 py-2 text-sm transition-colors', 'bg-[color:var(--accent-primary-soft)] font-semibold text-[#F5F7FA] ring-1 ring-[color:var(--accent-primary)]/40' => request()->routeIs('admin.orders*'), 'text-[#9CA3AF] hover:bg-[#1E2230] hover:text-[#F5F7FA]' => !request()->routeIs('admin.orders*')])>Đơn vé</a>
                <a href="{{ route('admin.customers') }}" @class(['whitespace-nowrap rounded-xl px-3.5 py-2 text-sm transition-colors', 'bg-[color:var(--accent-primary-soft)] font-semibold text-[#F5F7FA] ring-1 ring-[color:var(--accent-primary)]/40' => request()->routeIs('admin.customers'), 'text-[#9CA3AF] hover:bg-[#1E2230] hover:text-[#F5F7FA]' => !request()->routeIs('admin.customers')])>Khách hàng</a>
            </nav>
            <div class="flex shrink-0 items-center gap-3 text-sm">
                <span class="hidden max-w-40 truncate text-[#9CA3AF] md:block">{{ auth()->user()->name }}</span>
                <a href="{{ route('admin.qr-scan') }}" class="cinema-btn-primary rounded-full px-4 py-2 text-xs font-bold">Quét QR</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="cinema-pill rounded-full px-4 py-2 text-xs font-semibold">Đăng xuất</button></form>
            </div>
        </div>
    </header>
    <main class="mx-auto max-w-[1600px] px-4 py-7 sm:px-6 sm:py-9 xl:px-8">
        @if (session('status'))<div class="mb-6 rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200 shadow-lg shadow-black/20">{{ session('status') }}</div>@endif
        @if ($errors->any())<div class="mb-6 rounded-2xl border border-rose-400/20 bg-rose-500/10 px-4 py-3 text-sm text-rose-200 shadow-lg shadow-black/20">{{ $errors->first() }}</div>@endif
        @yield('content')
    </main>
</body>
</html>
