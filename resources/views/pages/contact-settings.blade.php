@extends('layouts.app')

@section('title', 'Cài đặt Liên hệ & Hợp tác - ' . ($siteSettings['site_name'] ?? 'KẾT NỐI'))
@section('breadcrumb', 'WORKSPACE / HỆ THỐNG / CÀI ĐẶT LIÊN HỆ')

@section('content')
<main class="main-content-scroll">
    <div class="content-header-row app-s-106">
        <div>
            <h1 class="forum-main-title app-s-107">Cài đặt Liên hệ &amp; Kết nối Hợp tác</h1>
            <p class="forum-subtitle app-s-108">
                Tùy chỉnh địa chỉ, email, hotline, đối tác và bản đồ hiển thị trên trang Liên hệ.
            </p>
        </div>
        <a href="{{ route('contact') }}" target="_blank" class="cat-pill app-s-215">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> Xem trang Liên hệ
        </a>
    </div>

    <form action="{{ route('admin.contact.update') }}" method="POST">
        @csrf
        <div class="contact-settings-grid app-s-216">

            <!-- CỘT TRÁI: THÔNG TIN LIÊN HỆ TRỰC TIẾP -->
            <div class="widget-card app-s-217">
                <div class="app-s-218">
                    <i class="fa-solid fa-address-card app-s-94"></i>
                    <span>Kênh liên hệ &amp; Văn phòng</span>
                </div>

                <div class="app-s-219">
                    <label class="app-s-220">
                        Mô tả ngắn dưới tiêu đề trang Liên hệ
                    </label>
                    <input class="app-s-221" type="text" name="contact_subtitle" value="{{ old('contact_subtitle', $settings['contact_subtitle'] ?? 'Kết nối trực tiếp cùng Ban Quản trị • Tiếp nhận đề xuất hợp tác, tài trợ và phát triển kinh doanh.') }}" placeholder="Mô tả trang liên hệ...">
                </div>

                <div class="app-s-222">
                    <div>
                        <label class="app-s-220">
                            <i class="fa-solid fa-envelope app-s-94"></i> Email chính thức
                        </label>
                        <input class="app-s-221" type="text" name="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}" placeholder="contact@congty.com">
                    </div>
                    <div>
                        <label class="app-s-220">
                            <i class="fa-solid fa-phone app-s-94"></i> Hotline &amp; Zalo
                        </label>
                        <input class="app-s-221" type="text" name="contact_hotline" value="{{ old('contact_hotline', $settings['contact_hotline'] ?? '') }}" placeholder="0900 123 456">
                    </div>
                </div>

                <div class="app-s-219">
                    <label class="app-s-220">
                        <i class="fa-solid fa-building app-s-94"></i> Trụ sở tiếp đón chính
                    </label>
                    <input class="app-s-221" type="text" name="contact_address" value="{{ old('contact_address', $settings['contact_address'] ?? '') }}" placeholder="Nhập địa chỉ trụ sở chính (bỏ trống để ẩn)...">
                </div>

                <div class="app-s-219">
                    <label class="app-s-220">
                        <i class="fa-solid fa-landmark app-s-94"></i> Văn phòng chi nhánh / thứ 2 (tùy chọn)
                    </label>
                    <input class="app-s-221" type="text" name="contact_address_2" value="{{ old('contact_address_2', $settings['contact_address_2'] ?? '') }}" placeholder="Nhập địa chỉ chi nhánh (bỏ trống để ẩn)...">
                </div>

                <div class="app-s-223">
                    <label class="app-s-220">
                        <i class="fa-regular fa-clock app-s-94"></i> Lịch làm việc &amp; Tiếp khách
                    </label>
                    <textarea class="app-s-224" name="contact_working_hours" rows="4" placeholder="Thứ Hai - Thứ Sáu: 08:30 - 18:00">{{ old('contact_working_hours', $settings['contact_working_hours'] ?? "Thứ Hai - Thứ Sáu: 08:30 - 18:00\nThứ Bảy: 09:00 - 12:00 (Hẹn trước)") }}</textarea>
                </div>
            </div>

            <!-- CỘT PHẢI: MẠNG LƯỚI ĐỐI TÁC & BẢN ĐỒ VỊ TRÍ -->
            <div class="app-s-225">
                <div class="widget-card app-s-226">
                    <div class="app-s-227">
                        <i class="fa-solid fa-handshake app-s-94"></i>
                        <span>Mạng lưới đối tác</span>
                    </div>
                    <label class="app-s-220">
                        Danh sách đối tác (cách nhau bằng dấu phẩy, bỏ trống để ẩn)
                    </label>
                    <textarea class="app-s-228" name="contact_partners" rows="3" placeholder="VD: Đối tác A, Đối tác B, Đối tác C">{{ old('contact_partners', $settings['contact_partners'] ?? 'FORBES VIETNAM, BLOOMBERG, VNEXPRESS KINH DOANH, TECHCOMBANK PRIORITY, VINGROUP CAPITAL, FPT ENTERPRISE') }}</textarea>
                </div>

                <div class="widget-card app-s-229">
                    <div class="app-s-227">
                        <i class="fa-solid fa-map-location-dot app-s-94"></i>
                        <span>Thẻ Bản đồ vị trí (bỏ trống tên &amp; link để ẩn)</span>
                    </div>

                    <div class="app-s-230">
                        <label class="app-s-220">Tên địa điểm bản đồ</label>
                        <input class="app-s-221" type="text" name="contact_map_title" value="{{ old('contact_map_title', $settings['contact_map_title'] ?? '') }}" placeholder="VD: Văn phòng Công ty...">
                    </div>

                    <div class="app-s-230">
                        <label class="app-s-220">Địa chỉ mô tả dưới bản đồ</label>
                        <input class="app-s-221" type="text" name="contact_map_subtitle" value="{{ old('contact_map_subtitle', $settings['contact_map_subtitle'] ?? '') }}" placeholder="Số nhà, đường, quận, thành phố...">
                    </div>

                    <div class="app-s-231">
                        <label class="app-s-220">Link Google Maps</label>
                        <input class="app-s-221" type="url" name="contact_map_url" value="{{ old('contact_map_url', $settings['contact_map_url'] ?? '') }}" placeholder="https://maps.google.com/...">
                    </div>

                    <button class="app-s-232" type="submit">
                        <i class="fa-solid fa-floppy-disk"></i> Lưu toàn bộ cài đặt Liên hệ
                    </button>
                </div>
            </div>
        </div>
    </form>
</main>
@endsection
