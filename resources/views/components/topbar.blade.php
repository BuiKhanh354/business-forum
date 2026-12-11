<!-- ======================================================================
     TOPBAR MEDIAN UI (TÌM KIẾM, DARK MODE & THÔNG TIN ADMIN)
     ====================================================================== -->
<header class="main-topbar">
    <div class="app-s-2">
        <!-- NÚT MỞ SIDEBAR TRÊN ĐIỆN THOẠI (HAMBURGER MENU) -->
        <button type="button" class="btn-mobile-sidebar-toggle" id="btnMobileSidebarToggle" title="Mở danh mục menu">
            <i class="fa-solid fa-bars"></i>
        </button>

        <!-- LOGO NHỎ TRÊN TOPBAR MOBILE -->
        <a href="{{ route('home') }}" class="mobile-topbar-brand">
            <span class="mobile-brand-name">{{ $siteSettings['site_name'] ?? 'KẾT NỐI' }}</span>
        </a>

        <span class="desktop-breadcrumb app-s-48">
            @yield('breadcrumb', 'WORKSPACE / DIỄN ĐÀN DOANH NGHIỆP')
        </span>
    </div>

    <!-- THANH TÌM KIẾM CHUẨN MEDIAN UI (Ẩn ở khu vực tài khoản thành viên) -->
    @unless(request()->routeIs('user.profile', 'member.bookmarks', 'member.likes'))
    <div class="topbar-search-box">
        <button type="button" class="topbar-search-icon app-s-49" id="btnTopSearchSubmit" onclick="performGlobalSearch()" title="Tìm kiếm">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>
        <input type="text" id="topSearchInput" placeholder="Tìm kiếm bài viết, chủ đề, chiến lược..." value="{{ request('q') }}" autocomplete="off" onkeydown="if(event.key==='Enter') performGlobalSearch()">
        <span class="topbar-kbd-shortcut">Ctrl K</span>
    </div>
    @endunless

    <!-- KHU VỰC THAO TÁC: DARK MODE, THÔNG BÁO & USER -->
    <div class="topbar-user-area">
        <!-- Nút & Menu chọn giao diện Sáng / Tối / Legacy Dark -->
        <div class="topbar-theme-picker" id="topbarThemePicker">
            <button type="button" class="median-icon-btn" id="themeToggleBtn" title="Chọn giao diện" aria-expanded="false">
                <i class="fa-solid fa-moon"></i>
            </button>
            <div class="theme-picker-dropdown" id="themePickerDropdown">
                <button type="button" class="theme-picker-item" data-theme-choice="light">
                    <i class="fa-solid fa-sun"></i>
                    <span>Light</span>
                </button>
                <button type="button" class="theme-picker-item" data-theme-choice="dark">
                    <i class="fa-solid fa-moon"></i>
                    <span>Midnight</span>
                </button>
                <button type="button" class="theme-picker-item" data-theme-choice="legacy_dark">
                    <i class="fa-solid fa-cloud-moon"></i>
                    <span>Graphite</span>
                </button>
                <button type="button" class="theme-picker-item" data-theme-choice="vesper">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                    <span>Vesper</span>
                </button>
                <button type="button" class="theme-picker-item" data-theme-choice="oled_dark">
                    <i class="fa-solid fa-meteor"></i>
                    <span>OLED Black</span>
                </button>
            </div>
        </div>

        <!-- Nút & Trung tâm Thông báo Hệ thống Median UI (Chỉ hiển thị cho Admin và Subadmin) -->
        @auth
        @if(auth()->user()->canAccessAdmin())
        <div class="topbar-notif-wrapper app-s-50">
            <button type="button" class="median-icon-btn app-s-50" id="topbarNotifBtn" title="Thông báo hệ thống" aria-expanded="false">
                <i class="fa-regular fa-bell"></i>
                <span class="median-badge-dot notif-badge-dot" style="display: {{ ($unreadNotifCount ?? 0) > 0 ? 'block' : 'none' }};"></span>
                @if(($unreadNotifCount ?? 0) > 0)
                <span class="notif-badge-counter">{{ $unreadNotifCount > 9 ? '9+' : $unreadNotifCount }}</span>
                @endif
            </button>

            <!-- DROPDOWN TRUNG TÂM THÔNG BÁO CHO ADMIN -->
            <div id="topbarNotifDropdown" class="notif-dropdown-menu" style="display: none;">
                <div class="notif-header">
                    <div class="app-s-51">
                        <h4 class="app-s-52">
                            <i class="fa-solid fa-bell app-s-53"></i> Thông báo
                        </h4>
                        <span class="notif-pill-count" id="notifPillCount">{{ $unreadNotifCount ?? 0 }} mới</span>
                    </div>
                    <div class="notif-header-actions">
                        <button type="button" class="btn-mark-all-read" id="btnMarkAllNotifsRead" title="Đánh dấu đã đọc">
                            <i class="fa-solid fa-check-double"></i> Đã đọc
                        </button>
                        <button type="button" class="btn-close-notif-popup" onclick="closeNotifPopup()" title="Đóng thông báo" aria-label="Đóng">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                </div>

                <!-- BỘ LỌC THÔNG BÁO -->
                <div class="notif-filter-tabs">
                    <button type="button" class="notif-tab active" data-filter="all">Tất cả</button>
                    @if(auth()->user()->isAdmin())
                    <button type="button" class="notif-tab" data-filter="proposal">
                        Đề xuất @if(($pendingProposalsCount ?? 0) > 0)<span class="notif-tab-badge" id="notifTabProposalBadge">{{ $pendingProposalsCount }}</span>@endif
                    </button>
                    @endif
                    <button type="button" class="notif-tab" data-filter="comment">
                        Bình luận @if(($recentCommentsCount ?? 0) > 0)<span class="notif-tab-badge" id="notifTabCommentBadge">{{ $recentCommentsCount }}</span>@endif
                    </button>
                    <button type="button" class="notif-tab" data-filter="report">
                        Báo cáo @if(($unreadReportCount ?? 0) > 0)<span class="notif-tab-badge app-s-54" id="notifTabReportBadge">{{ $unreadReportCount }}</span>@endif
                    </button>
                </div>

                <!-- DANH SÁCH CÁC THÔNG BÁO -->
                <div class="notif-body-list" id="notifItemsList">
                    @php
                        $hasAnyNotif = (auth()->user()->isAdmin() && isset($latestProposals) && $latestProposals->count() > 0)
                            || (isset($latestComments) && $latestComments->count() > 0)
                            || (isset($latestCommentReports) && $latestCommentReports->count() > 0);
                    @endphp

                    @if(!$hasAnyNotif)
                        <div class="notif-empty-state">
                            <i class="fa-regular fa-bell-slash"></i>
                            <p>Không có thông báo mới nào</p>
                        </div>
                    @else
                        {{-- 1. Danh sách Đề xuất hợp tác (Chỉ Admin) --}}
                        @if(auth()->user()->isAdmin() && isset($latestProposals))
                            @foreach($latestProposals as $p)
                                <a href="{{ route('admin.proposals.index', ['proposal_id' => $p->id]) }}" class="notif-item notif-item-proposal {{ !$p->is_read ? 'unread' : '' }}" data-notif-type="proposal" data-notif-id="{{ $p->id }}" data-is-read="{{ $p->is_read ? '1' : '0' }}">
                                    <div class="notif-icon-circle icon-proposal">
                                        <i class="fa-solid fa-handshake"></i>
                                    </div>
                                    <div class="notif-item-info">
                                        <div class="notif-item-top">
                                            <span class="notif-item-author">{{ $p->name }}</span>
                                            <span class="notif-item-badge proposal-badge">Đề xuất</span>
                                            <span class="notif-item-time">{{ $p->created_at ? $p->created_at->diffForHumans() : '' }}</span>
                                        </div>
                                        <div class="notif-item-content">
                                            {{ \Illuminate\Support\Str::limit($p->subject ?: $p->message, 68) }}
                                        </div>
                                        @if($p->company)
                                            <div class="notif-item-subtext"><i class="fa-regular fa-building"></i> {{ $p->company }}</div>
                                        @endif
                                    </div>
                                </a>
                            @endforeach
                        @endif

                        {{-- 2. Danh sách Bình luận mới --}}
                        @if(isset($latestComments))
                            @foreach($latestComments as $c)
                                <a href="{{ route('admin.comments', ['comment_id' => $c->id]) }}" class="notif-item notif-item-comment {{ !$c->is_read ? 'unread' : '' }}" data-notif-type="comment" data-notif-id="{{ $c->id }}" data-is-read="{{ $c->is_read ? '1' : '0' }}">
                                    <div class="notif-icon-circle icon-comment">
                                        <i class="fa-regular fa-comment-dots"></i>
                                    </div>
                                    <div class="notif-item-info">
                                        <div class="notif-item-top">
                                            <span class="notif-item-author">{{ $c->author_name }}</span>
                                            <span class="notif-item-badge comment-badge">Bình luận</span>
                                            <span class="notif-item-time">{{ $c->created_at ? $c->created_at->diffForHumans() : '' }}</span>
                                        </div>
                                        <div class="notif-item-content">
                                            "{{ \Illuminate\Support\Str::limit($c->content, 65) }}"
                                        </div>
                                        @if($c->post)
                                            <div class="notif-item-subtext"><i class="fa-solid fa-newspaper"></i> {{ \Illuminate\Support\Str::limit($c->post->title, 38) }}</div>
                                        @endif
                                    </div>
                                </a>
                            @endforeach
                        @endif
                        {{-- 3. Danh sách Báo cáo bình luận (Admin & Subadmin) --}}
                        @if(isset($latestCommentReports))
                            @foreach($latestCommentReports as $r)
                                <a href="{{ route('admin.comments', ['filter' => 'reported']) }}" class="notif-item notif-item-report {{ !$r->is_read ? 'unread' : '' }}" data-notif-type="report" data-notif-id="{{ $r->id }}" data-is-read="{{ $r->is_read ? '1' : '0' }}">
                                    <div class="notif-icon-circle app-s-56">
                                        <i class="fa-solid fa-flag"></i>
                                    </div>
                                    <div class="notif-item-info">
                                        <div class="notif-item-top">
                                            <span class="notif-item-author">{{ $r->actor_name }}</span>
                                            <span class="notif-item-badge app-s-57">Báo cáo</span>
                                            <span class="notif-item-time">{{ $r->created_at ? $r->created_at->diffForHumans() : '' }}</span>
                                        </div>
                                        <div class="notif-item-content">
                                            {{ \Illuminate\Support\Str::limit($r->message, 68) }}
                                        </div>
                                        @if($r->post)
                                            <div class="notif-item-subtext"><i class="fa-solid fa-newspaper"></i> {{ \Illuminate\Support\Str::limit($r->post->title, 38) }}</div>
                                        @endif
                                    </div>
                                </a>
                            @endforeach
                        @endif
                    @endif
                </div>

                <!-- FOOTER CHUYỂN HƯỚNG TRANG QUẢN TRỊ -->
                <div class="notif-footer">
                    @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.proposals.index') }}" class="notif-footer-link">
                        <i class="fa-solid fa-inbox"></i> Xem tất cả Đề xuất
                    </a>
                    <span class="app-s-60">|</span>
                    @endif
                    <a href="{{ route('admin.comments') }}" class="notif-footer-link">
                        <i class="fa-solid fa-comments"></i> Tất cả Bình luận
                    </a>
                    <span class="app-s-60">|</span>
                    <a href="{{ route('admin.comments', ['filter' => 'reported']) }}" class="notif-footer-link" style="color: #dc2626;">
                        <i class="fa-solid fa-flag"></i> Bị báo cáo
                    </a>
                </div>
            </div>
        </div>
        @else
        <!-- CHUÔNG THÔNG BÁO CÁ NHÂN CHO THÀNH VIÊN -->
        <div class="topbar-member-notif-wrap app-s-50">
            <button type="button" class="median-icon-btn app-s-50" id="memberNotifBtn" onclick="toggleMemberNotifDropdown(event)" title="Thông báo của bạn">
                <i class="fa-regular fa-bell"></i>
                @if(($memberUnreadCount ?? 0) > 0)
                    <span class="notif-badge-counter">{{ $memberUnreadCount > 9 ? '9+' : $memberUnreadCount }}</span>
                @endif
            </button>

            <div id="memberNotifDropdown" class="notif-dropdown-menu" style="display: none;">
                <div class="notif-header">
                    <div class="app-s-51">
                        <h4 class="app-s-52">
                            <i class="fa-solid fa-bell app-s-53"></i> Thông báo của bạn
                        </h4>
                        <span class="notif-pill-count">{{ $memberUnreadCount ?? 0 }} mới</span>
                    </div>
                    <div class="notif-header-actions">
                        @if(($memberUnreadCount ?? 0) > 0)
                        <form class="app-s-61" action="{{ route('member.notifications.read') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-mark-all-read" title="Đánh dấu đã đọc">
                                <i class="fa-solid fa-check-double"></i> Đã đọc
                            </button>
                        </form>
                        @endif
                        <button type="button" class="btn-close-notif-popup" onclick="closeNotifPopup()" title="Đóng thông báo" aria-label="Đóng">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                </div>

                <div class="notif-body-list app-s-62">
                    @if(isset($memberNotifications) && $memberNotifications->count() > 0)
                        @foreach($memberNotifications as $mn)
                            <a href="{{ route('member.notifications.go', $mn->id) }}" class="notif-item {{ !$mn->is_read ? 'unread' : '' }}">
                                <div class="notif-icon-circle" style="background: {{ $mn->type === 'comment_like' ? '#fff1f2' : '#eff6ff' }}; color: {{ $mn->type === 'comment_like' ? '#e11d48' : 'var(--executive-blue)' }};">
                                    <i class="fa-solid {{ $mn->type === 'comment_like' ? 'fa-heart' : 'fa-reply' }}"></i>
                                </div>
                                <div class="notif-item-info">
                                    <div class="notif-item-top">
                                        <span class="notif-item-author">{{ $mn->actor_name }}</span>
                                        <span class="notif-item-time">{{ $mn->created_at ? $mn->created_at->diffForHumans() : '' }}</span>
                                    </div>
                                    <div class="notif-item-content">{{ $mn->message }}</div>
                                </div>
                            </a>
                        @endforeach
                    @else
                        <div class="notif-empty-state">
                            <i class="fa-regular fa-bell-slash"></i>
                            <p>Chưa có ai thả tim hoặc trả lời bình luận của bạn</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
@endif

        <!-- DROPDOWN TÀI KHOẢN GÓC PHẢI -->
        <div class="topbar-user-dropdown-wrap app-s-63">
            <button class="app-s-64" type="button" id="topbarUserDropdownBtn" onclick="toggleTopbarUserMenu(event)">
                <div class="topbar-avatar app-s-65">
                    <img id="topbarAvatarImg" src="{{ asset($currentUser?->avatar ?? 'assets/images/admin-khanh.jpg') }}" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover; display: block;" onerror="this.onerror=null; this.src='{{ asset('assets/images/admin-khanh.jpg') }}';">
                </div>
                <div class="topbar-user-info app-s-66">
                    <span class="topbar-user-name app-s-67" id="topbarUserName">{{ $currentUser?->name ?? 'Thành viên' }}</span>
                    <span class="topbar-user-role app-s-68" id="topbarUserRole">
                        @if(auth()->user()->isAdmin())
                            {{ $currentUser?->role_title ?? 'Quản trị viên' }}
                        @elseif(auth()->user()->isSubadmin())
                            Subadmin
                        @else
                            Thành viên
                        @endif
                    </span>
                </div>
                <i class="fa-solid fa-chevron-down app-s-69"></i>
            </button>

            <div id="topbarUserDropdownMenu" style="display: none; position: absolute; right: 0; top: calc(100% + 8px); min-width: 220px; background: var(--bg-card); border: 1px solid var(--border-card); border-radius: 10px; box-shadow: 0 12px 30px rgba(15, 23, 42, 0.14); padding: 0.45rem; z-index: 999;">
                <div class="app-s-70">
                    <div class="app-s-71">{{ $currentUser?->name }}</div>
                    <div class="app-s-72">{{ $currentUser?->email }}</div>
                </div>

                @if(auth()->user()->canAccessAdmin())
                    <a href="{{ route('admin.posts') }}" class="topbar-dropdown-link">
                        <i class="fa-solid fa-shield-halved app-s-73"></i>
                        <span>{{ auth()->user()->isAdmin() ? 'Trang Quản trị' : 'Quản trị (Subadmin)' }}</span>
                    </a>
                    @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.users.index') }}" class="topbar-dropdown-link">
                        <i class="fa-solid fa-users-gear app-s-74"></i>
                        <span>Quản lý tài khoản</span>
                    </a>
                    @endif
                    @if(auth()->user()->isSubadmin())
                    <a href="{{ route('member.bookmarks') }}" class="topbar-dropdown-link">
                        <i class="fa-solid fa-bookmark app-s-73"></i>
                        <span>Bài viết đã lưu</span>
                    </a>
                    <a href="{{ route('member.likes') }}" class="topbar-dropdown-link">
                        <i class="fa-solid fa-heart app-s-75"></i>
                        <span>Bài viết đã thích</span>
                    </a>
                    @endif
                    <a href="{{ route('admin.profile') }}" class="topbar-dropdown-link">
                        <i class="fa-solid fa-user-pen app-s-76"></i>
                        <span>Chỉnh sửa thông tin</span>
                    </a>
                    @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.theme') }}" class="topbar-dropdown-link">
                        <i class="fa-solid fa-palette app-s-76"></i>
                        <span>Cài đặt giao diện</span>
                    </a>
                    @endif
                    <div class="app-s-77"></div>
                @else
                    <a href="{{ route('member.bookmarks') }}" class="topbar-dropdown-link">
                        <i class="fa-solid fa-bookmark app-s-73"></i>
                        <span>Bài viết đã lưu</span>
                    </a>
                    <a href="{{ route('member.likes') }}" class="topbar-dropdown-link">
                        <i class="fa-solid fa-heart app-s-75"></i>
                        <span>Bài viết đã thích</span>
                    </a>
                    <a href="{{ route('user.profile') }}" class="topbar-dropdown-link">
                        <i class="fa-solid fa-user-pen app-s-76"></i>
                        <span>Chỉnh sửa thông tin</span>
                    </a>
                    <div class="app-s-77"></div>
                @endif

                <form class="app-s-78" id="topbarLogoutForm" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="button" onclick="openLogoutConfirmModal('topbarLogoutForm')" class="topbar-dropdown-link app-s-79">
                        <i class="fa-solid fa-arrow-right-from-bracket app-s-80"></i>
                        <span>Đăng xuất</span>
                    </button>
                </form>
            </div>
        </div>
@else
        <div class="app-s-81">
            <a class="app-s-83 topbar-auth-single-btn" href="{{ route('login') }}">
                <span>Đăng nhập / Đăng ký</span>
            </a>
        </div>
        @endauth
    </div>

    <!-- THANH TÌM KIẾM MỞ RỘNG TRÊN MOBILE (SLIDE DOWN) -->
    <div class="mobile-search-bar" id="mobileSearchBar" style="display: none;">
        <form action="{{ route('home') }}" method="GET" class="mobile-search-form" id="mobileSearchForm" onsubmit="event.preventDefault(); performGlobalSearch();">
            <button type="submit" class="mobile-search-icon app-s-84">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
            <input 
                type="text" 
                name="q" 
                id="mobileSearchInput" 
                class="mobile-search-input" 
                placeholder="Tìm kiếm bài viết, chủ đề..." 
                value="{{ request('q') }}"
                autocomplete="off"
            >
            <button type="button" class="btn-clear-mobile-search" id="btnClearMobileSearch" onclick="clearGlobalSearch()" style="display: none;" title="Xóa nội dung">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <button type="button" class="btn-close-mobile-search" id="btnCloseMobileSearch" onclick="toggleMobileSearch()" title="Đóng tìm kiếm">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </form>
    </div>
</header>
