<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Đăng ký tài khoản - {{ $siteSettings['site_name'] ?? 'KẾT NỐI' }} Business Community</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/auth-pages.css') }}?v={{ filemtime(public_path('css/auth-pages.css')) }}">
</head>
<body>
  <header class="login-navbar">
    <a href="{{ route('home') }}" class="site-logo">
      <div class="logo-badge"><i class="fa-brands fa-discourse"></i></div>
      <div class="logo-text-wrap">
        <span class="main-name">{{ $siteSettings['site_name'] ?? 'KẾT NỐI' }}</span>
        <span class="sub-name">BUSINESS COMMUNITY</span>
      </div>
    </a>
    <a href="{{ route('home') }}" class="login-back-link">
      <i class="fa-solid fa-arrow-left"></i>
      <span>Quay lại Trang chủ</span>
    </a>
  </header>

  <main class="login-container">
    <div class="login-card">
      <div class="login-header">
        <div class="login-badge-wrap">
          <i class="fa-solid fa-user-plus"></i>
          <span>Đăng ký thành viên</span>
        </div>
        <h1 class="login-title">Tạo tài khoản mới</h1>
        <p class="login-subtitle">Tham gia thảo luận, bình luận và kết nối cùng cộng đồng</p>
      </div>

      @if($errors->any())
      <div class="login-alert login-alert-error">
        <i class="fa-solid fa-circle-exclamation"></i>
        <span>{{ $errors->first() }}</span>
      </div>
      @endif

      @if(session('error'))
      <div class="login-alert login-alert-error">
        <i class="fa-solid fa-circle-exclamation"></i>
        <span>{{ session('error') }}</span>
      </div>
      @endif

      <form action="{{ route('register.submit') }}" method="POST">
        @csrf
        <div class="form-group">
          <label class="form-label" for="regName">Họ và tên <span style="color:#ef4444;">*</span></label>
          <div class="link-input-container">
            <span class="link-icon"><i class="fa-regular fa-user"></i></span>
            <input type="text" name="name" id="regName" class="form-input" placeholder="Nguyễn Văn A" value="{{ old('name') }}" required>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="regEmail">Địa chỉ Email <span style="color:#ef4444;">*</span></label>
          <div class="link-input-container">
            <span class="link-icon"><i class="fa-regular fa-envelope"></i></span>
            <input type="email" name="email" id="regEmail" class="form-input" placeholder="email@example.com" value="{{ old('email') }}" required>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="regPassword">Mật khẩu <span style="color:#ef4444;">*</span></label>
          <div class="link-input-container">
            <span class="link-icon"><i class="fa-solid fa-key"></i></span>
            <input type="password" name="password" id="regPassword" class="form-input" placeholder="Tối thiểu 6 ký tự" required minlength="6">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="regPasswordConfirm">Nhập lại mật khẩu <span style="color:#ef4444;">*</span></label>
          <div class="link-input-container">
            <span class="link-icon"><i class="fa-solid fa-shield-halved"></i></span>
            <input type="password" name="password_confirmation" id="regPasswordConfirm" class="form-input" placeholder="Nhập lại mật khẩu..." required minlength="6">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="regSecurityPin">Mã PIN Smart OTP 6 số <span style="color:#ef4444;">*</span> <span style="font-weight:500;color:#64748b;">(Tự đặt để lấy lại mật khẩu khi quên)</span></label>
          <div class="link-input-container">
            <span class="link-icon"><i class="fa-solid fa-hashtag"></i></span>
            <input type="password" name="security_pin" id="regSecurityPin" class="form-input" placeholder="Nhập 6 chữ số bí mật (VD: 123456)" maxlength="6" pattern="\d{6}" inputmode="numeric" required>
          </div>
        </div>

        <button type="submit" class="btn-login-submit">
          <span>Đăng ký tài khoản</span>
          <i class="fa-solid fa-arrow-right"></i>
        </button>

        <div style="margin-top: 1.25rem; text-align: center; font-size: 0.85rem; color: var(--text-muted); border-top: 1px solid var(--border-color); padding-top: 1.1rem;">
          Đã có tài khoản?
          <a href="{{ route('login') }}" style="color: var(--primary-blue); font-weight: 700; text-decoration: none;">Đăng nhập ngay</a>
        </div>
      </form>
    </div>
  </main>

  <footer class="login-footer">
    &copy; {{ date('Y') }} {{ $siteSettings['site_name'] ?? 'KẾT NỐI' }} Business Community.
  </footer>
</body>
</html>
