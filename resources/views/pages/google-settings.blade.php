@extends('layouts.app')

@section('title', 'Email OTP & Đăng nhập Google - Quản trị')
@section('breadcrumb', 'WORKSPACE / QUẢN TRỊ / EMAIL & GOOGLE')

@section('content')
<main class="main-content-scroll">
    <div class="google-settings-wrap">
        <div class="content-header-row google-settings-head">
            <div>
                <h1 class="forum-main-title">Email OTP &amp; Đăng nhập Google</h1>
                <p class="forum-subtitle">Cấu hình đăng nhập nhanh bằng Google (OAuth 2.0) và Email SMTP gửi mã OTP Quên mật khẩu.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="google-alert google-alert-ok">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error') || $errors->any())
            <div class="google-alert google-alert-err">
                <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') ?: $errors->first() }}
            </div>
        @endif

        <div class="widget-card google-settings-card">
            <div class="google-status-pill {{ !empty($googleConfig['is_configured']) ? 'is-ok' : 'is-warn' }}">
                <i class="fa-solid {{ !empty($googleConfig['is_configured']) ? 'fa-circle-check' : 'fa-triangle-exclamation' }}"></i>
                <span>{{ !empty($googleConfig['is_configured']) ? 'Đã bật Đăng nhập Google' : 'Chưa cấu hình Google Client ID / Secret' }}</span>
            </div>

            <div class="google-field-group">
                <label class="google-field-label">Authorized Redirect URI (dán vào Google Cloud Console)</label>
                <div class="google-copy-row">
                    <input type="text" id="googleRedirectUriInput" class="google-field-input" value="{{ route('auth.google.callback') }}" readonly>
                    <button type="button" class="google-copy-btn" onclick="copyGoogleRedirectUri(this)">
                        <i class="fa-regular fa-copy"></i> Sao chép
                    </button>
                </div>
            </div>

            <form action="{{ route('admin.google.update') }}" method="POST">
                @csrf
                <div class="google-form-grid">
                    <div class="google-field-group">
                        <label class="google-field-label">Google Client ID <span class="google-req">*</span></label>
                        <input type="text" name="google_client_id" class="google-field-input" value="{{ old('google_client_id', $googleConfig['client_id'] ?? '') }}" placeholder="xxxx.apps.googleusercontent.com" required>
                    </div>
                    <div class="google-field-group">
                        <label class="google-field-label">Google Client Secret</label>
                        <input type="password" name="google_client_secret" class="google-field-input" placeholder="{{ !empty($googleConfig['has_secret']) ? 'Đã lưu Secret (để trống nếu giữ nguyên)' : 'GOCSPX-...' }}" autocomplete="new-password">
                    </div>
                </div>
                <button type="submit" class="google-save-btn">
                    <i class="fa-solid fa-floppy-disk"></i> Lưu cấu hình Google
                </button>
            </form>
        </div>

        <div class="widget-card google-settings-card mail-smtp-card">
            <div class="google-status-pill {{ !empty($isMailConfigured) ? 'is-ok' : 'is-warn' }}">
                <i class="fa-solid {{ !empty($isMailConfigured) ? 'fa-circle-check' : 'fa-triangle-exclamation' }}"></i>
                <span>{{ !empty($isMailConfigured) ? 'Đã bật gửi Email OTP Quên mật khẩu' : 'Chưa cấu hình Email SMTP gửi OTP' }}</span>
            </div>

            <form action="{{ route('admin.mail.update') }}" method="POST">
                @csrf
                <div class="mail-smtp-row">
                    <div class="google-field-group">
                        <label class="google-field-label">SMTP Host <span class="google-req">*</span></label>
                        <input type="text" name="mail_smtp_host" class="google-field-input" value="{{ old('mail_smtp_host', $mailConfig['host'] ?? 'smtp.gmail.com') }}" placeholder="smtp.gmail.com" required>
                    </div>
                    <div class="google-field-group">
                        <label class="google-field-label">Port <span class="google-req">*</span></label>
                        <input type="number" name="mail_smtp_port" class="google-field-input" value="{{ old('mail_smtp_port', $mailConfig['port'] ?? 587) }}" required>
                    </div>
                    <div class="google-field-group">
                        <label class="google-field-label">Mã hóa</label>
                        <select name="mail_smtp_encryption" class="google-field-input">
                            <option value="tls" {{ old('mail_smtp_encryption', $mailConfig['encryption'] ?? 'tls') === 'tls' ? 'selected' : '' }}>TLS (587)</option>
                            <option value="ssl" {{ old('mail_smtp_encryption', $mailConfig['encryption'] ?? '') === 'ssl' ? 'selected' : '' }}>SSL (465)</option>
                            <option value="none" {{ old('mail_smtp_encryption', $mailConfig['encryption'] ?? '') === 'none' ? 'selected' : '' }}>Không mã hóa</option>
                        </select>
                    </div>
                </div>

                <div class="google-form-grid">
                    <div class="google-field-group">
                        <label class="google-field-label">Email gửi đi (Gmail / SMTP) <span class="google-req">*</span></label>
                        <input type="email" name="mail_smtp_username" class="google-field-input" value="{{ old('mail_smtp_username', $mailConfig['username'] ?? '') }}" placeholder="tenweb@gmail.com" required>
                    </div>
                    <div class="google-field-group">
                        <label class="google-field-label">Mật khẩu ứng dụng (App Password 16 ký tự)</label>
                        <input type="password" name="mail_smtp_password" class="google-field-input" placeholder="{{ !empty($mailConfig['has_password']) ? 'Đã lưu mật khẩu (để trống nếu giữ nguyên)' : 'Nhập App Password 16 ký tự' }}" autocomplete="new-password">
                    </div>
                </div>

                <div class="google-form-grid">
                    <div class="google-field-group">
                        <label class="google-field-label">Email hiển thị (From Address)</label>
                        <input type="email" name="mail_from_address" class="google-field-input" value="{{ old('mail_from_address', $mailConfig['from_address'] ?? '') }}" placeholder="Mặc định giống Email gửi đi">
                    </div>
                    <div class="google-field-group">
                        <label class="google-field-label">Tên người gửi (From Name)</label>
                        <input type="text" name="mail_from_name" class="google-field-input" value="{{ old('mail_from_name', $mailConfig['from_name'] ?? 'KẾT NỐI') }}" placeholder="KẾT NỐI">
                    </div>
                </div>

                <button type="submit" class="google-save-btn">
                    <i class="fa-solid fa-floppy-disk"></i> Lưu cấu hình Email
                </button>
            </form>

            <form action="{{ route('admin.mail.test') }}" method="POST" class="mail-test-form">
                @csrf
                <label class="google-field-label">Gửi Email Kiểm Tra (Test SMTP)</label>
                <div class="google-copy-row">
                    <input type="email" name="test_email" class="google-field-input" value="{{ old('test_email', auth()->user()->email ?? '') }}" placeholder="nguoinhan@gmail.com" required>
                    <button type="submit" class="google-copy-btn">
                        <i class="fa-solid fa-paper-plane"></i> Gửi thử
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection
