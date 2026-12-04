<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Giao diện đăng nhập Thành viên
     */
    public function login()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('pages.login');
    }

    /**
     * Giao diện đăng nhập Quản trị viên riêng (Admin & Subadmin)
     */
    public function adminLogin()
    {
        if (Auth::check()) {
            return Auth::user()->canAccessAdmin()
                ? redirect()->route('admin.posts')
                : redirect()->route('home')->with('error', 'Tài khoản của bạn không có quyền truy cập trang Quản trị.');
        }

        return view('pages.admin-login');
    }

    /**
     * Xử lý đăng nhập riêng cho Admin & Subadmin
     */
    public function authenticateAdmin(Request $request)
    {
        $request->merge(['_admin_portal' => true]);
        return $this->authenticate($request);
    }

    /**
     * Giao diện đăng ký tài khoản thành viên mới
     */
    public function register()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('pages.register');
    }

    /**
     * Xử lý đăng ký tài khoản thành viên mới (kèm Mã PIN Smart OTP 6 số tự đặt)
     */
    public function storeRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'security_pin' => 'required|digits:6',
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'email.required' => 'Vui lòng nhập địa chỉ email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email này đã được đăng ký, vui lòng dùng email khác.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
            'security_pin.required' => 'Vui lòng tự đặt Mã PIN Smart OTP 6 số để khôi phục mật khẩu khi quên.',
            'security_pin.digits' => 'Mã PIN Smart OTP phải gồm đúng 6 chữ số.',
        ]);

        $user = User::create([
            'name' => trim($request->input('name')),
            'email' => mb_strtolower(trim($request->input('email'))),
            'password' => Hash::make($request->input('password')),
            'security_pin' => Hash::make(trim($request->input('security_pin'))),
            'role' => 'user',
            'is_active' => true,
            'role_title' => 'Thành viên',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Đăng ký tài khoản thành công! Chào mừng ' . $user->name . '.');
    }

    /**
     * Xử lý đăng nhập (Admin, Subadmin và Thành viên)
     */
    public function authenticate(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ], [
            'login.required' => 'Vui lòng nhập Email hoặc Tên đăng nhập.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        $loginInput = trim($request->input('login'));
        $password = $request->input('password');
        $remember = $request->boolean('remember');

        $user = User::where('email', $loginInput)
            ->orWhere('name', $loginInput)
            ->first();

        // Nếu database chưa có tài khoản nào, tự tạo Admin Founder mặc định
        if (!$user && User::count() === 0) {
            $userData = [
                'name' => 'Bùi Viết Khánh',
                'email' => 'admin@gmail.com',
                'password' => Hash::make($password ?: 'password123'),
                'role' => 'admin',
                'is_active' => true,
                'role_title' => 'Founder & Ban Quản trị',
                'avatar' => 'assets/images/admin-khanh.jpg',
                'bio' => 'Chia sẻ chiến lược kinh doanh, quản trị dòng tiền và đầu tư tài chính.',
                'phone' => '0900 123 456',
            ];
            $user = User::create($userData);
            $isValid = true;
        } else {
            $isValid = $user && Hash::check($password, $user->password);
        }

        if ($user && $isValid) {
            if (isset($user->is_active) && !$user->is_active) {
                $lockedMsg = 'Tài khoản này đang bị khóa. Vui lòng liên hệ Quản trị viên.';
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => $lockedMsg], 403);
                }
                return back()->withInput($request->only('login', 'remember'))->with('error', $lockedMsg);
            }

            if ($request->boolean('_admin_portal') && !$user->canAccessAdmin()) {
                $denyMsg = 'Email/Tên đăng nhập hoặc mật khẩu không chính xác!';
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => $denyMsg], 422);
                }
                return back()->withInput($request->only('login', 'remember'))->with('error', $denyMsg);
            }

            if (!$request->boolean('_admin_portal') && $user->isAdmin()) {
                $denyMsg = 'Email/Tên đăng nhập hoặc mật khẩu không chính xác!';
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => $denyMsg], 422);
                }
                return back()->withInput($request->only('login', 'remember'))->with('error', $denyMsg);
            }

            Auth::login($user, $remember);
            $request->session()->regenerate();

            $targetUrl = $request->boolean('_admin_portal') ? route('admin.posts') : route('home');

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Đăng nhập thành công! Chào mừng ' . $user->name,
                    'redirect' => $targetUrl,
                ]);
            }

            return redirect()->intended($targetUrl)->with('success', 'Đăng nhập thành công! Chào mừng ' . $user->name);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Email/Tên đăng nhập hoặc mật khẩu không chính xác!',
            ], 422);
        }

        return back()
            ->withInput($request->only('login', 'remember'))
            ->with('error', 'Email/Tên đăng nhập hoặc mật khẩu không chính xác!');
    }

    /**
     * Đăng xuất
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã đăng xuất an toàn.',
                'redirect' => route('home'),
            ]);
        }

        return redirect()->route('home')->with('success', 'Bạn đã đăng xuất an toàn.');
    }

    /**
     * Giao diện Quên mật khẩu
     */
    public function forgotPassword()
    {
        return view('pages.forgot-password');
    }

    /**
     * Đặt lại mật khẩu ngay lập tức bằng Mã PIN Smart OTP 6 số do người dùng tự đặt
     */
    public function resetPasswordWithPin(Request $request)
    {
        $request->validate([
            'email'        => 'required|email',
            'security_pin' => 'required|digits:6',
            'password'     => 'required|string|min:6|confirmed',
        ], [
            'email.required'        => 'Vui lòng nhập email đã đăng ký.',
            'email.email'           => 'Email không đúng định dạng.',
            'security_pin.required' => 'Vui lòng nhập Mã PIN 6 số.',
            'security_pin.digits'   => 'Mã PIN phải gồm đúng 6 chữ số.',
            'password.required'     => 'Vui lòng nhập mật khẩu mới.',
            'password.min'          => 'Mật khẩu mới phải có ít nhất 6 ký tự.',
            'password.confirmed'    => 'Xác nhận mật khẩu mới không khớp.',
        ]);

        $email = mb_strtolower(trim($request->input('email')));
        $throttleKey = 'pin-reset:' . $email . '|' . $request->ip();

        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = \Illuminate\Support\Facades\RateLimiter::availableIn($throttleKey);
            $minutes = (int) ceil($seconds / 60);
            return back()->withInput()->with('pin_error', "Bạn đã nhập sai Mã PIN quá 5 lần. Vui lòng thử lại sau {$minutes} phút.");
        }

        $user = User::where('email', $email)->first();
        if (!$user || empty($user->security_pin)) {
            \Illuminate\Support\Facades\RateLimiter::hit($throttleKey, 900);
            return back()->withInput()->with('pin_error', 'Email không tồn tại hoặc tài khoản này chưa thiết lập Mã PIN Smart OTP 6 số.');
        }

        if (!Hash::check(trim($request->input('security_pin')), $user->security_pin)) {
            \Illuminate\Support\Facades\RateLimiter::hit($throttleKey, 900);
            return back()->withInput()->with('pin_error', 'Mã PIN 6 số không chính xác!');
        }

        \Illuminate\Support\Facades\RateLimiter::clear($throttleKey);

        $user->password = Hash::make($request->input('password'));
        $user->save();

        $loginRoute = $user->isAdmin() ? 'admin.login' : 'login';
        return redirect()->route($loginRoute)->with('success', 'Đặt lại mật khẩu bằng Mã PIN Smart OTP thành công! Bạn có thể đăng nhập ngay.');
    }

    /**
     * Thành viên gửi yêu cầu nhờ Admin cấp link đặt lại mật khẩu (khi quên cả Mã PIN)
     */
    public function requestAdminReset(Request $request)
    {
        $request->validate([
            'email'   => 'required|email',
            'contact' => 'required|string|max:120',
        ], [
            'email.required'   => 'Vui lòng nhập email tài khoản của bạn.',
            'email.email'      => 'Email không đúng định dạng.',
            'contact.required' => 'Vui lòng nhập SĐT hoặc Zalo để Admin gửi lại link đặt lại mật khẩu.',
        ]);

        $email = mb_strtolower(trim($request->input('email')));
        $contact = trim($request->input('contact'));
        $throttleKey = 'admin-reset-req:' . $email . '|' . $request->ip();

        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($throttleKey, 2)) {
            return back()->withInput()->with('support_error', 'Bạn vừa gửi yêu cầu rồi, vui lòng đợi vài phút để Admin xử lý.');
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return back()->withInput()->with('support_error', 'Không tìm thấy tài khoản nào sử dụng email này.');
        }

        \Illuminate\Support\Facades\RateLimiter::hit($throttleKey, 300);

        $claimId = \Illuminate\Support\Str::random(32);
        \App\Models\PasswordResetRequest::create([
            'user_id'  => $user->id,
            'email'    => $email,
            'contact'  => $contact,
            'claim_id' => $claimId,
            'status'   => 'pending',
        ]);

        \Illuminate\Support\Facades\Cache::put("pwd_support_claim_{$claimId}", [
            'status'  => 'pending',
            'email'   => $email,
            'contact' => $contact,
            'token'   => null,
        ], now()->addMinutes(30));
        \Illuminate\Support\Facades\Cache::put("pwd_support_latest_claim_{$email}", $claimId, now()->addMinutes(30));
        session(['pwd_support_claim' => ['claim_id' => $claimId, 'email' => $email, 'contact' => $contact]]);

        $targetRoles = $user->role === 'user' ? ['admin', 'subadmin'] : ['admin'];
        $handlers = User::whereIn('role', $targetRoles)->get();
        foreach ($handlers as $handler) {
            \App\Models\UserNotification::create([
                'user_id'    => $handler->id,
                'actor_name' => $user->name,
                'type'       => 'password_support',
                'message'    => "nhờ cấp lại mật khẩu ({$user->email} • Zalo/SĐT: {$contact})",
            ]);
        }

        return back()->with('support_success', 'Đã gửi yêu cầu tới Admin! Hệ thống đang chờ Admin bấm duyệt và sẽ tự động chuyển bạn sang trang đặt lại mật khẩu.');
    }

    /**
     * Kiểm tra trạng thái duyệt cấp lại mật khẩu tự động cho trình duyệt đang chờ
     */
    public function checkAdminResetStatus()
    {
        $claim = session('pwd_support_claim');
        if (!$claim || empty($claim['claim_id'])) {
            return response()->json(['approved' => false]);
        }

        $data = \Illuminate\Support\Facades\Cache::get("pwd_support_claim_{$claim['claim_id']}");
        if (!is_array($data) || ($data['status'] ?? '') !== 'approved' || empty($data['token'])) {
            return response()->json(['approved' => false]);
        }

        return response()->json([
            'approved'     => true,
            'redirect_url' => route('password.reset.token', [
                'token' => $data['token'],
                'email' => $data['email'],
            ]),
        ]);
    }

    /**
     * Giao diện đặt lại mật khẩu qua Link 1 lần do Admin cấp
     */
    public function showTokenResetForm(Request $request, string $token)
    {
        $email = mb_strtolower(trim((string) $request->query('email', '')));
        return view('pages.reset-password-link', compact('token', 'email'));
    }

    /**
     * Xử lý đổi mật khẩu mới từ Link 1 lần do Admin cấp
     */
    public function resetPasswordByToken(Request $request)
    {
        $request->validate([
            'token'        => 'required|string',
            'email'        => 'required|email',
            'password'     => 'required|string|min:6|confirmed',
            'security_pin' => 'nullable|digits:6',
        ], [
            'email.required'      => 'Thiếu thông tin email tài khoản.',
            'password.required'   => 'Vui lòng nhập mật khẩu mới.',
            'password.min'        => 'Mật khẩu mới phải có ít nhất 6 ký tự.',
            'password.confirmed'  => 'Xác nhận mật khẩu mới không khớp.',
            'security_pin.digits' => 'Mã PIN Smart OTP mới phải gồm đúng 6 chữ số.',
        ]);

        $email = mb_strtolower(trim($request->input('email')));
        $record = \Illuminate\Support\Facades\DB::table('password_reset_tokens')->where('email', $email)->first();

        if (!$record || !Hash::check(trim($request->input('token')), $record->token)) {
            return back()->withInput()->with('error', 'Link đặt lại mật khẩu không hợp lệ hoặc đã được sử dụng!');
        }

        if (\Carbon\Carbon::parse($record->created_at)->addMinutes(30)->isPast()) {
            \Illuminate\Support\Facades\DB::table('password_reset_tokens')->where('email', $email)->delete();
        \App\Models\PasswordResetRequest::where('email', $email)
            ->whereIn('status', ['pending', 'approved'])
            ->update(['status' => 'completed']);
        session()->forget('pwd_support_claim');
            return back()->withInput()->with('error', 'Link đặt lại mật khẩu đã hết hạn (quá 30 phút). Vui lòng nhờ Admin cấp lại link mới.');
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return back()->withInput()->with('error', 'Không tìm thấy tài khoản.');
        }

        $user->password = Hash::make($request->input('password'));
        if ($request->filled('security_pin')) {
            $user->security_pin = Hash::make(trim($request->input('security_pin')));
        }
        $user->save();

        \Illuminate\Support\Facades\DB::table('password_reset_tokens')->where('email', $email)->delete();
        \App\Models\PasswordResetRequest::where('email', $email)
            ->whereIn('status', ['pending', 'approved'])
            ->update(['status' => 'completed']);
        session()->forget('pwd_support_claim');

        $loginRoute = $user->isAdmin() ? 'admin.login' : 'login';
        return redirect()->route($loginRoute)->with('success', 'Đặt lại mật khẩu thành công! Bạn có thể đăng nhập bằng mật khẩu mới.');
    }
}
