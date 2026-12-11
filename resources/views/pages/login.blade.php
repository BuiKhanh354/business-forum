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
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="{{ asset('js/theme-init.js') }}?v={{ filemtime(public_path('js/theme-init.js')) }}"></script>
    <title>Đăng nhập Quản trị viên - KẾT NỐI Business Community</title>
    
    <!-- Font Awesome Icons 6.5.1 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/auth-pages.css') }}?v={{ filemtime(public_path('css/auth-pages.css')) }}">
    <style>:root { --primary-blue: {{ $siteSettings['primary_color'] ?? '#2563eb' }}; --font-family: '{{ $siteSettings['site_font'] ?? 'Inter' }}', 'Inter', sans-serif; }</style>
</head>
<body>

  <!-- TOP NAVBAR -->
  <header class="login-navbar">
    <a href="{{ route('home') }}" class="site-logo">
      <div class="logo-badge">
        <i class="fa-brands fa-discourse"></i>
      </div>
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

  <!-- FORM CONTAINER -->
  <main class="login-container">
    <div class="login-card">

      <div class="login-header">
        <div class="login-badge-wrap">
          <i class="fa-solid fa-user"></i>
          <span>Thành viên</span>
        </div>
        <h1 class="login-title">Đăng nhập Thành viên</h1>
        <p class="login-subtitle">Tham gia thảo luận, thích và bình luận bài viết cùng cộng đồng</p>
      </div>

      <!-- Thông báo lỗi hoặc thành công từ Session -->
      <div class="login-alert login-alert-error" id="loginAlert" style="{{ (session('error') || $errors->any()) ? 'display: flex;' : 'display: none;' }}">
        <i class="fa-solid fa-circle-exclamation"></i>
        <span id="loginAlertText">
            @if(session('error'))
                {{ session('error') }}
            @elseif($errors->any())
                {{ $errors->first() }}
            @else
                Email hoặc mật khẩu không chính xác!
            @endif
        </span>
      </div>

      @if(session('success'))
      <div class="login-alert login-alert-success" style="display: flex;">
        <i class="fa-solid fa-circle-check"></i>
        <span>{{ session('success') }}</span>
      </div>
      @endif

      <form action="{{ route('login.submit') }}" method="POST" id="adminLoginForm">
        @csrf

        <!-- Email / Tên đăng nhập -->
        <div class="form-group">
          <label class="form-label" for="adminLoginInput">Email hoặc Tên tài khoản</label>
          <div class="link-input-container">
            <span class="link-icon">
              <i class="fa-regular fa-user"></i>
            </span>
            <input 
              type="text" 
              name="login" 
              id="adminLoginInput" 
              class="form-input" 
              placeholder="Nhập email hoặc tên tài khoản..." 
              value="{{ old('login') }}" 
              required
              autocomplete="username"
            >
          </div>
        </div>

        <!-- Mật khẩu -->
        <div class="form-group">
          <label class="form-label" for="adminPasswordInput">Mật khẩu</label>
          <div class="link-input-container password-input-wrap">
            <span class="link-icon">
              <i class="fa-solid fa-key"></i>
            </span>
            <input 
              type="password" 
              name="password" 
              id="adminPasswordInput" 
              class="form-input" 
              placeholder="Nhập mật khẩu..." 
              required
              autocomplete="current-password"
            >
            <button type="button" class="btn-toggle-pwd" id="btnTogglePassword" title="Hiện/Ẩn mật khẩu">
              <i class="fa-solid fa-eye" id="eyeIcon"></i>
            </button>
          </div>
        </div>

        <!-- Ghi nhớ & Quên mật khẩu -->
        <div class="login-options-row">
          <label class="remember-label">
            <input type="checkbox" name="remember" id="rememberMe" value="1" checked>
            <span>Ghi nhớ đăng nhập</span>
          </label>
          <a href="{{ route('password.request') }}" class="forgot-link">Quên mật khẩu?</a>
        </div>

        <!-- Nút Đăng nhập -->
        <button type="submit" class="btn-login-submit" id="btnLoginSubmit">
          <span id="btnSubmitText">Đăng nhập</span>
          <i class="fa-solid fa-arrow-right" id="submitArrowIcon"></i>
        </button>

        <div class="google-oauth-divider">
          <span></span><span>HOẶC</span><span></span>
        </div>

        <a href="{{ route('auth.google') }}" class="btn-google-oauth">
          <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
            <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
            <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
          </svg>
          <span>Đăng nhập với Google</span>
        </a>

        <div style="margin-top: 1.25rem; text-align: center; font-size: 0.85rem; color: var(--text-muted); border-top: 1px solid var(--border-color); padding-top: 1.1rem;">
          Chưa có tài khoản?
          <a href="{{ route('register') }}" style="color: var(--primary-blue); font-weight: 700; text-decoration: none;">Đăng ký tài khoản mới</a>
        </div>
      </form>

    </div>
  </main>

  <footer class="login-footer">
    &copy; {{ date('Y') }} {{ $siteSettings['site_name'] ?? 'KẾT NỐI' }} Business Community. Bảo mật toàn diện.
  </footer>

  <!-- JAVASCRIPT XỬ LÝ ĐĂNG NHẬP RIÊNG BIỆT -->
  <script src="{{ asset('js/login.js') }}"></script>
</body>
</html>
