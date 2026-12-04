<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\Paginator;
use App\Models\Category;
use App\Models\Setting;
use App\Models\User;
use App\Models\Proposal;
use App\Models\Comment;
use App\Models\UserNotification;
use Carbon\Carbon;

if (!function_exists('setting')) {
    /**
     * Helper toàn cục lấy giá trị cài đặt giao diện/hệ thống
     */
    function setting($key, $default = null)
    {
        return Setting::get($key, $default);
    }
}

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Ép HTTPS cho toàn bộ assets (CSS, JS, Image) khi chạy trên môi trường production
        if (config('app.env') === 'production' || request()->header('X-Forwarded-Proto') === 'https') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // Thiết lập ngôn ngữ thời gian tiếng Việt (ví dụ: 5 phút trước, 2 giờ trước)
        Carbon::setLocale('vi');

        // Sử dụng giao diện phân trang Bootstrap 5 chuẩn thay vì Tailwind mặc định
        Paginator::useBootstrapFive();

        // Chia sẻ danh mục chuyên đề & cài đặt giao diện toàn cục (chỉ truy vấn 1 lần duy nhất mỗi request)
        View::composer('*', function ($view) {
            static $cachedShared = null;

            if ($cachedShared === null) {
                $cachedShared = [];
                try {
                    if (Schema::hasTable('categories')) {
                        $cachedShared['globalCategories'] = Category::withCount('posts')->orderBy('id', 'asc')->get();
                    }

                    if (Schema::hasTable('settings')) {
                        $cachedShared['siteSettings'] = Setting::getAllSettings();
                    }

                    if (Schema::hasTable('users')) {
                        $authorUser = User::where('role', 'admin')->orderBy('id', 'asc')->first() ?: User::first();
                        if (!$authorUser) {
                            $authorUser = new User([
                                'name' => 'Bùi Viết Khánh',
                                'avatar' => 'assets/images/admin-khanh.jpg',
                                'role_title' => 'Founder & Ban Quản trị',
                                'bio' => 'Chia sẻ chiến lược kinh doanh, quản trị dòng tiền và đầu tư tài chính.',
                            ]);
                        }
                        $cachedShared['authorUser'] = $authorUser;
                        $cachedShared['currentUser'] = Auth::user();
                    }

                    $pendingProposalsCount = 0;
                    if (Schema::hasTable('proposals')) {
                        $pendingProposalsCount = Proposal::where('is_read', false)->count();
                        $cachedShared['pendingProposalsCount'] = $pendingProposalsCount;
                        $cachedShared['latestProposals'] = Proposal::orderBy('id', 'desc')->take(8)->get();
                    }

                    $recentCommentsCount = 0;
                    if (Schema::hasTable('comments')) {
                        $cachedShared['latestComments'] = Comment::with('post')->orderBy('id', 'desc')->take(8)->get();
                        $recentCommentsCount = Comment::where('is_read', false)->count();
                        $cachedShared['recentCommentsCount'] = $recentCommentsCount;
                    }

                    $unreadReportCount = 0;
                    $unreadSupportCount = 0;
                    if (Auth::check() && Schema::hasTable('user_notifications')) {
                        if (in_array(Auth::user()->role, ['admin', 'subadmin'], true)) {
                            $cachedShared['latestCommentReports'] = UserNotification::with('post')
                                ->where('user_id', Auth::id())
                                ->where('type', 'comment_report')
                                ->orderBy('id', 'desc')
                                ->take(8)
                                ->get();
                            $unreadReportCount = UserNotification::where('user_id', Auth::id())
                                ->where('type', 'comment_report')
                                ->where('is_read', false)
                                ->count();
                            $cachedShared['unreadReportCount'] = $unreadReportCount;

                            $cachedShared['latestPasswordSupports'] = UserNotification::where('user_id', Auth::id())
                                ->where('type', 'password_support')
                                ->orderBy('id', 'desc')
                                ->take(8)
                                ->get();
                            $unreadSupportCount = UserNotification::where('user_id', Auth::id())
                                ->where('type', 'password_support')
                                ->where('is_read', false)
                                ->count();
                            $cachedShared['unreadSupportCount'] = $unreadSupportCount;

                            if (Schema::hasTable('password_reset_requests')) {
                                $pwdReqQuery = \App\Models\PasswordResetRequest::where('status', 'pending');
                                if (!Auth::user()->isAdmin()) {
                                    $pwdReqQuery->whereHas('user', fn ($q) => $q->where('role', 'user'));
                                }
                                $cachedShared['pendingPasswordRequestsCount'] = $pwdReqQuery->count();
                            }
                        } else {
                            $cachedShared['memberNotifications'] = UserNotification::where('user_id', Auth::id())
                                ->orderBy('id', 'desc')
                                ->take(12)
                                ->get();
                            $cachedShared['memberUnreadCount'] = UserNotification::where('user_id', Auth::id())
                                ->where('is_read', false)
                                ->count();
                        }
                    }

                    $cachedShared['unreadNotifCount'] = (Auth::user()?->isAdmin() ? $pendingProposalsCount : 0) + $recentCommentsCount + $unreadReportCount + $unreadSupportCount;
                } catch (\Throwable $e) {
                    // Fallback nếu database chưa khởi tạo hoặc đang chạy migration
                }
            }

            foreach ($cachedShared as $key => $val) {
                $view->with($key, $val);
            }
        });
    }
}
