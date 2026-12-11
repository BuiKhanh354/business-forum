@extends('layouts.app')

@section('title', 'Cài đặt Theme & Giao diện toàn trang - KẾT NỐI Admin')
@section('breadcrumb', 'WORKSPACE / CÀI ĐẶT HỆ THỐNG / GIAO DIỆN & THƯƠNG HIỆU')

@section('content')
<main class="main-content-scroll">
    <!-- TIÊU ĐỀ TRANG VÀ CÁC NÚT THAO TÁC CHÍNH -->
    <div class="content-header-row app-s-696">
        <div>
            <h1 class="forum-main-title app-s-419">
                <i class="fa-solid fa-palette app-s-94"></i>
                <span>Cài đặt Giao diện & Nhận diện Thương hiệu</span>
            </h1>
            <p class="forum-subtitle">
                Tùy chỉnh màu sắc, chế độ sáng/tối, ảnh bìa và thông tin liên hệ được lưu trữ trực tiếp vào cơ sở dữ liệu.
            </p>
        </div>
        <div class="app-s-697">
            <!-- Form khôi phục mặc định -->
            <form class="app-s-78" action="{{ route('admin.theme.reset') }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn khôi phục toàn bộ giao diện về cài đặt Sapphire Executive mặc định của hệ thống?');">
                @csrf
                <button type="submit" class="cat-pill app-s-698">
                    <i class="fa-solid fa-rotate-left"></i> Khôi phục mặc định
                </button>
            </form>

            <!-- Nút submit lưu toàn trang -->
            <button type="button" onclick="document.getElementById('themeSettingsForm').submit();" class="btn-publish-trigger app-s-699">
                <i class="fa-solid fa-floppy-disk"></i> Lưu & Áp dụng toàn trang
            </button>
        </div>
    </div>

    <!-- BANNER THÔNG BÁO TÍNH NĂNG ĐỒNG BỘ REAL-TIME -->
    <div class="app-s-700">
        <div class="app-s-701">
            <i class="fa-solid fa-circle-check app-s-702"></i>
            <span>
                Mọi thay đổi về màu sắc và chế độ hiển thị sẽ <strong>xem trước trực tiếp ngay lập tức</strong> trên trình duyệt và tự động lưu vào cơ sở dữ liệu khi bạn nhấn "Lưu & Áp dụng".
            </span>
        </div>
        <span class="app-s-703">
            Database Synced
        </span>
    </div>

    <!-- THANH TAB ĐIỀU HƯỚNG NHANH CÁC KHU VỰC CÀI ĐẶT -->
    <div class="app-s-704">
        <button type="button" class="tab-nav-btn active app-s-705" onclick="switchThemeTab('tab-appearance', this)">
            <i class="fa-solid fa-brush"></i> 1. Màu sắc & Giao diện
        </button>
        <button type="button" class="tab-nav-btn app-s-706" onclick="switchThemeTab('tab-branding', this)">
            <i class="fa-solid fa-id-card"></i> 2. Thương hiệu & Tên Web
        </button>
        <button type="button" class="tab-nav-btn app-s-706" onclick="switchThemeTab('tab-cover', this)">
            <i class="fa-regular fa-image"></i> 3. Ảnh bìa Trang chủ
        </button>
    </div>

    <!-- FORM LƯU CÀI ĐẶT TOÀN DIỆN VÀO DATABASE -->
    <form action="{{ route('admin.theme.update') }}" method="POST" enctype="multipart/form-data" id="themeSettingsForm">
        @csrf

        <!-- CÁC TRƯỜNG DỮ LIỆU ẨN CHO TÙY CHỌN GIAO DIỆN -->
        <input type="hidden" name="theme_mode" id="inputThemeMode" value="{{ $settings['theme_mode'] ?? 'light' }}">
        <input type="hidden" name="theme_preset" id="inputThemePreset" value="{{ $settings['theme_preset'] ?? 'default' }}">
        <input type="hidden" name="border_radius" id="inputBorderRadius" value="{{ $settings['border_radius'] ?? 'default' }}">
        <input type="hidden" name="cover_desktop" id="inputCoverDesktop" value="{{ $settings['cover_desktop'] ?? 'assets/images/cover-banner.jpg' }}">
        <input type="hidden" name="cover_mobile" id="inputCoverMobile" value="{{ $settings['cover_mobile'] ?? 'assets/images/cover-night-skyline.jpg' }}">
        <input type="hidden" name="cover_height_desktop" id="inputCoverHeightDesktop" value="{{ $settings['cover_height_desktop'] ?? '350px' }}">
        <input type="hidden" name="cover_height_mobile" id="inputCoverHeightMobile" value="{{ $settings['cover_height_mobile'] ?? '220px' }}">

        <!-- ==================================================================
             TAB 1: MÀU SẮC & GIAO DIỆN (CHẾ ĐỘ SÁNG TỐI + PALETTE + DRAG COLOR)
             ================================================================== -->
        <div id="tab-appearance" class="theme-tab-pane">
            
            <!-- 1. CHẾ ĐỘ HIỂN THỊ TOÀN TRANG (LIGHT / DARK / AUTO) -->
            <div class="widget-card app-s-707">
                <div class="theme-section-title app-s-708">
                    <i class="fa-solid fa-circle-half-stroke app-s-94"></i>
                    <span>Chế độ hiển thị toàn trang</span>
                </div>
                <p class="app-s-709">
                    Chọn giao diện mặc định cho website của bạn: Chế độ Sáng hoặc Chế độ Tối, áp dụng đồng bộ cho toàn bộ độc giả và trang quản trị.
                </p>

                <div class="theme-mode-grid theme-mode-grid-3 app-s-710">
                    <div class="theme-mode-option {{ ($settings['theme_mode'] ?? 'light') === 'light' ? 'active' : '' }} app-s-711" id="modeLight" data-mode="light">
                        <div class="app-s-712">
                            <i class="fa-solid fa-sun app-s-713"></i>
                            <div class="app-s-714">Light</div>
                        </div>
                    </div>

                    <div class="theme-mode-option {{ ($settings['theme_mode'] ?? '') === 'dark' ? 'active' : '' }} app-s-711" id="modeDark" data-mode="dark">
                        <div class="app-s-712">
                            <i class="fa-solid fa-moon app-s-716"></i>
                            <div class="app-s-714">Midnight</div>
                        </div>
                    </div>

                    <div class="theme-mode-option {{ ($settings['theme_mode'] ?? '') === 'legacy_dark' ? 'active' : '' }} app-s-711" id="modeLegacyDark" data-mode="legacy_dark">
                        <div class="app-s-712">
                            <i class="fa-solid fa-cloud-moon theme-legacy-icon"></i>
                            <div class="app-s-714">Graphite</div>
                        </div>
                    </div>

                    <div class="theme-mode-option {{ ($settings['theme_mode'] ?? '') === 'vesper' ? 'active' : '' }} app-s-711" id="modeVesper" data-mode="vesper">
                        <div class="app-s-712">
                            <i class="fa-solid fa-wand-magic-sparkles theme-vesper-icon"></i>
                            <div class="app-s-714">Vesper</div>
                        </div>
                    </div>

                    <div class="theme-mode-option {{ ($settings['theme_mode'] ?? '') === 'oled_dark' ? 'active' : '' }} app-s-711" id="modeOledDark" data-mode="oled_dark">
                        <div class="app-s-712">
                            <i class="fa-solid fa-meteor theme-oled-icon"></i>
                            <div class="app-s-714">OLED Black</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. BẢNG MÀU CHỦ ĐẠO THƯƠNG HIỆU DOANH NGHIỆP (PRESETS) -->
            <div class="widget-card app-s-707">
                <div class="theme-section-title app-s-708">
                    <i class="fa-solid fa-swatchbook app-s-94"></i>
                    <span>Bảng màu thương hiệu có sẵn (1-Click Presets)</span>
                </div>
                <p class="app-s-709">
                    Nhấp chọn bảng màu bên dưới để áp dụng trực tiếp cho toàn bộ menu, nút bấm, biểu tượng active và các điểm nhấn trên trang web:
                </p>

                <div class="theme-presets-row app-s-717" id="palettePresetsRow">
                    <!-- Sapphire Blue -->
                    <button type="button" class="theme-preset-btn {{ ($settings['theme_preset'] ?? 'default') === 'default' ? 'active' : '' }} app-s-718" data-theme-name="default" data-primary="#2563eb">
                        <span class="preset-color-dot app-s-719"></span>
                        <div>
                            <div class="app-s-720">Xanh Hoàng Gia</div>
                            <div class="text-muted app-s-493">Xanh dương mặc định</div>
                        </div>
                    </button>

                    <!-- Champagne Gold -->
                    <button type="button" class="theme-preset-btn {{ ($settings['theme_preset'] ?? '') === 'gold' ? 'active' : '' }} app-s-718" data-theme-name="gold" data-primary="#d97706">
                        <span class="preset-color-dot app-s-721"></span>
                        <div>
                            <div class="app-s-720">Vàng Ánh Kim</div>
                            <div class="text-muted app-s-493">Vàng sang trọng, Tài chính</div>
                        </div>
                    </button>

                    <!-- Emerald Green -->
                    <button type="button" class="theme-preset-btn {{ ($settings['theme_preset'] ?? '') === 'emerald' ? 'active' : '' }} app-s-718" data-theme-name="emerald" data-primary="#059669">
                        <span class="preset-color-dot app-s-722"></span>
                        <div>
                            <div class="app-s-720">Xanh Ngọc Bích</div>
                            <div class="text-muted app-s-493">Xanh ngọc lục bảo bền vững</div>
                        </div>
                    </button>

                    <!-- Obsidian Slate -->
                    <button type="button" class="theme-preset-btn {{ ($settings['theme_preset'] ?? '') === 'slate' ? 'active' : '' }} app-s-718" data-theme-name="slate" data-primary="#1e293b">
                        <span class="preset-color-dot app-s-723"></span>
                        <div>
                            <div class="app-s-720">Đen Xám Tối Giản</div>
                            <div class="text-muted app-s-493">Đen xám tối giản & Quyền lực</div>
                        </div>
                    </button>

                    <!-- Imperial Purple -->
                    <button type="button" class="theme-preset-btn {{ ($settings['theme_preset'] ?? '') === 'purple' ? 'active' : '' }} app-s-718" data-theme-name="purple" data-primary="#7c3aed">
                        <span class="preset-color-dot app-s-724"></span>
                        <div>
                            <div class="app-s-720">Tím Hoàng Gia</div>
                            <div class="text-muted app-s-493">Tím sang trọng & Sáng tạo</div>
                        </div>
                    </button>

                    <!-- Crimson Executive -->
                    <button type="button" class="theme-preset-btn {{ ($settings['theme_preset'] ?? '') === 'crimson' ? 'active' : '' }} app-s-718" data-theme-name="crimson" data-primary="#dc2626">
                        <span class="preset-color-dot app-s-725"></span>
                        <div>
                            <div class="app-s-720">Đỏ Đô Lãnh Đạo</div>
                            <div class="text-muted app-s-493">Đỏ đô nổi bật & Nhiệt huyết</div>
                        </div>
                    </button>
                </div>
            </div>

            <!-- 3. BẢNG MÀU KÉO 2D & CHỌN MÃ HEX TRỰC QUAN -->
            <div class="widget-card app-s-707">
                <div class="theme-section-title app-s-491">
                    <div class="app-s-726">
                        <i class="fa-solid fa-eye-dropper app-s-94"></i>
                        <span>Bảng màu kéo sắc độ 2D & Chọn mã HEX chính xác</span>
                    </div>
                    <span class="app-s-727">
                        Interactive HSV Spectrum
                    </span>
                </div>
                <p class="app-s-728">
                    Kéo con trỏ trong khung 2D và thanh trượt dải màu bên dưới để pha màu bất kỳ theo chuẩn thương hiệu riêng của doanh nghiệp bạn.
                </p>

                <div class="hsv-workbench-grid">
                    <div class="hsv-left-col">
                        <!-- BẢNG MÀU KÉO 2D -->
                        <div class="app-s-313">
                            <div id="dragSpectrumBox" class="spectrum-box-wrap" style="background-color: {{ $settings['primary_color'] ?? '#2563eb' }}; height: 210px; position: relative; border-radius: 10px; cursor: crosshair; overflow: hidden; box-shadow: inset 0 0 0 1px rgba(0,0,0,0.15);">
                                <div class="spectrum-sat-white"></div>
                                <div class="spectrum-val-black"></div>
                                <div id="dragSpectrumHandle" class="spectrum-handle" style="left: 85%; top: 20%; background-color: {{ $settings['primary_color'] ?? '#2563eb' }};"></div>
                            </div>
                            <div class="app-s-729">
                                <span>← Kéo rê con trỏ để chỉnh độ đậm/nhạt</span>
                                <span>Góc trên phải là màu tươi nhất →</span>
                            </div>
                        </div>

                        <!-- THANH KÉO DẢI MÀU (HUE SLIDER) -->
                        <div class="hsv-slider-wrap">
                            <div class="app-s-730">
                                <span class="app-s-71">Thanh dải màu cầu vồng:</span>
                                <span class="app-s-731" id="hueDegreeText">221°</span>
                            </div>
                            <div class="hue-slider-track">
                                <input type="range" id="dragHueSlider" class="hue-slider-input" min="0" max="360" value="221">
                            </div>
                        </div>
                    </div>

                    <!-- TINH CHỈNH 4 MÃ MÀU HEX (CHỦ ĐẠO, ĐIỂM NHẤN, NỀN TRANG, NỀN THẺ) -->
                    <div class="hsv-right-grid">
                    <!-- Màu chủ đạo -->
                    <div class="app-s-733">
                        <label class="app-s-734">
                            Màu chủ đạo (Primary):
                        </label>
                        <div class="app-s-51">
                            <input class="app-s-735" type="color" id="pickerPrimary" value="{{ $settings['primary_color'] ?? '#2563eb' }}">
                            <input class="app-s-736" type="text" name="primary_color" id="inputPrimaryColor" value="{{ $settings['primary_color'] ?? '#2563eb' }}">
                        </div>
                    </div>

                    <!-- Màu điểm nhấn Accent -->
                    <div class="app-s-733">
                        <label class="app-s-734">
                            Màu điểm nhấn (Accent):
                        </label>
                        <div class="app-s-51">
                            <input class="app-s-735" type="color" id="pickerAccent" value="{{ $settings['accent_color'] ?? '#d97706' }}">
                            <input class="app-s-736" type="text" name="accent_color" id="inputAccentColor" value="{{ $settings['accent_color'] ?? '#d97706' }}">
                        </div>
                    </div>

                    <!-- Màu nền trang web App Background -->
                    <div class="app-s-733">
                        <label class="app-s-734">
                            Màu nền website (Background):
                        </label>
                        <div class="app-s-51">
                            <input class="app-s-735" type="color" id="pickerBg" value="{{ $settings['bg_color'] ?? '#f8fafc' }}">
                            <input class="app-s-736" type="text" name="bg_color" id="inputBgColor" value="{{ $settings['bg_color'] ?? '#f8fafc' }}">
                        </div>
                    </div>

                    <!-- Màu nền thẻ bài viết Card Surface -->
                    <div class="app-s-733">
                        <label class="app-s-734">
                            Màu nền thẻ (Card Surface):
                        </label>
                        <div class="app-s-51">
                            <input class="app-s-735" type="color" id="pickerCard" value="{{ $settings['card_bg_color'] ?? '#ffffff' }}">
                            <input class="app-s-736" type="text" name="card_bg_color" id="inputCardColor" value="{{ $settings['card_bg_color'] ?? '#ffffff' }}">
                        </div>
                    </div>

                    <!-- Màu chữ chính Text Color -->
                    <div class="app-s-733 hsv-color-span-2">
                        <label class="app-s-734">
                            Màu chữ chính (Text Color - chế độ Sáng):
                        </label>
                        <div class="app-s-51">
                            <input class="app-s-735" type="color" id="pickerText" value="{{ $settings['text_color'] ?? '#0f172a' }}">
                            <input class="app-s-736" type="text" name="text_color" id="inputTextColor" value="{{ $settings['text_color'] ?? '#0f172a' }}">
                        </div>
                    </div>
                    </div>
                </div>
            </div>

            <!-- 4. FONT CHỮ TOÀN WEBSITE -->
            <div class="widget-card app-s-707">
                <div class="theme-section-title app-s-708">
                    <i class="fa-solid fa-font app-s-94"></i>
                    <span>Font chữ toàn website</span>
                </div>
                <p class="app-s-709">
                    Chọn kiểu chữ hiển thị chung cho tiêu đề, menu, bài viết và toàn bộ giao diện (hỗ trợ đầy đủ tiếng Việt).
                </p>

                @php
                    $selectedFont = $settings['site_font'] ?? 'Inter';
                    $availableFonts = [
                        'Inter' => 'Inter (Hiện đại, mặc định)',
                        'Be Vietnam Pro' => 'Be Vietnam Pro (Chuẩn tiếng Việt)',
                        'Plus Jakarta Sans' => 'Plus Jakarta Sans (Thanh lịch)',
                        'Roboto' => 'Roboto (Phổ biến, rõ nét)',
                        'Montserrat' => 'Montserrat (Mạnh mẽ, sang trọng)',
                        'Lexend' => 'Lexend (Dễ đọc khi đọc dài)',
                        'Nunito' => 'Nunito (Mềm mại, thân thiện)',
                        'Open Sans' => 'Open Sans (Cân đối, trung tính)',
                        'Source Sans 3' => 'Source Sans 3 (Báo chí chuyên nghiệp)',
                        'Merriweather' => 'Merriweather (Có chân, phong cách tạp chí)',
                        'Lora' => 'Lora (Có chân, trang nhã)',
                        'Playfair Display' => 'Playfair Display (Cổ điển, nổi bật)',
                    ];
                @endphp

                <div class="font-settings-grid">
                    <div>
                        <label class="app-s-734" for="selectSiteFont">Chọn Font chữ:</label>
                        <select name="site_font" id="selectSiteFont" class="app-s-221">
                            @foreach($availableFonts as $fontKey => $fontLabel)
                                <option value="{{ $fontKey }}" {{ $selectedFont === $fontKey ? 'selected' : '' }}>{{ $fontLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="font-preview-box" id="fontLivePreviewBox" style="font-family: '{{ $selectedFont }}', sans-serif;">
                        <div class="font-preview-title">Xem trước kiểu chữ: {{ $selectedFont }}</div>
                        <div class="font-preview-sample">Phong Thủy &amp; Diễn đàn Doanh nghiệp — Chữ tiếng Việt hiển thị sắc nét, rõ ràng.</div>
                    </div>
                </div>
            </div>

        </div>

        <!-- ==================================================================
             TAB 2: THƯƠNG HIỆU & TÊN WEB (TÊN WEB, FAVICON)
             ================================================================== -->
        <div id="tab-branding" class="theme-tab-pane" style="display: none;">
            
            <div class="widget-card app-s-737">
                <div class="theme-section-title app-s-738">
                    <i class="fa-solid fa-building-columns app-s-94"></i>
                    <span>Nhận diện Thương hiệu & Tên Diễn đàn</span>
                </div>
                <p class="app-s-739">
                    Cấu hình tiêu đề thương hiệu hiển thị trên thanh Sidebar, thanh Menu trên Topbar và thẻ tiêu đề trình duyệt (SEO).
                </p>

                <div class="app-s-23">
                    <!-- Tên Website & Thương hiệu chính -->
                    <label class="app-s-168">
                        Tên Website / Thương hiệu (Hiển thị trên Sidebar & Tiêu đề web) <span class="app-s-25">*</span>
                    </label>
                    <input class="app-s-740" type="text" name="site_name" value="{{ $settings['site_name'] ?? 'KẾT NỐI' }}" required placeholder="Ví dụ: KẾT NỐI">
                </div>

                <div class="app-s-741">
                    <!-- Upload Favicon -->
                    <div>
                        <label class="app-s-548">
                            Biểu tượng Tab trình duyệt (Favicon)
                        </label>
                        <p class="app-s-742">
                            Định dạng ICO, PNG, SVG (Kích thước chuẩn 32x32)
                        </p>

                        <div class="app-s-743">
                            <div class="app-s-744" id="siteFaviconPreviewBox">
                                @if(!empty($settings['site_favicon']))
                                    <img class="app-s-745" src="{{ asset($settings['site_favicon']) }}" id="siteFaviconPreviewImg" alt="Favicon">
                                @else
                                    <i id="siteFaviconPlaceholder" class="fa-solid fa-globe app-s-746"></i>
                                @endif
                            </div>
                            <div class="app-s-47">
                                <input type="file" name="site_favicon" id="siteFaviconFileInput" accept=".ico,.png,.jpg,.svg" style="display: none;" onchange="previewFaviconFile(this)">
                                <button type="button" onclick="document.getElementById('siteFaviconFileInput').click()" class="cat-pill app-s-747">
                                    <i class="fa-solid fa-upload"></i> Chọn Favicon
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KHỐI: TIÊU ĐỀ & MÔ TẢ KHỐI BÀI VIẾT TRANG CHỦ (CHUYỂN SANG ĐÂY) -->
            <div class="widget-card app-s-737">
                <div class="theme-section-title app-s-738">
                    <i class="fa-solid fa-newspaper app-s-94"></i>
                    <span>Tiêu đề Khối Bài viết Trang chủ</span>
                </div>
                <p class="app-s-739">
                    Tùy chỉnh tiêu đề chính và mô tả ngắn phía trên danh sách bài viết trang chủ:
                </p>

                <div class="app-s-748">
                    <div>
                        <label class="app-s-168">
                            Tiêu đề chính:
                        </label>
                        <input class="app-s-740" type="text" name="blog_title" value="{{ $settings['blog_title'] ?? 'Diễn đàn Doanh nghiệp' }}" placeholder="Ví dụ: Diễn đàn Doanh nghiệp">
                    </div>
                    <div>
                        <label class="app-s-168">
                            Mô tả phụ:
                        </label>
                        <input class="app-s-740" type="text" name="blog_subtitle" value="{{ $settings['blog_subtitle'] ?? 'Cùng trao đổi góc nhìn chiến lược, cập nhật thị trường và chia sẻ kiến thức quản trị.' }}" placeholder="Mô tả dưới tiêu đề chính...">
                    </div>
                </div>
            </div>

        </div>

        <!-- ==================================================================
             TAB 3: ẢNH BÌA BLOG (DESKTOP & MOBILE COVER + HEIGHT + TITLE)
             ================================================================== -->
        <div id="tab-cover" class="theme-tab-pane" style="display: none;">
            
            <div class="widget-card app-s-737">
                <div class="app-s-749">
                    <div>
                        <div class="theme-section-title app-s-738">
                            <i class="fa-regular fa-image app-s-94"></i>
                            <span>Tùy chỉnh Ảnh bìa Hero Banner (Desktop & Mobile)</span>
                        </div>
                        <p class="app-s-750">
                            Quản lý hình nền bìa xuất hiện ở đầu trang chủ. Bạn có thể tải ảnh riêng cho máy tính và ảnh tối ưu tỷ lệ dọc cho điện thoại.
                        </p>
                    </div>
                </div>

                <!-- NÚT CHUYỂN TAB THIẾT BỊ (DESKTOP / MOBILE) -->
                <div class="app-s-751">
                    <button type="button" class="cover-tab-btn active app-s-752" id="tabCoverDesktop" onclick="switchCoverDevice('desktop')">
                        <i class="fa-solid fa-desktop"></i> Ảnh bìa Máy tính (Desktop)
                    </button>
                    <button type="button" class="cover-tab-btn app-s-753" id="tabCoverMobile" onclick="switchCoverDevice('mobile')">
                        <i class="fa-solid fa-mobile-screen"></i> Ảnh bìa Điện thoại (Mobile)
                    </button>
                </div>

                <!-- ================= 1. KHUNG DESKTOP COVER ================= -->
                <div id="panelCoverDesktop">
                    <!-- KHUNG XEM TRƯỚC ẢNH BÌA DESKTOP -->
                    <div class="app-s-340">
                        <div class="app-s-754">
                            <span>Xem trước ảnh bìa Máy tính:</span>
                        </div>
                        <div id="themeCoverPreviewBox" style="min-height: {{ $settings['cover_height_desktop'] ?? '350px' }}; height: {{ $settings['cover_height_desktop'] ?? '350px' }}; border-radius: 6px; position: relative; background: url('{{ asset($settings['cover_desktop'] ?? 'assets/images/cover-banner.jpg') }}'); background-size: cover; background-position: center; border: 2px solid rgba(37, 99, 235, 0.3); box-shadow: 0 4px 15px rgba(0,0,0,0.12); overflow: hidden; transition: height 0.3s cubic-bezier(0.4, 0, 0.2, 1), min-height 0.3s cubic-bezier(0.4, 0, 0.2, 1);">
                        </div>
                    </div>

                    <!-- NÚT TẢI ẢNH DESKTOP MỚI & THAO TÁC -->
                    <div class="app-s-755">
                        <div class="app-s-756">
                            <input type="file" name="cover_desktop_file" id="coverDesktopFileInput" accept="image/*" style="display: none;" onchange="handleCoverUpload(this, 'themeCoverPreviewBox', 'inputCoverDesktop', 'coverDesktopHistoryGrid')">
                            <button type="button" class="btn-publish-trigger app-s-757" onclick="document.getElementById('coverDesktopFileInput').click()">
                                <i class="fa-solid fa-camera"></i> Tải ảnh bìa Desktop từ máy tính
                            </button>
                            <button type="button" class="cat-pill app-s-758" onclick="resetCoverToPreset('assets/images/cover-banner.jpg', 'themeCoverPreviewBox', 'inputCoverDesktop', 'coverDesktopHistoryGrid')">
                                <i class="fa-solid fa-rotate-left"></i> Dùng ảnh mẫu gốc
                            </button>
                        </div>
                    </div>

                    <!-- LỊCH SỬ ẢNH BÌA DESKTOP ĐÃ DÙNG / ẢNH MẪU (CHỌN NHANH) -->
                    <div class="app-s-340">
                        <div class="app-s-180">
                            <label class="app-s-759">
                                <i class="fa-solid fa-clock-rotate-left app-s-94"></i> Hoặc chọn nhanh ảnh bìa Desktop cũ / ảnh mẫu đã dùng:
                            </label>
                            <span class="app-s-760">
                                Nhấp vào ảnh để áp dụng ngay
                            </span>
                        </div>
                        <div class="app-s-761" id="coverDesktopHistoryGrid">
                            @forelse($coverDesktopHistory as $index => $oldCover)
                                <div class="cover-quick-card app-s-762" onclick="selectCoverPreset('{{ $oldCover }}', 'themeCoverPreviewBox', 'inputCoverDesktop', this, 'coverDesktopHistoryGrid')">
                                    <div style="height: 85px; border-radius: 4px; overflow: hidden; margin-bottom: 0.5rem; background: url('{{ asset($oldCover) }}') center/cover; border: 1px solid var(--border-card); box-shadow: 0 1px 4px rgba(0,0,0,0.06);">
                                    </div>
                                    <div class="app-s-674">
                                        Ảnh bìa cũ #{{ $index + 1 }}
                                    </div>
                                    <span class="preset-status-pill app-s-763">
                                        Dùng lại ảnh này
                                    </span>
                                </div>
                            @empty
                                <div class="app-s-764">
                                    Chưa có ảnh bìa cũ nào trong lịch sử
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- CHIỀU CAO ẢNH BÌA DESKTOP -->
                    <div>
                        <div class="app-s-765">
                            Tùy chỉnh chiều cao ảnh bìa trên máy tính:
                        </div>
                        <div class="app-s-766" id="coverHeightBtnGroup">
                            @php $hDesk = $settings['cover_height_desktop'] ?? '350px'; @endphp
                            <button type="button" class="theme-preset-btn {{ $hDesk == '280px' ? 'active' : '' }} app-s-767" onclick="selectCoverHeight('280px', 'desktop', this)" data-height="280px">
                                <i class="fa-solid fa-arrows-up-down"></i> Gọn gàng
                            </button>
                            <button type="button" class="theme-preset-btn {{ $hDesk == '350px' ? 'active' : '' }} app-s-767" onclick="selectCoverHeight('350px', 'desktop', this)" data-height="350px">
                                <i class="fa-solid fa-arrows-up-down"></i> Vừa vặn
                            </button>
                            <button type="button" class="theme-preset-btn {{ $hDesk == '420px' ? 'active' : '' }} app-s-767" onclick="selectCoverHeight('420px', 'desktop', this)" data-height="420px">
                                <i class="fa-solid fa-arrows-up-down"></i> Hùng vĩ & Lớn
                            </button>
                        </div>
                    </div>
                </div>

                <!-- ================= 2. KHUNG MOBILE COVER ================= -->
                <div id="panelCoverMobile" style="display: none;">
                    <!-- KHUNG MÔ PHỎNG SMARTPHONE MOCKUP -->
                    <div class="app-s-771">
                        <div class="app-s-772">
                            <span>Mô phỏng hiển thị trên Smartphone:</span>
                        </div>

                        <div class="smartphone-mockup-frame app-s-773">
                            <div class="smartphone-screen-wrap app-s-774">
                                <div class="app-s-775">
                                    <span class="app-s-776">{{ $settings['site_name'] ?? 'KẾT NỐI' }}</span>
                                    <i class="fa-regular fa-moon app-s-777"></i>
                                </div>
                                <div id="themeCoverPreviewMobileBox" style="background: url('{{ asset($settings['cover_mobile'] ?? 'assets/images/cover-night-skyline.jpg') }}'); background-size: cover; background-position: center; min-height: {{ $settings['cover_height_mobile'] ?? '220px' }}; height: {{ $settings['cover_height_mobile'] ?? '220px' }}; border-radius: 20px; transition: height 0.3s cubic-bezier(0.4, 0, 0.2, 1), min-height 0.3s cubic-bezier(0.4, 0, 0.2, 1);">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TẢI ẢNH MOBILE MỚI & THAO TÁC -->
                    <div class="app-s-755">
                        <div class="app-s-756">
                            <input type="file" name="cover_mobile_file" id="coverMobileFileInput" accept="image/*" style="display: none;" onchange="handleCoverUpload(this, 'themeCoverPreviewMobileBox', 'inputCoverMobile', 'coverMobileHistoryGrid')">
                            <button type="button" class="btn-publish-trigger app-s-778" onclick="document.getElementById('coverMobileFileInput').click()">
                                <i class="fa-solid fa-mobile-screen"></i> Tải ảnh bìa Mobile từ máy tính
                            </button>
                            <button type="button" class="cat-pill app-s-758" onclick="resetCoverToPreset('assets/images/cover-night-skyline.jpg', 'themeCoverPreviewMobileBox', 'inputCoverMobile', 'coverMobileHistoryGrid')">
                                <i class="fa-solid fa-rotate-left"></i> Khôi phục mặc định Mobile
                            </button>
                        </div>
                    </div>

                    <!-- LỊCH SỬ ẢNH BÌA MOBILE ĐÃ DÙNG / ẢNH MẪU (CHỌN NHANH) -->
                    <div class="app-s-340">
                        <div class="app-s-180">
                            <label class="app-s-759">
                                <i class="fa-solid fa-clock-rotate-left app-s-484"></i> Hoặc chọn nhanh ảnh bìa Mobile cũ / ảnh mẫu đã dùng:
                            </label>
                            <span class="app-s-760">
                                Nhấp vào ảnh để áp dụng ngay
                            </span>
                        </div>
                        <div class="app-s-761" id="coverMobileHistoryGrid">
                            @forelse($coverMobileHistory as $index => $oldMobCover)
                                <div class="cover-quick-card app-s-762" onclick="selectCoverPreset('{{ $oldMobCover }}', 'themeCoverPreviewMobileBox', 'inputCoverMobile', this, 'coverMobileHistoryGrid')">
                                    <div style="height: 85px; border-radius: 4px; overflow: hidden; margin-bottom: 0.5rem; background: url('{{ asset($oldMobCover) }}') center/cover; border: 1px solid var(--border-card); box-shadow: 0 1px 4px rgba(0,0,0,0.06);">
                                    </div>
                                    <div class="app-s-674">
                                        Ảnh cũ #{{ $index + 1 }}
                                    </div>
                                    <span class="preset-status-pill app-s-763">
                                        Dùng lại ảnh này
                                    </span>
                                </div>
                            @empty
                                <div class="app-s-764">
                                    Chưa có ảnh bìa Mobile cũ nào trong lịch sử
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- CHIỀU CAO ẢNH MOBILE -->
                    <div>
                        <div class="app-s-765">
                            Tùy chỉnh chiều cao ảnh bìa trên điện thoại:
                        </div>
                        <div class="app-s-766" id="coverMobileHeightBtnGroup">
                            @php $hMob = $settings['cover_height_mobile'] ?? '220px'; @endphp
                            <button type="button" class="theme-preset-btn {{ $hMob == '180px' ? 'active' : '' }} app-s-767" onclick="selectCoverHeight('180px', 'mobile', this)" data-height="180px">
                                <i class="fa-solid fa-arrows-up-down"></i> Gọn gàng
                            </button>
                            <button type="button" class="theme-preset-btn {{ $hMob == '220px' ? 'active' : '' }} app-s-767" onclick="selectCoverHeight('220px', 'mobile', this)" data-height="220px">
                                <i class="fa-solid fa-arrows-up-down"></i> Chuẩn Mobile
                            </button>
                            <button type="button" class="theme-preset-btn {{ $hMob == '260px' ? 'active' : '' }} app-s-767" onclick="selectCoverHeight('260px', 'mobile', this)" data-height="260px">
                                <i class="fa-solid fa-arrows-up-down"></i> Rộng rãi
                            </button>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <!-- FOOTER TOOLBAR NÚT LƯU CỐ ĐỊNH PHÍA DƯỚI -->
        <div class="app-s-779">
            <div class="app-s-780">
                <i class="fa-solid fa-shield-halved app-s-94"></i>
                <span>Cấu hình này sẽ được áp dụng cho toàn bộ giao diện và người dùng của hệ thống.</span>
            </div>

            <div class="app-s-27">
                <button type="submit" class="btn-publish-trigger app-s-781">
                    <i class="fa-solid fa-floppy-disk"></i> Lưu & Áp dụng ngay
                </button>
            </div>
        </div>

    </form>
</main>
@endsection

@push('scripts')
<script src="{{ asset('js/theme-settings.js') }}"></script>
@endpush
