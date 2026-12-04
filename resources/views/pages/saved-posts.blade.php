@extends('layouts.app')

@section('title', 'Bài viết đã lưu - ' . ($siteSettings['site_name'] ?? 'KẾT NỐI'))
@section('breadcrumb', 'TÀI KHOẢN / BÀI VIẾT ĐÃ LƯU')

@section('content')
<main class="main-content-scroll app-s-297">
    <div class="content-header-row app-s-106">
        <div>
            <h1 class="forum-main-title app-s-298">
                <i class="fa-solid fa-bookmark app-s-94"></i>
                <span>Bài viết đã lưu</span>
            </h1>
            <p class="forum-subtitle app-s-108">
                Danh sách các bài viết bạn đã đánh dấu để đọc lại sau.
            </p>
        </div>
        <a href="{{ route('home') }}" class="cat-pill app-s-215">
            <i class="fa-solid fa-arrow-left"></i> Về Trang chủ
        </a>
    </div>

    <div class="app-s-299">
        @forelse($bookmarks as $bm)
            @if($bm->post)
            <div class="widget-card app-s-300">
                <a href="{{ route('post.detail', $bm->post->id) }}" style="width: 140px; height: 95px; border-radius: 8px; overflow: hidden; flex-shrink: 0; border: 1px solid var(--border-light);">
                    <img src="{{ asset($bm->post->cover_image ?: 'assets/images/post-tech-ai.jpg') }}" alt="{{ $bm->post->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                </a>
                <div class="app-s-301">
                    <div class="app-s-302">
                        {{ $bm->post->category ?? 'Chuyên đề' }} &bull; Lưu ngày {{ $bm->created_at ? $bm->created_at->format('d/m/Y') : '' }}
                    </div>
                    <a href="{{ route('post.detail', $bm->post->id) }}" style="text-decoration: none; color: var(--text-title); font-size: 1.05rem; font-weight: 800; display: block; margin-bottom: 0.35rem;">
                        {{ $bm->post->title }}
                    </a>
                    <p class="app-s-303">
                        {{ \Illuminate\Support\Str::limit($bm->post->excerpt, 140) }}
                    </p>
                </div>
                <div class="app-s-694">
                    <a href="{{ route('post.detail', $bm->post->id) }}" style="padding: 0.45rem 0.9rem; border-radius: 6px; background: var(--executive-blue); color: #fff; font-size: 0.8rem; font-weight: 700; text-decoration: none;">Đọc bài</a>
                    <form action="{{ route('post.bookmark', $bm->post->id) }}" method="POST">
                        @csrf
                        <button class="app-s-695" type="submit" title="Bỏ lưu bài viết">
                            <i class="fa-solid fa-trash-can"></i> Bỏ lưu
                        </button>
                    </form>
                </div>
            </div>
            @endif
        @empty
        <div class="widget-card app-s-304">
            <i class="fa-regular fa-bookmark app-s-305"></i>
            <div class="app-s-306">Chưa có bài viết nào được lưu</div>
            <p class="app-s-307">Khi đọc bài viết hay, hãy bấm nút <strong>Lưu bài viết</strong> để xem lại nhanh tại đây.</p>
        </div>
        @endforelse
    </div>

    <div class="app-s-308">
        {{ $bookmarks->links() }}
    </div>
</main>
@endsection
