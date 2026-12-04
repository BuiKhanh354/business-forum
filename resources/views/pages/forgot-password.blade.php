<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu - {{ $siteSettings['site_name'] ?? 'KẾT NỐI' }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth-pages.css') }}?v={{ filemtime(public_path('css/auth-pages.css')) }}">
</head>
<body>
    <header class="navbar">
        <a href="{{ route('home') }}" class="brand"><i class="fa-brands fa-discourse" style="color: {{ $siteSettings['primary_color'] ?? '#2563eb' }};"></i> {{ $siteSettings['site_name'] ?? 'KẾT NỐI' }}</a>
        <a href="{{ route('login') }}" class="back-link"><i class="fa-solid fa-arrow-left"></i> Quay lại Đăng nhập</a>
    </header>
    <main class="wrap" id="forgotPasswordMain" data-poll-active="{{ session('pwd_support_claim') ? '1' : '0' }}" data-poll-url="{{ route('password.support.status') }}">
        <div class="card">
            <div style="text-align:center;">
                <div class="badge"><i class="fa-solid fa-shield-halved"></i> Khôi phục tài khoản</div>
                <h1 class="title">Quên mật khẩu?</h1>
                <p class="sub">Dùng Mã PIN Smart OTP 6 số bạn đã tự đặt để đổi mật khẩu ngay lập tức, hoặc gửi yêu cầu nhờ Admin cấp link.</p>
            </div>

            @php
                $useSupportTab = session()->has('support_success') || session()->has('support_error');
            @endphp

            <div class="tabs">
                <button type="button" class="tab-btn {{ !$useSupportTab ? 'active' : '' }}" id="tabPinBtn" onclick="switchRecoveryTab('pin')">
                    <i class="fa-solid fa-shield-halved"></i> Mã PIN 6 số
                </button>
                <button type="button" class="tab-btn {{ $useSupportTab ? 'active' : '' }}" id="tabSupportBtn" onclick="switchRecoveryTab('support')">
                    <i class="fa-solid fa-headset"></i> Nhờ Admin hỗ trợ
                </button>
            </div>

            @if(session('support_success'))
                <div class="alert alert-ok" style="flex-direction: column; align-items: flex-start; gap: 0.45rem;">
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fa-solid fa-spinner fa-spin"></i>
                        <span>{{ session('support_success') }}</span>
                    </div>
                    <div style="font-size: 0.78rem; font-weight: 500; color: #166534;">
                        Hệ thống đang tự động kiểm tra... Ngay khi Admin bấm duyệt, trang sẽ tự chuyển sang bước nhập mật khẩu mới (không cần tải lại trang).
                    </div>
                </div>
            @endif

            @if(session('pin_error') || session('support_error') || session('error') || $errors->any())
                <div class="alert alert-err">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ session('pin_error') ?: (session('support_error') ?: (session('error') ?: $errors->first())) }}</span>
                </div>
            @endif

            {{-- TAB 1: Dùng Mã PIN Smart OTP 6 số tự đặt --}}
            <form action="{{ route('password.reset.pin') }}" method="POST" id="panelPin" style="{{ $useSupportTab ? 'display:none;' : '' }}">
                @csrf
                <label class="label">Email đã đăng ký <span style="color:#ef4444;">*</span></label>
                <input type="email" name="email" class="input" placeholder="email@example.com" value="{{ old('email') }}" required>

                <label class="label">Mã PIN Smart OTP 6 số tự đặt <span style="color:#ef4444;">*</span></label>
                <input type="password" name="security_pin" class="input" placeholder="Nhập 6 chữ số bí mật..." maxlength="6" pattern="\d{6}" inputmode="numeric" required>

                <label class="label">Mật khẩu mới <span style="color:#ef4444;">*</span></label>
                <input type="password" name="password" class="input" placeholder="Tối thiểu 6 ký tự" minlength="6" required>

                <label class="label">Nhập lại mật khẩu mới <span style="color:#ef4444;">*</span></label>
                <input type="password" name="password_confirmation" class="input" placeholder="Nhập lại mật khẩu mới..." minlength="6" required>

                <button type="submit" class="btn"><i class="fa-solid fa-key"></i> Đặt lại mật khẩu ngay</button>
            </form>

            {{-- TAB 2: Quên cả Mã PIN -> Gửi yêu cầu hỗ trợ tới Admin --}}
            <form action="{{ route('password.request.admin') }}" method="POST" id="panelSupport" style="{{ !$useSupportTab ? 'display:none;' : '' }}">
                @csrf
                <label class="label">Email tài khoản của bạn <span style="color:#ef4444;">*</span></label>
                <input type="email" name="email" class="input" placeholder="email@example.com" value="{{ old('email') }}" required>

                <label class="label">SĐT / Zalo nhận link khôi phục <span style="color:#ef4444;">*</span></label>
                <input type="text" name="contact" class="input" placeholder="VD: 0912 345 678 (Zalo)" value="{{ old('contact') }}" required>

                <button type="submit" class="btn" style="background: {{ $siteSettings['primary_color'] ?? '#2563eb' }};">
                    <i class="fa-solid fa-paper-plane"></i> Gửi yêu cầu tới Admin
                </button>
            </form>
        </div>
    </main>

    <script src="{{ asset('js/auth-pages.js') }}?v={{ filemtime(public_path('js/auth-pages.js')) }}"></script>
</body>
</html>
