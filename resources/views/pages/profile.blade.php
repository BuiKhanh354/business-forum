@extends('layouts.app')

@section('title', ($user->isAdmin() ? 'Thông tin cá nhân - KẾT NỐI Admin' : 'Thông tin cá nhân - Subadmin'))
@section('breadcrumb', $user->isAdmin() ? 'WORKSPACE / TÀI KHOẢN & HỆ THỐNG / THÔNG TIN CÁ NHÂN' : 'WORKSPACE / TÀI KHOẢN SUBADMIN / THÔNG TIN CÁ NHÂN')

@section('content')
@php
    $socialLinks = $socialLinks ?? [];
@endphp
<main class="main-content-scroll">
    <!-- TIÊU ĐỀ TRANG -->
    <div class="content-header-row app-s-88">
        <div>
            <h1 class="forum-main-title app-s-626">Thông tin cá nhân</h1>
            <p class="forum-subtitle">{{ $user->isAdmin() ? 'Quản lý và cập nhật thông tin hiển thị trên tài khoản quản trị của bạn.' : 'Quản lý thông tin hồ sơ và bảo mật tài khoản Subadmin của bạn.' }}</p>
        </div>
    </div>

    <!-- BỐ CỤC 2 CỘT CHUẨN MEDIAN UI -->
    <div class="profile-grid-layout app-s-627">

        <!-- CỘT TRÁI: THẺ THÔNG TIN CÁ NHÂN & LIÊN KẾT MẠNG XÃ HỘI CHÍNH THỨC -->
        <div class="app-s-628">

            <!-- THẺ TÓM TẮT HỒ SƠ ADMIN (WIDGET-CARD THÔNG TIN CÁ NHÂN) -->
            <div class="widget-card app-s-629">
                <div class="app-s-630">
                    <img src="{{ $user->avatar_url ?? asset('assets/images/admin-khanh.jpg') }}" id="profileLeftAvatar" alt="Ảnh đại diện Admin" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.onerror=null; this.src='{{ asset('assets/images/admin-khanh.jpg') }}';">
                </div>
                <h3 class="app-s-631" id="leftDisplayName">
                    {{ $user->name ?? 'Admin Khánh' }}
                </h3>
                <div class="app-s-632" id="leftDisplayRole">
                    {{ $user->role_title ?? 'Founder & Ban Quản trị' }}
                </div>

                @if($user->isAdmin())
                <p class="app-s-633" id="leftDisplayBio">
                    {{ $user->bio ?? 'Chia sẻ chiến lược kinh doanh, quản trị dòng tiền và đầu tư tài chính.' }}
                </p>
                @endif

                <div class="app-s-634">
                    <div class="app-s-635">
                        <span>Vai trò:</span>
                        <strong class="app-s-413">{{ $user->isAdmin() ? 'Người sáng lập' : 'Subadmin' }}</strong>
                    </div>
                    @if($user->isAdmin())
                    <div class="app-s-635">
                        <span>Bài viết chia sẻ:</span>
                        <strong class="app-s-94">{{ $postsCount ?? 0 }} bài</strong>
                    </div>
                    <div class="app-s-635">
                        <span>Bình luận phản hồi:</span>
                        <strong class="app-s-104">{{ $commentsCount ?? 0 }} lượt</strong>
                    </div>
                    @else
                    <div class="app-s-635">
                        <span>Email:</span>
                        <strong class="app-s-636">{{ $user->email }}</strong>
                    </div>
                    <div class="app-s-635">
                        <span>Trạng thái:</span>
                        <strong class="app-s-484">Đang hoạt động</strong>
                    </div>
                    @endif
                </div>

                @if($user->isAdmin() && !empty($socialLinks) && count($socialLinks) > 0)
                <div class="app-s-637">
                    @foreach($socialLinks as $sLink)
                        @php
                            $sDomain = preg_replace('/^www\./', '', strtolower(parse_url($sLink, PHP_URL_HOST) ?? ''));
                        @endphp
                        @if($sDomain)
                        <a class="app-s-638" href="{{ $sLink }}" target="_blank" rel="noopener noreferrer" title="{{ $sDomain }}">
                            <img class="app-s-639" src="https://www.google.com/s2/favicons?domain={{ $sDomain }}&sz=64" alt="{{ $sDomain }}">
                        </a>
                        @endif
                    @endforeach
                </div>
                @endif
            </div>

            @if(auth()->user()?->isAdmin())
            <!-- THẺ WIDGET-CARD: LIÊN KẾT MẠNG XÃ HỘI CHÍNH THỨC (CÓ MŨI TÊN ĐÓNG/MỞ) -->
            <div class="widget-card app-s-640">
                <!-- Header bấm để mở/đóng danh sách -->
                <div class="app-s-641" onclick="toggleSocialLinksCard()" title="Bấm để mở / đóng danh sách mạng xã hội">
                    <div class="app-s-642">
                        <i class="fa-solid fa-share-nodes app-s-94"></i>
                        <span>Mạng xã hội chính thức</span>
                        <span class="app-s-643" id="socialLinksCountBadge">
                            {{ count($socialLinks) }}
                        </span>
                    </div>
                    <div class="app-s-644">
                        <button type="button" class="btn-toggle-social app-s-645" aria-label="Đóng mở danh sách mạng xã hội">
                            <i class="fa-solid fa-chevron-down app-s-646" id="socialToggleArrow"></i>
                        </button>
                    </div>
                </div>

                <!-- Thân nội dung có thể thu gọn / mở rộng (Mặc định đóng, bấm mũi tên hiện ra) -->
                <div id="socialLinksCollapsibleBody" style="display: none; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border-light, #f1f5f9);">
                    <div class="app-s-647">
                        <p class="app-s-648">
                            Dán liên kết bất kỳ (Facebook, TikTok, YouTube...). Hệ thống tự nhận diện favicon!
                        </p>
                        <button type="button" onclick="event.stopPropagation(); addSocialLinkRow()" class="cat-pill app-s-649">
                            <i class="fa-solid fa-plus"></i> Thêm link
                        </button>
                    </div>

                    <!-- Danh sách liên kết mạng xã hội động -->
                    <div class="app-s-650" id="socialLinksListContainer">
                        @foreach($socialLinks as $linkUrl)
                            @php
                                $linkHost = parse_url($linkUrl, PHP_URL_HOST) ?? '';
                                $cleanDomain = preg_replace('/^www\./', '', strtolower($linkHost));
                                $favUrl = "https://www.google.com/s2/favicons?domain=" . ($cleanDomain ?: 'example.com') . "&sz=64";
                            @endphp
                            <div class="social-link-item app-s-651">
                                <div class="social-tab-icon-box app-s-652">
                                    <img class="social-tab-favicon-img app-s-639" src="{{ $favUrl }}" alt="Tab Icon" onerror="this.src='https://www.google.com/s2/favicons?domain=example.com&sz=64'">
                                </div>
                                <div class="app-s-653">
                                    <input class="app-s-654" type="url" name="social_links[]" form="profileUpdateForm" value="{{ $linkUrl }}" placeholder="https://..." oninput="updateSocialFavicon(this)">
                                </div>
                                <button class="app-s-655" type="button" onclick="this.closest('.social-link-item').remove(); if(window.updateSocialCountBadge) window.updateSocialCountBadge();" title="Xóa liên kết này">
                                    <i class="fa-solid fa-trash-can app-s-21"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" onclick="document.getElementById('profileUpdateForm').requestSubmit()" class="btn-publish-trigger app-s-656">
                        <i class="fa-solid fa-floppy-disk"></i> Lưu liên kết mạng xã hội
                    </button>
                </div>
            </div>
            @endif
        </div>

        <!-- CỘT PHẢI: FORM CHỈNH SỬA THÔNG TIN CÁ NHÂN & ĐỔI MẬT KHẨU -->
        <div class="app-s-628">

            <!-- CARD 1: CHỈNH SỬA THÔNG TIN TÀI KHOẢN -->
            <div class="widget-card app-s-657">
                <div class="app-s-658">
                    <h3 class="app-s-659">
                        <i class="fa-solid fa-user-pen app-s-94"></i>
                        <span>Chỉnh sửa thông tin tài khoản</span>
                    </h3>
                    <span class="app-s-660">
                        {{ $user->isAdmin() ? 'Đồng bộ trực tiếp toàn hệ thống' : 'Thông tin tài khoản Subadmin' }}
                    </span>
                </div>

                <form action="{{ auth()->user()->canAccessAdmin() ? route('admin.profile.update') : route('user.profile.update') }}" method="POST" enctype="multipart/form-data" id="profileUpdateForm">
                    @csrf

                    <!-- TRƯỜNG ẨN LƯU PRESET ẢNH ĐẠI DIỆN ĐANG CHỌN -->
                    <input type="hidden" name="avatar" id="selectedAvatarInput" value="{{ $user->avatar ?? 'assets/images/admin-khanh.jpg' }}">

                    <!-- KHU VỰC ẢNH ĐẠI DIỆN: TẢI TỪ MÁY HOẶC CHỌN PRESET CÓ SẴN -->
                    <div class="avatar-profile-manager-box app-s-661">
                        <div class="avatar-current-row app-s-662">
                            <div class="avatar-current-preview app-s-663">
                                <img src="{{ $user->avatar_url ?? asset('assets/images/admin-khanh.jpg') }}" id="profileRowAvatar" alt="Ảnh đại diện" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.onerror=null; this.src='{{ asset('assets/images/admin-khanh.jpg') }}';">
                            </div>
                            <div class="avatar-current-info app-s-47">
                                <div class="avatar-current-title app-s-664">
                                    Ảnh đại diện tài khoản
                                </div>
                                <div class="avatar-current-note app-s-665">
                                    {{ $user->isAdmin() ? 'Tải ảnh vuông hoặc chân dung chất lượng cao. Ảnh sẽ xuất hiện ở topbar, sidebar và tác giả các bài viết.' : 'Tải ảnh vuông hoặc chân dung chất lượng cao. Ảnh sẽ xuất hiện ở thanh tài khoản và các bài viết/bình luận của bạn.' }}
                                </div>
                                <input type="file" name="avatar_file" id="uploadNewAvatarInput" accept="image/*" style="display: none;" onchange="handleAvatarFileSelect(this)">
                                <button type="button" class="btn-upload-avatar-trigger app-s-666" onclick="document.getElementById('uploadNewAvatarInput').click()">
                                    <i class="fa-solid fa-camera"></i> Tải ảnh mới từ thiết bị
                                </button>
                            </div>
                        </div>

                        <!-- CÁC ẢNH ĐẠI DIỆN CŨ ĐÃ DÙNG GẦN ĐÂY (LỊCH SỬ AVATAR) -->
                        <div class="avatar-quick-history-wrap app-s-667">
                            <div class="avatar-history-label app-s-668">
                                <span class="app-s-644">
                                    <i class="fa-solid fa-clock-rotate-left app-s-94"></i>
                                    <span>Ảnh đại diện cũ đã từng dùng (Bấm để đổi lại):</span>
                                </span>
                                <span class="app-s-669">
                                    Tự động lưu khi bạn đổi ảnh
                                </span>
                            </div>

                            <div class="avatar-quick-grid app-s-670" id="avatarHistoryGrid">
                                @forelse($avatarHistory as $index => $oldImg)
                                    <div class="avatar-quick-card app-s-671" onclick="selectAvatarPreset('{{ $oldImg }}', this)">
                                        <div class="app-s-672">
                                            <img class="app-s-673" src="{{ asset($oldImg) }}" alt="Ảnh cũ #{{ $index + 1 }}">
                                        </div>
                                        <div class="app-s-674">
                                            Ảnh cũ #{{ $index + 1 }}
                                        </div>
                                        <span class="preset-status-pill app-s-675">
                                            Dùng lại ảnh này
                                        </span>
                                    </div>
                                @empty
                                    <div class="app-s-676">
                                        Chưa có ảnh đại diện cũ trong lịch sử. Khi bạn tải ảnh mới lên, ảnh đại diện cũ sẽ được lưu tại đây để đổi lại bất kỳ lúc nào!
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- CÁC TRƯỜNG NHẬP LIỆU THÔNG TIN CÁ NHÂN -->
                    <div class="profile-fields-grid app-s-677">
                        <!-- Họ và tên -->
                        <div>
                            <label class="app-s-612">
                                Họ và tên <span class="app-s-25">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required oninput="document.querySelectorAll('.topbar-user-name, #topbarUserName, #leftDisplayName').forEach(el => el.textContent = this.value || 'Quản trị viên')" placeholder="Họ và tên..." style="width: 100%; padding: 0.65rem 0.85rem; border-radius: 6px; border: 1px solid var(--border-card, #cbd5e1); font-size: 0.88rem; outline: none; background: var(--bg-card, #ffffff); color: var(--text-main);">
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="app-s-612">
                                Email đăng nhập &amp; liên hệ <span class="app-s-25">*</span>
                            </label>
                            <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required placeholder="email@example.com" style="width: 100%; padding: 0.65rem 0.85rem; border-radius: 6px; border: 1px solid var(--border-card, #cbd5e1); font-size: 0.88rem; outline: none; background: var(--bg-card, #ffffff); color: var(--text-main);">
                        </div>
                    </div>

                    <div class="profile-fields-grid app-s-677">
                        <!-- Số điện thoại -->
                        <div>
                            <label class="app-s-612">
                                Số điện thoại:
                            </label>
                            <input type="tel" name="phone" value="{{ old('phone', $user->phone ?? '') }}" placeholder="Nhập số điện thoại..." style="width: 100%; padding: 0.65rem 0.85rem; border-radius: 6px; border: 1px solid var(--border-card, #cbd5e1); font-size: 0.88rem; outline: none; background: var(--bg-card, #ffffff); color: var(--text-main);">
                        </div>

                        <!-- Chức danh / Vai trò -->
                        <div>
                            <label class="app-s-612">
                                Chức danh / Vai trò:
                            </label>
                            @if($user->isAdmin())
                                <input type="text" name="role_title" value="{{ old('role_title', $user->role_title ?? 'Founder & Ban Quản trị') }}" oninput="document.querySelectorAll('.topbar-user-role, #topbarUserRole, #leftDisplayRole').forEach(el => el.textContent = this.value || 'Quản trị viên')" placeholder="Ví dụ: Founder & Ban Quản trị" style="width: 100%; padding: 0.65rem 0.85rem; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 0.88rem; outline: none; background: #ffffff;">
                            @else
                                <input type="text" value="{{ $user->role_title ?? 'Subadmin' }}" readonly disabled style="width: 100%; padding: 0.65rem 0.85rem; border-radius: 6px; border: 1px solid #e2e8f0; font-size: 0.88rem; outline: none; background: #f1f5f9; color: #64748b; cursor: not-allowed;">
                                <div class="app-s-678"><i class="fa-solid fa-lock"></i> Chức danh do Admin gốc gán, không thể tự chỉnh sửa.</div>
                            @endif
                        </div>
                    </div>

                    <!-- Giới thiệu tiểu sử (Bio - Chỉ dành cho Admin gốc) -->
                    @if($user->isAdmin())
                    <div class="app-s-23">
                        <label class="app-s-612">
                            Tiểu sử / Lời giới thiệu ngắn (Bio):
                        </label>
                        <textarea class="app-s-679" name="bio" rows="3" oninput="document.getElementById('leftDisplayBio').textContent = this.value" placeholder="Chia sẻ kinh nghiệm, chuyên môn hoặc triết lý quản trị...">{{ old('bio', $user->bio ?? 'Chia sẻ chiến lược kinh doanh, quản trị dòng tiền và đầu tư tài chính.') }}</textarea>
                    </div>
                    @endif

                    <!-- NÚT LƯU THAY ĐỔI VÀ HỦY -->
                    <div class="app-s-680">
                        <div class="app-s-681">
                            <i class="fa-solid fa-circle-check app-s-484"></i>
                            <span>Dữ liệu được bảo vệ an toàn trong cơ sở dữ liệu hệ thống.</span>
                        </div>

                        <div class="app-s-682">
                            <a href="{{ route('home') }}" class="cat-pill app-s-683">
                                Hủy thay đổi
                            </a>
                            <button type="submit" class="btn-publish-trigger app-s-684">
                                <i class="fa-solid fa-floppy-disk"></i> Lưu thông tin cá nhân
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- CARD 2: KHU VỰC ĐỔI MẬT KHẨU TÀI KHOẢN QUẢN TRỊ VIÊN -->
            <div class="widget-card app-s-657">
                <div class="app-s-658">
                    <h3 class="app-s-659">
                        <i class="fa-solid fa-shield-halved app-s-94"></i>
                        <span>Đổi mật khẩu tài khoản</span>
                    </h3>
                    <span class="app-s-685">
                        <i class="fa-solid fa-lock"></i> Bảo mật hệ thống
                    </span>
                </div>

                @if(session('password_success'))
                <div class="app-s-686">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('password_success') }}</span>
                </div>
                @endif

                @if(session('password_error'))
                <div class="app-s-687">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ session('password_error') }}</span>
                </div>
                @endif

                <div id="passwordAlertBox" style="display: none; padding: 0.85rem 1.15rem; border-radius: 8px; margin-bottom: 1.25rem; font-size: 0.88rem; align-items: center; gap: 0.6rem;"></div>

                <form action="{{ auth()->user()->canAccessAdmin() ? route('admin.password.change') : route('user.password.change') }}" method="POST" id="adminPasswordChangeForm">
                    @csrf
                    <div class="password-fields-grid app-s-688">
                        <!-- Mật khẩu hiện tại -->
                        <div>
                            <label class="app-s-612">
                                Mật khẩu hiện tại <span class="app-s-25">*</span>
                            </label>
                            <div class="app-s-50">
                                <input class="app-s-689" type="password" name="current_password" id="inputCurrentPassword" required placeholder="Nhập mật khẩu hiện tại...">
                                <button class="app-s-690" type="button" onclick="togglePasswordVisibility('inputCurrentPassword', this)">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Mật khẩu mới -->
                        <div>
                            <label class="app-s-612">
                                Mật khẩu mới <span class="app-s-25">*</span>
                            </label>
                            <div class="app-s-50">
                                <input class="app-s-689" type="password" name="new_password" id="inputNewPassword" required minlength="6" placeholder="Tối thiểu 6 ký tự...">
                                <button class="app-s-690" type="button" onclick="togglePasswordVisibility('inputNewPassword', this)">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Xác nhận mật khẩu mới -->
                        <div>
                            <label class="app-s-612">
                                Xác nhận mật khẩu mới <span class="app-s-25">*</span>
                            </label>
                            <div class="app-s-50">
                                <input class="app-s-689" type="password" name="new_password_confirmation" id="inputConfirmPassword" required minlength="6" placeholder="Nhập lại mật khẩu mới...">
                                <button class="app-s-690" type="button" onclick="togglePasswordVisibility('inputConfirmPassword', this)">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="app-s-691">
                        <div class="app-s-692">
                            <i class="fa-solid fa-shield-cat app-s-94"></i>
                            <span>Mật khẩu mới yêu cầu tối thiểu 6 ký tự. Sau khi đổi thành công, hệ thống sẽ sử dụng mật khẩu mới này.</span>
                        </div>
                        <button class="app-s-693" type="submit" id="btnChangePasswordSubmit">
                            <i class="fa-solid fa-key"></i>
                            <span id="btnChangePasswordText">Cập nhật mật khẩu</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</main>
@endsection

@push('scripts')
<script src="{{ asset('js/profile.js') }}?v={{ time() }}"></script>
@endpush
