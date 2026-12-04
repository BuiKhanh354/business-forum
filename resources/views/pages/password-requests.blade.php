@extends('layouts.app')

@section('title', 'Yêu cầu cấp lại mật khẩu - ' . ($siteSettings['site_name'] ?? 'KẾT NỐI'))
@section('breadcrumb', 'WORKSPACE / QUẢN TRỊ / YÊU CẦU CẤP LẠI MẬT KHẨU')

@section('content')
<main class="main-content-scroll">
    <div class="content-header-row app-s-106">
        <div>
            <h1 class="forum-main-title app-s-107">Yêu cầu cấp lại mật khẩu</h1>
            <p class="forum-subtitle app-s-108">
                Danh sách thành viên quên cả mật khẩu lẫn Mã PIN 6 số gửi yêu cầu hỗ trợ. Bấm duyệt để hệ thống tự mở khóa hoặc tạo link 1 lần.
            </p>
        </div>
        @if(auth()->user()?->isAdmin())
        <a class="app-s-582" href="{{ route('admin.users.index') }}">
            <i class="fa-solid fa-users-gear"></i> Quản lý tài khoản
        </a>
        @endif
    </div>

    @if(session('success'))
        <div class="app-s-583">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="app-s-507">
            <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
        </div>
    @endif

    @if(session('reset_link_info'))
        @php $rInfo = session('reset_link_info'); @endphp
        <div class="app-s-584">
            <div class="app-s-585">
                <i class="fa-solid fa-circle-check app-s-484"></i>
                <span>Đã duyệt cho {{ $rInfo['name'] }} ({{ $rInfo['email'] }}) — Hệ thống đã tự mở khóa cho trình duyệt đang chờ của khách!</span>
            </div>
            <div class="app-s-586">
                Nếu khách đã tắt trình duyệt, bạn có thể copy link dự phòng (hiệu lực 30 phút) gửi qua Zalo/SĐT: <strong>{{ $rInfo['contact'] }}</strong>
            </div>
            <div class="app-s-587">
                <input class="app-s-588" type="text" id="generatedResetUrlInput" value="{{ $rInfo['url'] }}" readonly>
                <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('generatedResetUrlInput').value); this.innerHTML='<i class=\'fa-solid fa-check\'></i> Đã copy link';" style="padding: 0.5rem 0.85rem; border-radius: 6px; border: none; background: #2563eb; color: #fff; font-size: 0.8rem; font-weight: 700; cursor: pointer;">
                    <i class="fa-regular fa-copy"></i> Copy link
                </button>
                <button type="button" onclick="navigator.clipboard.writeText('Chào {{ addslashes($rInfo['name']) }}, yêu cầu đặt lại mật khẩu của bạn đã được duyệt (hiệu lực 30 phút): ' + document.getElementById('generatedResetUrlInput').value); this.innerHTML='<i class=\'fa-solid fa-check\'></i> Đã copy tin nhắn';" style="padding: 0.5rem 0.85rem; border-radius: 6px; border: 1px solid #2563eb; background: #fff; color: #2563eb; font-size: 0.8rem; font-weight: 700; cursor: pointer;">
                    <i class="fa-regular fa-comment-dots"></i> Copy tin nhắn gửi khách
                </button>
            </div>
        </div>
    @endif

    <!-- TAB LỌC TRẠNG THÁI -->
    <div class="app-s-589">
        <div class="app-s-590">
            <a href="{{ route('admin.password.requests', ['status' => 'pending']) }}" class="cat-pill {{ $status === 'pending' ? 'active' : '' }}" style="text-decoration: none;">
                Chờ xử lý ({{ $counts['pending'] }})
            </a>
            <a href="{{ route('admin.password.requests', ['status' => 'approved']) }}" class="cat-pill {{ $status === 'approved' ? 'active' : '' }}" style="text-decoration: none;">
                Đã duyệt ({{ $counts['approved'] }})
            </a>
            <a href="{{ route('admin.password.requests', ['status' => 'completed']) }}" class="cat-pill {{ $status === 'completed' ? 'active' : '' }}" style="text-decoration: none;">
                Hoàn tất ({{ $counts['completed'] }})
            </a>
            <a href="{{ route('admin.password.requests', ['status' => 'all']) }}" class="cat-pill {{ $status === 'all' ? 'active' : '' }}" style="text-decoration: none;">
                Tất cả ({{ $counts['all'] }})
            </a>
        </div>

        <form class="app-s-591" action="{{ route('admin.password.requests') }}" method="GET">
            <input type="hidden" name="status" value="{{ $status }}">
            <input class="app-s-592" type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm email, tên, SĐT...">
            <button class="app-s-593" type="submit">Tìm</button>
        </form>
    </div>

    <!-- BẢNG DANH SÁCH YÊU CẦU -->
    <div class="widget-card app-s-557">
        <div class="app-s-126">
            <table class="app-s-525">
                <thead>
                    <tr class="app-s-594">
                        <th class="app-s-595">Thành viên</th>
                        <th class="app-s-596">SĐT / Zalo liên hệ</th>
                        <th class="app-s-596">Trạng thái</th>
                        <th class="app-s-596">Thời gian gửi</th>
                        <th class="app-s-597">Xử lý</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $req)
                    <tr class="app-s-529">
                        <td class="app-s-598">
                            <div class="app-s-325">{{ $req->user?->name ?? 'Tài khoản đã xóa' }}</div>
                            <div class="app-s-599">{{ $req->email }}</div>
                        </td>
                        <td class="app-s-600">
                            {{ $req->contact }}
                        </td>
                        <td class="app-s-601">
                            @if($req->status === 'pending')
                                <span class="app-s-602">Chờ xử lý</span>
                            @elseif($req->status === 'approved')
                                <span class="app-s-603">Đã duyệt (30p)</span>
                            @else
                                <span class="app-s-604">Đã đổi xong</span>
                            @endif
                        </td>
                        <td class="app-s-605">
                            {{ $req->created_at?->format('d/m/Y H:i') }}
                            @if($req->approver)
                                <div class="app-s-493">Duyệt bởi: {{ $req->approver->name }}</div>
                            @endif
                        </td>
                        <td class="app-s-606">
                            <div class="app-s-540">
                                @if($req->status !== 'completed')
                                <form action="{{ route('admin.password.approve', $req->id) }}" method="POST">
                                    @csrf
                                    <button class="app-s-607" type="submit">
                                        <i class="fa-solid fa-key"></i> {{ $req->status === 'pending' ? 'Duyệt & Cấp MK' : 'Cấp lại link mới' }}
                                    </button>
                                </form>
                                @endif
                                <form action="{{ route('admin.password.destroy', $req->id) }}" method="POST" onsubmit="return confirm('Xóa yêu cầu này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="app-s-608" type="submit" title="Xóa yêu cầu">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td class="app-s-609" colspan="5">
                            Không có yêu cầu cấp lại mật khẩu nào trong mục này.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($requests->hasPages())
            <div class="app-s-610">
                {{ $requests->links() }}
            </div>
        @endif
    </div>
</main>
@endsection
