<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserManagementController;

/*
|--------------------------------------------------------------------------
| Web Routes - KẾT NỐI Business Community
|--------------------------------------------------------------------------
*/

// Public Routes (Giao diện người dùng công khai)
Route::get('/', [BlogController::class, 'home'])->name('home');
Route::get('/ve-toi', [BlogController::class, 'about'])->name('about');
Route::get('/bai-viet/{id?}', [BlogController::class, 'postDetail'])->name('post.detail');
Route::post('/bai-viet/{id}/thich', [BlogController::class, 'togglePostLike'])->name('post.like');
Route::post('/bai-viet/{id}/binh-luan', [BlogController::class, 'storeComment'])->name('post.comment');
Route::post('/binh-luan/{id}/thich', [BlogController::class, 'toggleCommentLike'])->name('comment.like');
Route::get('/lien-he', [BlogController::class, 'contact'])->name('contact');
Route::post('/lien-he', [BlogController::class, 'submitProposal'])->name('contact.submit');
Route::post('/tin-nhan-rieng', [BlogController::class, 'submitQuickMessage'])->name('quick.message');
Route::post('/cai-dat-giao-dien/chuyen-giao-dien-nhanh', [AdminController::class, 'quickToggleTheme'])->name('theme.quickToggle');

// Authentication Routes (Đăng nhập Thành viên / Đăng ký / Đăng xuất)
Route::get('/dang-nhap', [AuthController::class, 'login'])->name('login');
Route::post('/dang-nhap', [AuthController::class, 'authenticate'])->name('login.submit');
Route::get('/dang-ky', [AuthController::class, 'register'])->name('register');
Route::post('/dang-ky', [AuthController::class, 'storeRegister'])->name('register.submit');
Route::get('/quen-mat-khau', [AuthController::class, 'forgotPassword'])->name('password.request');
Route::post('/quen-mat-khau/bang-ma-pin', [AuthController::class, 'resetPasswordWithPin'])->name('password.reset.pin');
Route::post('/quen-mat-khau/nho-admin', [AuthController::class, 'requestAdminReset'])->name('password.request.admin');
Route::get('/quen-mat-khau/trang-thai-ho-tro', [AuthController::class, 'checkAdminResetStatus'])->name('password.support.status');
Route::get('/dat-lai-mat-khau/{token}', [AuthController::class, 'showTokenResetForm'])->name('password.reset.token');
Route::post('/dat-lai-mat-khau-link', [AuthController::class, 'resetPasswordByToken'])->name('password.reset.token.submit');
Route::post('/dang-xuat', [AuthController::class, 'logout'])->name('logout');

// Cổng đăng nhập Quản trị viên riêng (Admin & Subadmin)
Route::get('/quan-tri/dang-nhap', [AuthController::class, 'adminLogin'])->name('admin.login');
Route::post('/quan-tri/dang-nhap', [AuthController::class, 'authenticateAdmin'])->name('admin.login.submit');

// Chỉnh sửa thông tin & đổi mật khẩu cá nhân + Thông báo cá nhân cho Thành viên đã đăng nhập
Route::middleware('auth')->group(function () {
    Route::get('/tai-khoan', [AdminController::class, 'profile'])->name('user.profile');
    Route::post('/tai-khoan', [AdminController::class, 'updateProfile'])->name('user.profile.update');
    Route::post('/tai-khoan/doi-mat-khau', [AdminController::class, 'changePassword'])->name('user.password.change');
    Route::post('/tai-khoan/ma-pin', [AdminController::class, 'updateSecurityPin'])->name('user.pin.update');
    Route::get('/thong-bao-ca-nhan/{id}', [BlogController::class, 'readMemberNotification'])->name('member.notifications.go');
    Route::post('/thong-bao-ca-nhan/da-doc', [BlogController::class, 'markMemberNotificationsRead'])->name('member.notifications.read');
    Route::post('/bai-viet/{id}/luu', [BlogController::class, 'toggleBookmark'])->name('post.bookmark');
    Route::get('/bai-viet-da-luu', [BlogController::class, 'savedPosts'])->name('member.bookmarks');
    Route::get('/bai-viet-da-thich', [BlogController::class, 'likedPosts'])->name('member.likes');
    Route::patch('/binh-luan/{id}/sua-cua-toi', [BlogController::class, 'updateMyComment'])->name('member.comments.update');
    Route::post('/binh-luan/{id}/bao-cao', [BlogController::class, 'reportComment'])->name('member.comments.report');
    Route::delete('/binh-luan/{id}/xoa-cua-toi', [BlogController::class, 'destroyMyComment'])->name('member.comments.destroy');
});

// Admin & Subadmin Workspace Routes (Chỉ Admin và Subadmin được truy cập)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,subadmin'])->group(function () {
    // Quản lý bài viết + Trang soạn thảo CKEditor
    Route::get('/bai-viet', [AdminController::class, 'posts'])->name('posts');
    Route::get('/bai-viet/tao-moi', [AdminController::class, 'createPost'])->name('posts.create');
    Route::post('/bai-viet', [AdminController::class, 'storePost'])->name('posts.store');
    Route::get('/bai-viet/{id}/chinh-sua', [AdminController::class, 'editPost'])->name('posts.edit');
    Route::put('/bai-viet/{id}', [AdminController::class, 'updatePost'])->name('posts.update');
    Route::delete('/bai-viet/{id}', [AdminController::class, 'destroyPost'])->name('posts.destroy');
    Route::patch('/bai-viet/{id}/chuyen-trang-thai', [AdminController::class, 'togglePostStatus'])->name('posts.toggle');
    Route::patch('/bai-viet/{id}/ghim', [AdminController::class, 'togglePostPin'])->name('posts.pin');
    Route::post('/ckeditor/upload-anh', [AdminController::class, 'uploadEditorImage'])->name('ckeditor.upload');

    // Quản lý danh mục
    Route::get('/danh-muc', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/danh-muc', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/danh-muc/{id}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/danh-muc/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Quản lý bình luận
    Route::get('/binh-luan', [AdminController::class, 'comments'])->name('comments');
    Route::post('/binh-luan/{id}/tra-loi', [AdminController::class, 'replyComment'])->name('comments.reply');
    Route::patch('/binh-luan/{id}/thich', [AdminController::class, 'toggleCommentLike'])->name('comments.like');
    Route::delete('/binh-luan/{id}', [AdminController::class, 'destroyComment'])->name('comments.destroy');

    // Thông tin cá nhân trong workspace
    Route::get('/thong-tin-ca-nhan', [AdminController::class, 'profile'])->name('profile');
    Route::post('/thong-tin-ca-nhan', [AdminController::class, 'updateProfile'])->name('profile.update');
    Route::post('/thong-tin-ca-nhan/doi-mat-khau', [AdminController::class, 'changePassword'])->name('password.change');

    // Trung tâm thông báo
    Route::get('/thong-bao', [AdminController::class, 'getNotifications'])->name('notifications');
    Route::post('/thong-bao/doc-muc', [AdminController::class, 'markSingleNotificationRead'])->name('notifications.readSingle');
    Route::post('/thong-bao/danh-dau-da-doc', [AdminController::class, 'markNotificationsRead'])->name('notifications.read');

    // Tab riêng xử lý Yêu cầu cấp lại mật khẩu (Admin & Subadmin)
    Route::get('/yeu-cau-mat-khau', [UserManagementController::class, 'passwordRequests'])->name('password.requests');
    Route::post('/yeu-cau-mat-khau/{id}/duyet', [UserManagementController::class, 'approvePasswordRequest'])->name('password.approve');
    Route::delete('/yeu-cau-mat-khau/{id}', [UserManagementController::class, 'destroyPasswordRequest'])->name('password.destroy');

    // Khu vực CHỈ DÀNH RIÊNG CHO ADMIN GỐC (Subadmin bị chặn)
    Route::middleware('role:admin')->group(function () {
        // Quản lý tài khoản & Phân quyền (Admin, Subadmin, Thành viên)
        Route::get('/tai-khoan', [UserManagementController::class, 'index'])->name('users.index');
        Route::post('/tai-khoan', [UserManagementController::class, 'store'])->name('users.store');
        Route::patch('/tai-khoan/{id}/quyen', [UserManagementController::class, 'updateRole'])->name('users.role');
        Route::patch('/tai-khoan/{id}/trang-thai', [UserManagementController::class, 'toggleStatus'])->name('users.toggle');
        Route::delete('/tai-khoan/{id}', [UserManagementController::class, 'destroy'])->name('users.destroy');

        // Quản lý Đề xuất & Thư ngỏ hợp tác (Subadmin KHÔNG được vào)
        Route::get('/de-xuat-hop-tac', [AdminController::class, 'proposals'])->name('proposals.index');
        Route::get('/de-xuat-hop-tac/{id}/tai-file', [AdminController::class, 'downloadProposalAttachment'])->name('proposals.download');
        Route::patch('/de-xuat-hop-tac/{id}/trang-thai', [AdminController::class, 'updateProposalStatus'])->name('proposals.status');
        Route::patch('/de-xuat-hop-tac/{id}/ghi-chu', [AdminController::class, 'updateProposalNotes'])->name('proposals.notes');
        Route::patch('/de-xuat-hop-tac/{id}/danh-dau', [AdminController::class, 'toggleProposalStar'])->name('proposals.star');
        Route::delete('/de-xuat-hop-tac/{id}', [AdminController::class, 'destroyProposal'])->name('proposals.destroy');

        // Cài đặt giao diện
        Route::get('/cai-dat-giao-dien', [AdminController::class, 'theme'])->name('theme');
        Route::post('/cai-dat-giao-dien', [AdminController::class, 'updateTheme'])->name('theme.update');
        Route::post('/cai-dat-giao-dien/khoi-phuc', [AdminController::class, 'resetTheme'])->name('theme.reset');

        // Cài đặt thông tin trang Liên hệ & Kết nối Hợp tác
        Route::get('/cai-dat-lien-he', [AdminController::class, 'contactSettings'])->name('contact.settings');
        Route::post('/cai-dat-lien-he', [AdminController::class, 'updateContactSettings'])->name('contact.update');
    });
});
