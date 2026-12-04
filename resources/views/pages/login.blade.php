<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Đăng nhập Quản trị viên - KẾT NỐI Business Community</title>
    
    <!-- Font Awesome Icons 6.5.1 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/auth-pages.css') }}?v={{ filemtime(public_path('css/auth-pages.css')) }}">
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
