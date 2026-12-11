@extends('layouts.app')

@section('title', 'Quản lý bài viết - KẾT NỐI Admin')
@section('breadcrumb', 'WORKSPACE / QUẢN TRỊ NỘI DUNG / BÀI VIẾT')

@section('content')
<main class="main-content-scroll">
    <!-- TIÊU ĐỀ & NÚT + TẠO BÀI VIẾT MỚI -->
    <div class="content-header-row app-s-106">
        <div>
            <h1 class="forum-main-title app-s-107">Quản lý bài viết</h1>
            <p class="forum-subtitle app-s-108">Tạo mới, chỉnh sửa và quản lý nội dung diễn đàn doanh nghiệp.</p>
        </div>
        <a href="{{ route('admin.posts.create') }}" class="btn-publish-trigger app-s-109">
            <i class="fa-solid fa-plus"></i> Tạo bài viết mới
        </a>
    </div>

    <!-- 3 THẺ THỐNG KÊ DOANH NGHIỆP -->
    <div class="app-s-110 admin-stats-row">
        <!-- Thẻ 1: Tổng bài viết -->
        <div class="widget-card app-s-111">
            <div class="app-s-112">Tổng bài viết</div>
            <div class="app-s-113" id="adminStatTotalPosts">{{ $totalPosts }}</div>
            <div class="app-s-114">
                <i class="fa-solid fa-circle-check"></i> <span id="adminStatPublishedInline">{{ $totalPublished }}</span> bài đã xuất bản
            </div>
        </div>

        <!-- Thẻ 2: Tổng bình luận -->
        <div class="widget-card app-s-111">
            <div class="app-s-112">Bình luận</div>
            <div class="app-s-113">{{ $totalComments }}</div>
            <div class="app-s-115">Trên tất cả bài viết</div>
        </div>

        <!-- Thẻ 3: Bản nháp -->
        <div class="widget-card app-s-111">
            <div class="app-s-112">Bản nháp</div>
            <div class="app-s-113" id="adminStatTotalDrafts">{{ $totalDrafts }}</div>
            <div class="app-s-116">
                <i class="fa-solid fa-pen-ruler"></i> Chưa công khai
            </div>
        </div>
    </div>

    <!-- KHU VỰC: DANH SÁCH BÀI VIẾT (TABLE VIEW) -->
    <div class="widget-card app-s-117" id="adminPostsContainer">
        
        <!-- BỘ LỌC & TÌM KIẾM BÀI VIẾT -->
        <div class="app-s-118">
            <div class="app-s-119" id="adminPostFilterTabs">
                <a href="{{ route('admin.posts') }}" class="cat-pill {{ empty(request('status')) && empty(request('category_id')) ? 'active' : '' }} app-s-120" data-filter-status="all">
                    Tất cả (<span class="js-count-all">{{ $totalPosts }}</span>)
                </a>
                <a href="{{ route('admin.posts', ['status' => 'published']) }}" class="cat-pill {{ request('status') === 'published' ? 'active' : '' }}" data-filter-status="published" style="text-decoration: none; font-size: 0.8rem; padding: 0.4rem 0.85rem; color: #15803d; border-color: #bbf7d0;">
                    <i class="fa-solid fa-circle app-s-121"></i> Đã đăng (<span class="js-count-published">{{ $totalPublished }}</span>)
                </a>
                <a href="{{ route('admin.posts', ['status' => 'draft']) }}" class="cat-pill {{ request('status') === 'draft' ? 'active' : '' }}" data-filter-status="draft" style="text-decoration: none; font-size: 0.8rem; padding: 0.4rem 0.85rem; color: #c2410c; border-color: #fed7aa;">
                    <i class="fa-solid fa-circle app-s-121"></i> Bản nháp (<span class="js-count-draft">{{ $totalDrafts }}</span>)
                </a>
            </div>

            <!-- Ô TÌM KIẾM BÀI VIẾT -->
            <form class="app-s-51" id="adminPostSearchForm" action="{{ route('admin.posts') }}" method="GET">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <div class="app-s-122">
                    <input class="app-s-123" type="text" id="adminPostSearchInput" name="search" value="{{ request('search') }}" placeholder="Tìm theo tiêu đề, chuyên mục...">
                    <svg class="app-s-124" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                </div>
                @if(request('search'))
                    <a href="{{ route('admin.posts') }}" class="cat-pill app-s-125" title="Xóa tìm kiếm">&times;</a>
                @endif
            </form>
        </div>

        <!-- BẢNG DANH SÁCH BÀI VIẾT -->
        <div class="app-s-126">
            <table class="app-s-127" id="adminPostsTable">
                <thead>
                    <tr class="app-s-128">
                        <th class="app-s-129">Tiêu đề bài viết</th>
                        <th class="app-s-130">Chuyên mục</th>
                        <th class="app-s-131">Trạng thái</th>
                        <th class="app-s-131">Bình luận</th>
                        <th class="app-s-131">Lượt đọc</th>
                        <th class="app-s-132">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($posts as $post)
                    <tr class="admin-post-row app-s-133">
                        <!-- Cột tiêu đề -->
                        <td class="app-s-134 admin-post-col-title" data-label="Bài viết">
                            <div class="app-s-27">
                                <div class="app-s-135">
                                    <img src="{{ asset($post->cover_image ?: 'assets/images/post-tech-ai.jpg') }}" alt="{{ \App\Models\Post::plainText($post->title) }}" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                                <div class="admin-post-title-wrap">
                                    <div class="app-s-136">
                                        {{ \App\Models\Post::plainText($post->title) }}
                                    </div>
                                    <div class="app-s-137">
                                        <span><i class="fa-regular fa-user"></i> {{ $post->author?->name ?? 'Admin' }}</span>
                                        @if($post->author?->isSubadmin())
                                            <span class="app-s-138">Subadmin</span>
                                        @endif
                                        <span>&bull;</span>
                                        <span><i class="fa-regular fa-calendar"></i> {{ $post->created_at->format('d/m/Y') }}</span>
                                        <span>&bull;</span>
                                        <span><i class="fa-regular fa-clock"></i> {{ $post->reading_time }} phút đọc</span>
                                        @if($post->is_pinned)
                                            <span class="app-s-139"><i class="fa-solid fa-thumbtack"></i> ĐÃ GHIM</span>
                                        @endif
                                        @if($post->is_featured)
                                            <span class="app-s-140">TIÊU ĐIỂM</span>
                                        @endif
                                        @if(count($post->all_images) > 1)
                                            <span class="app-s-141">
                                                <i class="fa-regular fa-images"></i> {{ count($post->all_images) }} ảnh
                                            </span>
                                        @endif
                                        @if(!empty($post->external_link))
                                        @php
                                            $admLink = trim($post->external_link);
                                            $admUrl = Str::startsWith($admLink, ['http://', 'https://']) ? $admLink : 'https://' . $admLink;
                                            $admHost = preg_replace('/^www\./i', '', parse_url($admUrl, PHP_URL_HOST) ?? '');
                                            $admFav = "https://www.google.com/s2/favicons?domain=" . ($admHost ?: 'example.com') . "&sz=32";
                                            $admTitle = !empty($post->external_link_title) ? $post->external_link_title : ($admHost ?: 'Liên kết');
                                        @endphp
                                            <a href="{{ $admUrl }}" target="_blank" rel="noopener noreferrer" class="post-external-link-badge" title="{{ $admLink }}">
                                                <img class="app-s-142" src="{{ $admFav }}" alt="Favicon" onerror="this.style.display='none'">
                                                <span>{{ Str::limit($admTitle, 22) }}</span>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>

                        <!-- Cột chuyên mục -->
                        <td class="app-s-134" data-label="Chuyên mục">
                            @php
                                $catName = $post->categoryItem?->name ?? $post->category ?? 'Chưa phân loại';
                                $catColor = $post->categoryItem?->color ?? '#2563eb';
                            @endphp
                            <span class="app-s-143">
                                <span style="width: 7px; height: 7px; border-radius: 50%; background-color: {{ $catColor }};"></span>
                                {{ $catName }}
                            </span>
                        </td>

                        <!-- Cột trạng thái (Bấm đổi nhanh trạng thái Đã đăng / Bản nháp) -->
                        <td class="app-s-144" data-label="Trạng thái">
                            <form action="{{ route('admin.posts.toggle', $post->id) }}" method="POST" class="js-toggle-post-status-form" style="margin: 0;">
                                @csrf
                                @method('PATCH')
                                <button class="app-s-145" type="submit" title="Nhấn để chuyển trạng thái">
                                    @if($post->is_published)
                                        <span class="app-s-146">
                                            <i class="fa-solid fa-check"></i> Đã đăng
                                        </span>
                                    @else
                                        <span class="app-s-147">
                                            <i class="fa-solid fa-pen-ruler"></i> Bản nháp
                                        </span>
                                    @endif
                                </button>
                            </form>
                        </td>

                        <!-- Cột bình luận -->
                        <td class="app-s-148" data-label="Bình luận">
                            {{ $post->comments_count }}
                        </td>

                        <!-- Cột lượt đọc -->
                        <td class="app-s-149" data-label="Lượt đọc">
                            {{ number_format($post->views_count) }}
                        </td>

                        <!-- Cột thao tác (Xem, Sửa, Xóa) -->
                        <td class="app-s-150" data-label="Thao tác">
                            <div class="app-s-151">
                                <!-- Nút Ghim / Bỏ ghim -->
                                <form action="{{ route('admin.posts.pin', $post->id) }}" method="POST" class="js-toggle-post-pin-form" style="display: inline; margin: 0;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" style="background: none; border: none; color: {{ $post->is_pinned ? '#c2410c' : 'var(--text-muted)' }}; font-weight: 600; font-size: 0.82rem; cursor: pointer; padding: 0.25rem 0.45rem;" title="{{ $post->is_pinned ? 'Bỏ ghim khỏi đầu Trang chủ' : 'Ghim lên đầu Trang chủ' }}">
                                        <i class="fa-solid fa-thumbtack"></i> {{ $post->is_pinned ? 'Bỏ ghim' : 'Ghim' }}
                                    </button>
                                </form>

                                <!-- Nút Xem -->
                                <a href="{{ route('post.detail', $post->id) }}" target="_blank" style="color: var(--text-muted); font-size: 0.82rem; text-decoration: none; padding: 0.25rem 0.45rem; border-radius: 4px; font-weight: 600;" title="Xem bài viết">
                                    <i class="fa-regular fa-eye"></i> Xem
                                </a>

                                <!-- Nút Sửa: Mở trang chỉnh sửa CKEditor -->
                                <a href="{{ route('admin.posts.edit', $post->id) }}"
                                    style="color: var(--primary-blue); font-weight: 700; font-size: 0.82rem; text-decoration: none; padding: 0.25rem 0.45rem;">
                                    <i class="fa-solid fa-pen"></i> Sửa
                                </a>

                                <!-- Nút Xóa: Mở Popup Modal Xác nhận Xóa bài viết -->
                                <button type="button" class="btn-delete-post-trigger" onclick="openDeletePostModal(this)"
                                    data-id="{{ $post->id }}"
                                    data-title="{{ \App\Models\Post::plainText($post->title) }}"
                                    data-category="{{ $post->category ?? 'Chưa phân loại' }}"
                                    data-views="{{ $post->views_count ?? 0 }}"
                                    data-comments-count="{{ $post->comments_count ?? 0 }}"
                                    data-delete-url="{{ route('admin.posts.destroy', $post->id) }}"
                                    style="background: none; border: none; color: #ef4444; font-weight: 600; font-size: 0.82rem; cursor: pointer; padding: 0.25rem 0.45rem;"
                                    title="Xóa bài viết">
                                    <i class="fa-solid fa-trash-can"></i> Xóa
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td class="app-s-152" colspan="6">
                            <div class="app-s-153">
                                <i class="fa-regular fa-newspaper"></i>
                            </div>
                            <div class="app-s-154">Không tìm thấy bài viết nào</div>
                            <p class="app-s-155">Hãy nhấn nút bên dưới để tạo bài viết đầu tiên cho diễn đàn doanh nghiệp.</p>
                            <button type="button" class="btn-publish-trigger app-s-156" data-bs-toggle="modal" data-bs-target="#createPostModal">
                                <i class="fa-solid fa-plus"></i> Tạo bài viết ngay
                            </button>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PHÂN TRANG CHUẨN MEDIAN UI (TỐI ĐA 10 BÀI / TRANG) -->
        <div class="app-s-157">
            <div class="app-s-2">
                <span>Hiển thị <strong>{{ $posts->firstItem() ?? 0 }} - {{ $posts->lastItem() ?? 0 }}</strong> trên tổng số <strong>{{ $posts->total() }}</strong> bài viết</span>
                <span class="app-s-158">
                    <i class="fa-solid fa-layer-group"></i> 10 bài / trang
                </span>
            </div>

            @if($posts->hasPages())
            <nav class="app-s-159">
                {{-- Nút Về trang trước --}}
                @if($posts->onFirstPage())
                    <span class="app-s-160">
                        <i class="fa-solid fa-chevron-left app-s-161"></i> Trước
                    </span>
                @else
                    <a href="{{ request()->fullUrlWithQuery(['page' => $posts->currentPage() - 1]) }}" style="display: inline-flex; align-items: center; justify-content: center; height: 34px; padding: 0 0.75rem; font-size: 0.8rem; font-weight: 700; color: var(--text-title); background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; text-decoration: none; transition: all 0.2s ease;">
                        <i class="fa-solid fa-chevron-left app-s-161"></i> Trước
                    </a>
                @endif

                {{-- Các số trang (1, 2, 3...) --}}
                @for($p = 1; $p <= $posts->lastPage(); $p++)
                    @if($p == $posts->currentPage())
                        <span class="app-s-162">
                            {{ $p }}
                        </span>
                    @else
                        <a href="{{ request()->fullUrlWithQuery(['page' => $p]) }}" style="display: inline-flex; align-items: center; justify-content: center; min-width: 34px; height: 34px; padding: 0 0.65rem; font-size: 0.82rem; font-weight: 700; color: var(--text-title); background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; text-decoration: none; transition: all 0.2s ease;">
                            {{ $p }}
                        </a>
                    @endif
                @endfor

                {{-- Nút Sang trang sau --}}
                @if($posts->hasMorePages())
                    <a href="{{ request()->fullUrlWithQuery(['page' => $posts->currentPage() + 1]) }}" style="display: inline-flex; align-items: center; justify-content: center; height: 34px; padding: 0 0.75rem; font-size: 0.8rem; font-weight: 700; color: var(--text-title); background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; text-decoration: none; transition: all 0.2s ease;">
                        Sau <i class="fa-solid fa-chevron-right app-s-163"></i>
                    </a>
                @else
                    <span class="app-s-160">
                        Sau <i class="fa-solid fa-chevron-right app-s-163"></i>
                    </span>
                @endif
            </nav>
            @endif
        </div>
    </div>
</main>
@endsection

@section('modals')
<!-- ======================================================================
     MODAL 1: TẠO BÀI VIẾT MỚI (CREATE POST MODAL)
     ====================================================================== -->
<div class="modal fade" id="createPostModal" tabindex="-1" aria-labelledby="createPostModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content app-s-164">
      
      <div class="modal-header app-s-165">
        <div class="app-s-2">
          <div class="app-s-18">
            <i class="fa-solid fa-file-pen"></i>
          </div>
          <div>
            <h5 class="modal-title app-s-166" id="createPostModalLabel">
              Tạo bài viết mới
            </h5>
            <p class="app-s-20">
              Chia sẻ góc nhìn phân tích, chiến lược và kiến thức quản trị kinh doanh
            </p>
          </div>
        </div>
        <button type="button" class="btn-close app-s-21" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>

      <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body app-s-167">
          
          <!-- Tiêu đề bài viết -->
          <div class="app-s-23">
            <label class="app-s-168">
              Tiêu đề bài viết <span class="app-s-25">*</span>
            </label>
            <input class="app-s-169" type="text" name="title" required placeholder="Ví dụ: Chiến lược thích ứng của doanh nghiệp trước chu kỳ công nghệ 2026...">
          </div>

          <!-- Chuyên mục & Thời gian đọc -->
          <div class="app-s-170">
            <div>
              <label class="app-s-168">
                Chuyên mục bài viết
              </label>
              <select class="app-s-171" name="category_id">
                <option value="">-- Chọn chuyên mục --</option>
                @foreach($categories as $cat)
                  <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <label class="app-s-168">
                Thời gian đọc (phút)
              </label>
              <input class="app-s-169" type="number" name="reading_time" value="5" min="1" max="60">
            </div>
          </div>

          <!-- Tải ảnh bài viết từ máy tính (Tối đa 5 ảnh) -->
          <div class="app-s-23">
            <div class="app-s-172">
              <label class="app-s-173">
                Tải ảnh bài viết từ máy tính <span class="app-s-174">(Tối đa 5 ảnh, định dạng JPG, PNG, WEBP)</span>
              </label>
              <span class="app-s-175" id="createCoverCountBadge">
                0 / 5 ảnh
              </span>
            </div>
            <div class="app-s-176" onclick="document.getElementById('createCoverFileInput').click();" ondragover="event.preventDefault(); this.style.borderColor='var(--executive-blue)';" ondragleave="this.style.borderColor='#cbd5e1';" ondrop="handleMultiDrop(event, 'createCoverFileInput', 'createCoverPreviewBox', 'createCoverDropContent', 'createImagesGrid', 'createCoverCountBadge');">
              <input type="file" id="createCoverFileInput" name="images[]" multiple accept="image/*" style="display: none;" onchange="handleMultiSelect(this, 'createCoverPreviewBox', 'createCoverDropContent', 'createImagesGrid', 'createCoverCountBadge');">
              
              <div id="createCoverDropContent">
                <div class="app-s-177">
                  <i class="fa-solid fa-images"></i>
                </div>
                <div class="app-s-178">
                  Nhấn vào đây để chọn tối đa 5 ảnh từ máy tính
                </div>
                <div class="app-s-179">
                  Có thể giữ phím Ctrl/Shift để chọn cùng lúc nhiều ảnh (Ảnh đầu tiên sẽ làm ảnh bìa chính)
                </div>
              </div>

              <div id="createCoverPreviewBox" style="display: none; text-align: left;">
                <div class="app-s-180">
                  <span class="app-s-181">Ảnh đã chọn để đăng:</span>
                  <span class="app-s-182"><i class="fa-solid fa-star"></i> Ảnh số 1 là ảnh bìa chính</span>
                </div>
                <div class="app-s-183" id="createImagesGrid"></div>
                <div class="app-s-184">
                  <span class="app-s-185">
                    <i class="fa-solid fa-arrows-rotate"></i> Bấm để chọn lại danh sách ảnh khác
                  </span>
                </div>
              </div>
            </div>
          </div>

          <!-- Tóm tắt bài viết -->
          <div class="app-s-23">
            <label class="app-s-168">
              Tóm tắt nội dung (Excerpt) <span class="app-s-25">*</span>
            </label>
            <textarea class="app-s-186" name="excerpt" rows="2" required placeholder="Tóm tắt ngắn gọn những luận điểm quan trọng nhất của bài viết..."></textarea>
          </div>

          <!-- Nội dung chi tiết -->
          <div class="app-s-23">
            <label class="app-s-168">
              Nội dung chi tiết bài viết
            </label>
            <textarea class="app-s-186" name="content" rows="6" placeholder="Nội dung bài viết, phân tích số liệu, góc nhìn quản trị..."></textarea>
          </div>

          <!-- Gắn liên kết ngoài (External Link) -->
          <div class="app-s-187">
            <div class="app-s-188">
              <i class="fa-solid fa-link app-s-94"></i> Gắn liên kết đính kèm (Báo chí, tài liệu, website tham khảo)
            </div>
            <div class="app-s-189">
              <div>
                <label class="app-s-190">
                  Tên hiển thị liên kết
                </label>
                <input class="app-s-191" type="text" name="external_link_title" placeholder="Ví dụ: Bài báo về tôi, Báo Đầu Tư...">
              </div>
              <div>
                <label class="app-s-190">
                  Đường dẫn liên kết (URL)
                </label>
                <input class="app-s-191" type="text" name="external_link" placeholder="Ví dụ: abc-link.com hoặc https://...">
              </div>
            </div>
            <div class="app-s-192">
              Khi nhập liên kết, bài viết ngoài trang chủ sẽ hiển thị một khối xem trước liên kết (Link Preview Card) phong cách doanh nghiệp.
            </div>
          </div>

          <!-- Thiết lập trạng thái & Tiêu điểm -->
          <div class="app-s-193">
            <label class="app-s-194">
              <input class="app-s-195" type="checkbox" name="is_published" value="1" checked>
              Xuất bản công khai ngay
            </label>
            <label class="app-s-194">
              <input class="app-s-195" type="checkbox" name="is_featured" value="1">
              Đánh dấu bài viết TIÊU ĐIỂM
            </label>
          </div>

        </div>

        <div class="modal-footer app-s-196">
          <button type="button" class="btn btn-light app-s-197" data-bs-dismiss="modal">
            Hủy bỏ
          </button>
          <button type="submit" class="btn btn-primary app-s-198">
            <i class="fa-solid fa-paper-plane"></i> Lưu & Xuất bản bài viết
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ======================================================================
     MODAL 2: CHỈNH SỬA BÀI VIẾT (EDIT POST MODAL)
     ====================================================================== -->
<div class="modal fade" id="editPostModal" tabindex="-1" aria-labelledby="editPostModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content app-s-164">
      
      <div class="modal-header app-s-165">
        <div class="app-s-2">
          <div class="app-s-18">
            <i class="fa-solid fa-pen-to-square"></i>
          </div>
          <div>
            <h5 class="modal-title app-s-166" id="editPostModalLabel">
              Chỉnh sửa bài viết
            </h5>
            <p class="app-s-20">
              Cập nhật nội dung, tiêu đề và chuyên mục bài viết
            </p>
          </div>
        </div>
        <button type="button" class="btn-close app-s-21" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>

      <form id="editPostForm" action="" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="modal-body app-s-167">
          
          <!-- Tiêu đề bài viết -->
          <div class="app-s-23">
            <label class="app-s-168">
              Tiêu đề bài viết <span class="app-s-25">*</span>
            </label>
            <input class="app-s-169" type="text" id="editPostTitle" name="title" required placeholder="Nhập tiêu đề...">
          </div>

          <!-- Chuyên mục & Thời gian đọc -->
          <div class="app-s-170">
            <div>
              <label class="app-s-168">
                Chuyên mục bài viết
              </label>
              <select class="app-s-171" id="editPostCategory" name="category_id">
                <option value="">-- Chọn chuyên mục --</option>
                @foreach($categories as $cat)
                  <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <label class="app-s-168">
                Thời gian đọc (phút)
              </label>
              <input class="app-s-169" type="number" id="editPostReadingTime" name="reading_time" min="1" max="60">
            </div>
          </div>

          <!-- Tải ảnh bài viết từ máy tính (Chỉnh sửa tối đa 5 ảnh) -->
          <div class="app-s-23">
            <div class="app-s-172">
              <label class="app-s-173">
                Ảnh bài viết <span class="app-s-174">(Tối đa 5 ảnh - Tải bộ ảnh mới từ máy tính nếu muốn thay đổi)</span>
              </label>
              <span class="app-s-175" id="editCoverCountBadge">
                0 / 5 ảnh
              </span>
            </div>
            <div class="app-s-176" onclick="document.getElementById('editCoverFileInput').click();" ondragover="event.preventDefault(); this.style.borderColor='var(--executive-blue)';" ondragleave="this.style.borderColor='#cbd5e1';" ondrop="handleMultiDrop(event, 'editCoverFileInput', 'editCoverPreviewBox', 'editCoverDropContent', 'editImagesGrid', 'editCoverCountBadge');">
              <input type="file" id="editCoverFileInput" name="images[]" multiple accept="image/*" style="display: none;" onchange="handleMultiSelect(this, 'editCoverPreviewBox', 'editCoverDropContent', 'editImagesGrid', 'editCoverCountBadge');">
              
              <div class="app-s-199" id="editCoverPreviewBox">
                <div class="app-s-180">
                  <span class="app-s-181">Ảnh hiện tại của bài viết:</span>
                  <span class="app-s-182"><i class="fa-solid fa-star"></i> Ảnh số 1 là ảnh bìa</span>
                </div>
                <div class="app-s-183" id="editImagesGrid"></div>
                <div class="app-s-184">
                  <span class="app-s-185">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Bấm để tải bộ ảnh mới từ máy tính thay thế (Tối đa 5 ảnh)
                  </span>
                </div>
              </div>

              <div id="editCoverDropContent" style="display: none;">
                <div class="app-s-177">
                  <i class="fa-solid fa-images"></i>
                </div>
                <div class="app-s-178">
                  Nhấn vào đây để chọn tối đa 5 ảnh từ máy tính
                </div>
                <div class="app-s-179">
                  Hỗ trợ JPG, PNG, WEBP, GIF (Tối đa 10MB/ảnh)
                </div>
              </div>
            </div>
          </div>

          <!-- Tóm tắt bài viết -->
          <div class="app-s-23">
            <label class="app-s-168">
              Tóm tắt nội dung (Excerpt) <span class="app-s-25">*</span>
            </label>
            <textarea class="app-s-186" id="editPostExcerpt" name="excerpt" rows="2" required placeholder="Tóm tắt ngắn gọn..."></textarea>
          </div>

          <!-- Nội dung chi tiết -->
          <div class="app-s-23">
            <label class="app-s-168">
              Nội dung chi tiết bài viết
            </label>
            <textarea class="app-s-186" id="editPostContent" name="content" rows="6" placeholder="Nội dung bài viết..."></textarea>
          </div>

          <!-- Gắn liên kết ngoài (External Link) -->
          <div class="app-s-187">
            <div class="app-s-188">
              <i class="fa-solid fa-link app-s-94"></i> Gắn liên kết đính kèm (Báo chí, tài liệu, website tham khảo)
            </div>
            <div class="app-s-189">
              <div>
                <label class="app-s-190">
                  Tên hiển thị liên kết
                </label>
                <input class="app-s-191" type="text" id="editPostLinkTitle" name="external_link_title" placeholder="Ví dụ: Bài báo về tôi, Báo Đầu Tư...">
              </div>
              <div>
                <label class="app-s-190">
                  Đường dẫn liên kết (URL)
                </label>
                <input class="app-s-191" type="text" id="editPostLink" name="external_link" placeholder="Ví dụ: abc-link.com hoặc https://...">
              </div>
            </div>
            <div class="app-s-192">
              Khi nhập liên kết, bài viết ngoài trang chủ sẽ hiển thị một khối xem trước liên kết (Link Preview Card) phong cách doanh nghiệp.
            </div>
          </div>

          <!-- Thiết lập trạng thái & Tiêu điểm -->
          <div class="app-s-193">
            <label class="app-s-194">
              <input class="app-s-195" type="checkbox" id="editPostPublished" name="is_published" value="1">
              Xuất bản công khai
            </label>
            <label class="app-s-194">
              <input class="app-s-195" type="checkbox" id="editPostFeatured" name="is_featured" value="1">
              Đánh dấu bài viết TIÊU ĐIỂM
            </label>
          </div>

        </div>

        <div class="modal-footer app-s-196">
          <button type="button" class="btn btn-light app-s-197" data-bs-dismiss="modal">
            Hủy bỏ
          </button>
          <button type="submit" class="btn btn-primary app-s-198">
            <i class="fa-solid fa-check"></i> Cập nhật thay đổi
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ======================================================================
     MODAL POPUP: XÁC NHẬN XÓA BÀI VIẾT (GIAO DIỆN CHUYÊN NGHIỆP)
     ====================================================================== -->
<div class="modal fade" id="deletePostModal" tabindex="-1" aria-labelledby="deletePostModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered app-s-200">
    <div class="modal-content app-s-201">
      
      <!-- Modal Header -->
      <div class="modal-header app-s-202">
        <div class="app-s-27">
          <div class="app-s-203">
            <i class="fa-solid fa-triangle-exclamation"></i>
          </div>
          <div>
            <h5 class="modal-title app-s-19" id="deletePostModalLabel">
              Xác nhận xóa bài viết
            </h5>
            <p class="app-s-20">
              Thao tác này sẽ gỡ bài viết vĩnh viễn khỏi diễn đàn
            </p>
          </div>
        </div>
        <button type="button" class="btn-close-modal app-s-204" data-bs-dismiss="modal" onclick="closeModal('deletePostModal')" aria-label="Đóng">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <!-- Form Xác nhận Xóa -->
      <form id="deletePostForm" action="" method="POST">
        @csrf
        @method('DELETE')
        <div class="modal-body app-s-22">
          <p class="app-s-205">
            Bạn có chắc chắn muốn xóa bài viết sau?
          </p>

          <div class="app-s-206">
            <div class="app-s-207" id="deletePostTitleTarget"></div>
            <div class="app-s-208" id="deletePostMetaTarget"></div>
          </div>

          <div class="app-s-209">
            <i class="fa-solid fa-circle-exclamation app-s-210"></i>
            <span class="app-s-211">
              Bài viết cùng toàn bộ bình luận liên quan sẽ bị xóa khỏi hệ thống và <strong>không thể hoàn tác</strong>.
            </span>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="modal-footer app-s-212">
          <button type="button" class="btn app-s-213" onclick="closeModal('deletePostModal')" data-bs-dismiss="modal">
            Hủy bỏ
          </button>
          <button type="submit" class="btn app-s-214">
            <i class="fa-solid fa-trash-can"></i> Xác nhận xóa
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/admin.js') }}"></script>
@endpush
