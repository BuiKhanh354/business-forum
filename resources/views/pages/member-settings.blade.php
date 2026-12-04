@extends('layouts.app')

@section('title', 'Tài khoản cá nhân - ' . ($siteSettings['site_name'] ?? 'KẾT NỐI'))
@section('breadcrumb', 'TÀI KHOẢN THÀNH VIÊN')

@section('content')
<main class="main-content-scroll app-s-553">
    <!-- HEADER -->
    <div class="content-header-row app-s-106">
        <div>
            <h1 class="forum-main-title app-s-107">Cài đặt tài khoản</h1>
            <p class="forum-subtitle app-s-108">
                Quản lý thông tin cá nhân, ảnh đại diện và bảo mật tài khoản của bạn.
            </p>
        </div>
        <a href="{{ route('home') }}" class="cat-pill app-s-554">
            <i class="fa-solid fa-arrow-left"></i> Quay lại Trang chủ
        </a>
    </div>

    @if($errors->any())
        <div class="app-s-555">
            <i class="fa-solid fa-circle-exclamation"></i> {{ $errors->first() }}
        </div>
    @endif

    <div class="member-settings-grid app-s-556">
        <!-- CỘT TRÁI: THẺ THÀNH VIÊN CÓ BANNER NHỎ SANG TRỌNG -->
        <div class="widget-card app-s-557">
            <div class="app-s-558"></div>
            <div class="app-s-559">
                <div class="app-s-560">
                    <img id="memberAvatarPreview" src="{{ $user->avatar_url }}" alt="{{ $user->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <h2 class="app-s-561">{{ $user->name }}</h2>
                <div class="app-s-562">{{ $user->email }}</div>
                <span class="app-s-563">
                    <i class="fa-regular fa-user"></i> Thành viên
                </span>

                <div class="app-s-564">
                    <div class="app-s-41">
                        <span><i class="fa-solid fa-phone app-s-565"></i> Điện thoại</span>
                        <strong class="app-s-413">{{ $user->phone ?: 'Chưa cập nhật' }}</strong>
                    </div>
                    <div class="app-s-41">
                        <span><i class="fa-regular fa-calendar app-s-565"></i> Tham gia</span>
                        <strong class="app-s-413">{{ $user->created_at ? $user->created_at->format('d/m/Y') : '-' }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- CỘT PHẢI: THÔNG TIN CÁ NHÂN & BẢO MẬT -->
        <div class="app-s-243">
            <div class="widget-card app-s-100">
                <h3 class="app-s-566">
                    <i class="fa-solid fa-user-pen app-s-94"></i>
                    <span>Thông tin cá nhân</span>
                </h3>

                <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="app-s-567">
                        <div>
                            <label class="app-s-548">Họ và tên <span class="app-s-549">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required style="width: 100%; padding: 0.65rem 0.9rem; border-radius: 8px; border: 1px solid var(--border-card); background: var(--bg-subtle); color: var(--text-title); font-size: 0.88rem; outline: none;">
                        </div>
                        <div>
                            <label class="app-s-548">Email <span class="app-s-549">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required style="width: 100%; padding: 0.65rem 0.9rem; border-radius: 8px; border: 1px solid var(--border-card); background: var(--bg-subtle); color: var(--text-title); font-size: 0.88rem; outline: none;">
                        </div>
                    </div>

                    <div class="app-s-568">
                        <div>
                            <label class="app-s-548">Số điện thoại</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="09xx xxx xxx" style="width: 100%; padding: 0.65rem 0.9rem; border-radius: 8px; border: 1px solid var(--border-card); background: var(--bg-subtle); color: var(--text-title); font-size: 0.88rem; outline: none;">
                        </div>
                        <div>
                            <label class="app-s-548">Ảnh đại diện mới</label>
                            <label class="app-s-569">
                                <i class="fa-solid fa-camera app-s-94"></i>
                                <span id="memberAvatarFileName">Chọn ảnh từ máy...</span>
                                <input type="file" name="avatar_file" accept="image/*" style="display: none;" onchange="if(this.files[0]){ document.getElementById('memberAvatarPreview').src = URL.createObjectURL(this.files[0]); document.getElementById('memberAvatarFileName').textContent = this.files[0].name; }">
                            </label>
                        </div>
                    </div>

                    <div class="app-s-495">
                        <button class="app-s-570" type="submit">
                            <i class="fa-solid fa-floppy-disk"></i> Lưu thay đổi
                        </button>
                    </div>
                </form>
            </div>

            <div class="widget-card app-s-100">
                <h3 class="app-s-566">
                    <i class="fa-solid fa-key app-s-94"></i>
                    <span>Đổi mật khẩu</span>
                </h3>

                @if(session('password_success'))
                    <div class="app-s-571">
                        <i class="fa-solid fa-circle-check"></i> {{ session('password_success') }}
                    </div>
                @endif
                @if(session('password_error'))
                    <div class="app-s-572">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ session('password_error') }}
                    </div>
                @endif

                <form action="{{ route('user.password.change') }}" method="POST">
                    @csrf
                    <div class="app-s-573">
                        <div>
                            <label class="app-s-548">Mật khẩu hiện tại <span class="app-s-549">*</span></label>
                            <input class="app-s-221" type="password" name="current_password" required>
                        </div>
                        <div>
                            <label class="app-s-548">Mật khẩu mới <span class="app-s-549">*</span></label>
                            <input class="app-s-221" type="password" name="new_password" required minlength="6">
                        </div>
                        <div>
                            <label class="app-s-548">Nhập lại mật khẩu <span class="app-s-549">*</span></label>
                            <input class="app-s-221" type="password" name="new_password_confirmation" required minlength="6">
                        </div>
                    </div>

                    <div class="app-s-495">
                        <button class="app-s-574" type="submit">
                            <i class="fa-solid fa-shield-halved"></i> Cập nhật mật khẩu
                        </button>
                    </div>
                </form>
            </div>

            {{-- Thiết lập Mã PIN Smart OTP 6 số tự đặt (khôi phục mật khẩu không cần Email/SMS) --}}
            <div class="app-s-575">
                <div class="app-s-576">
                    <h3 class="app-s-577">
                        <i class="fa-solid fa-shield-halved app-s-94"></i>
                        <span>Mã PIN Smart OTP 6 số (Khôi phục mật khẩu)</span>
                    </h3>
                    @if(!empty($user->security_pin))
                        <span class="app-s-578">
                            <i class="fa-solid fa-circle-check"></i> Đã thiết lập
                        </span>
                    @else
                        <span class="app-s-579">
                            <i class="fa-solid fa-triangle-exclamation"></i> Chưa thiết lập
                        </span>
                    @endif
                </div>

                <p class="app-s-580">
                    Tự đặt 6 chữ số bí mật (giống Smart OTP ngân hàng). Khi quên mật khẩu, bạn có thể nhập Email + Mã PIN này để đặt lại mật khẩu ngay lập tức mà không cần chờ email.
                </p>

                @if(session('pin_success'))
                    <div class="app-s-571">
                        <i class="fa-solid fa-circle-check"></i> {{ session('pin_success') }}
                    </div>
                @endif
                @if(session('pin_error'))
                    <div class="app-s-572">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ session('pin_error') }}
                    </div>
                @endif

                <form action="{{ route('user.pin.update') }}" method="POST">
                    @csrf
                    <div class="app-s-573">
                        @if(empty($user->google_id))
                        <div>
                            <label class="app-s-548">Mật khẩu hiện tại <span class="app-s-549">*</span></label>
                            <input class="app-s-221" type="password" name="current_password" required>
                        </div>
                        @endif
                        <div>
                            <label class="app-s-548">Mã PIN 6 số mới <span class="app-s-549">*</span></label>
                            <input class="app-s-221" type="password" name="security_pin" required maxlength="6" pattern="\d{6}" inputmode="numeric" placeholder="VD: 123456">
                        </div>
                        <div>
                            <label class="app-s-548">Nhập lại Mã PIN 6 số <span class="app-s-549">*</span></label>
                            <input class="app-s-221" type="password" name="security_pin_confirmation" required maxlength="6" pattern="\d{6}" inputmode="numeric" placeholder="Nhập lại 6 số...">
                        </div>
                    </div>

                    <div class="app-s-495">
                        <button class="app-s-581" type="submit">
                            <i class="fa-solid fa-key"></i> {{ !empty($user->security_pin) ? 'Đổi Mã PIN 6 số' : 'Thiết lập Mã PIN 6 số' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection
