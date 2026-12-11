@extends('layouts.app')

@section('title', ($siteSettings['site_name'] ?? 'KẾT NỐI') . ' - Business Community | Diễn Đàn Doanh Nghiệp')
@section('breadcrumb', 'WORKSPACE / DIỄN ĐÀN DOANH NGHIỆP')

@section('content')
<main class="main-content-scroll">
<!-- ====================================================================
             KHU VỰC ẢNH BÌA BLOG: ĐỒNG BỘ 100% TỪ CÀI ĐẶT GIAO DIỆN HỆ THỐNG
             ==================================================================== -->
        <section class="hero-cover-card app-s-255" id="ve-toi" 
          data-desktop-image="{{ asset($siteSettings['cover_desktop'] ?? 'assets/images/cover-banner.jpg') }}"
          data-mobile-image="{{ asset($siteSettings['cover_mobile'] ?? 'assets/images/cover-night-skyline.jpg') }}"
          data-desktop-height="{{ $siteSettings['cover_height_desktop'] ?? '350px' }}"
          data-mobile-height="{{ $siteSettings['cover_height_mobile'] ?? '220px' }}"
         >
          <input type="file" id="coverImageInput" accept="image/*" style="display: none;">

          <div class="app-s-256" id="coverImageLayer"></div>
        </section>

        <!-- TIÊU ĐỀ CHÍNH: ĐỒNG BỘ TỪ CÀI ĐẶT GIAO DIỆN -->
        <div class="content-header-row app-s-23">
          <div>
            <h1 class="forum-main-title">{{ $siteSettings['blog_title'] ?? 'Diễn đàn Doanh nghiệp' }}</h1>
            <p class="forum-subtitle">{{ $siteSettings['blog_subtitle'] ?? 'Cùng trao đổi góc nhìn chiến lược, cập nhật thị trường và chia sẻ kiến thức quản trị.' }}</p>
          </div>
        </div>

        <!-- BỐ CỤC 2 CỘT DOANH NGHIỆP: CỘT BÀI VIẾT (70%) + SIDEBAR (30%) -->
        <div class="forum-body-grid">

          <!-- ==================================================================
               CỘT TRÁI: BÀI VIẾT MỚI NHẤT & BỘ LỌC CHUYÊN MỤC DOANH NGHIỆP
               ================================================================== -->
          <section>
            <!-- Tiêu đề & Sắp xếp -->
            @php
              $activeSort = $currentSort ?? request()->query('sort', 'latest');
              $sortLabelsMap = [
                'latest' => 'Mới nhất',
                'views' => 'Xem nhiều nhất',
                'comments' => 'Nhiều bình luận',
                'featured' => 'Bài viết nổi bật',
              ];
              $sortHeadingsMap = [
                'latest' => 'Bài viết chia sẻ mới nhất',
                'views' => 'Bài viết được xem nhiều nhất',
                'comments' => 'Bài viết nhiều bình luận nhất',
                'featured' => 'Bài viết nổi bật & được yêu thích',
              ];
            @endphp
            <div class="feed-header-row app-s-257">
              <h3 class="feed-title app-s-78" id="feedTitleHeading">{{ $sortHeadingsMap[$activeSort] ?? 'Bài viết chia sẻ mới nhất' }}</h3>
              
              <!-- DROPDOWN SẮP XẾP BÀI VIẾT (MEDIAN UI FEED SORT) -->
              <div class="feed-sort-wrapper app-s-50">
                <button type="button" class="sort-dropdown-trigger" id="feedSortBtn" aria-expanded="false" title="Sắp xếp bài viết">
                  <i class="fa-solid fa-arrow-down-wide-short app-s-258"></i>
                  <span id="currentSortLabel">{{ $sortLabelsMap[$activeSort] ?? 'Mới nhất' }}</span>
                  <i class="fa-solid fa-chevron-down app-s-259" id="feedSortChevron"></i>
                </button>

                <div class="feed-sort-dropdown" id="feedSortDropdown" style="display: none; position: absolute; right: 0; top: calc(100% + 6px); background: var(--bg-card); border: 1px solid var(--border-card); border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.12); min-width: 195px; z-index: 100; overflow: hidden; padding: 0.35rem 0;">
                  <button type="button" class="sort-opt-btn {{ $activeSort === 'latest' ? 'active' : '' }}" data-sort="latest">
                    <i class="fa-regular fa-clock"></i>
                    <span>Mới nhất</span>
                  </button>
                  <button type="button" class="sort-opt-btn {{ $activeSort === 'views' ? 'active' : '' }}" data-sort="views">
                    <i class="fa-solid fa-fire app-s-260"></i>
                    <span>Xem nhiều nhất</span>
                  </button>
                  <button type="button" class="sort-opt-btn {{ $activeSort === 'comments' ? 'active' : '' }}" data-sort="comments">
                    <i class="fa-regular fa-comment-dots app-s-261"></i>
                    <span>Nhiều bình luận</span>
                  </button>
                  <button type="button" class="sort-opt-btn {{ $activeSort === 'featured' ? 'active' : '' }}" data-sort="featured">
                    <i class="fa-solid fa-heart app-s-25"></i>
                    <span>Bài viết nổi bật (Nhiều tim nhất)</span>
                  </button>
                </div>
              </div>
            </div>

            <!-- Bộ lọc chuyên mục Doanh nghiệp (Tối đa 10 danh mục + Nút hiển thị +n số còn lại) -->
            <div class="category-filter-bar" id="chu-de-bai-viet">
              <div class="category-filter-label">Chuyên mục trọng tâm</div>
              <div class="category-pills-list" id="categoryPillsList">
                <button class="cat-pill active" data-cat="all">Tất cả bài viết</button>
                @php
                  $maxVisibleCats = 10;
                  $allCats = isset($globalCategories) ? $globalCategories : collect([]);
                  $visibleCats = $allCats->take($maxVisibleCats);
                  $remainingCats = $allCats->slice($maxVisibleCats);
                  $remainingCount = $remainingCats->count();
                @endphp

                @foreach($visibleCats as $cat)
                  <button class="cat-pill" data-cat="{{ Str::lower($cat->slug) }}" data-name="{{ Str::lower($cat->name) }}">
                    <span style="display: inline-block; width: 7px; height: 7px; border-radius: 50%; background-color: {{ $cat->color ?? '#2563eb' }}; margin-right: 5px;"></span>
                    {{ $cat->name }}
                  </button>
                @endforeach

                @if($remainingCount > 0)
                <div class="cat-more-wrapper app-s-262">
                  <button type="button" class="cat-pill cat-more-btn app-s-263" id="btnCatMore">
                    <span id="catMoreBtnLabel">+{{ $remainingCount }} chuyên mục</span>
                    <i class="fa-solid fa-chevron-down app-s-259"></i>
                  </button>

                  <div class="cat-more-dropdown" id="catMoreDropdown" style="display: none; position: absolute; left: 0; top: calc(100% + 6px); background: var(--bg-card); border: 1px solid var(--border-card); border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.15); min-width: 210px; max-height: 280px; overflow-y: auto; z-index: 100; padding: 0.45rem;">
                    @foreach($remainingCats as $cat)
                      <button type="button" class="cat-pill cat-dropdown-item" data-cat="{{ Str::lower($cat->slug) }}" data-name="{{ Str::lower($cat->name) }}" style="width: 100%; text-align: left; justify-content: space-between; margin-bottom: 0.35rem; display: flex; align-items: center; padding: 0.45rem 0.65rem; border-radius: 6px; border: 1px solid transparent; background: transparent;">
                        <span class="app-s-264">
                          <span style="display: inline-block; width: 7px; height: 7px; border-radius: 50%; background-color: {{ $cat->color ?? '#2563eb' }};"></span>
                          <span class="app-s-265">{{ $cat->name }}</span>
                        </span>
                        @if(($cat->posts_count ?? 0) > 0)
                        <span class="app-s-266">{{ $cat->posts_count }}</span>
                        @endif
                      </button>
                    @endforeach
                  </div>
                </div>
                @endif
              </div>
            </div>

            <!-- DANH SÁCH BÀI VIẾT DOANH NGHIỆP (ĐỒNG BỘ 100% TỪ DATABASE) -->
            <div id="postsList">
              @forelse($posts as $post)
              <article class="post-card"
                data-id="{{ $post->id }}"
                data-created="{{ $post->created_at ? $post->created_at->timestamp : 0 }}"
                data-views="{{ $post->views_count ?? 0 }}"
                data-comments="{{ $post->comments_count ?? 0 }}"
                data-featured="{{ $post->is_featured ? '1' : '0' }}"
                data-likes="{{ $post->likes_count ?? 0 }}"
                data-category="{{ Str::lower($post->categoryItem->slug ?? '') }} {{ Str::lower($post->categoryItem->name ?? '') }}">
                <!-- Header: Tác giả Admin chuẩn Blog (Đồng bộ theo hồ sơ cá nhân) -->
                <div class="post-header-author">
                  <div class="post-author-avatar app-s-267">
                    <img src="{{ $authorUser?->avatar_url ?? $currentUser?->avatar_url ?? asset('assets/images/admin-khanh.jpg') }}" alt="{{ $authorUser?->name ?? $currentUser?->name ?? 'Admin' }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; display: block;" onerror="this.onerror=null; this.src='{{ asset('assets/images/admin-khanh.jpg') }}';">
                  </div>
                  <div class="author-meta-info">
                    <div class="author-name-row">
                      <span class="author-name-text">{{ $authorUser?->name ?? $currentUser?->name ?? 'Admin' }}</span>
                      <i class="fa-solid fa-circle-check median-verified-check" title="Quản trị viên đã xác minh"></i>
                      <span class="badge-role-admin">{{ strtoupper($authorUser?->role_title ?? $currentUser?->role_title ?? 'FOUNDER') }}</span>
                      @if($post->is_pinned)
                        <span class="app-s-268">
                          <i class="fa-solid fa-thumbtack"></i> GHIM
                        </span>
                      @endif
                    </div>
                    <span class="post-time-text">{{ $post->created_at->format('d/m/Y') }} &bull; {{ $post->reading_time }} phút đọc &bull; Góc nhìn Quản trị</span>
                  </div>
                </div>

                @php
                  $pImages = $post->all_images;
                  $imgCount = count($pImages);
                @endphp

                <!-- Khung ảnh bài viết doanh nghiệp (Hỗ trợ 1 đến 5 ảnh đa dạng) -->
                @if($imgCount <= 1)
                  <a href="{{ route('post.detail', $post->id) }}" class="post-image-placeholder" style="display: block; border-radius: 6px; height: 360px; overflow: hidden; position: relative;">
                    <img src="{{ asset($pImages[0] ?? 'assets/images/post-tech-ai.jpg') }}" alt="{{ $post->title }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; border-radius: 6px; transition: transform 0.3s ease;">
                    <span class="img-tag app-s-269">ẢNH BÀI VIẾT DOANH NGHIỆP</span>
                  </a>
                @elseif($imgCount == 2)
                  <a href="{{ route('post.detail', $post->id) }}" style="display: grid; grid-template-columns: 1fr 1fr; gap: 6px; height: 350px; border-radius: 6px; overflow: hidden; position: relative; margin-bottom: 0.75rem; text-decoration: none;">
                    @foreach($pImages as $pImg)
                      <div class="app-s-270">
                        <img src="{{ asset($pImg) }}" alt="{{ $post->title }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;">
                      </div>
                    @endforeach
                    <span class="app-s-271">
                      <i class="fa-regular fa-images"></i> 2 ảnh
                    </span>
                  </a>
                @elseif($imgCount == 3)
                  <a href="{{ route('post.detail', $post->id) }}" style="display: grid; grid-template-columns: 3fr 2fr; gap: 6px; height: 350px; border-radius: 6px; overflow: hidden; position: relative; margin-bottom: 0.75rem; text-decoration: none;">
                    <div class="app-s-270">
                      <img src="{{ asset($pImages[0]) }}" alt="{{ $post->title }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="app-s-272">
                      <div class="app-s-273"><img src="{{ asset($pImages[1]) }}" alt="{{ $post->title }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover;"></div>
                      <div class="app-s-273"><img src="{{ asset($pImages[2]) }}" alt="{{ $post->title }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover;"></div>
                    </div>
                    <span class="app-s-271">
                      <i class="fa-regular fa-images"></i> 3 ảnh
                    </span>
                  </a>
                @elseif($imgCount == 4)
                  <a href="{{ route('post.detail', $post->id) }}" style="display: grid; grid-template-columns: 1fr 1fr; grid-template-rows: 1fr 1fr; gap: 6px; height: 360px; border-radius: 6px; overflow: hidden; position: relative; margin-bottom: 0.75rem; text-decoration: none;">
                    @foreach($pImages as $pImg)
                      <div class="app-s-274">
                        <img src="{{ asset($pImg) }}" alt="{{ $post->title }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover;">
                      </div>
                    @endforeach
                    <span class="app-s-271">
                      <i class="fa-regular fa-images"></i> 4 ảnh
                    </span>
                  </a>
                @else
                  <a href="{{ route('post.detail', $post->id) }}" style="display: flex; flex-direction: column; gap: 6px; height: 380px; border-radius: 6px; overflow: hidden; position: relative; margin-bottom: 0.75rem; text-decoration: none;">
                    <div class="app-s-275">
                      <div class="app-s-276"><img src="{{ asset($pImages[0]) }}" alt="{{ $post->title }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover;"></div>
                      <div class="app-s-276"><img src="{{ asset($pImages[1]) }}" alt="{{ $post->title }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover;"></div>
                    </div>
                    <div class="app-s-277">
                      <div class="app-s-276"><img src="{{ asset($pImages[2]) }}" alt="{{ $post->title }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover;"></div>
                      <div class="app-s-276"><img src="{{ asset($pImages[3]) }}" alt="{{ $post->title }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover;"></div>
                      <div class="app-s-276"><img src="{{ asset($pImages[4]) }}" alt="{{ $post->title }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover;"></div>
                    </div>
                    <span class="app-s-271">
                      <i class="fa-regular fa-images"></i> 5 ảnh
                    </span>
                  </a>
                @endif

                <!-- Huy hiệu bài viết phong cách Tạp chí Doanh nghiệp -->
                <div class="app-s-278">
                  @if($post->is_featured)
                  <span class="corp-article-badge featured">
                    <i class="fa-solid fa-star"></i> TIÊU ĐIỂM DOANH NGHIỆP
                  </span>
                  @endif
                  <span class="app-s-279">
                    <i class="fa-regular fa-clock"></i> {{ $post->reading_time }} phút đọc &bull; Thẩm định bởi Founder Admin
                  </span>
                </div>

                <!-- Tiêu đề bài viết -->
                <h4 class="post-main-title">
                  <a href="{{ route('post.detail', $post->id) }}" style="text-decoration: none; color: inherit;">
                    {!! \App\Models\Post::sanitizeInlineHtml($post->title) !!}
                  </a>
                </h4>

                <!-- Tag chuyên mục -->
                @php
                  $pCatName = $post->categoryItem?->name ?? $post->category ?? 'Chiến lược kinh doanh';
                  $pCatColor = $post->categoryItem?->color ?? '#2563eb';
                @endphp
                <div>
                  <span class="post-category-badge" style="background-color: rgba(37, 99, 235, 0.08); color: {{ $pCatColor }}; border: 1px solid {{ $pCatColor }}33;">
                    {{ mb_strtoupper($pCatName, 'UTF-8') }}
                  </span>
                </div>

                <!-- Nội dung tóm tắt -->
                <p class="post-excerpt-text">
                  {!! $post->excerpt ? \App\Models\Post::sanitizeInlineHtml($post->excerpt) : 'Nội dung phân tích thực chiến và các giải pháp chiến lược dành cho cộng đồng lãnh đạo doanh nghiệp.' !!}
                </p>

                <!-- Khối Preview Liên kết ngoài đính kèm (nếu có) -->
                @if(!empty($post->external_link))
                @php
                  $rawLink = trim($post->external_link);
                  $fullUrl = \Illuminate\Support\Str::startsWith($rawLink, ['http://', 'https://']) ? $rawLink : 'https://' . $rawLink;
                  $parsedDomain = parse_url($fullUrl, PHP_URL_HOST) ?? 'link';
                  $cleanDomain = preg_replace('/^www\./i', '', strtolower($parsedDomain));
                  $favUrl = "https://www.google.com/s2/favicons?domain=" . ($cleanDomain ?: 'example.com') . "&sz=64";
                  $linkTitle = !empty($post->external_link_title) ? $post->external_link_title : ($cleanDomain ?: 'Xem liên kết');
                @endphp
                <div class="attached-preview-box">
                  <a href="{{ $fullUrl }}" target="_blank" rel="noopener noreferrer" class="preview-thumb-img-wrap app-s-280" title="{{ $linkTitle }}">
                    @php
                      $extArticleImg = $post->external_article_image;
                    @endphp
                    @if(!empty($extArticleImg))
                      <img src="{{ $extArticleImg }}" alt="{{ $linkTitle }}" onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';">
                      <div class="preview-fallback-icon" style="display: none;">
                        <i class="fa-solid fa-newspaper"></i>
                        <span>{{ strtoupper($cleanDomain) }}</span>
                      </div>
                    @else
                      <div class="preview-fallback-icon">
                        <i class="fa-solid fa-newspaper"></i>
                        <span>{{ strtoupper($cleanDomain) }}</span>
                      </div>
                    @endif
                  </a>
                  <div class="preview-text-col">
                    <!-- TIÊU ĐỀ DUY NHẤT: TÊN ĐÃ ĐẶT KÈM ICON TAB WEB ĐÓ (KHÔNG HIỆN LINK THÔ) -->
                    <a href="{{ $fullUrl }}" target="_blank" rel="noopener noreferrer" class="preview-title-row app-s-281" title="{{ $linkTitle }}">
                      <span class="preview-tab-icon-box app-s-282">
                        <img class="app-s-283" src="{{ $favUrl }}" alt="Tab Icon" onerror="this.src='https://www.google.com/s2/favicons?domain=example.com&sz=64'">
                      </span>
                      <span class="preview-title-text app-s-284">
                        {{ $linkTitle }}
                      </span>
                    </a>
                    <div class="preview-desc-row">
                      Tài liệu và bài báo tham khảo bên ngoài đính kèm cùng bài viết. Nhấn để đọc bài gốc.
                    </div>
                    <div class="preview-footer-action app-s-285">
                      <a href="{{ $fullUrl }}" target="_blank" rel="noopener noreferrer" class="btn-read-orig-link">
                        Đọc bài gốc <i class="fa-solid fa-arrow-up-right-from-square"></i>
                      </a>
                    </div>
                  </div>
                </div>
                @endif

                <!-- Footer bài: Thích, Bình luận, Lưu, Chia sẻ, Đọc tiếp chuẩn Blog -->
                @php
                  $isPostLiked = in_array($post->id, session('liked_posts', []));
                  $isPostBookmarked = in_array($post->id, $bookmarkedPostIds ?? []);
                @endphp
                <div class="post-footer-row app-s-286">
                  <div class="app-s-2">
                    <button type="button" class="post-meta-btn like-btn {{ $isPostLiked ? 'liked' : '' }}" data-post-id="{{ $post->id }}" onclick="togglePostLike({{ $post->id }}, this)" title="Thích bài viết">
                      <i class="{{ $isPostLiked ? 'fa-solid' : 'fa-regular' }} fa-heart" style="{{ $isPostLiked ? 'color: #ef4444;' : '' }}"></i>
                      <span class="likes-count">{{ $post->likes_count ?? 0 }}</span>
                    </button>
                    <a href="{{ route('post.detail', $post->id) }}#comments" class="post-meta-btn" title="Xem bình luận">
                      <i class="fa-regular fa-comment"></i>
                      <span>{{ $post->comments_count ?? 0 }}</span>
                    </a>
                    @auth
                    <button type="button" class="post-meta-btn bookmark-icon-btn {{ $isPostBookmarked ? 'saved' : '' }}" onclick="togglePostBookmark({{ $post->id }}, this)" title="{{ $isPostBookmarked ? 'Bỏ lưu bài viết' : 'Lưu bài viết' }}">
                      <i class="{{ $isPostBookmarked ? 'fa-solid' : 'fa-regular' }} fa-bookmark"></i>
                    </button>
                    @else
                    <a href="{{ route('login') }}" class="post-meta-btn bookmark-icon-btn" title="Đăng nhập để lưu bài viết">
                      <i class="fa-regular fa-bookmark"></i>
                    </a>
                    @endauth
                    <button type="button" class="post-meta-btn" onclick="copyPostShareLink(window.location.origin + '{{ route('post.detail', $post->id, false) }}')" title="Chia sẻ bài viết">
                      <i class="fa-solid fa-share-nodes"></i>
                    </button>
                  </div>
                  <div class="app-s-27">
                    <a href="{{ route('post.detail', $post->id) }}" class="btn-median-read">
                      Đọc tiếp <i class="fa-solid fa-arrow-right"></i>
                    </a>
                  </div>
                </div>
              </article>
              @empty
              <div class="app-s-287">
                <p>Chưa có bài viết nào được xuất bản.</p>
              </div>
              @endforelse
            </div>

            @if(method_exists($posts, 'hasPages') && $posts->hasPages())
              @php
                $currentPage = $posts->currentPage();
                $lastPage = $posts->lastPage();
                $windowStart = max(2, $currentPage - 1);
                $windowEnd = min($lastPage - 1, $currentPage + 1);
                if ($currentPage <= 3) {
                  $windowStart = 2;
                  $windowEnd = min($lastPage - 1, 3);
                }
                if ($currentPage >= $lastPage - 2) {
                  $windowStart = max(2, $lastPage - 2);
                  $windowEnd = $lastPage - 1;
                }
              @endphp
              <nav class="app-s-288" aria-label="Phân trang bài viết">
                {{-- Nút quay về trang đầu --}}
                @if($posts->onFirstPage())
                  <span class="app-s-289">&laquo; Trang đầu</span>
                  <span class="app-s-289">&lsaquo; Trước</span>
                @else
                  <a href="{{ $posts->url(1) }}" style="padding: 0.48rem 0.78rem; border-radius: 8px; border: 1px solid var(--border-card); background: var(--bg-card); color: var(--text-main); text-decoration: none; font-size: 0.83rem; font-weight: 600;">&laquo; Trang đầu</a>
                  <a href="{{ $posts->previousPageUrl() }}" style="padding: 0.48rem 0.78rem; border-radius: 8px; border: 1px solid var(--border-card); background: var(--bg-card); color: var(--text-main); text-decoration: none; font-size: 0.83rem; font-weight: 600;">&lsaquo; Trước</a>
                @endif

                {{-- Trang 1 --}}
                <a href="{{ $posts->url(1) }}" style="min-width: 36px; height: 36px; padding: 0 0.55rem; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; border: 1px solid {{ $currentPage === 1 ? 'var(--executive-blue)' : 'var(--border-card)' }}; background: {{ $currentPage === 1 ? 'var(--executive-blue)' : 'var(--bg-card)' }}; color: {{ $currentPage === 1 ? '#fff' : 'var(--text-main)' }}; text-decoration: none; font-size: 0.85rem; font-weight: 700;">1</a>

                {{-- Dấu ... bên trái --}}
                @if($windowStart > 2)
                  <span class="app-s-290">...</span>
                @endif

                {{-- Các trang ở giữa --}}
                @for($p = $windowStart; $p <= $windowEnd; $p++)
                  <a href="{{ $posts->url($p) }}" style="min-width: 36px; height: 36px; padding: 0 0.55rem; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; border: 1px solid {{ $currentPage === $p ? 'var(--executive-blue)' : 'var(--border-card)' }}; background: {{ $currentPage === $p ? 'var(--executive-blue)' : 'var(--bg-card)' }}; color: {{ $currentPage === $p ? '#fff' : 'var(--text-main)' }}; text-decoration: none; font-size: 0.85rem; font-weight: 700;">{{ $p }}</a>
                @endfor

                {{-- Dấu ... bên phải --}}
                @if($windowEnd < $lastPage - 1)
                  <span class="app-s-290">...</span>
                @endif

                {{-- Trang cuối --}}
                @if($lastPage > 1)
                  <a href="{{ $posts->url($lastPage) }}" style="min-width: 36px; height: 36px; padding: 0 0.55rem; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; border: 1px solid {{ $currentPage === $lastPage ? 'var(--executive-blue)' : 'var(--border-card)' }}; background: {{ $currentPage === $lastPage ? 'var(--executive-blue)' : 'var(--bg-card)' }}; color: {{ $currentPage === $lastPage ? '#fff' : 'var(--text-main)' }}; text-decoration: none; font-size: 0.85rem; font-weight: 700;">{{ $lastPage }}</a>
                @endif

                {{-- Nút Sau --}}
                @if($posts->hasMorePages())
                  <a href="{{ $posts->nextPageUrl() }}" style="padding: 0.48rem 0.78rem; border-radius: 8px; border: 1px solid var(--border-card); background: var(--bg-card); color: var(--text-main); text-decoration: none; font-size: 0.83rem; font-weight: 600;">Sau &rsaquo;</a>
                @else
                  <span class="app-s-289">Sau &rsaquo;</span>
                @endif
              </nav>
            @endif
          </section>

          <!-- ==================================================================
               SIDEBAR PHẢI: CHUẨN Blog (AUTHOR BIO, TRENDING, NEWSLETTER, TAGS)
               ================================================================== -->
          <aside class="right-sidebar-panel">

            <!-- WIDGET 1: THẺ ẢNH TÁC GIẢ & FOUNDER ADMIN (NẰM NGAY TRÊN BÀI VIẾT NỔI BẬT) -->
            <div class="median-author-widget">
              <div class="median-author-cover" style="background-image: url('{{ asset($siteSettings['cover_desktop'] ?? 'assets/images/cover-banner.jpg') }}'); background-size: cover; background-position: center; height: 54px; margin: -1.15rem -1.15rem 0 -1.15rem;"></div>
              <div class="median-author-avatar-wrap">
                <img src="{{ $authorUser?->avatar_url ?? $currentUser?->avatar_url ?? asset('assets/images/admin-khanh.jpg') }}" alt="{{ $authorUser?->name ?? 'Admin Khánh' }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/admin-khanh.jpg') }}';">
              </div>
              <div class="median-author-name">
                <span>{{ $authorUser?->name ?? 'Bùi Viết Khánh' }}</span>
                <i class="fa-solid fa-circle-check median-verified-check" title="Quản trị viên đã xác minh"></i>
              </div>
              <div class="median-author-role">{{ strtoupper($authorUser?->role_title ?? 'FOUNDER & QUẢN TRỊ VIÊN') }}</div>
              <div class="median-author-bio">
                {{ \Illuminate\Support\Str::limit($authorUser?->bio ?? 'Chia sẻ chiến lược quản trị, tài chính và góc nhìn điều hành thực chiến.', 115) }}
              </div>

              <!-- Thống kê năng lực -->
              <div class="median-author-stats">
                <div>
                  <div class="median-stat-val">{{ $totalPublishedPosts ?? $posts->total() }}</div>
                  <div class="median-stat-lbl">Bài viết</div>
                </div>
                <div>
                  <div class="median-stat-val">10+</div>
                  <div class="median-stat-lbl">Năm KN</div>
                </div>
                <div>
                  <div class="median-stat-val">150+</div>
                  <div class="median-stat-lbl">Đối tác</div>
                </div>
              </div>

              <!-- Nút Kết nối / Về tôi -->
              <a href="{{ route('about') }}" class="btn-median-connect app-s-291">
                <i class="fa-solid fa-user"></i> Khám phá Về tôi
              </a>
            </div>

            <!-- WIDGET 2: BÀI VIẾT NỔI BẬT (THEO LƯỢT THẢ TIM NHIỀU NHẤT - TỐI ĐA 5 BÀI) -->
            <div class="median-trending-card">
              <div class="median-widget-header">
                <div class="median-widget-title">
                  <i class="fa-solid fa-heart app-s-25"></i>
                  <span>Bài viết nổi bật</span>
                </div>
                <span class="app-s-292">Top yêu thích</span>
              </div>

              <div class="median-trending-list">
                @forelse($featuredPosts ?? ($trendingPosts ?? []) as $index => $fPost)
                <a href="{{ route('post.detail', $fPost->id) }}" class="median-trending-item">
                  <span class="median-rank-num top-{{ $index + 1 }}">0{{ $index + 1 }}</span>
                  <div class="median-trending-thumb">
                    <img src="{{ asset($fPost->cover_image ?: 'assets/images/post-tech-ai.jpg') }}" alt="{{ \App\Models\Post::plainText($fPost->title) }}">
                  </div>
                  <div class="median-trending-info">
                    <div class="median-trending-title">{{ \App\Models\Post::plainText($fPost->title) }}</div>
                    <div class="median-trending-meta app-s-264">
                      <span class="app-s-293">
                        <i class="fa-solid fa-heart app-s-294"></i> {{ number_format($fPost->likes_count ?? 0) }}
                      </span>
                      <span class="app-s-295">&bull;</span>
                      <span>{{ $fPost->created_at ? $fPost->created_at->format('d/m') : '' }}</span>
                    </div>
                  </div>
                </a>
                @empty
                <div class="app-s-296">Chưa có bài viết nổi bật nào.</div>
                @endforelse
              </div>
            </div>

          </aside>

        </div>
</main>
@endsection

@section('modals')

@endsection
