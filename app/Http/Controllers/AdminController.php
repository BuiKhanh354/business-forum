<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Proposal;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Quản lý bài viết: Thống kê + Lọc tìm kiếm + Bảng danh sách bài viết
     */
    public function posts(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status'); // 'published', 'draft'
        $categoryId = $request->input('category_id');

        $query = Post::with(['categoryItem', 'author'])->withCount('comments')->orderBy('id', 'desc');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('excerpt', 'LIKE', "%{$search}%")
                  ->orWhere('category', 'LIKE', "%{$search}%");
            });
        }

        if ($status === 'published') {
            $query->where('is_published', true);
        } elseif ($status === 'draft') {
            $query->where('is_published', false);
        }

        if (!empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        $posts = $query->paginate(30)->withQueryString();

        $totalPosts = Post::count();
        $totalComments = Comment::count();
        $totalDrafts = Post::where('is_published', false)->count();
        $totalPublished = Post::where('is_published', true)->count();
        $categories = Category::orderBy('name', 'asc')->get();

        return view('pages.admin', compact(
            'posts',
            'totalPosts',
            'totalComments',
            'totalDrafts',
            'totalPublished',
            'categories',
            'search',
            'status',
            'categoryId'
        ));
    }

    /**
     * Trang tạo bài viết mới (dùng CKEditor)
     */
    public function createPost()
    {
        $categories = Category::orderBy('id', 'asc')->get();
        $post = null;
        return view('pages.post-editor', compact('categories', 'post'));
    }

    /**
     * Trang chỉnh sửa bài viết (dùng CKEditor)
     */
    public function editPost($id)
    {
        $post = Post::findOrFail($id);
        $categories = Category::orderBy('id', 'asc')->get();
        return view('pages.post-editor', compact('categories', 'post'));
    }

    /**
     * Upload ảnh trực tiếp từ trình soạn thảo CKEditor 5
     */
    public function uploadEditorImage(Request $request)
    {
        $request->validate([
            'upload' => 'required|file|image|mimes:jpeg,png,jpg,webp,gif|max:10240',
        ]);

        $file = $request->file('upload');
        $destinationPath = public_path('uploads/editor');
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $file->move($destinationPath, $fileName);

        return response()->json([
            'url' => asset('uploads/editor/' . $fileName),
        ]);
    }

    /**
     * Tạo bài viết mới
     */
    public function storePost(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:5000',
            'title_font' => 'nullable|string|max:120',
            'category_id' => 'nullable|exists:categories,id',
            'excerpt' => 'nullable|string',
            'excerpt_font' => 'nullable|string|max:120',
            'content' => 'nullable|string',
            'images' => 'nullable|array|max:5',
            'images.*' => 'nullable|file|image|mimes:jpeg,png,jpg,webp,gif,svg|max:10240',
            'cover_image' => 'nullable|file|image|mimes:jpeg,png,jpg,webp,gif,svg|max:10240',
            'external_link' => 'nullable|string|max:500',
            'external_link_title' => 'nullable|string|max:255',
            'reading_time' => 'nullable|integer',
            'is_published' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
        ]);

        $title = Post::sanitizeInlineHtml($request->input('title'));
        $plainTitle = Post::plainText($title);
        if ($plainTitle === '') {
            return back()->withInput()->withErrors(['title' => 'Tiêu đề bài viết không được để trống.']);
        }
        $slug = Str::slug($plainTitle);
        $count = Post::where('slug', 'LIKE', "{$slug}%")->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        $categoryName = null;
        if ($request->filled('category_id')) {
            $cat = Category::find($request->input('category_id'));
            if ($cat) $categoryName = $cat->name;
        }

        // Xử lý upload tối đa 5 ảnh từ máy tính
        $uploadedImages = [];
        $destinationPath = public_path('uploads/posts');
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        if ($request->hasFile('images')) {
            $files = $request->file('images');
            foreach (array_slice($files, 0, 5) as $file) {
                if ($file && $file->isValid()) {
                    $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                    $file->move($destinationPath, $fileName);
                    $uploadedImages[] = 'uploads/posts/' . $fileName;
                }
            }
        } elseif ($request->hasFile('cover_image') && $request->file('cover_image')->isValid()) {
            $file = $request->file('cover_image');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($destinationPath, $fileName);
            $uploadedImages[] = 'uploads/posts/' . $fileName;
        }

        $coverImagePath = count($uploadedImages) > 0 ? $uploadedImages[0] : 'assets/images/post-tech-ai.jpg';
        $galleryImages = count($uploadedImages) > 0 ? $uploadedImages : [$coverImagePath];

        Post::create([
            'user_id' => Auth::id(),
            'title' => $title,
            'title_font' => $request->input('title_font') ?: null,
            'slug' => $slug,
            'category_id' => $request->input('category_id'),
            'category' => $categoryName ?? 'Chiến lược kinh doanh',
            'excerpt' => $request->input('excerpt'),
            'excerpt_font' => $request->input('excerpt_font') ?: null,
            'content' => $request->input('content'),
            'cover_image' => $coverImagePath,
            'gallery_images' => $galleryImages,
            'external_link' => $request->input('external_link'),
            'external_link_title' => $request->input('external_link_title'),
            'external_link_image' => $request->filled('external_link') ? Post::fetchOgImage($request->input('external_link')) : null,
            'reading_time' => $request->input('reading_time', 5) ?: 5,
            'views_count' => 0,
            'likes_count' => 0,
            'is_published' => $request->has('is_published') ? (bool)$request->input('is_published') : true,
            'is_featured' => $request->has('is_featured') ? (bool)$request->input('is_featured') : false,
            'is_pinned' => $request->has('is_pinned') ? (bool)$request->input('is_pinned') : false,
        ]);

        return redirect()->route('admin.posts')->with('success', 'Đã tạo bài viết "' . $plainTitle . '" thành công với ' . count($galleryImages) . ' ảnh!');
    }

    /**
     * Cập nhật bài viết
     */
    public function updatePost(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:5000',
            'title_font' => 'nullable|string|max:120',
            'category_id' => 'nullable|exists:categories,id',
            'excerpt' => 'nullable|string',
            'excerpt_font' => 'nullable|string|max:120',
            'content' => 'nullable|string',
            'images' => 'nullable|array|max:5',
            'images.*' => 'nullable|file|image|mimes:jpeg,png,jpg,webp,gif,svg|max:10240',
            'cover_image' => 'nullable|file|image|mimes:jpeg,png,jpg,webp,gif,svg|max:10240',
            'external_link' => 'nullable|string|max:500',
            'external_link_title' => 'nullable|string|max:255',
            'reading_time' => 'nullable|integer',
            'is_published' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
        ]);

        $title = Post::sanitizeInlineHtml($request->input('title'));
        $plainTitle = Post::plainText($title);
        if ($plainTitle === '') {
            return back()->withInput()->withErrors(['title' => 'Tiêu đề bài viết không được để trống.']);
        }
        if ($plainTitle !== Post::plainText($post->title)) {
            $slug = Str::slug($plainTitle);
            $count = Post::where('slug', 'LIKE', "{$slug}%")->where('id', '!=', $id)->count();
            if ($count > 0) {
                $slug .= '-' . ($count + 1);
            }
            $post->slug = $slug;
        }

        $categoryName = $post->category;
        if ($request->filled('category_id')) {
            $cat = Category::find($request->input('category_id'));
            if ($cat) $categoryName = $cat->name;
        }

        // Xử lý upload ảnh mới (nếu người dùng có chọn tải ảnh mới)
        $destinationPath = public_path('uploads/posts');
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $coverImagePath = $post->cover_image;
        $galleryImages = $post->gallery_images ?? ($post->cover_image ? [$post->cover_image] : []);

        if ($request->hasFile('images')) {
            $files = $request->file('images');
            $newImages = [];
            foreach (array_slice($files, 0, 5) as $file) {
                if ($file && $file->isValid()) {
                    $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                    $file->move($destinationPath, $fileName);
                    $newImages[] = 'uploads/posts/' . $fileName;
                }
            }
            if (count($newImages) > 0) {
                $galleryImages = $newImages;
                $coverImagePath = $newImages[0];
            }
        } elseif ($request->hasFile('cover_image') && $request->file('cover_image')->isValid()) {
            $file = $request->file('cover_image');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($destinationPath, $fileName);
            $coverImagePath = 'uploads/posts/' . $fileName;
            $galleryImages = [$coverImagePath];
        }

        $post->update([
            'title' => $title,
            'title_font' => $request->input('title_font') ?: null,
            'category_id' => $request->input('category_id'),
            'category' => $categoryName,
            'excerpt' => $request->input('excerpt'),
            'excerpt_font' => $request->input('excerpt_font') ?: null,
            'content' => $request->input('content'),
            'cover_image' => $coverImagePath,
            'gallery_images' => $galleryImages,
            'external_link' => $request->input('external_link'),
            'external_link_title' => $request->input('external_link_title'),
            'external_link_image' => $request->filled('external_link') ? Post::fetchOgImage($request->input('external_link')) : null,
            'reading_time' => $request->input('reading_time', $post->reading_time) ?: 5,
            'is_published' => $request->has('is_published') ? (bool)$request->input('is_published') : false,
            'is_featured' => $request->has('is_featured') ? (bool)$request->input('is_featured') : false,
            'is_pinned' => $request->has('is_pinned') ? (bool)$request->input('is_pinned') : false,
        ]);

        return redirect()->route('admin.posts')->with('success', 'Đã cập nhật bài viết "' . $plainTitle . '" thành công!');
    }

    /**
     * Đổi nhanh trạng thái Xuất bản / Bản nháp
     */
    public function togglePostStatus(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        $post->is_published = !$post->is_published;
        $post->save();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success'        => true,
                'is_published'   => (bool) $post->is_published,
                'totalPosts'     => Post::count(),
                'totalPublished' => Post::where('is_published', true)->count(),
                'totalDrafts'    => Post::where('is_published', false)->count(),
            ]);
        }

        $statusText = $post->is_published ? 'Đã xuất bản' : 'Đã chuyển thành bản nháp';
        return redirect()->route('admin.posts')->with('success', 'Bài viết "' . $post->title . '" ' . $statusText . '!');
    }

    /**
     * Ghim hoặc bỏ ghim bài viết lên đầu Trang chủ
     */
    public function togglePostPin(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        $post->is_pinned = !$post->is_pinned;
        $post->save();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success'   => true,
                'is_pinned' => (bool) $post->is_pinned,
            ]);
        }

        $pinText = $post->is_pinned ? 'đã được ghim lên đầu Trang chủ' : 'đã bỏ ghim';
        return redirect()->route('admin.posts')->with('success', 'Bài viết "' . $post->title . '" ' . $pinText . '!');
    }

    /**
     * Xóa bài viết
     */
    public function destroyPost($id)
    {
        $post = Post::findOrFail($id);
        $title = $post->title;
        
        // Xóa các bình luận liên quan đến bài viết
        $post->comments()->delete();
        $post->delete();

        return redirect()->route('admin.posts')->with('success', 'Đã xóa bài viết "' . $title . '" thành công!');
    }

    /**
     * Quản lý bình luận
     */
    public function comments(Request $request)
    {
        $query = Comment::with(['post.categoryItem'])->orderBy('id', 'desc');

        if ($request->input('filter') === 'liked') {
            $query->where('likes_count', '>', 0);
        } elseif ($request->input('filter') === 'reported') {
            $query->where('is_reported', true);
        }

        $comments = $query->paginate(15)->withQueryString();
        $totalComments = Comment::count();
        $likedComments = Comment::where('likes_count', '>', 0)->count();
        $reportedComments = Comment::where('is_reported', true)->count();
        $todayComments = Comment::whereDate('created_at', today())->count();

        // Chuyên mục có nhiều bình luận nhất
        $topCategory = Category::withCount(['posts as comments_count' => function ($q) {
            $q->join('comments', 'posts.id', '=', 'comments.post_id');
        }])->orderBy('comments_count', 'desc')->first();

        $topCategoryName = $topCategory?->name ?? 'Chiến lược';
        $topCategoryComments = $topCategory?->comments_count ?? 0;

        // Tự động mở modal chi tiết bình luận khi chuyển từ thông báo sang
        $autoOpenComment = null;
        if ($request->filled('comment_id')) {
            $autoOpenComment = Comment::with(['post'])->find($request->input('comment_id'));
            if ($autoOpenComment && !$autoOpenComment->is_read) {
                $autoOpenComment->is_read = true;
                $autoOpenComment->save();
            }
        }

        return view('pages.manage-comments', compact(
            'comments',
            'totalComments',
            'likedComments',
            'reportedComments',
            'todayComments',
            'topCategoryName',
            'topCategoryComments',
            'autoOpenComment'
        ));
    }

    /**
     * Thích / Bỏ thích bình luận (Admin toggle like)
     */
    /**
     * Admin / Subadmin trả lời trực tiếp một bình luận từ trang Quản lý bình luận
     */
    public function replyComment(Request $request, $id)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ], [
            'content.required' => 'Vui lòng nhập nội dung trả lời.',
        ]);

        $parent = Comment::findOrFail($id);
        $targetParentId = $parent->parent_id ?: $parent->id;
        $user = Auth::user();

        $reply = Comment::create([
            'post_id'      => $parent->post_id,
            'parent_id'    => $targetParentId,
            'user_id'      => $user?->id,
            'author_name'  => $user ? $user->name : 'Ban Quản trị',
            'author_email' => $user?->email,
            'content'      => trim($request->input('content')),
            'status'       => 'approved',
            'is_read'      => true,
            'likes_count'  => 0,
        ]);

        if ($parent->user_id && $parent->user_id !== $user?->id) {
            \App\Models\UserNotification::create([
                'user_id' => $parent->user_id,
                'actor_name' => $user ? $user->name : 'Ban Quản trị',
                'type' => 'comment_reply',
                'post_id' => $parent->post_id,
                'comment_id' => $reply->id,
                'message' => 'đã trả lời bình luận của bạn: "' . Str::limit($reply->content, 70) . '"',
            ]);
        }

        return redirect()->back()->with('success', 'Đã gửi câu trả lời cho "' . $parent->author_name . '" thành công!');
    }

    public function toggleCommentLike($id)
    {
        $comment = Comment::findOrFail($id);
        $isAdmin = Auth::user()?->isAdmin() ?? false;

        if ($isAdmin) {
            if ($comment->is_author_liked) {
                $comment->is_author_liked = false;
                $comment->likes_count = max(0, (int) $comment->likes_count - 1);
                $isLikedNow = false;
            } else {
                $comment->is_author_liked = true;
                $comment->likes_count = (int) $comment->likes_count + 1;
                $isLikedNow = true;
            }
        } else {
            $likedComments = session()->get('liked_comments', []);
            if (in_array($comment->id, $likedComments)) {
                $comment->likes_count = max(0, (int) $comment->likes_count - 1);
                $likedComments = array_values(array_diff($likedComments, [$comment->id]));
                $isLikedNow = false;
            } else {
                $comment->likes_count = (int) $comment->likes_count + 1;
                $likedComments[] = $comment->id;
                $isLikedNow = true;
            }
            session()->put('liked_comments', $likedComments);
        }
        $comment->save();

        if ($isLikedNow && $comment->user_id && $comment->user_id !== Auth::id()) {
            $actorName = Auth::check()
                ? (Auth::user()->name . ($isAdmin ? ' (Tác giả)' : ''))
                : 'Ban Quản trị';
            \App\Models\UserNotification::create([
                'user_id' => $comment->user_id,
                'actor_name' => $actorName,
                'type' => 'comment_like',
                'post_id' => $comment->post_id,
                'comment_id' => $comment->id,
                'message' => 'đã thả tim bình luận của bạn: "' . Str::limit($comment->content, 60) . '"',
            ]);
        }

        $totalLiked = Comment::where('likes_count', '>', 0)->count();

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'is_liked' => $isLikedNow,
                'likes_count' => $comment->likes_count,
                'total_liked' => $totalLiked,
            ]);
        }

        return redirect()->back()->with('success', $isLikedNow ? 'Đã thích bình luận!' : 'Đã bỏ thích bình luận.');
    }

    /**
     * Xóa bình luận
     */
    public function destroyComment($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();

        return redirect()->route('admin.comments')->with('success', 'Đã xóa bình luận thành công!');
    }

    /**
     * Cài đặt giao diện & theme toàn trang
     */
    public function theme()
    {
        $settings = Setting::getAllSettings();

        // 1. Lịch sử ảnh bìa Desktop
        $defaultDeskHistory = [
            'assets/images/cover-banner.jpg',
            'assets/images/cover-boardroom.jpg',
            'assets/images/cover-night-skyline.jpg',
            'assets/images/post-tech-ai.jpg'
        ];
        $rawDeskHistory = json_decode($settings['cover_desktop_history'] ?? '[]', true);
        if (!is_array($rawDeskHistory) || count($rawDeskHistory) === 0) {
            $rawDeskHistory = $defaultDeskHistory;
        }
        $currentDesk = $settings['cover_desktop'] ?? 'assets/images/cover-banner.jpg';
        $coverDesktopHistory = array_values(array_filter($rawDeskHistory, function($img) use ($currentDesk) {
            return $img !== $currentDesk;
        }));

        // 2. Lịch sử ảnh bìa Mobile
        $defaultMobHistory = [
            'assets/images/cover-night-skyline.jpg',
            'assets/images/cover-banner.jpg',
            'assets/images/cover-boardroom.jpg',
            'assets/images/post-tech-ai.jpg'
        ];
        $rawMobHistory = json_decode($settings['cover_mobile_history'] ?? '[]', true);
        if (!is_array($rawMobHistory) || count($rawMobHistory) === 0) {
            $rawMobHistory = $defaultMobHistory;
        }
        $currentMob = $settings['cover_mobile'] ?? 'assets/images/cover-night-skyline.jpg';
        $coverMobileHistory = array_values(array_filter($rawMobHistory, function($img) use ($currentMob) {
            return $img !== $currentMob;
        }));

        return view('pages.theme-settings', compact('settings', 'coverDesktopHistory', 'coverMobileHistory'));
    }

    /**
     * Cập nhật cài đặt giao diện toàn trang
     */
    public function updateTheme(Request $request)
    {
        $request->validate([
            'site_favicon'          => 'nullable|mimes:ico,png,jpg,svg|max:2048',
            'cover_desktop_file'    => 'nullable|image|max:10240',
            'cover_mobile_file'     => 'nullable|image|max:10240',
        ]);

        $uploadDir = public_path('uploads/theme');
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Xử lý upload Favicon
        if ($request->hasFile('site_favicon')) {
            $faviconFile = $request->file('site_favicon');
            $favName = 'favicon_' . time() . '_' . Str::random(6) . '.' . $faviconFile->getClientOriginalExtension();
            $faviconFile->move($uploadDir, $favName);
            Setting::set('site_favicon', 'uploads/theme/' . $favName, 'branding');
        }

        // Xử lý upload Cover Desktop & Lưu lịch sử ảnh cũ
        $oldDeskCover = Setting::get('cover_desktop', 'assets/images/cover-banner.jpg');
        $newDeskCover = null;

        if ($request->hasFile('cover_desktop_file')) {
            $coverDeskFile = $request->file('cover_desktop_file');
            $coverDeskName = 'cover_desk_' . time() . '_' . Str::random(6) . '.' . $coverDeskFile->getClientOriginalExtension();
            $coverDeskFile->move($uploadDir, $coverDeskName);
            $newDeskCover = 'uploads/theme/' . $coverDeskName;
            Setting::set('cover_desktop', $newDeskCover, 'cover');
        } elseif ($request->filled('cover_desktop')) {
            $newDeskCover = $request->input('cover_desktop');
            Setting::set('cover_desktop', $newDeskCover, 'cover');
        }

        if ($oldDeskCover && $newDeskCover && $oldDeskCover !== $newDeskCover) {
            $defaultDeskHistory = [
                'assets/images/cover-banner.jpg',
                'assets/images/cover-boardroom.jpg',
                'assets/images/cover-night-skyline.jpg',
                'assets/images/post-tech-ai.jpg'
            ];
            $deskHistory = json_decode(Setting::get('cover_desktop_history', '[]'), true);
            if (!is_array($deskHistory) || count($deskHistory) === 0) {
                $deskHistory = $defaultDeskHistory;
            }
            array_unshift($deskHistory, $oldDeskCover);
            $deskHistory = array_values(array_unique(array_filter($deskHistory)));
            $deskHistory = array_slice($deskHistory, 0, 8);
            Setting::set('cover_desktop_history', json_encode($deskHistory), 'cover');
        }

        // Xử lý upload Cover Mobile & Lưu lịch sử ảnh cũ
        $oldMobCover = Setting::get('cover_mobile', 'assets/images/cover-night-skyline.jpg');
        $newMobCover = null;

        if ($request->hasFile('cover_mobile_file')) {
            $coverMobFile = $request->file('cover_mobile_file');
            $coverMobName = 'cover_mob_' . time() . '_' . Str::random(6) . '.' . $coverMobFile->getClientOriginalExtension();
            $coverMobFile->move($uploadDir, $coverMobName);
            $newMobCover = 'uploads/theme/' . $coverMobName;
            Setting::set('cover_mobile', $newMobCover, 'cover');
        } elseif ($request->filled('cover_mobile')) {
            $newMobCover = $request->input('cover_mobile');
            Setting::set('cover_mobile', $newMobCover, 'cover');
        }

        if ($oldMobCover && $newMobCover && $oldMobCover !== $newMobCover) {
            $defaultMobHistory = [
                'assets/images/cover-night-skyline.jpg',
                'assets/images/cover-banner.jpg',
                'assets/images/cover-boardroom.jpg',
                'assets/images/post-tech-ai.jpg'
            ];
            $mobHistory = json_decode(Setting::get('cover_mobile_history', '[]'), true);
            if (!is_array($mobHistory) || count($mobHistory) === 0) {
                $mobHistory = $defaultMobHistory;
            }
            array_unshift($mobHistory, $oldMobCover);
            $mobHistory = array_values(array_unique(array_filter($mobHistory)));
            $mobHistory = array_slice($mobHistory, 0, 8);
            Setting::set('cover_mobile_history', json_encode($mobHistory), 'cover');
        }

        // Danh sách các fields cần lưu
        $fields = [
            'site_name'             => 'branding',
            'brand_name'            => 'branding',
            'theme_mode'            => 'appearance',
            'theme_preset'          => 'appearance',
            'primary_color'         => 'appearance',
            'accent_color'          => 'appearance',
            'bg_color'              => 'appearance',
            'card_bg_color'         => 'appearance',
            'text_color'            => 'appearance',
            'site_font'             => 'appearance',
            'border_radius'         => 'appearance',
            'cover_height_desktop'  => 'cover',
            'cover_height_mobile'   => 'cover',
            'blog_title'            => 'content',
            'blog_subtitle'         => 'content',
            'footer_about'          => 'content',
            'contact_hotline'       => 'contact',
            'contact_email'         => 'contact',
            'contact_address'       => 'contact',
            'copyright_text'        => 'contact',
            'social_facebook'       => 'social',
            'social_linkedin'       => 'social',
            'social_youtube'        => 'social',
            'social_telegram'       => 'social',
        ];

        foreach ($fields as $key => $group) {
            if ($request->has($key)) {
                Setting::set($key, $request->input($key), $group);
            }
        }

        // Tự động đồng bộ brand_name theo site_name để thống nhất nhận diện thương hiệu
        if ($request->filled('site_name')) {
            Setting::set('brand_name', $request->input('site_name'), 'branding');
        }

        if ($request->has('theme_mode')) {
            session()->put('theme_mode', $request->input('theme_mode'));
        }

        Setting::clearCache();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã lưu và áp dụng toàn bộ cài đặt giao diện thành công!'
            ]);
        }

        return redirect()->route('admin.theme')->with('success', 'Đã lưu và áp dụng toàn bộ cài đặt giao diện thành công!');
    }

    /**
     * Chuyển đổi nhanh chế độ Sáng / Tối từ Topbar và lưu ngay vào Database & Session
     */
    public function quickToggleTheme(Request $request)
    {
        $rawMode = (string) $request->input('mode', 'light');
        $mode = in_array($rawMode, ['light', 'dark', 'legacy_dark', 'vesper', 'oled_dark'], true) ? $rawMode : 'light';
        Setting::set('theme_mode', $mode, 'appearance');
        Setting::clearCache();
        session()->put('theme_mode', $mode);

        return response()->json([
            'success' => true,
            'mode'    => $mode,
        ]);
    }

    /**
     * Khôi phục cài đặt giao diện mặc định
     */
    public function resetTheme()
    {
        Setting::whereIn('key', ['text_color', 'site_font'])->delete();
        $seeder = new \Database\Seeders\SettingSeeder();
        $seeder->run();

        return redirect()->route('admin.theme')->with('success', 'Đã khôi phục toàn bộ giao diện về cấu hình Sapphire Executive mặc định!');
    }

    /**
     * Trang cài đặt thông tin Liên hệ & Kết nối Hợp tác (Chỉ Admin)
     */
    public function contactSettings()
    {
        $settings = Setting::getAllSettings();
        return view('pages.contact-settings', compact('settings'));
    }

    /**
     * Lưu cài đặt thông tin Liên hệ & Kết nối Hợp tác
     */
    public function updateContactSettings(Request $request)
    {
        $request->validate([
            'contact_subtitle'      => 'nullable|string|max:500',
            'contact_email'         => 'nullable|string|max:255',
            'contact_hotline'       => 'nullable|string|max:100',
            'contact_address'       => 'nullable|string|max:500',
            'contact_address_2'     => 'nullable|string|max:500',
            'contact_working_hours' => 'nullable|string|max:500',
            'contact_partners'      => 'nullable|string|max:1000',
            'contact_map_title'     => 'nullable|string|max:255',
            'contact_map_subtitle'  => 'nullable|string|max:500',
            'contact_map_url'       => 'nullable|string|max:500',
        ]);

        $keys = [
            'contact_subtitle',
            'contact_email',
            'contact_hotline',
            'contact_address',
            'contact_address_2',
            'contact_working_hours',
            'contact_partners',
            'contact_map_title',
            'contact_map_subtitle',
            'contact_map_url',
        ];

        foreach ($keys as $key) {
            Setting::set($key, trim((string) $request->input($key, '')), 'contact');
        }
        Setting::clearCache();

        return redirect()->back()->with('success', 'Đã cập nhật thông tin trang Liên hệ & Kết nối Hợp tác thành công!');
    }

    /**
     * Hồ sơ cá nhân của tài khoản đang đăng nhập
     */
    public function profile()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $defaultHistory = [
            'assets/images/admin-khanh.jpg',
            'assets/images/avatar-admin-2.jpg',
            'assets/images/avatar-admin-3.jpg'
        ];

        $rawHistory = is_array($user->avatar_history) && count($user->avatar_history) > 0 
            ? $user->avatar_history 
            : $defaultHistory;

        // Lọc các ảnh đại diện cũ (không bao gồm ảnh đang hoạt động hiện tại)
        $avatarHistory = array_values(array_filter($rawHistory, function($item) use ($user) {
            return $item !== $user->avatar;
        }));

        if (empty($avatarHistory)) {
            $avatarHistory = array_values(array_filter($defaultHistory, function($item) use ($user) {
                return $item !== $user->avatar;
            }));
        }

        $postsCount = Post::count();
        $commentsCount = Comment::count();
        $settings = Setting::getAllSettings();

        // Danh sách liên kết mạng xã hội động (Hỗ trợ nhận diện icon tab của mọi website)
        $socialLinks = json_decode(Setting::get('social_links', '[]'), true);
        if (!is_array($socialLinks) || empty($socialLinks)) {
            $defaultLinks = [
                Setting::get('social_facebook', 'https://facebook.com'),
                Setting::get('social_linkedin', 'https://linkedin.com'),
                Setting::get('social_youtube', 'https://youtube.com'),
                Setting::get('social_telegram', 'https://telegram.org'),
            ];
            $socialLinks = array_values(array_filter($defaultLinks));
        }

        $viewName = request()->routeIs('user.profile') ? 'pages.member-settings' : 'pages.profile';
        return view($viewName, compact('user', 'postsCount', 'commentsCount', 'avatarHistory', 'settings', 'socialLinks'));
    }

    /**
     * Cập nhật thông tin cá nhân Admin (Bỏ qua mật khẩu, lưu lịch sử avatar cũ)
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone'       => 'nullable|string|max:50',
            'role_title'  => 'nullable|string|max:255',
            'bio'         => 'nullable|string|max:1000',
            'avatar_file' => 'nullable|image|max:5120',
        ]);

        $oldAvatar = $user->avatar ?: 'assets/images/admin-khanh.jpg';
        $newAvatar = null;

        // Xử lý upload ảnh đại diện mới từ thiết bị
        if ($request->hasFile('avatar_file')) {
            $uploadDir = public_path('uploads/avatars');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $avatarFile = $request->file('avatar_file');
            $avatarName = 'avatar_' . time() . '_' . Str::random(6) . '.' . $avatarFile->getClientOriginalExtension();
            $avatarFile->move($uploadDir, $avatarName);
            $newAvatar = 'uploads/avatars/' . $avatarName;
        } elseif ($request->filled('avatar')) {
            $newAvatar = $request->input('avatar');
        }

        // Cập nhật lịch sử ảnh đại diện cũ nếu có đổi ảnh mới
        if ($newAvatar && $newAvatar !== $oldAvatar) {
            $defaultHistory = [
                'assets/images/admin-khanh.jpg',
                'assets/images/avatar-admin-2.jpg',
                'assets/images/avatar-admin-3.jpg'
            ];
            $history = is_array($user->avatar_history) && count($user->avatar_history) > 0 
                ? $user->avatar_history 
                : $defaultHistory;

            // Đưa ảnh vừa bị thay thế vào đầu danh sách lịch sử
            array_unshift($history, $oldAvatar);
            
            // Lọc trùng và giới hạn tối đa 6 ảnh cũ gần nhất
            $history = array_values(array_unique(array_filter($history)));
            $history = array_slice($history, 0, 6);

            $user->avatar_history = $history;
            $user->avatar = $newAvatar;
        } elseif ($newAvatar) {
            $user->avatar = $newAvatar;
        }

        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->phone = $request->input('phone');
        if ($user->isAdmin()) {
            $user->role_title = $request->input('role_title');
            $user->bio = $request->input('bio');
        }
        $user->save();

        // Chỉ Admin gốc mới được cập nhật thông tin liên hệ & mạng xã hội toàn hệ thống
        if ($user->isAdmin()) {
            $contactSettings = [
                'contact_hotline'       => 'contact',
                'contact_email'         => 'contact',
                'contact_address'       => 'contact',
                'contact_address_2'     => 'contact',
                'contact_working_hours' => 'contact',
            ];

            foreach ($contactSettings as $key => $group) {
                if ($request->has($key)) {
                    Setting::set($key, $request->input($key), $group);
                }
            }

            if ($request->has('social_links')) {
                $rawLinks = (array) $request->input('social_links');
                $cleanLinks = [];
                foreach ($rawLinks as $link) {
                    $trimmed = trim($link);
                    if (!empty($trimmed)) {
                        if (!preg_match('/^https?:\/\//i', $trimmed)) {
                            $trimmed = 'https://' . $trimmed;
                        }
                        $cleanLinks[] = $trimmed;
                    }
                }
                $cleanLinks = array_values(array_unique($cleanLinks));
                Setting::set('social_links', json_encode($cleanLinks), 'social');

                $fb = ''; $li = ''; $yt = ''; $tg = '';
                foreach ($cleanLinks as $l) {
                    if (stripos($l, 'facebook.com') !== false && !$fb) $fb = $l;
                    elseif (stripos($l, 'linkedin.com') !== false && !$li) $li = $l;
                    elseif (stripos($l, 'youtube.com') !== false && !$yt) $yt = $l;
                    elseif ((stripos($l, 'telegram.org') !== false || stripos($l, 't.me') !== false) && !$tg) $tg = $l;
                }
                Setting::set('social_facebook', $fb, 'social');
                Setting::set('social_linkedin', $li, 'social');
                Setting::set('social_youtube', $yt, 'social');
                Setting::set('social_telegram', $tg, 'social');
            }
            Setting::clearCache();
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã cập nhật thông tin cá nhân và kênh truyền thông thành công!',
                'user'    => [
                    'name'       => $user->name,
                    'email'      => $user->email,
                    'phone'      => $user->phone,
                    'role_title' => $user->role_title,
                    'avatar'     => $user->avatar_url ?? asset($user->avatar ?: 'assets/images/admin-khanh.jpg'),
                    'bio'        => $user->bio,
                ]
            ]);
        }

        return redirect()->route('admin.profile')->with('success', 'Đã cập nhật thông tin cá nhân và kênh truyền thông thành công!');
    }

    /**
     * Đổi mật khẩu tài khoản quản trị
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:6|confirmed',
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'new_password.required'     => 'Vui lòng nhập mật khẩu mới.',
            'new_password.min'          => 'Mật khẩu mới phải có tối thiểu 6 ký tự.',
            'new_password.confirmed'    => 'Xác nhận mật khẩu mới không trùng khớp.',
        ]);

        $user = Auth::user();

        if (!$user || !Hash::check($request->input('current_password'), $user->password)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mật khẩu hiện tại không chính xác! Vui lòng kiểm tra lại.'
                ], 422);
            }
            return back()->with('password_error', 'Mật khẩu hiện tại không chính xác! Vui lòng kiểm tra lại.');
        }

        if (Hash::check($request->input('new_password'), $user->password)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mật khẩu mới không được trùng với mật khẩu hiện tại!'
                ], 422);
            }
            return back()->with('password_error', 'Mật khẩu mới không được trùng với mật khẩu hiện tại!');
        }

        $user->password = Hash::make($request->input('new_password'));
        $user->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Đổi mật khẩu thành công! Hãy ghi nhớ mật khẩu mới của bạn.'
            ]);
        }

        return redirect()->route('admin.profile')->with('password_success', 'Đổi mật khẩu thành công! Mật khẩu mới đã được cập nhật an toàn.');
    }

    /**
     * Quản lý đề xuất & Thư ngỏ hợp tác
     */
    public function proposals(Request $request)
    {
        $query = Proposal::query();

        // Lọc theo trạng thái
        if ($request->filled('status') && $request->input('status') !== 'all') {
            $query->where('status', $request->input('status'));
        }

        // Lọc theo mục đích
        if ($request->filled('purpose') && $request->input('purpose') !== 'all') {
            $query->where('purpose', $request->input('purpose'));
        }

        // Tìm kiếm theo từ khóa
        if ($request->filled('keyword')) {
            $kw = $request->input('keyword');
            $query->where(function ($q) use ($kw) {
                $q->where('name', 'like', "%{$kw}%")
                  ->orWhere('email', 'like', "%{$kw}%")
                  ->orWhere('phone', 'like', "%{$kw}%")
                  ->orWhere('company', 'like', "%{$kw}%")
                  ->orWhere('subject', 'like', "%{$kw}%");
            });
        }

        // Lọc theo đánh dấu sao
        if ($request->filled('starred') && $request->input('starred') == '1') {
            $query->where('is_starred', true);
        }

        $proposals = $query->orderBy('is_starred', 'desc')
                           ->orderBy('created_at', 'desc')
                           ->paginate(12)
                           ->withQueryString();

        // Thống kê nhanh
        $totalProposals      = Proposal::count();
        $attachmentProposals = Proposal::whereNotNull('attachment')->where('attachment', '!=', '')->count();
        $starredProposals    = Proposal::where('is_starred', true)->count();

        // Danh sách mục đích thực tế để lọc
        $purposes = Proposal::select('purpose')->distinct()->pluck('purpose');

        // Tự động mở modal chi tiết đề xuất khi chuyển từ thông báo sang
        $autoOpenProposal = null;
        if ($request->filled('proposal_id')) {
            $autoOpenProposal = Proposal::find($request->input('proposal_id'));
            if ($autoOpenProposal && !$autoOpenProposal->is_read) {
                $autoOpenProposal->is_read = true;
                $autoOpenProposal->save();
            }
        }

        return view('pages.manage-proposals', compact(
            'proposals',
            'totalProposals',
            'attachmentProposals',
            'starredProposals',
            'purposes',
            'autoOpenProposal'
        ));
    }

    /**
     * Cập nhật trạng thái đề xuất
     */
    public function updateProposalStatus(Request $request, $id)
    {
        $proposal = Proposal::findOrFail($id);
        $request->validate([
            'status' => 'required|in:pending,contacted,approved,declined',
        ]);

        $proposal->status = $request->input('status');
        $proposal->save();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã cập nhật trạng thái đề xuất thành công!',
                'status' => $proposal->status,
                'status_label' => $proposal->status_label,
            ]);
        }

        return redirect()->back()->with('success', 'Đã cập nhật trạng thái đề xuất thành công!');
    }

    /**
     * Cập nhật ghi chú nội bộ của admin cho đề xuất
     */
    public function updateProposalNotes(Request $request, $id)
    {
        $proposal = Proposal::findOrFail($id);
        $proposal->admin_notes = $request->input('admin_notes');
        $proposal->save();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Đã lưu ghi chú nội bộ thành công!']);
        }

        return redirect()->back()->with('success', 'Đã lưu ghi chú nội bộ thành công!');
    }

    /**
     * Đánh dấu sao / ưu tiên đề xuất
     */
    public function toggleProposalStar($id)
    {
        $proposal = Proposal::findOrFail($id);
        $proposal->is_starred = !$proposal->is_starred;
        $proposal->save();

        return redirect()->back()->with('success', $proposal->is_starred ? 'Đã đánh dấu sao ưu tiên đề xuất!' : 'Đã bỏ đánh dấu sao đề xuất.');
    }

    /**
     * Tải file tài liệu / hồ sơ đính kèm của đề xuất hợp tác
     */
    public function downloadProposalAttachment($id)
    {
        $proposal = Proposal::findOrFail($id);

        if (!$proposal->attachment) {
            return redirect()->back()->with('error', 'Hồ sơ đề xuất này không có file đính kèm.');
        }

        $fullPath = public_path($proposal->attachment);

        if (!file_exists($fullPath)) {
            return redirect()->back()->with('error', 'File đính kèm không còn tồn tại trên hệ thống máy chủ.');
        }

        $downloadName = $proposal->attachment_name ?: basename($fullPath);

        return response()->download($fullPath, $downloadName);
    }

    /**
     * Xóa đề xuất hợp tác
     */
    public function destroyProposal($id)
    {
        $proposal = Proposal::findOrFail($id);

        if ($proposal->attachment && file_exists(public_path($proposal->attachment))) {
            @unlink(public_path($proposal->attachment));
        }

        $proposal->delete();

        return redirect()->back()->with('success', 'Đã xóa đề xuất hợp tác thành công!');
    }

    /**
     * Lấy dữ liệu thông báo hệ thống cho Admin (Real-time polling & Bell dropdown)
     */
    public function getNotifications()
    {
        $latestProposals = Proposal::orderBy('id', 'desc')->take(10)->get();
        $latestComments = Comment::with('post:id,title')->orderBy('id', 'desc')->take(10)->get();

        $unreadProposalsCount = Proposal::where('is_read', false)->count();
        $unreadCommentsCount = Comment::where('is_read', false)->count();

        $unreadCount = $unreadProposalsCount + $unreadCommentsCount;

        return response()->json([
            'success'          => true,
            'unread_count'     => $unreadCount,
            'proposals_count'  => $unreadProposalsCount,
            'comments_count'   => $unreadCommentsCount,
            'proposals'        => $latestProposals->map(function ($p) {
                return [
                    'id'      => $p->id,
                    'type'    => 'proposal',
                    'is_read' => (bool)$p->is_read,
                    'name'    => $p->name,
                    'company' => $p->company,
                    'snippet' => Str::limit($p->subject ?: $p->message, 70),
                    'time'    => $p->created_at ? $p->created_at->diffForHumans() : '',
                    'url'     => route('admin.proposals.index', ['proposal_id' => $p->id]),
                ];
            }),
            'comments'         => $latestComments->map(function ($c) {
                return [
                    'id'         => $c->id,
                    'type'       => 'comment',
                    'is_read'    => (bool)$c->is_read,
                    'author'     => $c->author_name,
                    'post_title' => $c->post ? Str::limit($c->post->title, 40) : 'Bài viết',
                    'snippet'    => Str::limit($c->content, 65),
                    'time'       => $c->created_at ? $c->created_at->diffForHumans() : '',
                    'url'        => route('admin.comments', ['comment_id' => $c->id]),
                ];
            }),
        ]);
    }

    /**
     * Đánh dấu 1 thông báo cụ thể là đã đọc khi click xem
     */
    public function markSingleNotificationRead(Request $request)
    {
        $type = $request->input('type');
        $id = $request->input('id');

        if ($type === 'proposal' && !empty($id)) {
            Proposal::where('id', $id)->update(['is_read' => true]);
        } elseif ($type === 'comment' && !empty($id)) {
            Comment::where('id', $id)->update(['is_read' => true]);
        } elseif (in_array($type, ['report', 'support'], true) && !empty($id)) {
            \App\Models\UserNotification::where('id', $id)
                ->where('user_id', Auth::id())
                ->update(['is_read' => true]);
        }

        $unreadProposals = Auth::user()?->isAdmin() ? Proposal::where('is_read', false)->count() : 0;
        $unreadComments = Comment::where('is_read', false)->count();
        $unreadReports = \App\Models\UserNotification::where('user_id', Auth::id())
            ->where('type', 'comment_report')
            ->where('is_read', false)
            ->count();
        $totalUnread = $unreadProposals + $unreadComments + $unreadReports;

        return response()->json([
            'success'         => true,
            'unread_count'    => $totalUnread,
            'proposals_count' => $unreadProposals,
            'comments_count'  => $unreadComments,
            'reports_count'   => $unreadReports,
            'supports_count'  => 0,
        ]);
    }

    /**
     * Đánh dấu toàn bộ thông báo đã đọc
     */
    public function markNotificationsRead()
    {
        if (Auth::user()?->isAdmin()) {
            Proposal::where('is_read', false)->update(['is_read' => true]);
        }
        Comment::where('is_read', false)->update(['is_read' => true]);
        \App\Models\UserNotification::where('user_id', Auth::id())
            ->where('type', 'comment_report')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'success'         => true,
            'unread_count'    => 0,
            'proposals_count' => 0,
            'comments_count'  => 0,
            'reports_count'   => 0,
            'supports_count'  => 0,
        ]);
    }

    /**
     * Trang cấu hình Đăng nhập Google (OAuth 2.0) & Email SMTP gửi OTP
     */
    public function googleSettings()
    {
        $googleConfig = [
            'client_id'     => \App\Services\GoogleAuthService::getClientId(),
            'has_secret'    => \App\Services\GoogleAuthService::getClientSecret() !== '',
            'is_configured' => \App\Services\GoogleAuthService::isConfigured(),
        ];

        $defaultHost = config('mail.mailers.smtp.host') !== 'mailpit' ? config('mail.mailers.smtp.host') : 'smtp.gmail.com';
        $defaultPort = (int) config('mail.mailers.smtp.port');
        if ($defaultPort === 1025 || $defaultPort <= 0) {
            $defaultPort = 587;
        }

        $mailConfig = [
            'host'         => Setting::get('mail_smtp_host', $defaultHost),
            'port'         => Setting::get('mail_smtp_port', $defaultPort),
            'encryption'   => Setting::get('mail_smtp_encryption', config('mail.mailers.smtp.encryption') ?: 'tls'),
            'username'     => Setting::get('mail_smtp_username', config('mail.mailers.smtp.username') !== 'null' ? config('mail.mailers.smtp.username') : ''),
            'has_password' => !empty(Setting::get('mail_smtp_password', '')),
            'from_address' => Setting::get('mail_from_address', ''),
            'from_name'    => Setting::get('mail_from_name', Setting::get('site_name', config('app.name'))),
        ];

        $isMailConfigured = \App\Services\MailConfigService::isConfigured();

        return view('pages.google-settings', compact('googleConfig', 'mailConfig', 'isMailConfigured'));
    }

    /**
     * Lưu cấu hình Đăng nhập bằng Google (OAuth 2.0)
     */
    public function updateGoogleSettings(Request $request)
    {
        $request->validate([
            'google_client_id'     => 'required|string|max:255',
            'google_client_secret' => 'nullable|string|max:255',
        ], [
            'google_client_id.required' => 'Vui lòng nhập Google Client ID.',
        ]);

        $existingSecret = \App\Services\GoogleAuthService::getClientSecret();
        $newSecret = trim((string) $request->input('google_client_secret', ''));

        if ($newSecret === '' && $existingSecret === '') {
            return back()->withInput()->with('error', 'Vui lòng nhập Google Client Secret cho lần cấu hình đầu tiên.');
        }

        Setting::set('google_client_id', trim($request->input('google_client_id')), 'oauth');

        if ($newSecret !== '') {
            Setting::set('google_client_secret', \Illuminate\Support\Facades\Crypt::encryptString($newSecret), 'oauth');
        }

        Setting::clearCache();

        return back()->with('success', 'Đã lưu cấu hình Đăng nhập Google thành công! Thành viên đã có thể đăng nhập/đăng ký bằng Google.');
    }

    /**
     * Lưu cấu hình Email SMTP gửi mã OTP Quên mật khẩu
     */
    public function updateMailSettings(Request $request)
    {
        $request->validate([
            'mail_smtp_host'       => 'required|string|max:255',
            'mail_smtp_port'       => 'required|integer|min:1|max:65535',
            'mail_smtp_encryption' => 'required|in:tls,ssl,none',
            'mail_smtp_username'   => 'required|email|max:255',
            'mail_smtp_password'   => 'nullable|string|max:255',
            'mail_from_address'    => 'nullable|email|max:255',
            'mail_from_name'       => 'nullable|string|max:255',
        ], [
            'mail_smtp_host.required'     => 'Vui lòng nhập SMTP Host (ví dụ: smtp.gmail.com).',
            'mail_smtp_port.required'     => 'Vui lòng nhập cổng SMTP (ví dụ: 587).',
            'mail_smtp_username.required' => 'Vui lòng nhập Email gửi đi.',
            'mail_smtp_username.email'    => 'Email gửi đi không đúng định dạng.',
        ]);

        $existingPassword = (string) Setting::get('mail_smtp_password', '');
        $newPassword = trim((string) $request->input('mail_smtp_password', ''));

        if ($newPassword === '' && $existingPassword === '') {
            return back()->withInput()->with('error', 'Vui lòng nhập Mật khẩu ứng dụng (App Password) cho lần cấu hình đầu tiên.');
        }

        Setting::set('mail_smtp_host', trim($request->input('mail_smtp_host')), 'mail');
        Setting::set('mail_smtp_port', (string) $request->input('mail_smtp_port'), 'mail');
        Setting::set('mail_smtp_encryption', $request->input('mail_smtp_encryption'), 'mail');
        Setting::set('mail_smtp_username', trim($request->input('mail_smtp_username')), 'mail');

        if ($newPassword !== '') {
            $cleanPassword = preg_replace('/\s+/', '', $newPassword);
            Setting::set('mail_smtp_password', \Illuminate\Support\Facades\Crypt::encryptString($cleanPassword), 'mail');
        }

        $fromAddress = trim((string) $request->input('mail_from_address', '')) ?: trim($request->input('mail_smtp_username'));
        $fromName = trim((string) $request->input('mail_from_name', '')) ?: Setting::get('site_name', config('app.name'));
        Setting::set('mail_from_address', $fromAddress, 'mail');
        Setting::set('mail_from_name', $fromName, 'mail');
        Setting::clearCache();

        return back()->with('success', 'Đã lưu cấu hình Email SMTP thành công! Hệ thống đã sẵn sàng gửi OTP Quên mật khẩu.');
    }

    /**
     * Gửi email test để kiểm tra cấu hình SMTP
     */
    public function testMailSettings(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email|max:255',
        ], [
            'test_email.required' => 'Vui lòng nhập email nhận thử.',
            'test_email.email'    => 'Email nhận thử không đúng định dạng.',
        ]);

        \App\Services\MailConfigService::apply();

        if (!\App\Services\MailConfigService::isConfigured()) {
            return back()->with('error', 'Chưa có cấu hình SMTP hợp lệ. Vui lòng lưu thông tin SMTP trước khi gửi thử.');
        }

        $toEmail = trim($request->input('test_email'));

        try {
            \Illuminate\Support\Facades\Mail::send([], [], function ($message) use ($toEmail) {
                $message->to($toEmail)
                    ->subject('Kiểm tra kết nối Email SMTP thành công')
                    ->html("<div style='font-family:Arial,sans-serif;padding:20px;border:1px solid #e2e8f0;border-radius:8px;'><h3 style='color:#16a34a;margin-top:0;'>Kết nối SMTP thành công!</h3><p>Hệ thống đã cấu hình gửi OTP Quên mật khẩu hoạt động bình thường.</p></div>");
            });

            return back()->with('success', 'Đã gửi email kiểm tra tới ' . $toEmail . ' thành công! Vui lòng kiểm tra hộp thư (hoặc Spam).');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gửi email thất bại: ' . $e->getMessage());
        }
    }
}
