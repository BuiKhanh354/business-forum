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
        @if(!empty($siteSettings['bg_color']) && !$isDarkMode)
        --bg-app: {{ $siteSettings['bg_color'] }} !important;
        @endif
        @if(!empty($siteSettings['card_bg_color']) && !$isDarkMode)
        --bg-card: {{ $siteSettings['card_bg_color'] }} !important;
        @endif
        @if(!empty($siteSettings['text_color']) && !$isDarkMode)
        --text-title: {{ $siteSettings['text_color'] }} !important;
        --text-body: {{ $siteSettings['text_color'] }} !important;
        --obsidian: {{ $siteSettings['text_color'] }} !important;
        @endif
        @if(!empty($siteSettings['site_font']))
        --font-family: '{{ $siteSettings['site_font'] }}', 'Inter', sans-serif !important;
        @endif
        @if(($siteSettings['border_radius'] ?? '') === 'sharp')
        --radius-sm: 3px;
        --radius-md: 4px;
        @elseif(($siteSettings['border_radius'] ?? '') === 'round')
        --radius-sm: 14px;
        --radius-md: 20px;
        @endif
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
