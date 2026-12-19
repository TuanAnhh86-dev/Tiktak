<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Đăng nhập | Tixtak</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="cinema-canvas cinema-ambient-container flex min-h-screen items-center justify-center px-4 py-8 antialiased">
    <div aria-hidden="true" class="pointer-events-none absolute -top-28 left-1/2 -z-10 h-96 w-[min(90vw,680px)] -translate-x-1/2 rounded-full bg-[radial-gradient(circle,var(--accent-primary-glow),transparent_68%)] opacity-60 blur-3xl"></div>

    <main class="cinema-surface w-full max-w-[480px] rounded-3xl p-6 shadow-2xl shadow-black/70 sm:p-8">
        <a href="{{ route('login') }}" class="relative block h-[48px] w-[150px] overflow-hidden" aria-label="Tixtak">
            <img src="{{ asset('images/logo_web.png') }}" alt="Tixtak" class="absolute left-1/2 top-1/2 h-[168px] w-[168px] max-w-none -translate-x-1/2 -translate-y-1/2 object-contain">
        </a>

        <section class="mt-5">
            <h1 class="text-2xl font-bold tracking-tight text-[#F5F7FA]">
                Đăng nhập hoặc tham gia Tixtak
            </h1>
            <p class="mt-1.5 text-sm text-[#9CA3AF]">Việt Nam &middot; Đặt vé sự kiện &amp; âm nhạc</p>

            @if (session('status'))
                <div class="mt-4 rounded-xl border border-emerald-400/20 bg-emerald-500/10 px-3.5 py-2.5 text-xs text-emerald-200" role="status">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.authenticate') }}" class="mt-6" data-login-form data-clear-password="{{ $errors->has('email') ? 'true' : 'false' }}">
                @csrf

                <div>
                    <label for="email" class="sr-only">Địa chỉ Gmail</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        inputmode="email"
                        required
                        autofocus
                        placeholder="Gmail*"
                        aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                        class="cinema-input h-[50px] px-4 text-sm aria-[invalid=true]:border-rose-500"
                    >
                    @error('email')
                        <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-3.5">
                    <label for="password" class="sr-only">Mật khẩu</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="{{ $errors->has('email') ? 'new-password' : 'current-password' }}"
                        required
                        placeholder="Mật khẩu*"
                        aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                        class="cinema-input h-[50px] px-4 text-sm aria-[invalid=true]:border-rose-500"
                    >
                    @error('password')
                        <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-3 flex justify-end">
                    <a href="{{ route('password.request') }}" class="text-xs font-medium text-[#9CA3AF] underline underline-offset-2 transition-colors hover:text-[#F5F7FA]">
                        Quên mật khẩu?
                    </a>
                </div>

                <p class="mt-5 text-xs leading-5 text-[#6B7280]">
                    Bằng cách tiếp tục, bạn đồng ý với
                    <button type="button" onclick="document.getElementById('privacy-dialog').showModal()" class="font-medium text-[#9CA3AF] underline underline-offset-2 hover:text-[#F5F7FA]">Chính sách quyền riêng tư</button>
                    và <button type="button" onclick="document.getElementById('terms-dialog').showModal()" class="font-medium text-[#9CA3AF] underline underline-offset-2 hover:text-[#F5F7FA]">Điều khoản sử dụng</button> của Tixtak.
                </p>

                <button type="submit" class="cinema-btn-primary mt-6 flex h-11 w-full items-center justify-center rounded-full px-6 text-sm font-bold">
                    Đăng nhập
                </button>
            </form>

            <p class="mt-6 text-center text-xs text-[#9CA3AF]">
                Chưa có tài khoản?
                <a href="{{ route('register') }}" class="font-semibold text-[color:var(--accent-amber)] underline underline-offset-2 hover:text-amber-300">Đăng ký</a>
            </p>
        </section>
    </main>

    <dialog id="privacy-dialog" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-white/10 bg-[#121216] p-6 text-[#F5F7FA] shadow-2xl backdrop:bg-black/80">
        <div class="flex items-center justify-between border-b border-white/10 pb-3">
            <h2 class="text-base font-bold">Chính sách quyền riêng tư</h2>
            <button type="button" onclick="this.closest('dialog').close()" class="text-xl text-[#9CA3AF] hover:text-white">&times;</button>
        </div>
        <p class="mt-4 text-sm leading-6 text-[#9CA3AF]">Tixtak chỉ sử dụng tên và địa chỉ Gmail của bạn để xác thực tài khoản, gửi mã OTP bảo mật và xuất vé QR điện tử cho các đơn đặt vé của bạn.</p>
    </dialog>

    <dialog id="terms-dialog" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-white/10 bg-[#121216] p-6 text-[#F5F7FA] shadow-2xl backdrop:bg-black/80">
        <div class="flex items-center justify-between border-b border-white/10 pb-3">
            <h2 class="text-base font-bold">Điều khoản sử dụng</h2>
            <button type="button" onclick="this.closest('dialog').close()" class="text-xl text-[#9CA3AF] hover:text-white">&times;</button>
        </div>
        <p class="mt-4 text-sm leading-6 text-[#9CA3AF]">Vé được giữ tối đa 10 phút sau khi tạo đơn. Sau khi thanh toán thành công, mã QR chỉ có hiệu lực check-in một lần tại cổng sự kiện.</p>
    </dialog>

    <script>
        (() => {
            const form = document.querySelector('[data-login-form]');
            if (form?.dataset.clearPassword !== 'true') return;

            const clearPassword = () => {
                const password = form.querySelector('input[name="password"]');
                if (password) password.value = '';
            };

            clearPassword();
            window.addEventListener('pageshow', clearPassword);
            window.setTimeout(clearPassword, 100);
        })();
    </script>
</body>
</html>
