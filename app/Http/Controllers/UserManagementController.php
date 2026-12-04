<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    /**
     * Danh sách tài khoản và phân quyền (Chỉ Admin)
     */
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('keyword')) {
            $kw = trim($request->input('keyword'));
            $query->where(function ($q) use ($kw) {
                $q->where('name', 'LIKE', "%{$kw}%")
                  ->orWhere('email', 'LIKE', "%{$kw}%")
                  ->orWhere('role_title', 'LIKE', "%{$kw}%");
            });
        }

        if ($request->filled('role') && in_array($request->input('role'), ['admin', 'subadmin', 'user'], true)) {
            $query->where('role', $request->input('role'));
        }

        $users = $query->orderByRaw("FIELD(role, 'admin', 'subadmin', 'user')")->orderBy('id', 'desc')->paginate(12)->withQueryString();

        $counts = [
            'total' => User::count(),
            'admin' => User::where('role', 'admin')->count(),
            'subadmin' => User::where('role', 'subadmin')->count(),
            'user' => User::where('role', 'user')->count(),
        ];

        return view('pages.manage-users', compact('users', 'counts'));
    }

    /**
     * Admin tạo tài khoản mới (có thể chọn quyền ngay)
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,subadmin,user',
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'email.required' => 'Vui lòng nhập địa chỉ email.',
            'email.unique' => 'Email này đã tồn tại trong hệ thống.',
            'password.min' => 'Mật khẩu tối thiểu 6 ký tự.',
        ]);

        $role = $request->input('role');
        $defaultTitle = match ($role) {
            'admin' => 'Quản trị viên',
            'subadmin' => 'Subadmin',
            default => 'Thành viên',
        };

        User::create([
            'name' => trim($request->input('name')),
            'email' => mb_strtolower(trim($request->input('email'))),
            'password' => Hash::make($request->input('password')),
            'role' => $role,
            'is_active' => true,
            'role_title' => $request->input('role_title') ?: $defaultTitle,
        ]);

        return redirect()->back()->with('success', 'Đã tạo tài khoản "' . $request->input('name') . '" thành công!');
    }

    /**
     * Thay đổi quyền tài khoản (user <-> subadmin <-> admin)
     */
    public function updateRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|in:admin,subadmin,user',
        ]);

        $targetUser = User::findOrFail($id);
        $newRole = $request->input('role');

        if ($targetUser->id === Auth::id() && $newRole !== 'admin') {
            return redirect()->back()->with('error', 'Bạn không thể tự hạ quyền tài khoản Admin đang đăng nhập!');
        }

        $targetUser->role = $newRole;
        if (in_array($targetUser->role_title, ['Thành viên', 'Subadmin', 'Quản trị viên', null, ''], true)) {
            $targetUser->role_title = match ($newRole) {
                'admin' => 'Quản trị viên',
                'subadmin' => 'Subadmin',
                default => 'Thành viên',
            };
        }
        $targetUser->save();

        $roleLabel = match ($newRole) {
            'admin' => 'Admin',
            'subadmin' => 'Subadmin',
            default => 'Thành viên',
        };

        return redirect()->back()->with('success', 'Đã cập nhật quyền cho "' . $targetUser->name . '" thành ' . $roleLabel . '!');
    }

    /**
     * Khóa hoặc mở khóa tài khoản
     */
    public function toggleStatus($id)
    {
        $targetUser = User::findOrFail($id);

        if ($targetUser->id === Auth::id()) {
            return redirect()->back()->with('error', 'Không thể tự khóa tài khoản đang đăng nhập!');
        }

        $targetUser->is_active = !$targetUser->is_active;
        $targetUser->save();

        $msg = $targetUser->is_active
            ? 'Đã mở khóa tài khoản "' . $targetUser->name . '".'
            : 'Đã khóa tài khoản "' . $targetUser->name . '".';

        return redirect()->back()->with('success', $msg);
    }

    /**
     * Xóa tài khoản
     */
    public function destroy($id)
    {
        $targetUser = User::findOrFail($id);

        if ($targetUser->id === Auth::id()) {
            return redirect()->back()->with('error', 'Không thể tự xóa tài khoản đang đăng nhập!');
        }

        $name = $targetUser->name;
        $targetUser->delete();

        return redirect()->back()->with('success', 'Đã xóa tài khoản "' . $name . '".');
    }

    /**
     * Tab riêng: Danh sách yêu cầu cấp lại mật khẩu từ người dùng
     */
    public function passwordRequests(Request $request)
    {
        $currentUser = Auth::user();
        $status = $request->query('status', 'pending');

        $baseQuery = \App\Models\PasswordResetRequest::with(['user', 'approver']);
        if (!$currentUser->isAdmin()) {
            // Subadmin chỉ hỗ trợ thành viên thường (user)
            $baseQuery->whereHas('user', fn ($q) => $q->where('role', 'user'));
        }

        $counts = [
            'pending'   => (clone $baseQuery)->where('status', 'pending')->count(),
            'approved'  => (clone $baseQuery)->where('status', 'approved')->count(),
            'completed' => (clone $baseQuery)->where('status', 'completed')->count(),
            'all'       => (clone $baseQuery)->count(),
        ];

        $query = clone $baseQuery;
        if (in_array($status, ['pending', 'approved', 'completed'], true)) {
            $query->where('status', $status);
        }

        if ($request->filled('keyword')) {
            $kw = trim($request->input('keyword'));
            $query->where(function ($q) use ($kw) {
                $q->where('email', 'like', "%{$kw}%")
                  ->orWhere('contact', 'like', "%{$kw}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$kw}%"));
            });
        }

        $requests = $query->orderBy('id', 'desc')->paginate(15)->withQueryString();

        return view('pages.password-requests', compact('requests', 'counts', 'status'));
    }

    /**
     * Duyệt yêu cầu cấp lại mật khẩu: tự động mở khóa phiên chờ + tạo link dự phòng 1 lần
     */
    public function approvePasswordRequest($id)
    {
        $currentUser = Auth::user();
        $resetReq = \App\Models\PasswordResetRequest::with('user')->findOrFail($id);
        $targetUser = $resetReq->user;

        if (!$targetUser) {
            return back()->with('error', 'Tài khoản không còn tồn tại.');
        }

        if (!$currentUser->isAdmin() && $targetUser->role !== 'user') {
            return back()->with('error', 'Subadmin chỉ được hỗ trợ đặt lại mật khẩu cho Thành viên thường.');
        }

        $token = \Illuminate\Support\Str::random(48);
        $email = mb_strtolower($targetUser->email);

        \Illuminate\Support\Facades\DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            ['token' => Hash::make($token), 'created_at' => now()]
        );

        $resetReq->status = 'approved';
        $resetReq->approved_by = $currentUser->id;
        $resetReq->approved_at = now();
        $resetReq->save();

        // Tự động mở khóa cho trình duyệt đang chờ của thành viên
        \Illuminate\Support\Facades\Cache::put("pwd_support_claim_{$resetReq->claim_id}", [
            'status' => 'approved',
            'email'  => $email,
            'token'  => $token,
        ], now()->addMinutes(30));

        // Đánh dấu đã đọc thông báo liên quan
        \App\Models\UserNotification::where('type', 'password_support')
            ->where('message', 'like', "%{$email}%")
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $resetUrl = route('password.reset.token', ['token' => $token, 'email' => $email]);

        return redirect()->back()->with('reset_link_info', [
            'name'    => $targetUser->name,
            'email'   => $email,
            'contact' => $resetReq->contact,
            'url'     => $resetUrl,
        ]);
    }

    /**
     * Xóa bản ghi yêu cầu hỗ trợ mật khẩu
     */
    public function destroyPasswordRequest($id)
    {
        $currentUser = Auth::user();
        $resetReq = \App\Models\PasswordResetRequest::with('user')->findOrFail($id);

        if (!$currentUser->isAdmin() && $resetReq->user && $resetReq->user->role !== 'user') {
            return back()->with('error', 'Bạn không có quyền xóa yêu cầu này.');
        }

        $resetReq->delete();
        return redirect()->back()->with('success', 'Đã xóa yêu cầu hỗ trợ mật khẩu.');
    }
}
