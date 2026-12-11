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
    <title>Đặt lại mật khẩu - {{ $siteSettings['site_name'] ?? 'KẾT NỐI' }}</title>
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
                <div class="badge"><i class="fa-solid fa-key"></i> Xác nhận OTP Email</div>
                <h1 class="title">Đặt lại mật khẩu mới</h1>
                <p class="sub">Nhập mã xác nhận 6 số đã gửi về Email của bạn cùng mật khẩu mới.</p>
            </div>

            @if(session('success'))
                <div class="alert alert-ok"><i class="fa-solid fa-circle-check"></i> <span>{{ session('success') }}</span></div>
            @endif
            @if(session('error') || $errors->any())
                <div class="alert alert-err"><i class="fa-solid fa-circle-exclamation"></i> <span>{{ session('error') ?: $errors->first() }}</span></div>
            @endif

            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <label class="label">Email đã đăng ký <span class="auth-req">*</span></label>
                <input type="email" name="email" class="input" value="{{ old('email', $email) }}" placeholder="email@gmail.com" required>

                <label class="label">Mã xác nhận 6 số <span class="auth-req">*</span></label>
                <input type="text" name="code" class="input" maxlength="6" pattern="\d{6}" inputmode="numeric" placeholder="Nhập 6 chữ số từ Email..." required>

                <label class="label">Mật khẩu mới <span class="auth-req">*</span></label>
                <input type="password" name="password" class="input" placeholder="Tối thiểu 6 ký tự" minlength="6" required>

                <label class="label">Nhập lại mật khẩu mới <span class="auth-req">*</span></label>
                <input type="password" name="password_confirmation" class="input" placeholder="Nhập lại mật khẩu mới..." minlength="6" required>

                <button type="submit" class="btn"><i class="fa-solid fa-check"></i> Cập nhật mật khẩu mới</button>
            </form>
        </div>
    </main>
</body>
</html>
