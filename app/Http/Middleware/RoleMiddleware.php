<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Kiểm tra quyền truy cập theo vai trò (admin, subadmin, user).
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập để tiếp tục.'], 401);
            }
            $loginRoute = $request->is('admin*') ? 'admin.login' : 'login';
            return redirect()->route($loginRoute)->with('error', 'Vui lòng đăng nhập để tiếp tục.');
        }

        $user = Auth::user();

        if (isset($user->is_active) && !$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Tài khoản của bạn đã bị khóa.'], 403);
            }
            return redirect()->route('login')->with('error', 'Tài khoản của bạn đã bị khóa bởi quản trị viên.');
        }

        if (!empty($roles) && !in_array($user->role ?? 'user', $roles, true)) {
            $message = 'Bạn không có quyền truy cập chức năng này!';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message], 403);
            }
            if ($user->canAccessAdmin()) {
                return redirect()->route('admin.posts')->with('error', $message);
            }
            return redirect()->route('home')->with('error', $message);
        }

        return $next($request);
    }
}
