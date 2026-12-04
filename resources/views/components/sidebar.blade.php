<!-- ======================================================================
     SIDEBAR TRÁI CHUẨN MEDIAN UI (KẾT NỐI BUSINESS COMMUNITY)
     ====================================================================== -->
<aside class="app-sidebar">
    <!-- LOGO CHUẨN MEDIAN UI (ICON ALIGN-LEFT 3 THANH THỤC RA THỤC VÔ) -->
    <div class="brand-box median-brand">
        <div class="app-s-2">
            <button type="button" class="btn-sidebar-toggle" id="btnToggleSidebar" title="Thu gọn / Mở rộng Sidebar">
                <span class="icon-align-left" aria-hidden="true">
                    <span class="bar bar-1"></span>
                    <span class="bar bar-2"></span>
                    <span class="bar bar-3"></span>
                </span>
            </button>
            <a href="{{ route('home') }}" class="brand-link">
                <span class="brand-name">{{ $siteSettings['site_name'] ?? 'KẾT NỐI' }}</span>
            </a>
        </div>
        <!-- NÚT ĐÓNG SIDEBAR TRÊN MOBILE -->
        <button type="button" class="btn-sidebar-close-mobile" id="btnCloseSidebarMobile" title="Đóng menu">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    @php
        $inAdminWorkspace = request()->routeIs('admin.*') || (auth()->check() && auth()->user()->canAccessAdmin() && request()->routeIs('member.bookmarks', 'member.likes'));
    @endphp
    @if($inAdminWorkspace)
        {{-- ================= GIAO DIỆN CHỈ XUẤT HIỆN Ở TRANG QUẢN TRỊ (ADMIN) ================= --}}
        <div>
            <div class="sidebar-section-label">WORKSPACE</div>
            <ul class="sidebar-nav-list">
                <li class="sidebar-nav-item">
                    <a href="{{ route('home') }}">
                        <span class="nav-dot"></span>
                        <span>Xem trang chủ</span>
                    </a>
                </li>
                <li class="sidebar-nav-item {{ request()->routeIs('admin.posts') ? 'active' : '' }}">
                    <a href="{{ route('admin.posts') }}">
                        <span class="nav-dot"></span>
                        <span>Quản lý bài viết</span>
                    </a>
                </li>
                <li class="sidebar-nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.categories.index') }}">
                        <span class="nav-dot app-s-40"></span>
                        <span>Quản lý danh mục</span>
                    </a>
                </li>
                <li class="sidebar-nav-item {{ request()->routeIs('admin.comments') ? 'active' : '' }}">
                    <a href="{{ route('admin.comments') }}">
                        <span class="nav-dot"></span>
                        <span>Quản lý bình luận</span>
                    </a>
                </li>
                <li class="sidebar-nav-item {{ request()->routeIs('admin.password.*') ? 'active' : '' }}">
                    <a class="app-s-41" href="{{ route('admin.password.requests') }}">
                        <div class="app-s-2">
                            <span class="nav-dot app-s-42"></span>
                            <span>Yêu cầu cấp lại MK</span>
                        </div>
                        @if(($pendingPasswordRequestsCount ?? 0) > 0)
                            <span class="app-s-43">{{ $pendingPasswordRequestsCount }}</span>
                        @endif
                    </a>
                </li>
                @if(auth()->user()?->isAdmin())
                <li class="sidebar-nav-item {{ request()->routeIs('admin.proposals.*') ? 'active' : '' }}">
                    <a class="app-s-41" href="{{ route('admin.proposals.index') }}">
                        <div class="app-s-2">
                            <span class="nav-dot app-s-44"></span>
                            <span>Đề xuất hợp tác</span>
                        </div>
                        @if(($pendingProposalsCount ?? 0) > 0)
                            <span class="app-s-43">
                                {{ $pendingProposalsCount }}
                            </span>
                        @endif
                    </a>
                </li>
                @endif
            </ul>
        </div>

        <div>
            <div class="sidebar-section-label">TÀI KHOẢN &amp; HỆ THỐNG</div>
            <ul class="sidebar-nav-list">
                @if(auth()->user()?->isAdmin())
                <li class="sidebar-nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.users.index') }}">
                        <span class="nav-dot app-s-45"></span>
                        <span>Quản lý tài khoản</span>
                    </a>
                </li>
                @endif
                @if(auth()->user()?->isSubadmin())
                <li class="sidebar-nav-item {{ request()->routeIs('member.bookmarks') ? 'active' : '' }}">
                    <a href="{{ route('member.bookmarks') }}">
                        <span class="nav-dot"></span>
                        <span>Bài viết đã lưu</span>
                    </a>
                </li>
                <li class="sidebar-nav-item {{ request()->routeIs('member.likes') ? 'active' : '' }}">
                    <a href="{{ route('member.likes') }}">
                        <span class="nav-dot"></span>
                        <span>Bài viết đã thích</span>
                    </a>
                </li>
                @endif
                <li class="sidebar-nav-item {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
                    <a href="{{ route('admin.profile') }}">
                        <span class="nav-dot"></span>
                        <span>Thông tin cá nhân</span>
                    </a>
                </li>
                @if(auth()->user()?->isAdmin())
                <li class="sidebar-nav-item {{ request()->routeIs('admin.theme') ? 'active' : '' }}">
                    <a href="{{ route('admin.theme') }}">
                        <span class="nav-dot"></span>
                        <span>Cài đặt giao diện</span>
                    </a>
                </li>
                <li class="sidebar-nav-item {{ request()->routeIs('admin.contact.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.contact.settings') }}">
                        <span class="nav-dot"></span>
                        <span>Cài đặt liên hệ</span>
                    </a>
                </li>
                @endif
                <li class="sidebar-nav-item">
                    <form id="adminLogoutForm" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                    <a class="app-s-25" href="javascript:void(0)" onclick="openLogoutConfirmModal('adminLogoutForm')">
                        <span class="nav-dot app-s-46"></span>
                        <span>Đăng xuất</span>
                    </a>
                </li>
            </ul>
        </div>
    @elseif(request()->routeIs('user.profile', 'member.bookmarks', 'member.likes'))
        {{-- ================= GIAO DIỆN SIDEBAR RIÊNG CHO THÀNH VIÊN ================= --}}
        <div>
            <div class="sidebar-section-label">ĐIỀU HƯỚNG</div>
            <ul class="sidebar-nav-list">
                <li class="sidebar-nav-item">
                    <a href="{{ route('home') }}">
                        <span class="nav-dot"></span>
                        <span>Quay lại Trang chủ</span>
                    </a>
                </li>
            </ul>
        </div>

        <div>
            <div class="sidebar-section-label">TÀI KHOẢN THÀNH VIÊN</div>
            <ul class="sidebar-nav-list">
                <li class="sidebar-nav-item {{ request()->routeIs('user.profile') ? 'active' : '' }}">
                    <a href="{{ route('user.profile') }}">
                        <span class="nav-dot app-s-40"></span>
                        <span>Thông tin tài khoản</span>
                    </a>
                </li>
                <li class="sidebar-nav-item {{ request()->routeIs('member.bookmarks') ? 'active' : '' }}">
                    <a href="{{ route('member.bookmarks') }}">
                        <span class="nav-dot app-s-44"></span>
                        <span>Bài viết đã lưu</span>
                    </a>
                </li>
                <li class="sidebar-nav-item {{ request()->routeIs('member.likes') ? 'active' : '' }}">
                    <a href="{{ route('member.likes') }}">
                        <span class="nav-dot app-s-46"></span>
                        <span>Bài viết đã thích</span>
                    </a>
                </li>
                <li class="sidebar-nav-item">
                    <form id="memberLogoutForm" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                    <a class="app-s-25" href="javascript:void(0)" onclick="openLogoutConfirmModal('memberLogoutForm')">
                        <span class="nav-dot app-s-46"></span>
                        <span>Đăng xuất</span>
                    </a>
                </li>
            </ul>
        </div>
    @else
        {{-- ================= GIAO DIỆN BÀI VIẾT CHI TIẾT & TRANG CÔNG KHAI (CHỈ CÓ KHÁM PHÁ - CHỈ XEM) ================= --}}
        <div>
            <div class="sidebar-section-label">KHÁM PHÁ</div>
            <ul class="sidebar-nav-list">
                <li class="sidebar-nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                    <a href="{{ route('home') }}">
                        <span class="nav-dot"></span>
                        <span>Trang chủ</span>
                    </a>
                </li>

                <!-- CHỦ ĐỀ BÀI VIẾT: TỰ ĐỘNG ĐỒNG BỘ TỪ DATABASE (CHỈ ĐỂ NGƯỜI ĐỌC CHỌN LỌC) -->
                <li class="sidebar-nav-item has-submenu open" id="menuTopicDropdown">
                    <a href="javascript:void(0)" class="submenu-toggle" id="topicToggleBtn">
                        <span class="nav-dot"></span>
                        <span class="app-s-47">Chủ đề bài viết</span>
                        <svg class="submenu-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </a>
                    <ul class="sidebar-submenu" id="sidebarTopicsSubmenu">
                        <li>
                            <a href="{{ route('home') }}#chu-de-bai-viet" data-category="all" class="submenu-link active">
                                <span class="sub-dot"></span>
                                <span>Tất cả bài viết</span>
                                <span class="sub-count">{{ isset($globalCategories) ? $globalCategories->sum('posts_count') : 0 }}</span>
                            </a>
                        </li>
                        
                        {{-- CHỈ HIỂN THỊ CÁC DANH MỤC THỰC TẾ TRONG DATABASE --}}
                        @if(isset($globalCategories) && count($globalCategories) > 0)
                            @foreach($globalCategories as $cat)
                            <li>
                                <a href="{{ route('home') }}#chu-de-bai-viet" data-category="{{ Str::lower($cat->slug) }}" data-name="{{ Str::lower($cat->name) }}" class="submenu-link">
                                    <span class="sub-dot" style="background-color: {{ $cat->color ?? '#2563eb' }};"></span>
                                    <span>{{ $cat->name }}</span>
                                    <span class="sub-count">{{ $cat->posts_count > 0 ? $cat->posts_count : 0 }}</span>
                                </a>
                            </li>
                            @endforeach
                        @endif
                    </ul>
                </li>

                <li class="sidebar-nav-item {{ request()->routeIs('about') ? 'active' : '' }}">
                    <a href="{{ route('about') }}">
                        <span class="nav-dot"></span>
                        <span>Về tôi</span>
                    </a>
                </li>

                <li class="sidebar-nav-item {{ request()->routeIs('contact') ? 'active' : '' }}">
                    <a href="{{ route('contact') }}">
                        <span class="nav-dot"></span>
                        <span>Liên hệ</span>
                    </a>
                </li>
            </ul>
        </div>
    @endif

    <!-- HỘP THÔNG ĐIỆP GÓC DOANH NGHIỆP & CÁC ICON KẾT NỐI (ẨN HOÀN TOÀN TRONG KHU VỰC ADMIN) -->
    @if(!$inAdminWorkspace)
    <div class="community-note-box">
        <div class="community-note-title">
            <span class="community-note-icon"><i class="fa-solid fa-briefcase"></i></span>
            <span>Góc doanh nghiệp</span>
        </div>
        <p class="community-note-desc">Chia sẻ chiến lược, kiến thức điều hành &amp; đầu tư thực chiến</p>

        <!-- CÁC ICON KẾT NỐI MẠNG XÃ HỘI (LẤY LINH HOẠT TỪ CÀI ĐẶT ADMIN) -->
        @php
            $sidebarSocials = !empty($siteSettings['social_links']) ? json_decode($siteSettings['social_links'], true) : [];
            if (!is_array($sidebarSocials) || empty($sidebarSocials)) {
                $sidebarSocials = array_values(array_filter([
                    $siteSettings['social_facebook'] ?? null,
                    $siteSettings['social_linkedin'] ?? null,
                    $siteSettings['social_youtube'] ?? null,
                    $siteSettings['social_telegram'] ?? null,
                ]));
            }
        @endphp
        @if(count($sidebarSocials) > 0)
        <div class="sidebar-social-connect">
            @foreach($sidebarSocials as $sUrl)
                @php
                    $sHost = parse_url($sUrl, PHP_URL_HOST) ?? '';
                    $cleanHost = preg_replace('/^www\./', '', strtolower($sHost));
                    $faviconUrl = "https://www.google.com/s2/favicons?domain=" . ($cleanHost ?: 'example.com') . "&sz=64";
                @endphp
                <a href="{{ $sUrl }}" target="_blank" rel="noopener noreferrer" class="social-connect-btn" title="{{ $cleanHost ?: $sUrl }}">
                    <img src="{{ $faviconUrl }}" alt="{{ $cleanHost }}" class="social-connect-favicon" onerror="this.src='https://www.google.com/s2/favicons?domain=example.com&sz=64'">
                </a>
            @endforeach
        </div>
        @endif
    </div>
    @endif
</aside>
