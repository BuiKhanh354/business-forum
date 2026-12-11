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
                    $cachedShared['globalCategories'] = \Illuminate\Support\Facades\Cache::remember('shared_global_categories', 60, function () {
                        return Category::withCount('posts')->orderBy('id', 'asc')->get();
                    });

                    $cachedShared['siteSettings'] = Setting::getAllSettings();

                    $authorUser = \Illuminate\Support\Facades\Cache::remember('shared_author_user', 300, function () {
                        return User::where('role', 'admin')->orderBy('id', 'asc')->first() ?: User::first();
                    });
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

                    if (Auth::check()) {
                        $authUser = Auth::user();
                        if (in_array($authUser->role, ['admin', 'subadmin'], true)) {
                            $pendingProposalsCount = 0;
                            if ($authUser->isAdmin()) {
                                $pendingProposalsCount = Proposal::where('is_read', false)->count();
                                $cachedShared['latestProposals'] = Proposal::orderBy('id', 'desc')->take(8)->get();
                            }
                            $cachedShared['pendingProposalsCount'] = $pendingProposalsCount;

                            $cachedShared['latestComments'] = Comment::with('post:id,title')->orderBy('id', 'desc')->take(8)->get();
                            $recentCommentsCount = Comment::where('is_read', false)->count();
                            $cachedShared['recentCommentsCount'] = $recentCommentsCount;

                            $cachedShared['latestCommentReports'] = UserNotification::with('post:id,title')
                                ->where('user_id', $authUser->id)
                                ->where('type', 'comment_report')
                                ->orderBy('id', 'desc')
                                ->take(8)
                                ->get();
                            $unreadReportCount = UserNotification::where('user_id', $authUser->id)
                                ->where('type', 'comment_report')
                                ->where('is_read', false)
                                ->count();
                            $cachedShared['unreadReportCount'] = $unreadReportCount;

                            $cachedShared['unreadNotifCount'] = $pendingProposalsCount + $recentCommentsCount + $unreadReportCount;
                        } else {
                            $cachedShared['memberNotifications'] = UserNotification::where('user_id', $authUser->id)
                                ->orderBy('id', 'desc')
                                ->take(12)
                                ->get();
                            $cachedShared['memberUnreadCount'] = UserNotification::where('user_id', $authUser->id)
                                ->where('is_read', false)
                                ->count();
                        }
                    }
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
