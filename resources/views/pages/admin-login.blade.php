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
    <title>Cổng Quản Trị - {{ $siteSettings['site_name'] ?? 'KẾT NỐI' }}</title>

    @if(!empty($siteSettings['site_favicon']))
    <link rel="icon" href="{{ asset($siteSettings['site_favicon']) }}">
    @endif

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/auth-admin-login.css') }}?v={{ filemtime(public_path('css/auth-admin-login.css')) }}">
</head>
<body>
    <header class="admin-topbar">
        <a href="{{ route('home') }}" class="brand-wrap">
            <div class="brand-icon"><i class="fa-solid fa-shield-halved"></i></div>
            <div>
                <div class="brand-title">{{ $siteSettings['site_name'] ?? 'KẾT NỐI' }}</div>
                <div class="brand-sub">Admin Workspace</div>
            </div>
        </a>
        <a href="{{ route('home') }}" class="back-home-btn">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Về Trang chủ</span>
        </a>
    </header>

    <main class="portal-main">
        <div class="portal-card">
            <div class="portal-card-accent"></div>
            <div class="portal-card-body">
                <div class="portal-header">
                    <div class="portal-badge">
                        <i class="fa-solid fa-lock"></i>
                        <span>Cổng Quản Trị Viên</span>
                    </div>
                    <h1 class="portal-title">Đăng nhập Hệ thống Quản trị</h1>
                    <p class="portal-subtitle">Chỉ dành cho tài khoản Admin và Subadmin được cấp quyền</p>
                </div>

                @if(session('error') || $errors->any())
                <div class="alert-box alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ session('error') ?: $errors->first() }}</span>
                </div>
                @endif

                @if(session('success'))
                <div class="alert-box alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                </div>
                @endif

                <form action="{{ route('admin.login.submit') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label" for="adminPortalLogin">Email hoặc Tên tài khoản</label>
                        <div class="input-wrap">
                            <span class="input-icon"><i class="fa-regular fa-user"></i></span>
                            <input type="text" name="login" id="adminPortalLogin" class="form-control" placeholder="Nhập email hoặc tên tài khoản..." value="{{ old('login') }}" required autocomplete="username">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="adminPortalPwd">Mật khẩu</label>
                        <div class="input-wrap pwd-wrap">
                            <span class="input-icon"><i class="fa-solid fa-key"></i></span>
                            <input type="password" name="password" id="adminPortalPwd" class="form-control" placeholder="Nhập mật khẩu..." required autocomplete="current-password">
                            <button type="button" class="btn-eye" onclick="toggleAdminPwd()" title="Hiện / Ẩn mật khẩu">
                                <i class="fa-solid fa-eye" id="adminPwdEyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="options-row">
                        <label class="remember-box">
                            <input type="checkbox" name="remember" value="1" checked>
                            <span>Ghi nhớ đăng nhập</span>
                        </label>
                    </div>

                    <button type="submit" class="btn-submit">
                        <span>Đăng nhập Quản trị</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
    </main>

    <footer class="portal-footer">
        &copy; {{ date('Y') }} {{ $siteSettings['site_name'] ?? 'KẾT NỐI' }} Business Community.
    </footer>

    <script src="{{ asset('js/auth-admin-login.js') }}?v={{ filemtime(public_path('js/auth-admin-login.js')) }}"></script>
</body>
</html>
