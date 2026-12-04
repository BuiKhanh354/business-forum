@extends('layouts.app')

@section('title', ($post ? 'Chỉnh sửa bài viết' : 'Tạo bài viết mới') . ' - ' . ($siteSettings['site_name'] ?? 'KẾT NỐI'))
@section('breadcrumb', 'WORKSPACE / QUẢN LÝ BÀI VIẾT / ' . ($post ? 'CHỈNH SỬA' : 'TẠO MỚI'))

@section('content')
<main class="main-content-scroll">
    <div class="content-header-row app-s-106">
        <div>
            <h1 class="forum-main-title app-s-107">
                {{ $post ? 'Chỉnh sửa bài viết' : 'Soạn thảo bài viết mới' }}
            </h1>
            <p class="forum-subtitle app-s-108">
                Trình soạn thảo chuyên nghiệp CKEditor hỗ trợ định dạng văn bản, bảng biểu, trích dẫn và chèn ảnh trực tiếp.
            </p>
        </div>
        <a href="{{ route('admin.posts') }}" class="cat-pill app-s-215">
            <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách
        </a>
    </div>

    @if($errors->any())
        <div class="app-s-507">
            <i class="fa-solid fa-circle-exclamation"></i> {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ $post ? route('admin.posts.update', $post->id) : route('admin.posts.store') }}" method="POST" enctype="multipart/form-data" id="postEditorForm" data-upload-url="{{ route('admin.ckeditor.upload') }}" data-fonts='@json(array_merge(['default'], \App\Models\Post::availableFonts()))'>
        @csrf
        @if($post)
            @method('PUT')
        @endif

        <div class="app-s-611">
            <!-- CỘT TRÁI: TIÊU ĐỀ, TÓM TẮT & CKEDITOR -->
            <div class="widget-card app-s-22">
                <div class="ck-title-wrap app-s-23">
                    <label class="app-s-612">
                        Tiêu đề bài viết (CKEditor) <span class="app-s-25">*</span>
                    </label>
                    <textarea name="title" id="ckeditorTitle" rows="2">{{ old('title', $post->title ?? '') }}</textarea>
                </div>

                <div class="ck-excerpt-wrap app-s-23">
                    <label class="app-s-612">
                        Tóm tắt nội dung (CKEditor) <span class="app-s-25">*</span>
                    </label>
                    <textarea name="excerpt" id="ckeditorExcerpt" rows="3">{{ old('excerpt', $post->excerpt ?? '') }}</textarea>
                </div>

                <div>
                    <label class="app-s-612">
                        Nội dung chi tiết bài viết (CKEditor)
                    </label>
                    <textarea name="content" id="ckeditorContent" rows="14">{{ old('content', $post->content ?? '') }}</textarea>
                </div>
            </div>

            <!-- CỘT PHẢI: THIẾT LẬP XUẤT BẢN, CHUYÊN MỤC, ẢNH BÌA & LINK -->
            <div class="app-s-613">
                <div class="widget-card app-s-411">
                    <div class="app-s-614">
                        Xuất bản &amp; Phân loại
                    </div>

                    <div class="app-s-230">
                        <label class="app-s-220">Chuyên mục</label>
                        <select class="app-s-615" name="category_id">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ (old('category_id', $post->category_id ?? '') == $cat->id) ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="app-s-230">
                        <label class="app-s-220">Thời gian đọc (phút)</label>
                        <input type="number" name="reading_time" min="1" max="120" value="{{ old('reading_time', $post->reading_time ?? 5) }}" style="width: 100%; padding: 0.6rem 0.85rem; border: 1px solid var(--border-card); border-radius: 6px; font-size: 0.86rem; background: var(--bg-subtle); color: var(--text-title); outline: none;">
                    </div>

                    <div class="app-s-616">
                        <label class="app-s-617">
                            <input type="checkbox" name="is_published" value="1" {{ old('is_published', $post ? $post->is_published : true) ? 'checked' : '' }} style="width: 16px; height: 16px; accent-color: var(--executive-blue);">
                            <span>Xuất bản công khai</span>
                        </label>
                        <label class="app-s-617">
                            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $post->is_featured ?? false) ? 'checked' : '' }} style="width: 16px; height: 16px; accent-color: var(--executive-blue);">
                            <span>Đánh dấu bài viết nổi bật</span>
                        </label>
                        <label class="app-s-617">
                            <input type="checkbox" name="is_pinned" value="1" {{ old('is_pinned', $post->is_pinned ?? false) ? 'checked' : '' }} style="width: 16px; height: 16px; accent-color: #d97706;">
                            <span>Ghim bài viết lên đầu Trang chủ</span>
                        </label>
                    </div>

                    <button class="app-s-618" type="submit">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>{{ $post ? 'Lưu thay đổi' : 'Đăng bài viết' }}</span>
                    </button>
                </div>

                <div class="widget-card app-s-411">
                    <div class="app-s-619">Ảnh bìa bài viết (tối đa 5 ảnh)</div>
                    @if($post && count($post->all_images) > 0)
                        <div class="app-s-620">
                            @foreach($post->all_images as $img)
                                <img class="app-s-621" src="{{ asset($img) }}" alt="Ảnh hiện tại">
                            @endforeach
                        </div>
                        <p class="app-s-622">Chọn ảnh mới bên dưới nếu muốn thay bộ ảnh hiện tại.</p>
                    @endif
                    <input class="app-s-623" type="file" name="images[]" multiple accept="image/*">
                </div>

                <div class="widget-card app-s-411">
                    <div class="app-s-619">Liên kết bài báo ngoài (tùy chọn)</div>
                    <div class="app-s-624">
                        <label class="app-s-625">URL bài viết nguồn</label>
                        <input type="url" name="external_link" value="{{ old('external_link', $post->external_link ?? '') }}" placeholder="https://vnexpress.net/..." style="width: 100%; padding: 0.55rem 0.75rem; border: 1px solid var(--border-card); border-radius: 6px; font-size: 0.84rem; background: var(--bg-subtle); color: var(--text-title); outline: none;">
                    </div>
                    <div>
                        <label class="app-s-625">Tiêu đề liên kết</label>
                        <input type="text" name="external_link_title" value="{{ old('external_link_title', $post->external_link_title ?? '') }}" placeholder="Ví dụ: Xem bài gốc trên VnExpress" style="width: 100%; padding: 0.55rem 0.75rem; border: 1px solid var(--border-card); border-radius: 6px; font-size: 0.84rem; background: var(--bg-subtle); color: var(--text-title); outline: none;">
                    </div>
                </div>
            </div>
        </div>
    </form>
</main>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/super-build/ckeditor.js"></script>
<script src="{{ asset('js/post-editor.js') }}?v={{ filemtime(public_path('js/post-editor.js')) }}"></script>
@endpush
