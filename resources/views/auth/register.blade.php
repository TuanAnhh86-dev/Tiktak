<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Đăng ký | Tixtak</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="cinema-canvas cinema-ambient-container flex min-h-screen items-center justify-center px-4 py-8 antialiased">
    <div aria-hidden="true" class="pointer-events-none absolute -top-28 left-1/2 -z-10 h-96 w-[min(90vw,680px)] -translate-x-1/2 rounded-full bg-[radial-gradient(circle,var(--accent-primary-glow),transparent_68%)] opacity-60 blur-3xl"></div>

    <main class="cinema-surface w-full max-w-[480px] rounded-3xl p-6 shadow-2xl shadow-black/70 sm:p-8">
        <a href="{{ route('login') }}" class="relative block h-[48px] w-[150px] overflow-hidden" aria-label="Tixtak">
            <img src="{{ asset('images/logo_web.png') }}" alt="Tixtak" class="absolute left-1/2 top-1/2 h-[168px] w-[168px] max-w-none -translate-x-1/2 -translate-y-1/2 object-contain">
        </a>

        <section class="mt-5">
            @if ($pendingRegistration)
                <h1 class="text-2xl font-bold tracking-tight text-[#F5F7FA]">Xác minh Gmail của bạn</h1>
                <p class="mt-2 break-all text-sm text-[#9CA3AF]">
                    {{ $pendingRegistration['email'] }}
                    <a href="{{ route('register', ['edit' => 1]) }}" class="ml-1.5 text-[color:var(--accent-amber)] underline underline-offset-2">Sửa</a>
                </p>
            @else
                <h1 class="text-2xl font-bold tracking-tight text-[#F5F7FA]">Tạo tài khoản Tixtak</h1>
                <p class="mt-2 text-sm text-[#9CA3AF]">Nhập thông tin, xác minh Gmail rồi tạo mật khẩu.</p>
            @endif

            @if (session('status'))
                <p class="mt-4 rounded-xl border border-emerald-400/20 bg-emerald-500/10 px-3.5 py-2.5 text-xs text-emerald-200" role="status">{{ session('status') }}</p>
            @endif

            @if ($pendingRegistration)
                <form method="POST" action="{{ route('register.verify') }}" class="mt-6 space-y-3.5">
                    @csrf
                    <div>
                        <label for="code" class="sr-only">Mã OTP 8 chữ số</label>
                        <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{8}" maxlength="8" required autofocus placeholder="Mã 8 chữ số*" value="{{ old('code') }}" class="cinema-input h-[50px] px-4 text-sm tracking-widest">
                        @error('code')<p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="password" class="sr-only">Mật khẩu</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" minlength="6" required placeholder="Mật khẩu (ít nhất 6 ký tự)*" class="cinema-input h-[50px] px-4 text-sm">
                        @error('password')<p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="sr-only">Xác nhận mật khẩu</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="6" required placeholder="Xác nhận mật khẩu*" class="cinema-input h-[50px] px-4 text-sm">
                    </div>
                    <button type="submit" class="cinema-btn-primary mt-2 flex h-11 w-full items-center justify-center rounded-full px-5 text-sm font-bold">Xác nhận và tạo tài khoản</button>
                </form>
                <form method="POST" action="{{ route('register.send-code') }}" class="mt-3 flex justify-end">
                    @csrf
                    <input type="hidden" name="name" value="{{ $pendingRegistration['name'] }}">
                    <input type="hidden" name="email" value="{{ $pendingRegistration['email'] }}">
                    <button type="submit" class="text-xs text-[#9CA3AF] underline underline-offset-2 hover:text-[#F5F7FA]">Gửi lại mã</button>
                </form>
            @else
                <form method="POST" action="{{ route('register.send-code') }}" class="mt-6 space-y-3.5">
                    @csrf
                    <div>
                        <label for="name" class="sr-only">Họ và tên</label>
                        <input id="name" name="name" type="text" autocomplete="name" required maxlength="255" placeholder="Họ và tên*" value="{{ old('name') }}" class="cinema-input h-[50px] px-4 text-sm">
                        @error('name')<p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="sr-only">Gmail</label>
                        <input id="email" name="email" type="email" inputmode="email" autocomplete="email" required maxlength="255" placeholder="Gmail*" value="{{ old('email') }}" class="cinema-input h-[50px] px-4 text-sm">
                        @error('email')<p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="cinema-btn-primary mt-2 flex h-11 w-full items-center justify-center rounded-full px-5 text-sm font-bold">Gửi mã xác minh</button>
                </form>
            @endif

            <p class="mt-6 text-center text-xs text-[#9CA3AF]">Đã có tài khoản? <a href="{{ route('login') }}" class="font-semibold text-[color:var(--accent-amber)] underline underline-offset-2 hover:text-amber-300">Đăng nhập</a></p>
        </section>
    </main>
</body>
</html>
