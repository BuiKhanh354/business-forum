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
     * Xử lý đăng ký tài khoản thành viên mới
     */
    public function storeRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'email.required' => 'Vui lòng nhập địa chỉ email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email này đã được đăng ký, vui lòng dùng email khác.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ]);

        $user = User::create([
            'name' => trim($request->input('name')),
            'email' => mb_strtolower(trim($request->input('email'))),
            'password' => Hash::make($request->input('password')),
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

        return redirect()->route('home')->with('toast_success', 'Đã đăng xuất an toàn.');
    }

    /**
     * Giao diện Quên mật khẩu
     */
    public function forgotPassword()
    {
        return view('pages.forgot-password');
    }

    /**
     * Gửi mã xác nhận 6 số về Email đã đăng ký (Quên mật khẩu)
     */
    public function sendResetCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Vui lòng nhập email đã đăng ký.',
            'email.email'    => 'Địa chỉ email không hợp lệ.',
        ]);

        $email = mb_strtolower(trim($request->input('email')));
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withInput()->with('email_error', 'Không tìm thấy tài khoản nào sử dụng email này!');
        }

        $code = (string) random_int(100000, 999999);

        \Illuminate\Support\Facades\DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            ['token' => Hash::make($code), 'created_at' => now()]
        );

        $brandName = trim((string) \App\Models\Setting::get('mail_from_name', '')) ?: $request->getHost();
        $resetUrl = route('password.reset.form', ['email' => $email]);
        $html = "
            <div style='font-family: -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Arial, sans-serif; max-width: 520px; margin: 0 auto; padding: 28px 24px; border: 1px solid #e2e8f0; border-radius: 14px; background: #ffffff;'>
                <div style='font-size: 11px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; color: #2563eb; margin-bottom: 6px;'>Xác minh bảo mật • {$brandName}</div>
                <h2 style='color: #0f172a; margin: 0 0 14px; font-size: 20px;'>Mã OTP đặt lại mật khẩu</h2>
                <p style='color: #334155; font-size: 14px; line-height: 1.6; margin: 0 0 10px;'>Xin chào <strong>{$user->name}</strong>,</p>
                <p style='color: #334155; font-size: 14px; line-height: 1.6; margin: 0 0 16px;'>Hệ thống nhận được yêu cầu khôi phục mật khẩu cho tài khoản <strong>{$email}</strong>. Vui lòng sử dụng mã OTP 6 số bên dưới:</p>
                <div style='font-size: 30px; font-weight: 800; letter-spacing: 8px; color: #1d4ed8; background: #eff6ff; border: 1px dashed #93c5fd; padding: 16px 20px; border-radius: 10px; text-align: center; margin: 18px 0;'>{$code}</div>
                <p style='font-size: 13px; color: #64748b; line-height: 1.5; margin: 0 0 18px;'>Mã có hiệu lực trong <strong>15 phút</strong>. Tuyệt đối không chia sẻ mã này cho bất kỳ ai. Nếu bạn không yêu cầu đặt lại mật khẩu, vui lòng bỏ qua email này.</p>
                <p style='margin: 0;'><a href='{$resetUrl}' style='display:inline-block; padding: 11px 22px; background:#2563eb; color:#ffffff; text-decoration:none; border-radius:8px; font-weight:600; font-size:14px;'>Đặt lại mật khẩu ngay</a></p>
            </div>
        ";

        $mailResult = \App\Services\MailConfigService::sendOtpEmail(
            $email,
            "Mã OTP đặt lại mật khẩu: {$code} ({$brandName})",
            $html,
            $code
        );

        if (!$mailResult['ok']) {
            return back()->withInput()->with('email_error', $mailResult['message']);
        }

        $successMsg = !empty($mailResult['local_preview'])
            ? "Chưa cấu hình SMTP trên local — Mã xác nhận test của bạn là: {$code} (cũng đã lưu trong laravel.log)."
            : 'Mã xác nhận 6 số đã được gửi về email ' . $email . '. Vui lòng kiểm tra hộp thư (hoặc thư mục Spam).';

        return redirect()->route('password.reset.form', ['email' => $email])
            ->with('success', $successMsg);
    }

    /**
     * Giao diện nhập mã xác nhận OTP Email và mật khẩu mới
     */
    public function resetPasswordForm(Request $request)
    {
        $email = $request->query('email', old('email', ''));
        return view('pages.reset-password', compact('email'));
    }

    /**
     * Xác nhận mã OTP 6 số từ Email và đổi mật khẩu mới
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'code'     => 'required|string|size:6',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'email.required'     => 'Vui lòng nhập email.',
            'code.required'      => 'Vui lòng nhập mã xác nhận 6 số.',
            'code.size'          => 'Mã xác nhận phải gồm đúng 6 chữ số.',
            'password.min'       => 'Mật khẩu mới phải có ít nhất 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
        ]);

        $email = mb_strtolower(trim($request->input('email')));
        $record = \Illuminate\Support\Facades\DB::table('password_reset_tokens')->where('email', $email)->first();

        if (!$record || !Hash::check(trim($request->input('code')), $record->token)) {
            return back()->withInput()->with('error', 'Mã xác nhận không chính xác!');
        }

        if (\Carbon\Carbon::parse($record->created_at)->addMinutes(15)->isPast()) {
            return back()->withInput()->with('error', 'Mã xác nhận đã hết hạn (quá 15 phút). Vui lòng gửi lại mã mới.');
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return back()->withInput()->with('error', 'Không tìm thấy tài khoản.');
        }

        $user->password = Hash::make($request->input('password'));
        $user->save();

        \Illuminate\Support\Facades\DB::table('password_reset_tokens')->where('email', $email)->delete();

        $loginRoute = $user->isAdmin() ? 'admin.login' : 'login';
        return redirect()->route($loginRoute)->with('success', 'Đặt lại mật khẩu thành công! Bạn có thể đăng nhập bằng mật khẩu mới.');
    }

    /**
     * Chuyển hướng người dùng sang trang đăng nhập Google OAuth 2.0
     */
    public function redirectToGoogle()
    {
        if (!\App\Services\GoogleAuthService::isConfigured()) {
            return redirect()->route('login')->with('error', 'Đăng nhập bằng Google chưa được cấu hình Client ID / Secret trong Quản trị.');
        }

        $state = \Illuminate\Support\Str::random(40);
        session(['google_oauth_state' => $state]);

        $query = http_build_query([
            'client_id'     => \App\Services\GoogleAuthService::getClientId(),
            'redirect_uri'  => route('auth.google.callback'),
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'state'         => $state,
            'prompt'        => 'select_account',
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?' . $query);
    }

    /**
     * Xử lý callback từ Google sau khi người dùng xác thực tài khoản Gmail
     */
    public function handleGoogleCallback(Request $request)
    {
        if ($request->filled('error')) {
            return redirect()->route('login')->with('error', 'Bạn đã hủy đăng nhập bằng Google.');
        }

        $sessionState = session()->pull('google_oauth_state');
        if (!$sessionState || !hash_equals($sessionState, (string) $request->input('state'))) {
            return redirect()->route('login')->with('error', 'Phiên đăng nhập Google không hợp lệ hoặc đã hết hạn. Vui lòng thử lại.');
        }

        $code = (string) $request->input('code');
        if ($code === '') {
            return redirect()->route('login')->with('error', 'Không nhận được mã xác thực từ Google.');
        }

        try {
            $tokenResponse = \Illuminate\Support\Facades\Http::asForm()->timeout(15)->post('https://oauth2.googleapis.com/token', [
                'code'          => $code,
                'client_id'     => \App\Services\GoogleAuthService::getClientId(),
                'client_secret' => \App\Services\GoogleAuthService::getClientSecret(),
                'redirect_uri'  => route('auth.google.callback'),
                'grant_type'    => 'authorization_code',
            ]);

            if (!$tokenResponse->successful() || empty($tokenResponse->json('access_token'))) {
                return redirect()->route('login')->with('error', 'Không thể xác thực với Google. Vui lòng kiểm tra lại Client ID / Secret và Redirect URI.');
            }

            $userInfoResponse = \Illuminate\Support\Facades\Http::withToken($tokenResponse->json('access_token'))
                ->timeout(15)
                ->get('https://www.googleapis.com/oauth2/v3/userinfo');

            if (!$userInfoResponse->successful()) {
                return redirect()->route('login')->with('error', 'Không thể lấy thông tin tài khoản Google.');
            }

            $googleUser = $userInfoResponse->json();
            $email = mb_strtolower(trim((string) ($googleUser['email'] ?? '')));
            $googleId = (string) ($googleUser['sub'] ?? '');

            if ($email === '' || $googleId === '' || empty($googleUser['email_verified'])) {
                return redirect()->route('login')->with('error', 'Tài khoản Google chưa xác minh Email hợp lệ.');
            }

            $user = User::where('google_id', $googleId)
                ->orWhere('email', $email)
                ->first();

            if ($user) {
                if (!$user->is_active) {
                    return redirect()->route('login')->with('error', 'Tài khoản của bạn hiện đang bị khóa.');
                }

                if ($user->role !== 'user') {
                    return redirect()->route('admin.login')->with('error', 'Tài khoản quản trị vui lòng đăng nhập bằng mật khẩu tại cổng Quản trị.');
                }

                $dirty = false;
                if (empty($user->google_id)) {
                    $user->google_id = $googleId;
                    $dirty = true;
                }
                if (empty($user->email_verified_at)) {
                    $user->email_verified_at = now();
                    $dirty = true;
                }
                if (empty($user->avatar) && !empty($googleUser['picture'])) {
                    $user->avatar = $googleUser['picture'];
                    $dirty = true;
                }
                if ($dirty) {
                    $user->save();
                }
            } else {
                $user = User::create([
                    'name'              => trim((string) ($googleUser['name'] ?? explode('@', $email)[0])),
                    'email'             => $email,
                    'google_id'         => $googleId,
                    'avatar'            => $googleUser['picture'] ?? null,
                    'password'          => Hash::make(\Illuminate\Support\Str::random(32)),
                    'role'              => 'user',
                    'is_active'         => true,
                    'email_verified_at' => now(),
                ]);
            }

            Auth::login($user, true);
            $request->session()->regenerate();

            return redirect()->route('home')->with('success', 'Đăng nhập bằng Google thành công!');
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Google OAuth callback error: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Có lỗi kết nối tới Google. Vui lòng thử lại sau.');
        }
    }
}
