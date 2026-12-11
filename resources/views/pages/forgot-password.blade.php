@php
  $currentThemeMode = session('theme_mode', $siteSettings['theme_mode'] ?? 'light');
  $isDarkMode = in_array($currentThemeMode, ['dark', 'legacy_dark', 'vesper', 'oled_dark'], true);
  $darkVariant = $currentThemeMode === 'legacy_dark'
      ? 'legacy'
      : ($currentThemeMode === 'vesper' ? 'vesper' : ($currentThemeMode === 'oled_dark' ? 'oled' : ''));
@endphp
<!DOCTYPE html>
<html lang="vi" @if($isDarkMode) data-theme="dark" @if($darkVariant !== '') data-dark-variant="{{ $darkVariant }}" @endif @endif>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="{{ asset('js/theme-init.js') }}?v={{ filemtime(public_path('js/theme-init.js')) }}"></script>
    <title>Quên mật khẩu - {{ $siteSettings['site_name'] ?? 'KẾT NỐI' }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth-pages.css') }}?v={{ filemtime(public_path('css/auth-pages.css')) }}">
    <style>:root { --primary-blue: {{ $siteSettings['primary_color'] ?? '#2563eb' }}; --font-family: '{{ $siteSettings['site_font'] ?? 'Inter' }}', 'Inter', sans-serif; }</style>
</head>
<body>
    <header class="navbar">
        <a href="{{ route('home') }}" class="brand"><i class="fa-brands fa-discourse"></i> {{ $siteSettings['site_name'] ?? 'KẾT NỐI' }}</a>
        <a href="{{ route('login') }}" class="back-link"><i class="fa-solid fa-arrow-left"></i> Quay lại Đăng nhập</a>
    </header>
    <main class="wrap">
        <div class="card">
            <div class="auth-center-head">
                <div class="badge"><i class="fa-solid fa-envelope-open-text"></i> Khôi phục tài khoản</div>
                <h1 class="title">Quên mật khẩu?</h1>
                <p class="sub">Nhập email đã đăng ký để nhận mã OTP 6 số đặt lại mật khẩu mới.</p>
            </div>

            @if(session('email_error') || session('error') || $errors->any())
                <div class="alert alert-err">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ session('email_error') ?: (session('error') ?: $errors->first()) }}</span>
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST">
                @csrf
                <label class="label">Email tài khoản đã đăng ký <span class="auth-req">*</span></label>
                <input type="email" name="email" class="input" placeholder="email@example.com" value="{{ old('email') }}" required>

                <button type="submit" class="btn"><i class="fa-solid fa-paper-plane"></i> Gửi mã OTP 6 số qua Email</button>

                <div class="auth-sub-link">
                    Đã có mã OTP trong hộp thư? <a href="{{ route('password.reset.form') }}">Nhập mã đặt lại mật khẩu</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
