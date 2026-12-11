@extends('layouts.app')

@section('title', (\App\Models\Post::plainText($post->title ?? '') ?: 'Chi tiết bài viết') . ' - KẾT NỐI Business Community')
@section('breadcrumb', 'WORKSPACE / BÀI VIẾT / CHI TIẾT')

@section('content')
<main class="main-content-scroll">
  <div class="pd-s-1">
    <a class="pd-s-2" href="{{ route('home') }}">
      <i class="fa-solid fa-arrow-left"></i> Quay lại Trang chủ
    </a>
  </div>

  @if(session('success'))
    <div class="pd-s-3">
      <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
    </div>
  @endif

  @if(!$post)
    <div class="pd-s-4">
      <h3 class="pd-s-5">Bài viết không tồn tại</h3>
      <p class="pd-s-6">Bài viết này có thể đã bị xóa hoặc tạm ẩn.</p>
      <a href="{{ route('home') }}" class="btn-median-read pd-s-7">Quay lại trang chủ</a>
    </div>
  @else
  <div class="forum-body-grid">

    <!-- CỘT CHI TIẾT BÀI ĐĂNG (ĐỒNG BỘ 100% DATABASE) -->
    <article class="post-card pd-s-8">
      <div class="post-header-author">
        <div class="author-circle-avatar pd-s-9">
          <img src="{{ $authorUser?->avatar_url ?? $currentUser?->avatar_url ?? asset('assets/images/admin-khanh.jpg') }}" alt="{{ $authorUser?->name ?? $currentUser?->name ?? 'Admin' }}" style="width: 100%; height: 100%; object-fit: cover; display: block;" onerror="this.onerror=null; this.src='{{ asset('assets/images/admin-khanh.jpg') }}';">
        </div>
        <div class="author-meta-info">
          <div class="author-name-row">
            <span class="author-name-text">{{ $authorUser?->name ?? $currentUser?->name ?? 'Admin' }}</span>
            <i class="fa-solid fa-circle-check median-verified-check" title="Quản trị viên đã xác minh"></i>
            <span class="badge-role-admin">{{ strtoupper($authorUser?->role_title ?? $currentUser?->role_title ?? 'FOUNDER & ADMIN') }}</span>
          </div>
          <span class="post-time-text">{{ $post->created_at->format('d/m/Y - H:i') }} &bull; {{ $post->reading_time }} phút đọc &bull; Báo cáo & Góc nhìn Quản trị</span>
        </div>
      </div>

      <h1 class="post-main-title pd-s-10">
        {!! \App\Models\Post::sanitizeInlineHtml($post->title) !!}
      </h1>

      @php
        $pCatName = $post->categoryItem?->name ?? $post->category ?? 'Chiến lược kinh doanh';
        $pCatColor = $post->categoryItem?->color ?? '#2563eb';
      @endphp
      <div class="pd-s-1">
        <span class="post-category-badge" style="background-color: rgba(37, 99, 235, 0.08); color: {{ $pCatColor }}; border: 1px solid {{ $pCatColor }}33;">
          {{ mb_strtoupper($pCatName, 'UTF-8') }}
        </span>
      </div>

      @php
        $pImages = $post->all_images;
        $imgCount = count($pImages);
      @endphp

      <!-- Khung ảnh bài viết (Hỗ trợ 1 đến 5 ảnh đa dạng) -->
      @if($imgCount <= 1)
        <div class="post-image-placeholder pd-s-11" onclick="openLightbox('{{ asset($pImages[0] ?? 'assets/images/post-tech-ai.jpg') }}')">
          <img src="{{ asset($pImages[0] ?? 'assets/images/post-tech-ai.jpg') }}" alt="{{ $post->title }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 6px;">
          <span class="img-tag pd-s-12">ẢNH BÀI VIẾT DOANH NGHIỆP</span>
        </div>
      @elseif($imgCount == 2)
        <div class="pd-s-13">
          @foreach($pImages as $pImg)
            <div class="pd-s-14" onclick="openLightbox('{{ asset($pImg) }}')">
              <img src="{{ asset($pImg) }}" alt="{{ $post->title }}" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;">
            </div>
          @endforeach
          <span class="pd-s-15">
            <i class="fa-regular fa-images"></i> 2 ảnh (Bấm để xem lớn)
          </span>
        </div>
      @elseif($imgCount == 3)
        <div class="pd-s-16">
          <div class="pd-s-14" onclick="openLightbox('{{ asset($pImages[0]) }}')">
            <img src="{{ asset($pImages[0]) }}" alt="{{ $post->title }}" style="width: 100%; height: 100%; object-fit: cover;">
          </div>
          <div class="pd-s-17">
            <div class="pd-s-18" onclick="openLightbox('{{ asset($pImages[1]) }}')"><img src="{{ asset($pImages[1]) }}" alt="{{ $post->title }}" style="width: 100%; height: 100%; object-fit: cover;"></div>
            <div class="pd-s-18" onclick="openLightbox('{{ asset($pImages[2]) }}')"><img src="{{ asset($pImages[2]) }}" alt="{{ $post->title }}" style="width: 100%; height: 100%; object-fit: cover;"></div>
          </div>
          <span class="pd-s-15">
            <i class="fa-regular fa-images"></i> 3 ảnh (Bấm để xem lớn)
          </span>
        </div>
      @elseif($imgCount == 4)
        <div class="pd-s-19">
          @foreach($pImages as $pImg)
            <div class="pd-s-20" onclick="openLightbox('{{ asset($pImg) }}')">
              <img src="{{ asset($pImg) }}" alt="{{ $post->title }}" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
          @endforeach
          <span class="pd-s-15">
            <i class="fa-regular fa-images"></i> 4 ảnh (Bấm để xem lớn)
          </span>
        </div>
      @else
        <div class="pd-s-21">
          <div class="pd-s-22">
            <div class="pd-s-23" onclick="openLightbox('{{ asset($pImages[0]) }}')"><img src="{{ asset($pImages[0]) }}" alt="{{ $post->title }}" style="width: 100%; height: 100%; object-fit: cover;"></div>
            <div class="pd-s-23" onclick="openLightbox('{{ asset($pImages[1]) }}')"><img src="{{ asset($pImages[1]) }}" alt="{{ $post->title }}" style="width: 100%; height: 100%; object-fit: cover;"></div>
          </div>
          <div class="pd-s-24">
            <div class="pd-s-23" onclick="openLightbox('{{ asset($pImages[2]) }}')"><img src="{{ asset($pImages[2]) }}" alt="{{ $post->title }}" style="width: 100%; height: 100%; object-fit: cover;"></div>
            <div class="pd-s-23" onclick="openLightbox('{{ asset($pImages[3]) }}')"><img src="{{ asset($pImages[3]) }}" alt="{{ $post->title }}" style="width: 100%; height: 100%; object-fit: cover;"></div>
            <div class="pd-s-23" onclick="openLightbox('{{ asset($pImages[4]) }}')"><img src="{{ asset($pImages[4]) }}" alt="{{ $post->title }}" style="width: 100%; height: 100%; object-fit: cover;"></div>
          </div>
          <span class="pd-s-15">
            <i class="fa-regular fa-images"></i> 5 ảnh (Bấm để xem lớn)
          </span>
        </div>
      @endif

      <!-- Nội dung tóm tắt & chi tiết từ Database -->
      @if($post->excerpt)
      <div class="pd-s-25">
        {{ $post->excerpt }}
      </div>
      @endif

      <div class="post-rich-content pd-s-26">
        @php
          $rawContent = $post->content ?: $post->excerpt;
          $hasHtml = $rawContent !== strip_tags($rawContent);
          $safeHtml = preg_replace('/<(script|iframe|object|embed|style)\b[^>]*>.*?<\/\1>/is', '', $rawContent);
          $safeHtml = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $safeHtml);
        @endphp
        @if($hasHtml)
          {!! $safeHtml !!}
        @else
          {!! nl2br(e($rawContent)) !!}
        @endif
      </div>
<!-- THẺ LINK BÀI BÁO ĐÍNH KÈM THAM KHẢO (CHỈ HIỂN THỊ KHI CÓ LINK THỰC TẾ TRONG DATABASE) -->
      @if(!empty($post->external_link))
      @php
        $rawLink = trim($post->external_link);
        $fullUrl = \Illuminate\Support\Str::startsWith($rawLink, ['http://', 'https://']) ? $rawLink : 'https://' . $rawLink;
        $parsedDomain = parse_url($fullUrl, PHP_URL_HOST) ?? 'link';
        $cleanDomain = preg_replace('/^www\./i', '', strtolower($parsedDomain));
        $favUrl = "https://www.google.com/s2/favicons?domain=" . ($cleanDomain ?: 'example.com') . "&sz=64";
        $linkTitle = !empty($post->external_link_title) ? $post->external_link_title : ($cleanDomain ?: 'Xem liên kết');
      @endphp
      <div class="pd-s-27">
        <div class="pd-s-28">
          <i class="fa-solid fa-link"></i> TÀI LIỆU & BÀI BÁO THAM KHẢO ĐÍNH KÈM:
        </div>
        <div class="attached-preview-box">
          <a href="{{ $fullUrl }}" target="_blank" rel="noopener noreferrer" class="preview-thumb-img-wrap pd-s-29" title="{{ $linkTitle }}">
            @php
              $extArticleImg = $post->external_link_image ?: ($post->external_article_image ?: '');
              $extImgSrc = !empty($extArticleImg) ? (\Illuminate\Support\Str::startsWith($extArticleImg, ['http://', 'https://']) ? $extArticleImg : asset($extArticleImg)) : '';
            @endphp
            @if(!empty($extImgSrc))
              <img src="{{ $extImgSrc }}" alt="{{ $linkTitle }}" onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';">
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
            <a href="{{ $fullUrl }}" target="_blank" rel="noopener noreferrer" class="preview-title-row pd-s-30" title="{{ $linkTitle }}">
              <span class="preview-tab-icon-box pd-s-31">
                <img class="pd-s-32" src="{{ $favUrl }}" alt="Tab Icon" onerror="this.src='https://www.google.com/s2/favicons?domain=example.com&sz=64'">
              </span>
              <span class="preview-title-text pd-s-33">
                {{ $linkTitle }}
              </span>
            </a>
            <div class="preview-desc-row">
              Tài liệu và bài báo tham khảo bên ngoài đính kèm cùng bài viết. Nhấn để đọc bài gốc.
            </div>
            <div class="preview-footer-action pd-s-34">
              <a href="{{ $fullUrl }}" target="_blank" rel="noopener noreferrer" class="btn-read-orig-link">
                Đọc bài gốc <i class="fa-solid fa-arrow-up-right-from-square"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
      @endif

      <!-- THANH TƯƠNG TÁC THÍCH, CHIA SẺ VÀ BÌNH LUẬN TRONG CHI TIẾT BÀI VIẾT -->
      @php
        $isDetailLiked = in_array($post->id, session('liked_posts', []));
      @endphp
      <div class="post-footer-row pd-s-35">
        <div class="pd-s-36">
          <button type="button" class="post-meta-btn like-btn {{ $isDetailLiked ? 'liked' : '' }}" data-post-id="{{ $post->id }}" onclick="togglePostLike({{ $post->id }}, this)" title="Thích bài viết" style="padding: 0.45rem 1rem; font-size: 0.92rem; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 0.45rem;">
            <i class="{{ $isDetailLiked ? 'fa-solid' : 'fa-regular' }} fa-heart" style="{{ $isDetailLiked ? 'color: #ef4444;' : '' }}"></i>
            <span class="likes-count">{{ $post->likes_count ?? 0 }}</span> Thích
          </button>
          <a href="#comments" class="post-meta-btn pd-s-37" title="Bình luận">
            <i class="fa-regular fa-comment"></i>
            <span>{{ $post->comments->count() }}</span> Thảo luận
          </a>
        </div>
        <div class="pd-s-38">
          @auth
          <button type="button" id="btnBookmarkPost" class="post-meta-btn" onclick="togglePostBookmark({{ $post->id }}, this)" title="Lưu bài viết" style="padding: 0.45rem 1rem; font-size: 0.92rem; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 0.45rem; {{ !empty($isBookmarked) ? 'color: var(--executive-blue); border-color: var(--executive-blue); background: #eff6ff;' : '' }}">
            <i class="{{ !empty($isBookmarked) ? 'fa-solid' : 'fa-regular' }} fa-bookmark"></i>
            <span>{{ !empty($isBookmarked) ? 'Đã lưu' : 'Lưu bài viết' }}</span>
          </button>
          @endauth
          <button type="button" class="post-meta-btn pd-s-39" onclick="copyPostShareLink(window.location.href)" title="Chia sẻ bài viết">
            <i class="fa-solid fa-share-nodes"></i> Chia sẻ
          </button>
        </div>
      </div>

      <!-- PHẦN BÌNH LUẬN CỦA THÀNH VIÊN (ĐỒNG BỘ 100% DATABASE) -->
      <section class="pd-s-40" id="comments">
        <h3 class="pd-s-41">
          Bình luận & Thảo luận ({{ $post->comments->count() }})
        </h3>

        <!-- Form gửi bình luận thực tế -->
        @auth
        <form action="{{ route('post.comment', $post->id) }}" method="POST" style="margin-bottom: 1.75rem;">
          @csrf
          <div class="pd-s-42">
            <input type="text" name="author_name" value="{{ auth()->user()->name }}" placeholder="Họ tên của bạn..." style="width: 100%; padding: 0.6rem 0.85rem; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 0.88rem; outline: none;">
          </div>
          <div class="pd-s-42">
            <textarea class="pd-s-43" name="content" rows="3" required placeholder="Viết phản hồi hoặc câu hỏi của bạn cho Ban quản trị..."></textarea>
          </div>
          <div class="pd-s-44">
            <button type="submit" class="btn-publish-trigger pd-s-45">
              <i class="fa-solid fa-paper-plane"></i> Gửi bình luận
            </button>
          </div>
        </form>
        @else
        <div class="comment-login-gate">
          <div class="comment-login-gate-text">
            <i class="fa-solid fa-lock"></i>
            <span>Vui lòng đăng nhập tài khoản để gửi bình luận &amp; thảo luận bài viết.</span>
          </div>
          <div class="comment-login-gate-actions">
            <a href="{{ route('login') }}" class="comment-login-gate-btn">
               Đăng nhập để bình luận
            </a>
            <a href="{{ route('register') }}" class="comment-login-gate-sub">Đăng ký tài khoản</a>
          </div>
        </div>
        @endauth

        <!-- Danh sách bình luận thực tế từ Database -->
        <div class="pd-s-46" id="commentsList">
          @php
            $sessionLikedComments = session('liked_comments', []);
          @endphp
          @forelse($post->comments as $cIndex => $comment)
          @php
            $isCommentLiked = in_array($comment->id, $sessionLikedComments) || (auth()->check() && auth()->user()->isAdmin() && ($comment->is_author_liked ?? false));
            $isAuthorLiked = (bool) ($comment->is_author_liked ?? false);
            $isExtraComment = $cIndex >= 5;
          @endphp
          <div class="comment-item-card {{ $isExtraComment ? 'extra-comment-item' : '' }}" id="comment-item-{{ $comment->id }}" style="{{ $isExtraComment ? 'display: none;' : 'display: flex;' }} gap: 0.75rem; background: var(--bg-subtle); padding: 1rem; border-radius: 8px; border: 1px solid var(--border-light); transition: all 0.2s ease;">
            @if($comment->user)
              <img src="{{ $comment->user->avatar_url }}" alt="{{ $comment->author_name }}" style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover; flex-shrink: 0; border: 1px solid var(--border-card);" onerror="this.onerror=null; this.src='{{ asset('assets/images/admin-khanh.jpg') }}';">
            @else
              <div class="author-circle-avatar pd-s-47">
                {{ mb_strtoupper(mb_substr($comment->author_name, 0, 2, 'UTF-8'), 'UTF-8') }}
              </div>
            @endif
            <div class="pd-s-48">
              <div class="pd-s-49">
                <div class="pd-s-50">
                  <span>{{ $comment->user?->name ?? $comment->author_name }}</span>
                  @if($comment->user?->isAdmin())
                    <span class="pd-s-51">Admin</span>
                  @elseif($comment->user?->isSubadmin())
                    <span class="pd-s-52">Subadmin</span>
                  @endif
                </div>
                <div class="pd-s-53">{{ $comment->created_at->diffForHumans() }}</div>
              </div>
              <p class="pd-s-54">{{ $comment->content }}</p>

              <!-- THANH TƯƠNG TÁC: NÚT THẢ TIM & HUY HIỆU TÁC GIẢ ĐÃ THÍCH -->
              <div class="comment-actions-bar pd-s-55">
                {{-- Nút Thích bình luận --}}
                <button type="button" 
                        class="btn-comment-like {{ $isCommentLiked ? 'liked' : '' }}" 
                        data-comment-id="{{ $comment->id }}"
                        onclick="toggleCommentLikeFront({{ $comment->id }}, this)" 
                        title="{{ $isCommentLiked ? 'Bỏ thích bình luận' : 'Thích bình luận' }}">
                  <i class="{{ $isCommentLiked ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>
                  <span class="comment-like-count">{{ ($comment->likes_count ?? 0) > 0 ? $comment->likes_count : '' }}</span>
                </button>

                {{-- Nút Trả lời bình luận --}}
                @auth
                <button type="button"
                        onclick="toggleReplyForm({{ $comment->id }})"
                        style="background: none; border: none; color: var(--text-muted); font-size: 0.78rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.2rem 0.45rem; border-radius: 4px;">
                  <i class="fa-regular fa-comment-dots"></i> Trả lời
                </button>
                @else
                <a href="{{ route('login') }}" class="comment-reply-login-link">
                  <i class="fa-regular fa-comment-dots"></i> Đăng nhập để trả lời
                </a>
                @endauth

                @if(auth()->check() && $comment->user_id === auth()->id())
                <button type="button"
                        onclick="openEditMyCommentModal(this)"
                        data-comment-id="{{ $comment->id }}"
                        data-content="{{ $comment->content }}"
                        style="background: none; border: none; color: var(--executive-blue); font-size: 0.78rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 0.28rem; padding: 0.2rem 0.45rem; border-radius: 4px;"
                        title="Chỉnh sửa bình luận">
                  <i class="fa-regular fa-pen-to-square"></i> Sửa
                </button>
                <button type="button"
                        onclick="openDeleteMyCommentModal({{ $comment->id }})"
                        style="background: none; border: none; color: #ef4444; font-size: 0.78rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 0.28rem; padding: 0.2rem 0.45rem; border-radius: 4px;"
                        title="Xóa bình luận của bạn">
                  <i class="fa-regular fa-trash-can"></i> Xóa
                </button>
                @elseif(auth()->check())
                <button type="button"
                        onclick="openReportCommentModal({{ $comment->id }}, '{{ addslashes($comment->author_name) }}')"
                        style="background: none; border: none; color: var(--text-muted); font-size: 0.76rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 0.28rem; padding: 0.2rem 0.45rem; border-radius: 4px;"
                        title="Báo cáo bình luận vi phạm">
                  <i class="fa-regular fa-flag"></i> Báo cáo
                </button>
                @endif

                {{-- Huy hiệu Tác giả đã thích --}}
                <div class="author-liked-badge" 
                     id="authorHeartBadge-{{ $comment->id }}" 
                     style="{{ $isAuthorLiked ? 'display: inline-flex;' : 'display: none;' }}" 
                     title="Bình luận này đã được tác giả ({{ $authorUser?->name ?? 'Admin' }}) thả tim">
                  <div class="author-liked-avatar-wrap">
                    <img src="{{ $authorUser?->avatar_url ?? $currentUser?->avatar_url ?? asset('assets/images/admin-khanh.jpg') }}" alt="Tác giả" onerror="this.onerror=null; this.src='{{ asset('assets/images/admin-khanh.jpg') }}';">
                    <i class="fa-solid fa-heart badge-heart-icon"></i>
                  </div>
                  <span>Tác giả đã thích</span>
                </div>
              </div>

              @auth
              <!-- Form Trả lời bình luận (ẩn mặc định) -->
              <form id="replyForm-{{ $comment->id }}" action="{{ route('post.comment', $post->id) }}" method="POST" style="display: none; margin-top: 0.75rem; padding: 0.75rem; background: var(--bg-card); border: 1px solid var(--border-card); border-radius: 8px;">
                @csrf
                <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                <input type="hidden" name="author_name" value="{{ auth()->user()->name }}">
                <textarea name="content" rows="2" required placeholder="Trả lời {{ $comment->author_name }}..." style="width: 100%; padding: 0.55rem 0.75rem; border-radius: 6px; border: 1px solid #cbd5e1; font-family: inherit; font-size: 0.84rem; outline: none; margin-bottom: 0.5rem;"></textarea>
                <div class="pd-s-57">
                  <button type="button" onclick="toggleReplyForm({{ $comment->id }})" style="padding: 0.35rem 0.75rem; font-size: 0.78rem; border: 1px solid #cbd5e1; background: transparent; border-radius: 6px; cursor: pointer; color: var(--text-muted);">Hủy</button>
                  <button class="pd-s-58" type="submit">Gửi trả lời</button>
                </div>
              </form>
              @endauth

              <!-- Danh sách các câu trả lời lồng bên dưới -->
              @if($comment->replies && $comment->replies->count() > 0)
              @php $replyTotal = $comment->replies->count(); @endphp
              @if($replyTotal > 2)
                <div class="replies-toggle-wrap">
                  <button type="button" class="btn-toggle-replies" onclick="toggleCommentReplies({{ $comment->id }}, {{ $replyTotal }}, this)">
                    <i class="fa-solid fa-turn-up fa-rotate-90"></i>
                    <span>Xem {{ $replyTotal }} phản hồi</span>
                  </button>
                </div>
              @endif
              <div class="pd-s-59" id="replies-list-{{ $comment->id }}" style="{{ $replyTotal > 2 ? 'display: none;' : '' }}">
                @foreach($comment->replies as $reply)
                @php
                  $isReplyLiked = in_array($reply->id, $sessionLikedComments) || (auth()->check() && auth()->user()->isAdmin() && ($reply->is_author_liked ?? false));
                  $isReplyAuthorLiked = (bool) ($reply->is_author_liked ?? false);
                @endphp
                <div id="comment-item-{{ $reply->id }}" style="display: flex; gap: 0.6rem; background: var(--bg-card); padding: 0.75rem; border-radius: 8px; border: 1px solid var(--border-light);">
                  @if($reply->user)
                    <img src="{{ $reply->user->avatar_url }}" alt="{{ $reply->author_name }}" style="width: 28px; height: 28px; border-radius: 50%; object-fit: cover; flex-shrink: 0; border: 1px solid var(--border-card);" onerror="this.onerror=null; this.src='{{ asset('assets/images/admin-khanh.jpg') }}';">
                  @else
                    <div class="pd-s-60">
                      {{ mb_strtoupper(mb_substr($reply->author_name, 0, 2, 'UTF-8'), 'UTF-8') }}
                    </div>
                  @endif
                  <div class="pd-s-48">
                    <div class="pd-s-61">
                      <span class="pd-s-62">
                        <span>{{ $reply->user?->name ?? $reply->author_name }}</span>
                        @if($reply->user?->isAdmin())
                          <span class="pd-s-63">Admin</span>
                        @elseif($reply->user?->isSubadmin())
                          <span class="pd-s-64">Subadmin</span>
                        @endif
                      </span>
                      <span class="pd-s-65">{{ $reply->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="pd-s-66">{{ $reply->content }}</p>
                    <div class="pd-s-67">
                      <button type="button"
                              class="btn-comment-like {{ $isReplyLiked ? 'liked' : '' }}"
                              data-comment-id="{{ $reply->id }}"
                              onclick="toggleCommentLikeFront({{ $reply->id }}, this)"
                              title="{{ $isReplyLiked ? 'Bỏ thích' : 'Thích bình luận' }}">
                        <i class="{{ $isReplyLiked ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>
                        <span class="comment-like-count">{{ ($reply->likes_count ?? 0) > 0 ? $reply->likes_count : '' }}</span>
                      </button>
                      @if(auth()->check() && $reply->user_id === auth()->id())
                      <button type="button"
                              onclick="openEditMyCommentModal(this)"
                              data-comment-id="{{ $reply->id }}"
                              data-content="{{ $reply->content }}"
                              style="background: none; border: none; color: var(--executive-blue); font-size: 0.74rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.15rem 0.35rem;"
                              title="Chỉnh sửa trả lời">
                        <i class="fa-regular fa-pen-to-square"></i> Sửa
                      </button>
                      <button type="button"
                              onclick="openDeleteMyCommentModal({{ $reply->id }})"
                              style="background: none; border: none; color: #ef4444; font-size: 0.74rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.15rem 0.35rem;"
                              title="Xóa trả lời của bạn">
                        <i class="fa-regular fa-trash-can"></i> Xóa
                      </button>
                      @elseif(auth()->check())
                      <button type="button"
                              onclick="openReportCommentModal({{ $reply->id }}, '{{ addslashes($reply->author_name) }}')"
                              style="background: none; border: none; color: var(--text-muted); font-size: 0.72rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.15rem 0.35rem;"
                              title="Báo cáo vi phạm">
                        <i class="fa-regular fa-flag"></i> Báo cáo
                      </button>
                      @endif
                      <div class="author-liked-badge"
                           id="authorHeartBadge-{{ $reply->id }}"
                           style="{{ $isReplyAuthorLiked ? 'display: inline-flex;' : 'display: none;' }}"
                           title="Bình luận này đã được tác giả thả tim">
                        <div class="author-liked-avatar-wrap">
                          <img src="{{ $authorUser?->avatar_url ?? $currentUser?->avatar_url ?? asset('assets/images/admin-khanh.jpg') }}" alt="Tác giả" onerror="this.onerror=null; this.src='{{ asset('assets/images/admin-khanh.jpg') }}';">
                          <i class="fa-solid fa-heart badge-heart-icon"></i>
                        </div>
                        <span>Tác giả đã thích</span>
                      </div>
                    </div>
                  </div>
                </div>
                @endforeach
              </div>
              @endif
            </div>
          </div>
          @empty
          <div class="pd-s-68">
            Chưa có bình luận nào cho bài viết này. Hãy là người đầu tiên để lại phản hồi!
          </div>
          @endforelse
        </div>
        @if($post->comments->count() > 5)
        <div class="pd-s-69" id="loadMoreCommentsWrap">
          <button class="pd-s-70" type="button" onclick="loadMoreComments()" id="btnLoadMoreComments">
            <i class="fa-solid fa-angles-down pd-s-71"></i>
            <span>Xem thêm bình luận (<span id="remainingCommentsCount">{{ $post->comments->count() - 5 }}</span>)</span>
          </button>
          <button class="pd-s-70" type="button" onclick="collapseComments()" id="btnCollapseComments" style="display: none;">
            <i class="fa-solid fa-angles-up pd-s-71"></i>
            <span>Thu gọn bình luận</span>
          </button>
        </div>
        @endif
</section>
    </article>

    <!-- SIDEBAR PHẢI (ĐỒNG BỘ 100% DATABASE) -->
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
            <div class="median-stat-val">{{ \App\Models\Post::where('is_published', true)->count() }}</div>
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
        <a href="{{ route('about') }}" class="btn-median-connect pd-s-72">
          <i class="fa-solid fa-user"></i> Khám phá Về tôi
        </a>
      </div>

      <!-- BÀI VIẾT NỔI BẬT KHÁC (DO ADMIN ĐÁNH DẤU is_featured = 1) -->
      @php
        $rightFeatured = $featuredPosts ?? ($trendingPosts ?? []);
      @endphp
      @if(isset($rightFeatured) && count($rightFeatured) > 0)
      <div class="median-trending-card pd-s-73">
        <div class="median-widget-header">
          <div class="median-widget-title">
            <i class="fa-solid fa-heart pd-s-74"></i>
            <span>Bài viết nổi bật</span>
          </div>
          <span class="pd-s-75">Top yêu thích</span>
        </div>
        <div class="median-trending-list">
          @foreach($rightFeatured as $index => $tPost)
          <a href="{{ route('post.detail', $tPost->id) }}" class="median-trending-item">
            <span class="median-rank-num top-{{ $index + 1 }}">0{{ $index + 1 }}</span>
            <div class="median-trending-thumb">
              <img src="{{ asset($tPost->cover_image ?: 'assets/images/post-tech-ai.jpg') }}" alt="{{ $tPost->title }}">
            </div>
            <div class="median-trending-info">
              <div class="median-trending-title">{{ $tPost->title }}</div>
              <div class="median-trending-meta pd-s-76">
                <span class="pd-s-77">
                  <i class="fa-solid fa-heart pd-s-78"></i> {{ number_format($tPost->likes_count ?? 0) }}
                </span>
                <span class="pd-s-79">&bull;</span>
                <span>{{ $tPost->created_at ? $tPost->created_at->format('d/m') : '' }}</span>
              </div>
            </div>
          </a>
          @endforeach
        </div>
      </div>
      @endif


    </aside>

  </div>
  @endif
</main>

<!-- Lightbox xem ảnh kích thước lớn (Fullscreen Zoom) -->
<div id="imageLightboxModal" style="display: none; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.88); z-index: 99999; align-items: center; justify-content: center; backdrop-filter: blur(6px); cursor: pointer;" onclick="this.style.display='none'; document.body.style.overflow=''">
  <div class="pd-s-80" onclick="event.stopPropagation()">
    <img class="pd-s-81" id="lightboxImg" src="" alt="Ảnh kích thước lớn">
    <button class="pd-s-82" type="button" onclick="document.getElementById('imageLightboxModal').style.display='none'; document.body.style.overflow=''">
      <i class="fa-solid fa-xmark"></i>
    </button>
  </div>
</div>
@endsection

@section('modals')
<!-- MODAL XÁC NHẬN XÓA BÌNH LUẬN CỦA TÔI (PHỦ TOÀN MÀN HÌNH) -->
<div id="deleteMyCommentModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; width: 100vw; height: 100vh; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 999999; align-items: center; justify-content: center; padding: 1rem;">
  <div class="pd-s-83">
    <div class="pd-s-84">
      <div class="pd-s-85">
        <i class="fa-regular fa-trash-can"></i>
      </div>
      <h4 class="pd-s-86">Xác nhận xóa bình luận</h4>
      <p class="pd-s-87">Bạn có chắc chắn muốn xóa bình luận này không? Hành động này không thể hoàn tác.</p>
    </div>
    <form class="pd-s-88" id="deleteMyCommentForm" method="POST">
      @csrf
      @method('DELETE')
      <button class="pd-s-89" type="button" onclick="closeDeleteMyCommentModal()">Hủy bỏ</button>
      <button class="pd-s-90" type="submit">Xóa bình luận</button>
    </form>
  </div>
</div>

<!-- MODAL SỬA BÌNH LUẬN CỦA TÔI -->
<div id="editMyCommentModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; width: 100vw; height: 100vh; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 999999; align-items: center; justify-content: center; padding: 1rem;">
  <div class="pd-s-91">
    <div class="pd-s-92">
      <h4 class="pd-s-93"><i class="fa-regular fa-pen-to-square pd-s-71"></i> Chỉnh sửa bình luận</h4>
      <button class="pd-s-94" type="button" onclick="closeEditMyCommentModal()"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <form class="pd-s-95" id="editMyCommentForm" method="POST">
      @csrf
      @method('PATCH')
      <textarea class="pd-s-96" name="content" id="editMyCommentTextarea" rows="4" required></textarea>
      <div class="pd-s-97">
        <button class="pd-s-98" type="button" onclick="closeEditMyCommentModal()">Hủy</button>
        <button class="pd-s-99" type="submit">Lưu thay đổi</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL BÁO CÁO BÌNH LUẬN VI PHẠM -->
<div id="reportCommentModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; width: 100vw; height: 100vh; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 999999; align-items: center; justify-content: center; padding: 1rem;">
  <div class="pd-s-100">
    <div class="pd-s-92">
      <h4 class="pd-s-93"><i class="fa-regular fa-flag pd-s-101"></i> Báo cáo bình luận</h4>
      <button class="pd-s-94" type="button" onclick="closeReportCommentModal()"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <form class="pd-s-95" id="reportCommentForm" method="POST">
      @csrf
      <div class="pd-s-102">Báo cáo bình luận của <strong class="pd-s-103" id="reportTargetAuthor"></strong> đến Ban quản trị:</div>
      <select class="pd-s-104" name="reason" id="reportReasonSelect" onchange="toggleReportCustomReason(this.value)">
        <option value="Spam / Quảng cáo rác">Spam / Quảng cáo rác</option>
        <option value="Ngôn từ thô tục / Xúc phạm">Ngôn từ thô tục / Xúc phạm</option>
        <option value="Thông tin sai sự thật / Lừa đảo">Thông tin sai sự thật / Lừa đảo</option>
        <option value="Khác">Khác (Nhập lý do cụ thể)</option>
      </select>
      <div id="reportCustomReasonWrap" class="report-custom-reason-wrap" style="display: none;">
        <textarea class="pd-s-96" name="custom_reason" id="reportCustomReasonTextarea" rows="3" maxlength="300" placeholder="Nhập nội dung / lý do báo cáo cụ thể..."></textarea>
      </div>
      <div class="pd-s-97">
        <button class="pd-s-98" type="button" onclick="closeReportCommentModal()">Hủy</button>
        <button class="pd-s-105" type="submit">Gửi báo cáo</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/post-detail.js') }}"></script>
@endpush
