@extends('layouts.app')

@section('title', 'Quản lý tài khoản & Phân quyền - ' . ($siteSettings['site_name'] ?? 'KẾT NỐI'))
@section('breadcrumb', 'WORKSPACE / QUẢN TRỊ HỆ THỐNG / TÀI KHOẢN & PHÂN QUYỀN')

@section('content')
<main class="main-content-scroll">
    <!-- TIÊU ĐỀ & NÚT TẠO TÀI KHOẢN -->
    <div class="content-header-row app-s-106">
        <div>
            <h1 class="forum-main-title app-s-107">Quản lý Tài khoản &amp; Phân quyền</h1>
            <p class="forum-subtitle app-s-108">
                Cấp quyền Subadmin, tạo tài khoản mới và kiểm soát trạng thái hoạt động trong hệ thống.
            </p>
        </div>
        <div class="app-s-502">
            <a class="app-s-503" href="{{ route('admin.password.requests') }}">
                <i class="fa-solid fa-key app-s-504"></i>
                <span>Yêu cầu cấp lại MK</span>
                @if(($pendingPasswordRequestsCount ?? 0) > 0)
                    <span class="app-s-505">{{ $pendingPasswordRequestsCount }}</span>
                @endif
            </a>
            <button class="app-s-506" type="button" onclick="openUserModal('createUserModal')">
                <i class="fa-solid fa-user-plus"></i> Tạo tài khoản mới
            </button>
        </div>
    </div>

    @if($errors->any())
        <div class="app-s-507">
            <i class="fa-solid fa-circle-exclamation"></i> {{ $errors->first() }}
        </div>
    @endif

    <!-- 4 THẺ THỐNG KÊ TỔNG QUAN -->
    <div class="app-s-508">
        <div class="widget-card app-s-509">
            <div>
                <div class="app-s-510">Tổng tài khoản</div>
                <div class="app-s-511">{{ $counts['total'] }}</div>
            </div>
            <div class="app-s-512">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>

        <div class="widget-card app-s-509">
            <div>
                <div class="app-s-513">Admin</div>
                <div class="app-s-511">{{ $counts['admin'] }}</div>
            </div>
            <div class="app-s-514">
                <i class="fa-solid fa-user-shield"></i>
            </div>
        </div>

        <div class="widget-card app-s-509">
            <div>
                <div class="app-s-515">Subadmin</div>
                <div class="app-s-511">{{ $counts['subadmin'] }}</div>
            </div>
            <div class="app-s-516">
                <i class="fa-solid fa-user-gear"></i>
            </div>
        </div>

        <div class="widget-card app-s-509">
            <div>
                <div class="app-s-517">Thành viên</div>
                <div class="app-s-511">{{ $counts['user'] }}</div>
            </div>
            <div class="app-s-518">
                <i class="fa-regular fa-user"></i>
            </div>
        </div>
    </div>

    <!-- BẢNG DANH SÁCH TÀI KHOẢN TOÀN CHIỀU RỘNG -->
    <div class="widget-card app-s-22" id="usersPageCard">
        <!-- Thanh lọc & tìm kiếm -->
        <div class="app-s-519">
            <div class="app-s-29">
                <a href="{{ route('admin.users.index') }}" data-role="" class="cat-pill user-filter-pill {{ !request('role') ? 'active' : '' }} app-s-520">Tất cả ({{ $counts['total'] }})</a>
                <a href="{{ route('admin.users.index', ['role' => 'admin']) }}" data-role="admin" class="cat-pill user-filter-pill {{ request('role') === 'admin' ? 'active' : '' }}" style="text-decoration: none; font-size: 0.8rem; padding: 0.4rem 0.9rem;">Admin ({{ $counts['admin'] }})</a>
                <a href="{{ route('admin.users.index', ['role' => 'subadmin']) }}" data-role="subadmin" class="cat-pill user-filter-pill {{ request('role') === 'subadmin' ? 'active' : '' }}" style="text-decoration: none; font-size: 0.8rem; padding: 0.4rem 0.9rem;">Subadmin ({{ $counts['subadmin'] }})</a>
                <a href="{{ route('admin.users.index', ['role' => 'user']) }}" data-role="user" class="cat-pill user-filter-pill {{ request('role') === 'user' ? 'active' : '' }}" style="text-decoration: none; font-size: 0.8rem; padding: 0.4rem 0.9rem;">Thành viên ({{ $counts['user'] }})</a>
            </div>

            <form class="app-s-433" id="usersFilterForm" action="{{ route('admin.users.index') }}" method="GET">
                <input type="hidden" name="role" id="usersRoleInput" value="{{ request('role') }}">
                <div class="app-s-50">
                    <i class="fa-solid fa-magnifying-glass app-s-521"></i>
                    <input class="app-s-522" type="text" name="keyword" id="usersKeywordInput" value="{{ request('keyword') }}" placeholder="Tìm tên hoặc email...">
                </div>
                <button class="app-s-523" type="submit">Tìm</button>
            </form>
        </div>

        <div class="app-s-524" id="usersTableContainer">
        <div class="app-s-126">
            <table class="app-s-525">
                <thead>
                    <tr class="app-s-526">
                        <th class="app-s-527">Thành viên</th>
                        <th class="app-s-527">Email</th>
                        <th class="app-s-527">Phân quyền</th>
                        <th class="app-s-527">Trạng thái</th>
                        <th class="app-s-527">Ngày tạo</th>
                        <th class="app-s-528">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                    <tr class="app-s-529">
                        <td class="app-s-530">
                            <div class="app-s-27">
                                <img src="{{ $u->avatar_url }}" alt="{{ $u->name }}" style="width: 40px; height: 40px; border-radius: 8px; object-fit: cover; border: 1px solid var(--border-card);">
                                <div>
                                    <div class="app-s-531">
                                        <span>{{ $u->name }}</span>
                                        @if($u->id === auth()->id())
                                            <span class="app-s-532">Bạn</span>
                                        @endif
                                    </div>
                                    <div class="app-s-353">{{ $u->phone ?: 'Chưa cập nhật SĐT' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="app-s-533">{{ $u->email }}</td>
                        <td class="app-s-530">
                            <form action="{{ route('admin.users.role', $u->id) }}" method="POST" style="display: inline-block;">
                                @csrf
                                @method('PATCH')
                                <select name="role" onchange="this.form.submit()" {{ $u->id === auth()->id() ? 'disabled' : '' }}
                                    style="padding: 0.38rem 0.7rem; border-radius: 6px; border: 1px solid var(--border-card); font-size: 0.8rem; font-weight: 700; cursor: pointer; background: {{ $u->role === 'admin' ? '#fef2f2' : ($u->role === 'subadmin' ? '#eff6ff' : 'var(--bg-subtle)') }}; color: {{ $u->role === 'admin' ? '#b91c1c' : ($u->role === 'subadmin' ? '#1d4ed8' : 'var(--text-title)') }};">
                                    <option value="user" {{ ($u->role ?? 'user') === 'user' ? 'selected' : '' }}>Thành viên</option>
                                    <option value="subadmin" {{ $u->role === 'subadmin' ? 'selected' : '' }}>Subadmin</option>
                                    <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                            </form>
                        </td>
                        <td class="app-s-530">
                            @if($u->is_active ?? true)
                                <span class="app-s-534">
                                    <span class="app-s-535"></span> Hoạt động
                                </span>
                            @else
                                <span class="app-s-536">
                                    <span class="app-s-537"></span> Đã khóa
                                </span>
                            @endif
                        </td>
                        <td class="app-s-538">
                            {{ $u->created_at ? $u->created_at->format('d/m/Y') : '-' }}
                        </td>
                        <td class="app-s-539">
                            @if($u->id !== auth()->id())
                            <div class="app-s-540">
                                <form action="{{ route('admin.users.toggle', $u->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" title="{{ ($u->is_active ?? true) ? 'Khóa tài khoản' : 'Mở khóa tài khoản' }}" style="padding: 0.4rem 0.75rem; border-radius: 6px; border: 1px solid var(--border-card); background: var(--bg-subtle); color: var(--text-title); font-size: 0.78rem; font-weight: 600; cursor: pointer;">
                                        <i class="fa-solid {{ ($u->is_active ?? true) ? 'fa-lock' : 'fa-unlock' }}"></i>
                                        <span>{{ ($u->is_active ?? true) ? 'Khóa' : 'Mở' }}</span>
                                    </button>
                                </form>
                                <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa tài khoản {{ $u->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="app-s-541" type="submit" title="Xóa tài khoản">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                            @else
                                <span class="app-s-542">Tài khoản hiện tại</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td class="app-s-329" colspan="6">
                            Không tìm thấy tài khoản nào phù hợp.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PHÂN TRANG -->
        @if($users->lastPage() > 1)
        <div class="app-s-543">
            <div>Trang <strong>{{ $users->currentPage() }}</strong> / {{ $users->lastPage() }} (Tổng {{ $users->total() }} tài khoản)</div>
            <div class="app-s-544">
                @if($users->currentPage() > 1)
                    <a href="{{ request()->fullUrlWithQuery(['page' => $users->currentPage() - 1]) }}" style="padding: 0.38rem 0.75rem; border: 1px solid var(--border-card); border-radius: 6px; text-decoration: none; color: var(--text-title); font-weight: 700;">Trước</a>
                @endif
                @for($p = 1; $p <= $users->lastPage(); $p++)
                    <a href="{{ request()->fullUrlWithQuery(['page' => $p]) }}" style="padding: 0.38rem 0.75rem; border-radius: 6px; text-decoration: none; font-weight: 700; {{ $p == $users->currentPage() ? 'background: var(--executive-blue); color: #fff; border: 1px solid var(--executive-blue);' : 'border: 1px solid var(--border-card); color: var(--text-title);' }}">{{ $p }}</a>
                @endfor
                @if($users->currentPage() < $users->lastPage())
                    <a href="{{ request()->fullUrlWithQuery(['page' => $users->currentPage() + 1]) }}" class="user-page-link" style="padding: 0.38rem 0.75rem; border: 1px solid var(--border-card); border-radius: 6px; text-decoration: none; color: var(--text-title); font-weight: 700;">Sau</a>
                @endif
            </div>
        </div>
        @endif
        </div>
    </div>
</main>

<!-- POPUP MODAL TẠO TÀI KHOẢN MỚI -->
<div id="createUserModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center; padding: 1rem;">
    <div class="app-s-545">
        <div class="app-s-546">
            <div class="app-s-547">
                <i class="fa-solid fa-user-plus app-s-94"></i>
                <span>Tạo tài khoản mới</span>
            </div>
            <button class="app-s-410" type="button" onclick="closeUserModal('createUserModal')">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form class="app-s-111" action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="app-s-230">
                <label class="app-s-548">Họ và tên <span class="app-s-549">*</span></label>
                <input class="app-s-550" type="text" name="name" value="{{ old('name') }}" required placeholder="Ví dụ: Nguyễn Văn B">
            </div>
            <div class="app-s-230">
                <label class="app-s-548">Email đăng nhập <span class="app-s-549">*</span></label>
                <input class="app-s-550" type="email" name="email" value="{{ old('email') }}" required placeholder="email@congty.com">
            </div>
            <div class="app-s-230">
                <label class="app-s-548">Mật khẩu <span class="app-s-549">*</span></label>
                <input class="app-s-550" type="password" name="password" required minlength="6" placeholder="Tối thiểu 6 ký tự">
            </div>
            <div class="app-s-231">
                <label class="app-s-548">Vai trò (Phân quyền) <span class="app-s-549">*</span></label>
                <select class="app-s-550" name="role">
                    <option value="subadmin" selected>Subadmin (Bài viết, Danh mục, Bình luận)</option>
                    <option value="user">Thành viên (Xem, Thích, Bình luận)</option>
                    <option value="admin">Admin (Toàn quyền hệ thống)</option>
                </select>
            </div>
            <div class="app-s-416">
                <button type="button" onclick="closeUserModal('createUserModal')" class="cat-pill app-s-551">Hủy</button>
                <button class="app-s-552" type="submit">
                    <i class="fa-solid fa-plus"></i> Tạo tài khoản
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
