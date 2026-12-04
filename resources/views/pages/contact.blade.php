@extends('layouts.app')

@section('title', 'Liên hệ hợp tác - KẾT NỐI Business Community')
@section('breadcrumb', 'WORKSPACE / LIÊN HỆ & KẾT NỐI DOANH NGHIỆP')

@section('content')
<main class="main-content-scroll">
<!-- BREADCRUMB -->
        <div class="app-s-233">
          <a class="app-s-86" href="{{ route('home') }}">Trang chủ</a>
          <span>/</span>
          <span class="app-s-87">Liên hệ & Kết nối Hợp tác</span>
        </div>

        <!-- ====================================================================
             HEADER TRANG LIÊN HỆ & KẾT NỐI HỢP TÁC
             ==================================================================== -->
        <div class="content-header-row app-s-88">
          <div>
            <h1 class="forum-main-title app-s-2">
              <i class="fa-solid fa-handshake app-s-94"></i>
              <span>Liên hệ & Kết nối Hợp tác</span>
            </h1>
            <p class="forum-subtitle">
              {{ $siteSettings['contact_subtitle'] ?? 'Kết nối trực tiếp cùng Ban Quản trị • Tiếp nhận đề xuất hợp tác, tài trợ và phát triển kinh doanh.' }}
            </p>
          </div>
          <div class="app-s-27">
            <a href="{{ route('about') }}" class="btn-median-read app-s-234">
              <i class="fa-solid fa-user"></i> Về nhà sáng lập
            </a>
          </div>
        </div>

        <!-- DẢI ĐỐI TÁC DOANH NGHIỆP & CƠ QUAN TRUYỀN THÔNG KINH TẾ (TÙY CHỈNH TỪ ADMIN) -->
        @php
          $rawPartners = $siteSettings['contact_partners'] ?? 'FORBES VIETNAM, BLOOMBERG, VNEXPRESS KINH DOANH, TECHCOMBANK PRIORITY, VINGROUP CAPITAL, FPT ENTERPRISE';
          $partnerList = array_values(array_filter(array_map('trim', explode(',', $rawPartners))));
        @endphp
        @if(count($partnerList) > 0)
        <div class="corp-partners-strip app-s-88">
          <div class="corp-partners-heading">
            Mạng lưới đối tác doanh nghiệp &amp; cơ quan truyền thông kinh tế
          </div>
          <div class="corp-partners-grid">
            @foreach($partnerList as $pName)
            <div class="corp-partner-item" title="{{ $pName }}">
              <i class="fa-solid fa-building-columns"></i>
              <span>{{ mb_strtoupper($pName, 'UTF-8') }}</span>
            </div>
            @endforeach
          </div>
        </div>
        @endif

        <!-- ====================================================================
             4 THẺ CHỈ SỐ CAM KẾT & MẠNG LƯỚI
             ==================================================================== -->
        <div class="contact-stats-grid">
          <div class="contact-stat-card">
            <div class="contact-stat-icon blue">
              <i class="fa-solid fa-bolt-lightning"></i>
            </div>
            <div>
              <div class="contact-stat-value">&lt; 24 Giờ</div>
              <div class="contact-stat-label">Thời gian phản hồi thư ngỏ</div>
            </div>
          </div>

          <div class="contact-stat-card">
            <div class="contact-stat-icon amber">
              <i class="fa-solid fa-building-user"></i>
            </div>
            <div>
              <div class="contact-stat-value">150+ Đối tác</div>
              <div class="contact-stat-label">Doanh nghiệp, Quỹ & Chuyên gia</div>
            </div>
          </div>

          <div class="contact-stat-card">
            <div class="contact-stat-icon emerald">
              <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div>
              <div class="contact-stat-value">100% Bảo mật</div>
              <div class="contact-stat-label">Thông tin & Đề xuất hợp tác</div>
            </div>
          </div>

          <div class="contact-stat-card">
            <div class="contact-stat-icon purple">
              <i class="fa-solid fa-location-dot"></i>
            </div>
            <div>
              <div class="contact-stat-value">TP.HCM & HN</div>
              <div class="contact-stat-label">Văn phòng tiếp đón đối tác</div>
            </div>
          </div>
        </div>

        <!-- ====================================================================
             BỐ CỤC CHÍNH 2 CỘT: FORM THƯ NGỎ (TRÁI) + THÔNG TIN TRỰC TIẾP (PHẢI)
             ==================================================================== -->
        <div class="contact-layout-grid" id="formContactSection">

          <!-- ================================================================
               CỘT TRÁI: FORM GỬI THƯ NGỎ / ĐỀ XUẤT HỢP TÁC DOANH NGHIỆP
               ================================================================ -->
          <div class="contact-card-box">
            <div class="contact-box-header">
              <h2 class="contact-box-title">
                <i class="fa-solid fa-paper-plane app-s-94"></i>
                Gửi Đề xuất / Thư ngỏ Hợp tác
              </h2>
              <p class="contact-box-subtitle">
                Vui lòng điền thông tin của Quý Doanh nghiệp hoặc cá nhân. Thư ngỏ sẽ được gửi trực tiếp đến Founder Admin để phản hồi nhanh chóng.
              </p>
            </div>

            @if(session('success'))
              <div class="app-s-235">
                <i class="fa-solid fa-circle-check app-s-236"></i>
                <div>{{ session('success') }}</div>
              </div>
            @endif

            @if($errors->any())
              <div class="app-s-237">
                <div class="app-s-238">
                  <i class="fa-solid fa-triangle-exclamation"></i> Có thông tin chưa hợp lệ:
                </div>
                <ul class="app-s-239">
                  @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <form id="contactForm" action="{{ route('contact.submit') }}" method="POST" enctype="multipart/form-data">
              @csrf

              <!-- Hàng 1: Họ tên + Email -->
              <div class="contact-form-row">
                <div class="contact-form-group app-s-240">
                  <label class="contact-form-label" for="senderName">
                    Họ và tên người gửi <span class="req">*</span>
                  </label>
                  <input type="text" name="name" id="senderName" class="contact-form-input" placeholder="Ví dụ: Nguyễn Văn An" value="{{ old('name') }}" required>
                </div>

                <div class="contact-form-group app-s-240">
                  <label class="contact-form-label" for="senderEmail">
                    Email công việc / cá nhân <span class="req">*</span>
                  </label>
                  <input type="email" name="email" id="senderEmail" class="contact-form-input" placeholder="an.nguyen@company.vn" value="{{ old('email') }}" required>
                </div>
              </div>

              <!-- Hàng 2: Số điện thoại + Tên công ty -->
              <div class="contact-form-row">
                <div class="contact-form-group app-s-240">
                  <label class="contact-form-label" for="senderPhone">
                    Số điện thoại / Zalo <span class="req">*</span>
                  </label>
                  <input type="tel" name="phone" id="senderPhone" class="contact-form-input" placeholder="Ví dụ: 0912 345 678" value="{{ old('phone') }}" required>
                </div>

                <div class="contact-form-group app-s-240">
                  <label class="contact-form-label" for="senderCompany">
                    Tên Doanh nghiệp / Tổ chức
                  </label>
                  <input type="text" name="company" id="senderCompany" class="contact-form-input" placeholder="Ví dụ: Công ty CP Đầu tư Á Châu" value="{{ old('company') }}">
                </div>
              </div>

              <!-- Hàng 3: Chức vụ + Mục đích kết nối -->
              <div class="contact-form-row">
                <div class="contact-form-group app-s-240">
                  <label class="contact-form-label" for="senderRole">
                    Chức vụ / Vai trò
                  </label>
                  <input type="text" name="role" id="senderRole" class="contact-form-input" placeholder="Ví dụ: CEO, Giám đốc Chiến lược, Trợ lý..." value="{{ old('role') }}">
                </div>

                <div class="contact-form-group app-s-240">
                  <label class="contact-form-label" for="contactPurpose">
                    Mục đích kết nối <span class="req">*</span>
                  </label>
                  <select name="purpose" id="contactPurpose" class="contact-form-select" required>
                    <option value="">-- Chọn mục đích phù hợp --</option>
                    <option value="Hợp tác nội dung & Bài viết chuyên sâu" {{ old('purpose') === 'Hợp tác nội dung & Bài viết chuyên sâu' ? 'selected' : '' }}>Hợp tác nội dung & Bài viết chuyên sâu</option>
                    <option value="Mời diễn giả / Cố vấn kinh tế" {{ old('purpose') === 'Mời diễn giả / Cố vấn kinh tế' ? 'selected' : '' }}>Mời Diễn giả / Cố vấn Chiến lược & Quản trị</option>
                    <option value="Tài trợ Hội thảo / Sự kiện doanh nghiệp" {{ old('purpose') === 'Tài trợ Hội thảo / Sự kiện doanh nghiệp' ? 'selected' : '' }}>Tài trợ Hội thảo / Sự kiện Business Community</option>
                    <option value="Giới thiệu cơ hội đầu tư & Dòng vốn" {{ old('purpose') === 'Giới thiệu cơ hội đầu tư & Dòng vốn' ? 'selected' : '' }}>Giới thiệu cơ hội Đầu tư & Dòng vốn</option>
                    <option value="Góp ý xây dựng diễn đàn" {{ old('purpose') === 'Góp ý xây dựng diễn đàn' ? 'selected' : '' }}>Góp ý & Đóng góp ý kiến cho diễn đàn</option>
                    <option value="Khác" {{ old('purpose') === 'Khác' ? 'selected' : '' }}>Nội dung hợp tác khác</option>
                  </select>
                </div>
              </div>

              <!-- Tiêu đề liên hệ -->
              <div class="contact-form-group">
                <label class="contact-form-label" for="contactSubject">
                  Tiêu đề thư ngỏ <span class="req">*</span>
                </label>
                <input type="text" name="subject" id="contactSubject" class="contact-form-input" placeholder="Ví dụ: Thư ngỏ hợp tác chuỗi bài phân tích Kinh tế vĩ mô Quý 1/2026" value="{{ old('subject') }}" required>
              </div>

              <!-- Nội dung chi tiết -->
              <div class="contact-form-group">
                <label class="contact-form-label" for="contactMessage">
                  Nội dung trao đổi chi tiết <span class="req">*</span>
                </label>
                <textarea name="message" id="contactMessage" class="contact-form-textarea" placeholder="Kính gửi Ban Quản trị KẾT NỐI, tôi đại diện cho doanh nghiệp muốn trao đổi về..." required>{{ old('message') }}</textarea>
              </div>

              <!-- Upload tài liệu mô phỏng -->
              <div class="contact-form-group">
                <label class="contact-form-label">
                  <span>Hồ sơ năng lực / Tài liệu đính kèm (nếu có)</span>
                  <span class="app-s-241">PDF, DOCX, PPTX &le; 10MB</span>
                </label>
                <div class="contact-upload-zone app-s-242" id="uploadZoneTrigger">
                  <input type="file" name="file_attachment" id="fileAttachment" style="display: none;" accept=".pdf,.doc,.docx,.ppt,.pptx,.zip,image/*">
                  <div class="contact-upload-icon" id="uploadIconWrapper">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                  </div>
                  <div class="contact-upload-text" id="uploadStatusText">Nhấp để chọn file hoặc kéo thả tài liệu vào đây</div>
                  <div class="contact-upload-hint">Hỗ trợ định dạng PDF, DOCX, Presentation (Tối đa 10MB)</div>
                </div>
              </div>

              <!-- Checkbox cam kết -->
              <div class="contact-consent-row">
                <input type="checkbox" id="consentCheck" required checked>
                <label for="consentCheck">
                  Tôi cam kết thông tin cung cấp là chính xác và đồng ý để Founder KẾT NỐI liên hệ phản hồi qua Email hoặc Số điện thoại.
                </label>
              </div>

              <!-- Nút hành động -->
              <div class="contact-form-actions">
                <button type="submit" class="btn-contact-submit">
                  <i class="fa-solid fa-paper-plane"></i>
                  <span>Gửi yêu cầu kết nối ngay</span>
                </button>
                <button type="reset" class="btn-contact-reset" id="btnResetForm">
                  <i class="fa-solid fa-rotate-left"></i> Làm mới
                </button>
              </div>
            </form>
          </div>

          <!-- ================================================================
               CỘT PHẢI: THÔNG TIN TRỰC TIẾP, VĂN PHÒNG, FAQ & BẢN ĐỒ
               ================================================================ -->
          <div class="app-s-243">

            <!-- CARD 1: THÔNG TIN TRỰC TIẾP & VĂN PHÒNG TIẾP ĐÓN -->
            <div class="contact-card-box">
              <div class="contact-box-header app-s-244">
                <h3 class="contact-box-title app-s-245">
                  <i class="fa-solid fa-address-card app-s-94"></i>
                  Kênh liên hệ trực tiếp
                </h3>
                @if(auth()->check() && auth()->user()->isAdmin())
                  <a class="app-s-246" href="{{ route('admin.contact.settings') }}">
                    <i class="fa-solid fa-pen"></i> Tùy chỉnh
                  </a>
                @endif
              </div>

              @php
                $cAddr1 = $siteSettings['contact_address'] ?? '';
                $cAddr2 = $siteSettings['contact_address_2'] ?? '';
                $cEmail = $siteSettings['contact_email'] ?? ($authorUser?->email ?? '');
                $cPhone = $siteSettings['contact_hotline'] ?? ($authorUser?->phone ?? '');
                $cHours = $siteSettings['contact_working_hours'] ?? "Thứ Hai - Thứ Sáu: 08:30 - 18:00\nThứ Bảy: 09:00 - 12:00 (Hẹn trước)";
              @endphp

              <div class="contact-info-list">
                @if(!empty($cAddr1))
                <div class="contact-info-item">
                  <div class="contact-info-icon-badge">
                    <i class="fa-solid fa-building"></i>
                  </div>
                  <div>
                    <div class="contact-info-label">Trụ sở tiếp đón</div>
                    <div class="contact-info-value">{{ $cAddr1 }}</div>
                  </div>
                </div>
                @endif

                @if(!empty($cAddr2))
                <div class="contact-info-item">
                  <div class="contact-info-icon-badge">
                    <i class="fa-solid fa-landmark"></i>
                  </div>
                  <div>
                    <div class="contact-info-label">Văn phòng kết nối</div>
                    <div class="contact-info-value">{{ $cAddr2 }}</div>
                  </div>
                </div>
                @endif

                @if(!empty($cEmail))
                <div class="contact-info-item">
                  <div class="contact-info-icon-badge">
                    <i class="fa-solid fa-envelope"></i>
                  </div>
                  <div>
                    <div class="contact-info-label">Email chính thức</div>
                    <div class="contact-info-value">
                      <a href="mailto:{{ $cEmail }}">{{ $cEmail }}</a>
                    </div>
                  </div>
                </div>
                @endif

                @if(!empty($cPhone))
                <div class="contact-info-item">
                  <div class="contact-info-icon-badge">
                    <i class="fa-solid fa-phone"></i>
                  </div>
                  <div>
                    <div class="contact-info-label">Hotline &amp; Zalo Doanh nghiệp</div>
                    <div class="contact-info-value">
                      <a class="app-s-247" href="tel:{{ preg_replace('/\s+/', '', $cPhone) }}">{{ $cPhone }}</a>
                    </div>
                  </div>
                </div>
                @endif

                @if(!empty($cHours))
                <div class="contact-info-item">
                  <div class="contact-info-icon-badge">
                    <i class="fa-regular fa-clock"></i>
                  </div>
                  <div>
                    <div class="contact-info-label">Lịch làm việc &amp; Tiếp khách</div>
                    <div class="contact-info-value app-s-248">
                      {!! nl2br(e($cHours)) !!}
                    </div>
                  </div>
                </div>
                @endif
              </div>

              <!-- Mạng xã hội doanh nghiệp (Tự động nhận diện Icon Tab của mọi website) -->
              @php
                $contactSocials = !empty($siteSettings['social_links']) ? json_decode($siteSettings['social_links'], true) : [];
                if (!is_array($contactSocials) || empty($contactSocials)) {
                    $contactSocials = array_values(array_filter([
                        $siteSettings['social_linkedin'] ?? 'https://linkedin.com',
                        $siteSettings['social_facebook'] ?? 'https://facebook.com',
                        $siteSettings['social_youtube'] ?? 'https://youtube.com',
                        $siteSettings['social_telegram'] ?? 'https://telegram.org',
                    ]));
                }
              @endphp
              <div class="app-s-249">
                <div class="contact-info-label app-s-250">Mạng lưới & Kênh truyền thông</div>
                <div class="contact-social-grid">
                  @foreach($contactSocials as $sUrl)
                    @php
                        $sHost = parse_url($sUrl, PHP_URL_HOST) ?? '';
                        $cleanHost = preg_replace('/^www\./', '', strtolower($sHost));
                        $faviconUrl = "https://www.google.com/s2/favicons?domain=" . ($cleanHost ?: 'example.com') . "&sz=64";
                        $siteName = ucfirst(explode('.', $cleanHost)[0] ?? 'Website');
                    @endphp
                    <a href="{{ $sUrl }}" target="_blank" rel="noopener noreferrer" class="contact-social-btn app-s-151">
                      <img class="app-s-251" src="{{ $faviconUrl }}" alt="{{ $cleanHost }}" onerror="this.src='https://www.google.com/s2/favicons?domain=example.com&sz=64'">
                      <span>{{ $siteName }}</span>
                    </a>
                  @endforeach
                </div>
              </div>
            </div>

            <!-- CARD 2: BẢN ĐỒ VỊ TRÍ (TÙY CHỈNH TỪ ADMIN) -->
            @php
              $mapTitle = $siteSettings['contact_map_title'] ?? '';
              $mapSub = $siteSettings['contact_map_subtitle'] ?? '';
              $mapUrl = $siteSettings['contact_map_url'] ?? '';
            @endphp
            @if(!empty($mapTitle) || !empty($mapUrl))
            <div class="contact-card-box app-s-252">
              <div class="contact-map-card">
                <div class="contact-map-mock">
                  <div class="contact-map-pin">
                    <i class="fa-solid fa-location-dot"></i>
                  </div>
                  @if(!empty($mapTitle))
                  <div class="contact-map-title">{{ $mapTitle }}</div>
                  @endif
                  @if(!empty($mapSub))
                  <div class="contact-map-subtitle">{{ $mapSub }}</div>
                  @endif
                  @if(!empty($mapUrl))
                  <a href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer" class="btn-open-map">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    <span>Xem bản đồ vệ tinh</span>
                  </a>
                  @endif
                </div>
              </div>
            </div>
            @endif

            <!-- CARD 3: CÂU HỎI THƯỜNG GẶP (FAQ MINI) -->
            <div class="contact-card-box">
              <div class="contact-box-header app-s-253">
                <h3 class="contact-box-title app-s-254">
                  <i class="fa-solid fa-circle-question app-s-94"></i>
                  Câu hỏi thường gặp
                </h3>
              </div>

              <div class="contact-faq-list" id="contactFaqAccordion">
                <!-- FAQ 1 -->
                <div class="contact-faq-item active">
                  <div class="contact-faq-question">
                    <span>Tôi có thể gửi bài nghiên cứu để đăng trên diễn đàn không?</span>
                    <i class="fa-solid fa-chevron-down contact-faq-arrow"></i>
                  </div>
                  <div class="contact-faq-answer">
                    Diễn đàn KẾT NỐI hoạt động theo mô hình 1 Founder đăng bài độc quyền nhằm đảm bảo tính thẩm định cao nhất. Tuy nhiên, các chuyên gia có thể gửi đề tài hoặc báo cáo qua form liên hệ; nếu nội dung xuất sắc, Founder sẽ trích dẫn và ghi nhận nguồn của Quý đối tác.
                  </div>
                </div>

                <!-- FAQ 2 -->
                <div class="contact-faq-item">
                  <div class="contact-faq-question">
                    <span>Thời gian phản hồi thông thường là bao lâu?</span>
                    <i class="fa-solid fa-chevron-down contact-faq-arrow"></i>
                  </div>
                  <div class="contact-faq-answer">
                    Chúng tôi cam kết phản hồi tất cả thư ngỏ hợp tác và liên hệ công việc trong vòng 24 giờ làm việc kể từ thời điểm tiếp nhận.
                  </div>
                </div>

                <!-- FAQ 3 -->
                <div class="contact-faq-item">
                  <div class="contact-faq-question">
                    <span>Quy trình sắp xếp lịch gặp trực tiếp như thế nào?</span>
                    <i class="fa-solid fa-chevron-down contact-faq-arrow"></i>
                  </div>
                  <div class="contact-faq-answer">
                    Sau khi tiếp nhận đề xuất qua biểu mẫu, trợ lý Ban Quản trị sẽ gửi email xác nhận và gửi kèm đường link chọn lịch làm việc (Online qua Google Meet hoặc Trực tiếp tại văn phòng Bitexco Q.1).
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>
</main>

<script src="{{ asset('js/contact.js') }}"></script>
@endsection
