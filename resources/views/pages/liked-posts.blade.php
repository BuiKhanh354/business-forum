@extends('layouts.app')

@section('title', 'Bài viết đã thích - ' . ($siteSettings['site_name'] ?? 'KẾT NỐI'))
@section('breadcrumb', 'TÀI KHOẢN / BÀI VIẾT ĐÃ THÍCH')

@section('content')
<main class="main-content-scroll app-s-297">
    <div class="content-header-row app-s-106">
        <div>
            <h1 class="forum-main-title app-s-298">
                <i class="fa-solid fa-heart app-s-25"></i>
                <span>Bài viết đã thích</span>
            </h1>
            <p class="forum-subtitle app-s-108">
                Tổng hợp các bài viết bạn đã thả tim trên diễn đàn.
            </p>
        </div>
        <a href="{{ route('home') }}" class="cat-pill app-s-215">
            <i class="fa-solid fa-arrow-left"></i> Về Trang chủ
        </a>
    </div>

    <div class="app-s-299">
        @forelse($likes as $lk)
            @if($lk->post)
            <div class="widget-card app-s-300">
                <a href="{{ route('post.detail', $lk->post->id) }}" style="width: 140px; height: 95px; border-radius: 8px; overflow: hidden; flex-shrink: 0; border: 1px solid var(--border-light);">
                    <img src="{{ asset($lk->post->cover_image ?: 'assets/images/post-tech-ai.jpg') }}" alt="{{ $lk->post->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                </a>
                <div class="app-s-301">
                    <div class="app-s-302">
                        {{ $lk->post->category ?? 'Chuyên đề' }} &bull; Đã thích ngày {{ $lk->created_at ? $lk->created_at->format('d/m/Y') : '' }}
                    </div>
                    <a href="{{ route('post.detail', $lk->post->id) }}" style="text-decoration: none; color: var(--text-title); font-size: 1.05rem; font-weight: 800; display: block; margin-bottom: 0.35rem;">
                        {{ $lk->post->title }}
                    </a>
                    <p class="app-s-303">
                        {{ \Illuminate\Support\Str::limit($lk->post->excerpt, 140) }}
                    </p>
                </div>
                <a href="{{ route('post.detail', $lk->post->id) }}" style="padding: 0.45rem 0.95rem; border-radius: 6px; background: var(--executive-blue); color: #fff; font-size: 0.8rem; font-weight: 700; text-decoration: none; flex-shrink: 0;">Đọc bài</a>
            </div>
            @endif
        @empty
        <div class="widget-card app-s-304">
            <i class="fa-regular fa-heart app-s-305"></i>
            <div class="app-s-306">Chưa có bài viết nào đã thích</div>
            <p class="app-s-307">Khi bạn thả tim bài viết, danh sách sẽ được lưu lại tại đây.</p>
        </div>
        @endforelse
    </div>

    <div class="app-s-308">
        {{ $likes->links() }}
    </div>
</main>
@endsection
