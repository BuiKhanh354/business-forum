<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;
use App\Models\Comment;

class BlogController extends Controller
{
    /**
     * Trang chủ Blog diễn đàn (Median UI)
     */
    public function home(Request $request)
    {
        $query = Post::with(['categoryItem', 'author'])
            ->withCount('comments')
            ->where('is_published', true);

        if ($request->filled('cat')) {
            $catSlug = $request->query('cat');
            $query->whereHas('categoryItem', function ($q) use ($catSlug) {
                $q->where('slug', $catSlug);
            });
        }

        // Tìm kiếm theo từ khóa (hỗ trợ cả máy tính & điện thoại)
        if ($request->filled('q')) {
            $keyword = trim($request->query('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('excerpt', 'like', "%{$keyword}%")
                  ->orWhere('content', 'like', "%{$keyword}%");
            });
        }

        // Luôn ưu tiên bài viết được Ghim lên đầu Trang chủ, sau đó sắp xếp theo lựa chọn
        $query->orderBy('is_pinned', 'desc');
        $currentSort = $request->query('sort', 'latest');
        if ($currentSort === 'views') {
            $query->orderBy('views_count', 'desc')->orderBy('id', 'desc');
        } elseif ($currentSort === 'comments') {
            $query->orderBy('comments_count', 'desc')->orderBy('id', 'desc');
        } elseif ($currentSort === 'featured') {
            $query->orderBy('is_featured', 'desc')->orderBy('likes_count', 'desc')->orderBy('id', 'desc');
        } else {
            $currentSort = 'latest';
            $query->orderBy('id', 'desc');
        }

        $posts = $query->paginate(30)->withQueryString();
        $totalPublishedPosts = \Illuminate\Support\Facades\Cache::remember('home_total_published_posts', 60, function () {
            return Post::where('is_published', true)->count();
        });

        // Lấy danh sách các bài viết nổi bật: lấy theo lượt tim nhiều nhất (likes_count), tối đa 5 bài
        $featuredPosts = \Illuminate\Support\Facades\Cache::remember('home_featured_posts', 60, function () {
            return Post::select(['id', 'category_id', 'title', 'cover_image', 'likes_count', 'views_count', 'created_at'])
                ->where('is_published', true)
                ->orderBy('likes_count', 'desc')
                ->orderBy('views_count', 'desc')
                ->orderBy('id', 'desc')
                ->take(5)
                ->get();
        });

        $trendingPosts = $featuredPosts;

        $bookmarkedPostIds = [];
        if (\Illuminate\Support\Facades\Auth::check()) {
            $bookmarkedPostIds = \App\Models\Bookmark::where('user_id', \Illuminate\Support\Facades\Auth::id())
                ->pluck('post_id')
                ->toArray();
        }

        return view('pages.home', compact('posts', 'featuredPosts', 'trendingPosts', 'totalPublishedPosts', 'currentSort', 'bookmarkedPostIds'));
    }

    /**
     * Chi tiết bài viết
     */
    public function postDetail($id = null)
    {
        $withRelations = [
            'categoryItem',
            'comments' => function ($q) {
                $q->whereNull('parent_id')->orderBy('id', 'desc')->with(['user', 'replies.user']);
            },
        ];

        if ($id) {
            $post = Post::with($withRelations)->findOrFail($id);
            $post->increment('views_count');
        } else {
            $post = Post::with($withRelations)->where('is_published', true)->orderBy('id', 'desc')->first();
            if (!$post) {
                $post = Post::with($withRelations)->firstOrFail();
            }
        }

        // Lấy danh sách bài viết nổi bật: lấy theo lượt tim nhiều nhất (ngoại trừ bài đang xem), tối đa 5 bài
        $featuredPosts = Post::where('is_published', true)
            ->where('id', '!=', $post->id)
            ->orderBy('likes_count', 'desc')
            ->orderBy('views_count', 'desc')
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        $trendingPosts = $featuredPosts;

        $isBookmarked = false;
        if (\Illuminate\Support\Facades\Auth::check()) {
            $isBookmarked = \App\Models\Bookmark::where('user_id', \Illuminate\Support\Facades\Auth::id())
                ->where('post_id', $post->id)
                ->exists();
        }

        return view('pages.post-detail', compact('post', 'featuredPosts', 'trendingPosts', 'isBookmarked'));
    }

    /**
     * Gửi bình luận cho bài viết
     */
    public function storeComment(Request $request, $id)
    {
        $authUser = \Illuminate\Support\Facades\Auth::user();
        if (!$authUser) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để bình luận bài viết.');
        }

        $post = Post::findOrFail($id);

        $request->validate([
            'content' => 'required|string|max:1000',
            'author_name' => 'nullable|string|max:100',
            'parent_id' => 'nullable|integer|exists:comments,id',
        ]);

        // Chống spam: giới hạn tối đa 3 bình luận trong 60 giây và cách nhau ít nhất 5 giây
        $recentTimes = array_filter(session()->get('comment_timestamps', []), fn ($t) => (time() - $t) < 60);
        if (!empty($recentTimes) && (time() - end($recentTimes)) < 5) {
            return redirect()->back()->withInput()->with('error', 'Bạn thao tác quá nhanh, vui lòng đợi vài giây rồi thử lại.');
        }
        if (count($recentTimes) >= 3) {
            return redirect()->back()->withInput()->with('error', 'Bạn đã gửi nhiều bình luận liên tiếp. Vui lòng đợi 1 phút trước khi bình luận tiếp.');
        }

        // Lọc từ khóa nhạy cảm / spam thô tục
        $rawContent = trim($request->input('content'));
        $lowerContent = mb_strtolower($rawContent, 'UTF-8');
        $bannedWords = ['địt', 'đụ', 'lồn', 'cặc', 'buồi', 'đéo', 'vãi lồn', 'clmm', 'đmm', 'ngu lol', 'fuck', 'shit', 'bitch', 'cờ bạc', 'cá độ', 'nhà cái', 'lô đề', 'tài xỉu', 'sex', 'xxx'];
        foreach ($bannedWords as $bad) {
            if (str_contains($lowerContent, $bad)) {
                return redirect()->back()->withInput()->with('error', 'Bình luận chứa từ ngữ không phù hợp với tiêu chuẩn cộng đồng.');
            }
        }

        $recentTimes[] = time();
        session()->put('comment_timestamps', array_values($recentTimes));

        $authUser = \Illuminate\Support\Facades\Auth::user();
        $authorName = trim((string) $request->input('author_name', ''));
        if (empty($authorName)) {
            $authorName = $authUser ? $authUser->name : 'Độc giả thành viên';
        }

        $newComment = $post->comments()->create([
            'parent_id' => $request->input('parent_id'),
            'user_id' => $authUser?->id,
            'author_name' => $authorName,
            'author_email' => $authUser?->email,
            'content' => trim($request->input('content')),
            'status' => 'approved',
            'likes_count' => 0,
        ]);

        // Gửi thông báo cho chủ bình luận cha nếu có người trả lời
        if (!empty($newComment->parent_id)) {
            $parentComment = \App\Models\Comment::find($newComment->parent_id);
            if ($parentComment && $parentComment->user_id && $parentComment->user_id !== $authUser?->id) {
                \App\Models\UserNotification::create([
                    'user_id' => $parentComment->user_id,
                    'actor_name' => $authorName,
                    'type' => 'comment_reply',
                    'post_id' => $post->id,
                    'comment_id' => $newComment->id,
                    'message' => 'đã trả lời bình luận của bạn: "' . \Illuminate\Support\Str::limit($newComment->content, 70) . '"',
                ]);
            }
        }

        return redirect()->back()->with('success', 'Bình luận của bạn đã được đăng tải thành công!');
    }

    /**
     * Trang Về tôi (Founder Admin Profile & Triết lý)
     */
    public function about()
    {
        $recentPosts = Post::where('is_published', true)->orderBy('id', 'desc')->take(3)->get();
        return view('pages.about', compact('recentPosts'));
    }

    /**
     * Trang liên hệ & hợp tác
     */
    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * Tiếp nhận đề xuất / Thư ngỏ hợp tác từ độc giả & doanh nghiệp
     */
    public function submitProposal(Request $request)
    {
        $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|email|max:255',
            'phone'           => 'required|string|max:50',
            'company'         => 'nullable|string|max:255',
            'role'            => 'nullable|string|max:255',
            'purpose'         => 'required|string|max:255',
            'subject'         => 'required|string|max:255',
            'message'         => 'required|string|max:5000',
            'file_attachment' => 'nullable|file|max:10240|mimes:pdf,doc,docx,ppt,pptx,zip,png,jpg,jpeg',
        ], [
            'name.required'    => 'Vui lòng nhập họ và tên của bạn.',
            'email.required'   => 'Vui lòng cung cấp địa chỉ email hợp lệ.',
            'phone.required'   => 'Vui lòng nhập số điện thoại hoặc Zalo liên hệ.',
            'purpose.required' => 'Vui lòng chọn mục đích kết nối phù hợp.',
            'subject.required' => 'Vui lòng nhập tiêu đề thư ngỏ.',
            'message.required' => 'Vui lòng nhập nội dung đề xuất chi tiết.',
            'file_attachment.max' => 'Tài liệu đính kèm vượt quá giới hạn cho phép (Tối đa 10MB).',
            'file_attachment.mimes' => 'Hệ thống chỉ hỗ trợ file PDF, DOCX, PPTX, ZIP hoặc ảnh.',
        ]);

        $attachmentPath = null;
        $attachmentName = null;

        if ($request->hasFile('file_attachment') && $request->file('file_attachment')->isValid()) {
            $file = $request->file('file_attachment');
            $attachmentName = $file->getClientOriginalName();
            $filename = 'proposal_' . time() . '_' . \Illuminate\Support\Str::random(6) . '.' . $file->getClientOriginalExtension();
            $uploadDir = public_path('uploads/proposals');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $file->move($uploadDir, $filename);
            $attachmentPath = 'uploads/proposals/' . $filename;
        }

        \App\Models\Proposal::create([
            'name'            => $request->input('name'),
            'email'           => $request->input('email'),
            'phone'           => $request->input('phone'),
            'company'         => $request->input('company'),
            'role'            => $request->input('role'),
            'purpose'         => $request->input('purpose'),
            'subject'         => $request->input('subject'),
            'message'         => $request->input('message'),
            'attachment'      => $attachmentPath,
            'attachment_name' => $attachmentName,
            'status'          => 'pending',
            'ip_address'      => $request->ip(),
        ]);

        return redirect()->back()->with('success', 'Thư ngỏ & Đề xuất hợp tác của Quý đối tác đã được gửi thành công! Ban Quản trị KẾT NỐI sẽ phản hồi qua Email hoặc Số điện thoại trong vòng 24 giờ làm việc.');
    }

    /**
     * Thích / Bỏ thích bài viết (Lưu vào Database và Session)
     */
    public function togglePostLike($id)
    {
        $post = Post::findOrFail($id);
        $likedPosts = session()->get('liked_posts', []);

        if (in_array($post->id, $likedPosts)) {
            $post->decrement('likes_count');
            if ($post->likes_count < 0) {
                $post->likes_count = 0;
                $post->save();
            }
            $likedPosts = array_values(array_diff($likedPosts, [$post->id]));
            $isLiked = false;
        } else {
            $post->increment('likes_count');
            $likedPosts[] = $post->id;
            $isLiked = true;
        }

        session()->put('liked_posts', $likedPosts);

        if (\Illuminate\Support\Facades\Auth::check()) {
            $uid = \Illuminate\Support\Facades\Auth::id();
            if ($isLiked) {
                \App\Models\PostLike::firstOrCreate(['user_id' => $uid, 'post_id' => $post->id]);
            } else {
                \App\Models\PostLike::where('user_id', $uid)->where('post_id', $post->id)->delete();
            }
        }

        return response()->json([
            'success'     => true,
            'is_liked'    => $isLiked,
            'likes_count' => $post->likes_count,
        ]);
    }

    /**
     * Thích / Bỏ thích bình luận ngoài trang bài viết
     */
    public function toggleCommentLike($id)
    {
        $comment = \App\Models\Comment::findOrFail($id);
        $likedComments = session()->get('liked_comments', []);
        $isAdmin = auth()->check() && auth()->user()->isAdmin();

        if ($isAdmin) {
            // Chỉ Admin mới bật/tắt trạng thái "Tác giả đã thích"
            if ($comment->is_author_liked) {
                $comment->is_author_liked = false;
                $comment->likes_count = max(0, (int) $comment->likes_count - 1);
                $userLiked = false;
            } else {
                $comment->is_author_liked = true;
                $comment->likes_count = (int) $comment->likes_count + 1;
                $userLiked = true;
            }
            $comment->save();
        } else {
            // Thành viên, Subadmin hoặc khách: chỉ tăng/giảm số lượt thích, không bật "Tác giả đã thích"
            if (in_array($comment->id, $likedComments)) {
                $comment->likes_count = max(0, (int) $comment->likes_count - 1);
                $comment->save();
                $likedComments = array_values(array_diff($likedComments, [$comment->id]));
                $userLiked = false;
            } else {
                $comment->likes_count = (int) $comment->likes_count + 1;
                $comment->save();
                $likedComments[] = $comment->id;
                $userLiked = true;
            }
            session()->put('liked_comments', $likedComments);
        }

        // Gửi thông báo cho chủ bình luận khi có người thả tim
        if ($userLiked && $comment->user_id && $comment->user_id !== auth()->id()) {
            $actorName = auth()->check()
                ? (auth()->user()->name . ($isAdmin ? ' (Tác giả)' : ''))
                : 'Một độc giả';
            \App\Models\UserNotification::create([
                'user_id' => $comment->user_id,
                'actor_name' => $actorName,
                'type' => 'comment_like',
                'post_id' => $comment->post_id,
                'comment_id' => $comment->id,
                'message' => 'đã thả tim bình luận của bạn: "' . \Illuminate\Support\Str::limit($comment->content, 60) . '"',
            ]);
        }

        return response()->json([
            'success'      => true,
            'is_liked'     => $userLiked,
            'likes_count'  => (int) $comment->likes_count,
            'author_liked' => (bool) $comment->is_author_liked,
            'is_admin'     => $isAdmin,
        ]);
    }

    /**
     * Thành viên bấm vào thông báo cá nhân -> đánh dấu đã đọc và chuyển tới bình luận
     */
    public function readMemberNotification($id)
    {
        $notif = \App\Models\UserNotification::where('user_id', auth()->id())->findOrFail($id);
        $notif->is_read = true;
        $notif->save();

        if ($notif->post_id) {
            return redirect()->to(route('post.detail', $notif->post_id) . '#comment-item-' . ($notif->comment_id ?? ''));
        }
        return redirect()->route('home');
    }

    /**
     * Đánh dấu đã đọc tất cả thông báo cá nhân
     */
    public function markMemberNotificationsRead()
    {
        \App\Models\UserNotification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return redirect()->back();
    }

    /**
     * Lưu / Bỏ lưu bài viết (Bookmark) cho tài khoản đã đăng nhập
     */
    public function toggleBookmark($id)
    {
        $post = Post::findOrFail($id);
        $userId = auth()->id();

        $existing = \App\Models\Bookmark::where('user_id', $userId)->where('post_id', $post->id)->first();
        if ($existing) {
            $existing->delete();
            $isSaved = false;
            $msg = 'Đã bỏ lưu bài viết.';
        } else {
            \App\Models\Bookmark::create([
                'user_id' => $userId,
                'post_id' => $post->id,
            ]);
            $isSaved = true;
            $msg = 'Đã lưu bài viết vào danh sách của bạn!';
        }

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'is_saved' => $isSaved,
                'message' => $msg,
            ]);
        }

        return redirect()->back()->with('success', $msg);
    }

    /**
     * Trang danh sách bài viết đã lưu của thành viên
     */
    public function savedPosts()
    {
        $bookmarks = \App\Models\Bookmark::with(['post.categoryItem'])
            ->where('user_id', auth()->id())
            ->orderBy('id', 'desc')
            ->paginate(30);

        return view('pages.saved-posts', compact('bookmarks'));
    }

    /**
     * Thành viên tự xóa bình luận của chính mình
     */
    public function destroyMyComment($id)
    {
        $comment = \App\Models\Comment::findOrFail($id);
        $user = auth()->user();

        if (!$user || ($comment->user_id !== $user->id && !$user->canAccessAdmin())) {
            if (request()->expectsJson() || request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Bạn không có quyền xóa bình luận này!'], 403);
            }
            return redirect()->back()->with('error', 'Bạn không có quyền xóa bình luận này!');
        }

        // Xóa các câu trả lời con nếu đây là bình luận gốc
        $childIds = \App\Models\Comment::where('parent_id', $comment->id)->pluck('id')->toArray();
        if (!empty($childIds)) {
            \App\Models\UserNotification::whereIn('comment_id', $childIds)->delete();
            \App\Models\Comment::whereIn('id', $childIds)->delete();
        }
        \App\Models\UserNotification::where('comment_id', $comment->id)->delete();
        $comment->delete();

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Đã xóa bình luận của bạn.']);
        }

        return redirect()->back()->with('success', 'Đã xóa bình luận của bạn.');
    }

    /**
     * Thành viên chỉnh sửa bình luận của chính mình
     */
    public function updateMyComment(Request $request, $id)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ], [
            'content.required' => 'Nội dung bình luận không được để trống.',
        ]);

        $comment = \App\Models\Comment::findOrFail($id);
        $user = auth()->user();

        if (!$user || $comment->user_id !== $user->id) {
            return redirect()->back()->with('error', 'Bạn không có quyền chỉnh sửa bình luận này!');
        }

        $rawContent = trim($request->input('content'));
        $lowerContent = mb_strtolower($rawContent, 'UTF-8');
        $bannedWords = ['địt', 'đụ', 'lồn', 'cặc', 'buồi', 'đéo', 'vãi lồn', 'clmm', 'đmm', 'ngu lol', 'fuck', 'shit', 'bitch', 'cờ bạc', 'cá độ', 'nhà cái', 'lô đề', 'tài xỉu', 'sex', 'xxx'];
        foreach ($bannedWords as $bad) {
            if (str_contains($lowerContent, $bad)) {
                return redirect()->back()->with('error', 'Bình luận chứa từ ngữ không phù hợp với tiêu chuẩn cộng đồng.');
            }
        }

        $comment->content = $rawContent;
        $comment->save();

        return redirect()->back()->with('success', 'Đã cập nhật bình luận của bạn!');
    }

    /**
     * Thành viên báo cáo bình luận vi phạm lên Admin/Subadmin
     */
    public function reportComment(Request $request, $id)
    {
        $request->validate([
            'reason'        => 'required|string|max:150',
            'custom_reason' => 'nullable|string|max:300',
        ]);

        $comment = \App\Models\Comment::findOrFail($id);
        $user = auth()->user();
        $reason = trim((string) $request->input('reason', 'Nội dung không phù hợp / Spam'));
        if ($reason === 'Khác') {
            $customReason = trim((string) $request->input('custom_reason', ''));
            if ($customReason === '') {
                return redirect()->back()->with('error', 'Vui lòng nhập nội dung lý do báo cáo cụ thể.');
            }
            $reason = 'Khác: ' . $customReason;
        }

        $comment->is_reported = true;
        $comment->report_reason = $reason;
        $comment->reports_count = (int) ($comment->reports_count ?? 0) + 1;
        $comment->save();

        $moderators = \App\Models\User::whereIn('role', ['admin', 'subadmin'])->get();
        foreach ($moderators as $mod) {
            \App\Models\UserNotification::create([
                'user_id' => $mod->id,
                'actor_name' => $user ? $user->name : 'Thành viên',
                'type' => 'comment_report',
                'post_id' => $comment->post_id,
                'comment_id' => $comment->id,
                'message' => 'đã báo cáo bình luận của "' . $comment->author_name . '" (' . $reason . ')',
            ]);
        }

        return redirect()->back()->with('success', 'Đã gửi báo cáo vi phạm đến Ban quản trị xem xét!');
    }

    /**
     * Danh sách bài viết đã thích của thành viên
     */
    public function likedPosts()
    {
        $likes = \App\Models\PostLike::with(['post.categoryItem'])
            ->where('user_id', auth()->id())
            ->orderBy('id', 'desc')
            ->paginate(30);

        return view('pages.liked-posts', compact('likes'));
    }

    /**
     * Gửi tin nhắn / Thư ngỏ riêng cho Founder Admin từ trang Về tôi
     */
    public function submitQuickMessage(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ], [
            'name.required'    => 'Vui lòng nhập họ và tên của bạn.',
            'contact.required' => 'Vui lòng cung cấp Email hoặc Số điện thoại / Zalo để Admin liên hệ lại.',
            'message.required' => 'Vui lòng nhập nội dung tin nhắn hoặc thư ngỏ.',
        ]);

        $contact = trim($request->input('contact'));
        $isEmail = filter_var($contact, FILTER_VALIDATE_EMAIL);

        $email = $isEmail ? $contact : 'Chưa có email';
        $phone = $isEmail ? 'Chưa có SĐT' : $contact;

        // Trích một phần nội dung làm tiêu đề thư ngỏ
        $snippet = \Illuminate\Support\Str::limit(trim($request->input('message')), 65);

        \App\Models\Proposal::create([
            'name'            => $request->input('name'),
            'email'           => $email,
            'phone'           => $phone,
            'company'         => null,
            'role'            => 'Độc giả / Đối tác gửi riêng',
            'purpose'         => 'Tin nhắn / Thư ngỏ riêng cho Founder',
            'subject'         => 'Thư ngỏ riêng: ' . $snippet,
            'message'         => $request->input('message'),
            'attachment'      => null,
            'attachment_name' => null,
            'status'          => 'pending',
            'ip_address'      => $request->ip(),
        ]);

        return redirect()->back()->with('success_quick_message', 'Cảm ơn bạn! Lời nhắn / Thư ngỏ riêng của bạn đã được gửi trực tiếp đến Founder Admin.');
    }
}
