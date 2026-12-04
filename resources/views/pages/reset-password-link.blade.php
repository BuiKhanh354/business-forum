<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lại mật khẩu - {{ $siteSettings['site_name'] ?? 'KẾT NỐI' }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth-pages.css') }}?v={{ filemtime(public_path('css/auth-pages.css')) }}">
</head>
<body>
    <header class="navbar">
        <a href="{{ route('home') }}" class="brand"><i class="fa-brands fa-discourse" style="color: {{ $siteSettings['primary_color'] ?? '#2563eb' }};"></i> {{ $siteSettings['site_name'] ?? 'KẾT NỐI' }}</a>
        <a href="{{ route('login') }}" class="back-link"><i class="fa-solid fa-arrow-left"></i> Quay lại Đăng nhập</a>
    </header>
    <main class="wrap">
        <div class="card">
            <div style="text-align:center;">
                <div class="badge"><i class="fa-solid fa-key"></i> Link khôi phục 1 lần</div>
                <h1 class="title">Đặt lại mật khẩu mới</h1>
                <p class="sub">Tạo mật khẩu mới cho tài khoản <strong>{{ $email }}</strong>. Bạn cũng có thể đặt lại Mã PIN Smart OTP 6 số mới.</p>
            </div>

            @if(session('error') || $errors->any())
                <div class="alert alert-err">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ session('error') ?: $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('password.reset.token.submit') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ old('email', $email) }}">

                <label class="label">Mật khẩu mới <span style="color:#ef4444;">*</span></label>
                <input type="password" name="password" class="input" placeholder="Tối thiểu 6 ký tự" minlength="6" required>

                <label class="label">Nhập lại mật khẩu mới <span style="color:#ef4444;">*</span></label>
                <input type="password" name="password_confirmation" class="input" placeholder="Nhập lại mật khẩu mới..." minlength="6" required>

                <label class="label">Đặt lại Mã PIN Smart OTP 6 số mới <span style="font-weight:500;color:#64748b;">(Tùy chọn)</span></label>
                <input type="password" name="security_pin" class="input" placeholder="Nhập 6 chữ số mới nếu muốn đổi..." maxlength="6" pattern="\d{6}" inputmode="numeric">

                <button type="submit" class="btn"><i class="fa-solid fa-check"></i> Lưu mật khẩu mới</button>
            </form>
        </div>
    </main>
</body>
</html>
