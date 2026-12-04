@php
  $currentThemeMode = session('theme_mode', $siteSettings['theme_mode'] ?? 'light');
@endphp
<!DOCTYPE html>
<html lang="vi" @if($currentThemeMode === 'dark') data-theme="dark" @elseif(!empty($siteSettings['theme_preset']) && $siteSettings['theme_preset'] !== 'default' && $siteSettings['theme_preset'] !== 'custom') data-theme="{{ $siteSettings['theme_preset'] }}" @endif>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @if(app()->environment('production'))
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    @endif
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="asset-url" content="{{ asset('') }}">
    <script src="{{ asset('js/theme-init.js') }}"></script>
    <title>@yield('title', $siteSettings['site_name'] ?? 'KẾT NỐI')</title>

    @if(!empty($siteSettings['site_favicon']))
    <link rel="icon" href="{{ asset($siteSettings['site_favicon']) }}">
    @endif

    <!-- Font Awesome Icons 6.5.1 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts hỗ trợ tiếng Việt đầy đủ cho trình soạn thảo & hiển thị bài viết -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Anton&family=Barlow:wght@400;600;700&family=Be+Vietnam+Pro:ital,wght@0,400;0,600;0,700;1,400&family=Cormorant+Garamond:ital,wght@0,400;0,700;1,400&family=Crimson+Pro:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@400;500;700&family=Dancing+Script:wght@500;700&family=EB+Garamond:ital,wght@0,400;0,700;1,400&family=Inter:wght@400;500;600;700;800&family=Lato:wght@400;700&family=Lexend:wght@400;600;700&family=Lobster&family=Lora:ital,wght@0,400;0,700;1,400&family=Merriweather:ital,wght@0,400;0,700;1,400&family=Montserrat:wght@400;600;700;800&family=Mulish:wght@400;600;700&family=Noto+Serif:ital,wght@0,400;0,700;1,400&family=Nunito:wght@400;600;700&family=Open+Sans:wght@400;600;700&family=Oswald:wght@400;600;700&family=Pacifico&family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;600;700&family=Poppins:wght@400;600;700&family=Quicksand:wght@400;600;700&family=Raleway:wght@400;600;700&family=Roboto:ital,wght@0,400;0,700;1,400&family=Source+Sans+3:wght@400;600;700&family=Source+Serif+4:ital,wght@0,400;0,700;1,400&family=Work+Sans:wght@400;600;700&display=swap">

    <!-- Direct Core CSS & Laravel Vite Bundled Assets -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}?v={{ filemtime(public_path('css/sidebar.css')) }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/posts.css') }}?v={{ filemtime(public_path('css/posts.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/pages-extra.css') }}?v={{ filemtime(public_path('css/pages-extra.css')) }}">

    <!-- Cấu hình giao diện động từ Database -->
    <style>
        :root {
            @if(!empty($siteSettings['primary_color']))
            --executive-blue: {{ $siteSettings['primary_color'] }};
            --primary-blue: {{ $siteSettings['primary_color'] }};
            --executive-blue-light: {{ $siteSettings['primary_color'] }}18;
            --executive-blue-border: {{ $siteSettings['primary_color'] }}40;
            @endif
            @if(!empty($siteSettings['accent_color']))
            --gold-accent: {{ $siteSettings['accent_color'] }};
            @endif
            @if(!empty($siteSettings['bg_color']) && ($siteSettings['theme_mode'] ?? '') !== 'dark')
            --bg-app: {{ $siteSettings['bg_color'] }};
            @endif
            @if(!empty($siteSettings['card_bg_color']) && ($siteSettings['theme_mode'] ?? '') !== 'dark')
            --bg-card: {{ $siteSettings['card_bg_color'] }};
            @endif
            @if(($siteSettings['border_radius'] ?? '') === 'sharp')
            --radius-sm: 3px;
            --radius-md: 4px;
            @elseif(($siteSettings['border_radius'] ?? '') === 'round')
            --radius-sm: 14px;
            --radius-md: 20px;
            @endif
        }

        /* Giao diện Tối Obsidian Dark Mode: Màu đen sang trọng, độ tương phản cao, chữ rõ nét */
        [data-theme="dark"], body.theme-dark {
            --obsidian: #f8fafc !important;
            --obsidian-surface: #0b1120 !important;
            --bg-app: #080c16 !important;
            --bg-card: #111a2e !important;
            --bg-subtle: #19243d !important;
            --bg-hover: #223254 !important;
            --text-title: #f8fafc !important;
            --text-body: #cbd5e1 !important;
            --text-muted: #94a3b8 !important;
            --text-light-muted: #64748b !important;
            --border-card: #202d48 !important;
            --border-light: #162035 !important;
            --executive-blue-light: rgba(37, 99, 235, 0.22) !important;
            --executive-blue-border: rgba(37, 99, 235, 0.45) !important;
            --gold-light: rgba(217, 119, 6, 0.22) !important;
        }

        /* ẢNH BÌA HERO BANNER THÍCH ỨNG ĐỘC LẬP CHO DESKTOP VÀ MOBILE */
        #ve-toi {
            background-image: url('{{ asset($siteSettings['cover_desktop'] ?? 'assets/images/cover-banner.jpg') }}') !important;
            min-height: {{ $siteSettings['cover_height_desktop'] ?? '350px' }} !important;
            height: {{ $siteSettings['cover_height_desktop'] ?? '350px' }} !important;
            background-size: cover !important;
            background-position: center !important;
        }

        @media (max-width: 768px) {
            #ve-toi {
                background-image: url('{{ asset($siteSettings['cover_mobile'] ?? 'assets/images/cover-night-skyline.jpg') }}') !important;
                min-height: {{ $siteSettings['cover_height_mobile'] ?? '220px' }} !important;
                height: {{ $siteSettings['cover_height_mobile'] ?? '220px' }} !important;
            }
        }
    </style>

    @stack('styles')
</head>
<body class="@yield('body-class', '') {{ (($siteSettings['theme_mode'] ?? '') === 'dark') ? 'theme-dark' : '' }}">

    <div class="app-container">
        <!-- SIDEBAR MEDIAN UI -->
        @include('components.sidebar')

        <!-- BACKDROP MỜ CHO SIDEBAR TRÊN MOBILE -->
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <!-- NỘI DUNG CHÍNH (APP MAIN) -->
        <div class="app-main">
            <!-- TOPBAR CHUẨN MEDIAN UI -->
            @include('components.topbar')

            <!-- THÔNG BÁO FLASH MESSAGE TOÀN HỆ THỐNG -->
            @if(session('success'))
            <div class="app-s-1">
                <div class="app-s-2">
                    <i class="fa-solid fa-circle-check app-s-3"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button class="app-s-4" type="button" onclick="this.parentElement.remove()">&times;</button>
            </div>
            @endif

            @if(session('error'))
            <div class="app-s-5">
                <div class="app-s-2">
                    <i class="fa-solid fa-triangle-exclamation app-s-6"></i>
                    <span>{{ session('error') }}</span>
                </div>
                <button class="app-s-7" type="button" onclick="this.parentElement.remove()">&times;</button>
            </div>
            @endif

            <!-- NỘI DUNG TRANG CUỘN -->
            @yield('content')
        </div>
    </div>

    <!-- MEDIAN UI MOBILE BOTTOM NAVIGATION -->
    @include('components.mobile-nav')

    <!-- KHU VỰC MODAL RIÊNG CỦA TỪNG TRANG -->
    @yield('modals')

    <!-- MODAL XÁC NHẬN ĐĂNG XUẤT TOÀN HỆ THỐNG -->
    @auth
    <div id="logoutConfirmModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(4px); z-index: 10000; align-items: center; justify-content: center; padding: 1rem;">
        <div class="app-s-8">
            <div class="app-s-9">
                <div class="app-s-10">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                </div>
                <h3 class="app-s-11">Xác nhận đăng xuất</h3>
                <p class="app-s-12">
                    Bạn có chắc chắn muốn đăng xuất khỏi tài khoản hiện tại không?
                </p>
            </div>
            <div class="app-s-13">
                <button class="app-s-14" type="button" onclick="closeLogoutConfirmModal()">
                    Hủy bỏ
                </button>
                <button class="app-s-15" type="button" onclick="submitLogoutConfirm()">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Đăng xuất
                </button>
            </div>
        </div>
    </div>
@endauth

    <!-- CHUNG JAVASCRIPT TOÀN HỆ THỐNG -->
    <script src="{{ asset('js/main.js') }}"></script>
    <script src="{{ asset('js/pages-extra.js') }}?v={{ filemtime(public_path('js/pages-extra.js')) }}"></script>

    @stack('scripts')
</body>
</html>
