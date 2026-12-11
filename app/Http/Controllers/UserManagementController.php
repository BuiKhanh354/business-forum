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
}
