@extends('layouts.app')

@section('title', 'Quản lý bình luận - KẾT NỐI Admin')
@section('breadcrumb', 'WORKSPACE / QUẢN TRỊ NỘI DUNG / BÌNH LUẬN')

@section('content')
<main class="main-content-scroll">
  <!-- TIÊU ĐỀ TRANG -->
  <div class="content-header-row app-s-340">
    <div>
      <h1 class="forum-main-title app-s-341">Quản lý bình luận</h1>
      <p class="forum-subtitle">Theo dõi phản hồi của độc giả, kiểm duyệt và phân loại bình luận đồng bộ từ Database.</p>
    </div>
  </div>

  @if(session('success'))
    <div class="app-s-342">
      <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
    </div>
  @endif

  <!-- 4 THẺ THỐNG KÊ (ĐỒNG BỘ 100% DATABASE) -->
  <div class="app-s-343">
    <!-- 1. Tổng bình luận -->
    <div class="widget-card app-s-252">
      <div class="app-s-344">TỔNG BÌNH LUẬN</div>
      <div class="app-s-345" id="statTotalComments">
        {{ number_format($totalComments ?? 0) }}
      </div>
      <div class="app-s-346">Toàn bộ bài viết</div>
    </div>

    <!-- 2. Bình luận đã thích -->
    <div class="widget-card app-s-347" onclick="filterLikedComments()" title="Bấm để lọc các bình luận đã thích" onmouseover="this.style.borderColor='#fecdd3'; this.style.transform='translateY(-2px)'" onmouseout="this.style.borderColor='var(--border-card)'; this.style.transform='none'">
      <div class="app-s-348">
        <span>BÌNH LUẬN ĐÃ THÍCH</span>
        <i class="fa-solid fa-heart app-s-349"></i>
      </div>
      <div class="app-s-350" id="statLikedComments">
        {{ number_format($likedComments ?? 0) }}
      </div>
      <div class="app-s-351">❤️ Bấm để lọc danh sách</div>
    </div>

    <!-- 3. Chuyên mục thảo luận nhiều nhất -->
    <div class="widget-card app-s-252">
      <div class="app-s-344">CHỦ ĐỀ SÔI NỔI NHẤT</div>
      <div class="app-s-352">
        {{ $topCategoryName ?? 'Chiến lược' }}
      </div>
      <div class="app-s-353">{{ $topCategoryComments ?? 0 }} lượt thảo luận</div>
    </div>

    <!-- 4. Thảo luận mới hôm nay -->
    <div class="widget-card app-s-252">
      <div class="app-s-344">BÌNH LUẬN HÔM NAY</div>
      <div class="app-s-354">
        {{ number_format($todayComments ?? 0) }}
      </div>
      <div class="app-s-355">Cập nhật thời gian thực</div>
    </div>
  </div>

  <!-- BẢNG DANH SÁCH BÌNH LUẬN -->
  <div class="widget-card app-s-356">
    <div class="app-s-357">
      <div>
        <h3 class="app-s-358">Danh sách bình luận của độc giả</h3>
        <p class="app-s-359">Dữ liệu phản hồi được đồng bộ trực tiếp từ Database</p>
      </div>
      <span class="app-s-360" id="totalCommentsCountText" data-total="{{ $comments->total() }}">
        Tổng số: {{ $comments->total() }} bình luận
      </span>
    </div>

    <!-- BỘ LỌC TÌM KIẾM NHANH TRỰC TIẾP -->
    <div class="app-s-361">
      <div class="app-s-362">
        <input class="app-s-363" type="text" id="commentFilterInput" placeholder="Tìm theo nội dung bình luận, tên thành viên hoặc bài viết...">
        <i class="fa-solid fa-magnifying-glass app-s-364"></i>
      </div>

      <!-- BỘ LỌC DANH MỤC THỰC TẾ & BÌNH LUẬN ĐÃ THÍCH -->
      <div class="comment-filter-bar">
        <div class="comment-filter-section">
          <span class="comment-filter-label"><i class="fa-solid fa-tags"></i> Lọc theo danh mục</span>
          <div class="comment-filter-pills">
            <button class="cat-pill active" data-cat="all">Tất cả danh mục</button>
            @if(isset($globalCategories) && count($globalCategories) > 0)
              @foreach($globalCategories as $cat)
                <button class="cat-pill" data-cat="{{ Str::lower($cat->slug) }}" data-name="{{ Str::lower($cat->name) }}">
                  <span style="display: inline-block; width: 7px; height: 7px; border-radius: 50%; background-color: {{ $cat->color ?? '#2563eb' }};"></span>
                  <span>{{ $cat->name }}</span>
                </button>
              @endforeach
            @endif
          </div>
        </div>
        <div class="comment-filter-status-row">
          <button class="cat-pill app-s-366" id="btnFilterLiked" data-cat="liked">
            <i class="fa-solid fa-heart app-s-367"></i>
            <span>Đã thích (<strong id="pillLikedCount">{{ $likedComments }}</strong>)</span>
          </button>
          <a href="{{ request('filter') === 'reported' ? route('admin.comments') : route('admin.comments', ['filter' => 'reported']) }}" class="cat-pill comment-filter-reported {{ request('filter') === 'reported' ? 'active' : '' }}">
            <i class="fa-solid fa-flag app-s-368"></i>
            <span>Bị báo cáo (<strong>{{ $reportedComments ?? 0 }}</strong>)</span>
          </a>
        </div>
      </div>
    </div>

    <!-- BẢNG BÌNH LUẬN THỰC TẾ TỪ DATABASE -->
    <div class="app-s-126">
      <table class="app-s-369" id="commentsManageTable">
        <thead>
          <tr class="app-s-370">
            <th class="app-s-371">THÀNH VIÊN</th>
            <th class="app-s-372">NỘI DUNG BÌNH LUẬN</th>
            <th class="app-s-373">BÀI VIẾT & DANH MỤC</th>
            <th class="app-s-374">THỜI GIAN</th>
            <th class="app-s-375">THAO TÁC</th>
          </tr>
        </thead>
        <tbody id="commentTableBody">
          @forelse($comments as $comment)
          @php
            $cPost = $comment->post;
            $cCatName = $cPost?->categoryItem?->name ?? $cPost?->category ?? 'Chưa phân loại';
            $cCatSlug = $cPost?->categoryItem?->slug ?? Str::slug($cCatName);
          @endphp
          <tr class="comment-row app-s-376" data-category="{{ Str::lower($cCatSlug) }} {{ Str::lower($cCatName) }}" data-is-liked="{{ ($comment->likes_count ?? 0) > 0 ? 'true' : 'false' }}">
            <td class="app-s-377" data-label="Thành viên">
              <div class="app-s-325">{{ $comment->author_name }}</div>
              <div class="app-s-378">{{ $comment->author_email ?: 'Thành viên diễn đàn' }}</div>
            </td>
            <td class="app-s-379 comment-col-content" data-label="Nội dung">
              <div class="comment-text-content app-s-380">
                {{ $comment->content }}
              </div>
              @if($comment->is_reported)
                <div class="app-s-381">
                  <i class="fa-solid fa-flag"></i>
                  <span>Bị báo cáo ({{ $comment->reports_count ?? 1 }}): {{ $comment->report_reason ?: 'Vi phạm' }}</span>
                </div>
              @endif
            </td>
            <td class="app-s-377" data-label="Bài viết">
              @if($cPost)
                <a href="{{ route('post.detail', $cPost->id) }}" target="_blank" style="color: var(--text-title); font-weight: 700; font-size: 0.84rem; text-decoration: none; display: block; line-height: 1.35;">
                  {{ Str::limit($cPost->title, 40) }}
                </a>
                <span class="post-category-badge app-s-382">
                  {{ $cCatName }}
                </span>
              @else
                <span class="app-s-383">Bài viết đã xóa</span>
              @endif
            </td>
            <td class="app-s-384" data-label="Thời gian">
              {{ $comment->created_at->format('d/m/Y') }}<br>
              <span class="app-s-385">{{ $comment->created_at->format('H:i') }}</span>
            </td>
            <td class="app-s-386" data-label="Thao tác">
              <div class="comment-actions-inline">
                <!-- XEM -->
                <button type="button" class="btn-action-view cat-pill" onclick="openViewCommentModal('{{ addslashes($comment->author_name) }}', '{{ addslashes($cPost?->title ?? 'Bài viết') }}', '{{ addslashes($comment->content) }}', '{{ $comment->created_at->format('d/m/Y H:i') }}', '{{ $cPost ? route('post.detail', $cPost->id) : '#' }}')" style="padding: 0.35rem 0.65rem; font-size: 0.78rem; font-weight: 700; cursor: pointer;" title="Xem chi tiết">
                  <i class="fa-regular fa-eye"></i> Xem
                </button>
                <!-- TRẢ LỜI -->
                <button type="button" class="cat-pill"
                  onclick="openReplyCommentModal(this)"
                  data-reply-url="{{ route('admin.comments.reply', $comment->id) }}"
                  data-author="{{ $comment->author_name }}"
                  data-content="{{ Str::limit($comment->content, 160) }}"
                  style="padding: 0.35rem 0.65rem; font-size: 0.78rem; font-weight: 700; cursor: pointer; color: var(--executive-blue); border-color: #bfdbfe; background: #eff6ff;"
                  title="Trả lời bình luận này">
                  <i class="fa-solid fa-reply"></i> Trả lời
                </button>
                <!-- THÍCH / BỎ THÍCH -->
                <button type="button" class="btn-action-like cat-pill {{ ($comment->likes_count ?? 0) > 0 ? 'liked' : '' }}" onclick="toggleCommentLike({{ $comment->id }}, this)" style="padding: 0.35rem 0.65rem; font-size: 0.78rem; font-weight: 700; cursor: pointer; {{ ($comment->likes_count ?? 0) > 0 ? 'color: #e11d48; border-color: #fecdd3; background: #fff1f2;' : 'color: var(--text-muted); background: #ffffff;' }}" title="{{ ($comment->likes_count ?? 0) > 0 ? 'Bỏ thích bình luận' : 'Thích bình luận' }}">
                  <i class="{{ ($comment->likes_count ?? 0) > 0 ? 'fa-solid' : 'fa-regular' }} fa-heart" style="color: #e11d48; margin-right: 2px;"></i>
                  <span class="like-btn-label">{{ ($comment->likes_count ?? 0) > 0 ? 'Đã thích' : 'Thích' }}</span>
                </button>
                <!-- XOÁ: MỞ POPUP MODAL XÁC NHẬN -->
                <button type="button" class="btn-action-delete cat-pill"
                  onclick="openDeleteCommentModal(this)"
                  data-id="{{ $comment->id }}"
                  data-author="{{ $comment->author_name }}"
                  data-post="{{ $cPost?->title ?? 'Bài viết' }}"
                  data-content="{{ Str::limit($comment->content, 120) }}"
                  data-time="{{ $comment->created_at->format('d/m/Y H:i') }}"
                  data-delete-url="{{ route('admin.comments.destroy', $comment->id) }}"
                  style="padding: 0.35rem 0.65rem; font-size: 0.78rem; font-weight: 700; color: #dc2626; border-color: #fecaca; background: none; cursor: pointer;"
                  title="Xóa bình luận">
                  <i class="fa-solid fa-trash-can"></i> Xóa
                </button>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td class="app-s-152" colspan="5">
              <div class="app-s-387">
                <i class="fa-regular fa-comments"></i>
              </div>
              <div class="app-s-388">Chưa có bình luận nào</div>
              <p class="app-s-389">Khi độc giả gửi bình luận trên các bài viết, dữ liệu sẽ tự động xuất hiện tại đây.</p>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- PHÂN TRANG CHUẨN MEDIAN UI -->
    <div class="app-s-390">
      <div class="app-s-2">
        <span>Hiển thị <strong>{{ $comments->firstItem() ?? 0 }} - {{ $comments->lastItem() ?? 0 }}</strong> trên tổng số <strong>{{ $comments->total() }}</strong> phản hồi</span>
      </div>

      @if($comments->hasPages())
      <nav class="app-s-159">
        {{-- Nút Về trang trước --}}
        @if($comments->onFirstPage())
          <span class="app-s-391">
            <i class="fa-solid fa-chevron-left app-s-161"></i> Trước
          </span>
        @else
          <a href="{{ request()->fullUrlWithQuery(['page' => $comments->currentPage() - 1]) }}" style="display: inline-flex; align-items: center; justify-content: center; height: 32px; padding: 0 0.75rem; font-size: 0.8rem; font-weight: 700; color: var(--text-title); background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; text-decoration: none; transition: all 0.2s ease;">
            <i class="fa-solid fa-chevron-left app-s-161"></i> Trước
          </a>
        @endif

        {{-- Các số trang (1, 2, 3...) --}}
        @for($p = 1; $p <= $comments->lastPage(); $p++)
          @if($p == $comments->currentPage())
            <span class="app-s-333">
              {{ $p }}
            </span>
          @else
            <a href="{{ request()->fullUrlWithQuery(['page' => $p]) }}" style="display: inline-flex; align-items: center; justify-content: center; min-width: 32px; height: 32px; padding: 0 0.65rem; font-size: 0.82rem; font-weight: 700; color: var(--text-title); background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; text-decoration: none; transition: all 0.2s ease;">
              {{ $p }}
            </a>
          @endif
        @endfor

        {{-- Nút Sang trang sau --}}
        @if($comments->hasMorePages())
          <a href="{{ request()->fullUrlWithQuery(['page' => $comments->currentPage() + 1]) }}" style="display: inline-flex; align-items: center; justify-content: center; height: 32px; padding: 0 0.75rem; font-size: 0.8rem; font-weight: 700; color: var(--text-title); background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; text-decoration: none; transition: all 0.2s ease;">
            Sau <i class="fa-solid fa-chevron-right app-s-163"></i>
          </a>
        @else
          <span class="app-s-391">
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
<!-- MODAL XEM CHI TIẾT BÌNH LUẬN -->
<div id="viewCommentModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); z-index: 10000; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
  <div class="app-s-392">
    <div class="app-s-393">
      <div>
        <h3 class="app-s-394">Chi tiết phản hồi của độc giả</h3>
        <span class="app-s-378" id="modalCommentTime"></span>
      </div>
      <button class="app-s-395" type="button" onclick="closeViewCommentModal()">&times;</button>
    </div>

    <div class="app-s-230">
      <div class="app-s-396">Người bình luận:</div>
      <div class="app-s-397" id="modalCommentAuthor"></div>
    </div>

    <div class="app-s-230">
      <div class="app-s-396">Bài viết thuộc danh mục:</div>
      <div class="app-s-398" id="modalCommentPost"></div>
    </div>

    <div class="app-s-399">
      <div class="app-s-400">Toàn văn nội dung:</div>
      <p class="app-s-401" id="modalCommentContent"></p>
    </div>

    <div class="app-s-402">
      <a class="app-s-403" id="modalPostLink" href="#" target="_blank">
        <span>Xem bài viết gốc trên diễn đàn</span>
        <i class="fa-solid fa-arrow-up-right-from-square"></i>
      </a>
      <button type="button" onclick="closeViewCommentModal()" class="btn-publish-trigger app-s-404">
        Đóng
      </button>
    </div>
  </div>
</div>

<!-- ======================================================================
     MODAL POPUP: XÁC NHẬN XÓA BÌNH LUẬN (GIAO DIỆN CHUYÊN NGHIỆP)
     ====================================================================== -->
<div class="modal fade" id="deleteCommentModal" tabindex="-1" aria-labelledby="deleteCommentModalLabel" aria-hidden="true" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); z-index: 10000; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
  <div class="modal-dialog modal-dialog-centered app-s-200">
    <div class="modal-content app-s-201">
      
      <!-- Modal Header -->
      <div class="modal-header app-s-202">
        <div class="app-s-27">
          <div class="app-s-203">
            <i class="fa-solid fa-triangle-exclamation"></i>
          </div>
          <div>
            <h5 class="modal-title app-s-19" id="deleteCommentModalLabel">
              Xác nhận xóa bình luận
            </h5>
            <p class="app-s-20">
              Thao tác này sẽ gỡ bình luận khỏi bài viết
            </p>
          </div>
        </div>
        <button type="button" class="btn-close-modal app-s-204" data-bs-dismiss="modal" onclick="closeDeleteCommentModal()" aria-label="Đóng">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <!-- Form Xác nhận Xóa -->
      <form id="deleteCommentForm" action="" method="POST">
        @csrf
        @method('DELETE')
        <div class="modal-body app-s-22">
          <p class="app-s-205">
            Bạn có chắc chắn muốn xóa phản hồi của độc giả <strong class="app-s-25" id="deleteCommentAuthorTarget"></strong>?
          </p>

          <div class="app-s-206">
            <div class="app-s-405">
              <i class="fa-solid fa-newspaper app-s-94"></i>
              <span class="app-s-325" id="deleteCommentPostTarget"></span>
            </div>
            <div class="app-s-406" id="deleteCommentContentTarget"></div>
          </div>

          <div class="app-s-209">
            <i class="fa-solid fa-circle-exclamation app-s-210"></i>
            <span class="app-s-211">
              Bình luận sẽ bị xóa vĩnh viễn khỏi hệ thống và <strong>không thể hoàn tác</strong>.
            </span>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="modal-footer app-s-212">
          <button type="button" class="btn app-s-213" onclick="closeDeleteCommentModal()" data-bs-dismiss="modal">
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

<!-- POPUP MODAL TRẢ LỜI BÌNH LUẬN -->
<div id="replyCommentModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center; padding: 1rem;">
  <div class="app-s-407">
    <div class="app-s-408">
      <div class="app-s-409">
        <i class="fa-solid fa-reply app-s-94"></i>
        <span>Trả lời bình luận</span>
      </div>
      <button class="app-s-410" type="button" onclick="closeReplyCommentModal()">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <form class="app-s-411" id="replyCommentForm" method="POST">
      @csrf
      <div class="app-s-206">
        <div class="app-s-412">
          Bình luận của <span class="app-s-413" id="replyTargetAuthor"></span>:
        </div>
        <div class="app-s-414" id="replyTargetContent"></div>
      </div>

      <div class="app-s-23">
        <label class="app-s-220">
          Nội dung trả lời <span class="app-s-25">*</span>
        </label>
        <textarea class="app-s-415" name="content" id="replyCommentTextarea" rows="4" required placeholder="Nhập phản hồi của bạn..."></textarea>
      </div>

      <div class="app-s-416">
        <button type="button" onclick="closeReplyCommentModal()" class="cat-pill app-s-417">Hủy</button>
        <button class="app-s-418" type="submit">
          <i class="fa-solid fa-paper-plane"></i> Gửi trả lời
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

@if(isset($autoOpenComment) && $autoOpenComment)
<div id="autoOpenCommentData" style="display:none;"
    data-author="{{ $autoOpenComment->author_name }}"
    data-post="{{ $autoOpenComment->post?->title ?? 'Bài viết' }}"
    data-content="{{ $autoOpenComment->content }}"
    data-time="{{ $autoOpenComment->created_at->format('d/m/Y H:i') }}"
    data-url="{{ $autoOpenComment->post ? route('post.detail', $autoOpenComment->post->id) : '#' }}">
</div>
@endif

@push('scripts')
<script src="{{ asset('js/manage-comments.js') }}"></script>
@endpush
