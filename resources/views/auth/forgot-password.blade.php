<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Quên mật khẩu | Tixtak</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="cinema-canvas cinema-ambient-container flex min-h-screen items-center justify-center px-4 py-8 antialiased">
    <div aria-hidden="true" class="pointer-events-none absolute -top-28 left-1/2 -z-10 h-96 w-[min(90vw,680px)] -translate-x-1/2 rounded-full bg-[radial-gradient(circle,var(--accent-primary-glow),transparent_68%)] opacity-60 blur-3xl"></div>

    <main class="cinema-surface w-full max-w-[480px] rounded-3xl p-6 shadow-2xl shadow-black/70 sm:p-8">
        <a href="{{ route('login') }}" class="relative block h-[48px] w-[150px] overflow-hidden" aria-label="Tixtak">
            <img src="{{ asset('images/logo_web.png') }}" alt="Tixtak" class="absolute left-1/2 top-1/2 h-[168px] w-[168px] max-w-none -translate-x-1/2 -translate-y-1/2 object-contain">
        </a>

        <section class="mt-5">
            @if ($email)
                <h1 class="text-2xl font-bold tracking-tight text-[#F5F7FA]">Nhập mã 8 chữ số gửi tới Gmail</h1>
                <p class="mt-2 break-all text-sm text-[#9CA3AF]">
                    {{ $email }}
                    <a href="{{ route('password.request', ['edit' => 1]) }}" class="ml-1.5 text-[color:var(--accent-amber)] underline underline-offset-2">Sửa</a>
                </p>
            @else
                <h1 class="text-2xl font-bold tracking-tight text-[#F5F7FA]">Quên mật khẩu?</h1>
                <p class="mt-2 text-sm text-[#9CA3AF]">Nhập Gmail để nhận mã xác minh và tạo mật khẩu mới.</p>
            @endif

            @if (session('status'))
                <p class="mt-4 rounded-xl border border-emerald-400/20 bg-emerald-500/10 px-3.5 py-2.5 text-xs text-emerald-200" role="status">{{ session('status') }}</p>
            @endif

            @if ($email)
                <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-3.5">
                    @csrf
                    <div>
                        <label for="code" class="sr-only">Mã OTP 8 chữ số</label>
                        <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{8}" maxlength="8" required autofocus placeholder="Mã 8 chữ số*" value="{{ old('code') }}" class="cinema-input h-[50px] px-4 text-sm tracking-widest">
                        @error('code')<p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="password" class="sr-only">Mật khẩu mới</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" minlength="6" required placeholder="Mật khẩu mới (ít nhất 6 ký tự)*" class="cinema-input h-[50px] px-4 text-sm">
                        @error('password')<p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="sr-only">Xác nhận mật khẩu mới</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="6" required placeholder="Xác nhận mật khẩu mới*" class="cinema-input h-[50px] px-4 text-sm">
                    </div>
                    <button type="submit" class="cinema-btn-primary mt-2 flex h-11 w-full items-center justify-center rounded-full px-5 text-sm font-bold">Cập nhật mật khẩu</button>
                </form>
                <form method="POST" action="{{ route('password.email') }}" class="mt-3 flex justify-end">
                    @csrf
                    <input type="hidden" name="email" value="{{ $email }}">
                    <button type="submit" class="text-xs text-[#9CA3AF] underline underline-offset-2 hover:text-[#F5F7FA]">Gửi lại mã</button>
                </form>
            @else
                <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="sr-only">Gmail</label>
                        <input id="email" name="email" type="email" inputmode="email" autocomplete="email" required autofocus placeholder="Gmail*" value="{{ old('email') }}" class="cinema-input h-[50px] px-4 text-sm">
                        @error('email')<p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="cinema-btn-primary flex h-11 w-full items-center justify-center rounded-full px-5 text-sm font-bold">Gửi mã OTP</button>
                </form>
            @endif

            <p class="mt-6 text-center">
                <a href="{{ route('login') }}" class="text-xs text-[#9CA3AF] underline underline-offset-2 hover:text-[#F5F7FA]">Quay lại đăng nhập</a>
            </p>
        </section>
    </main>
</body>
</html>
