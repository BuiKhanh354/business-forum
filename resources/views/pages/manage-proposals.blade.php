@extends('layouts.app')

@section('title', 'Quản lý Đề xuất Hợp tác - KẾT NỐI Admin')
@section('breadcrumb', 'WORKSPACE / QUẢN TRỊ KẾT NỐI / ĐỀ XUẤT HỢP TÁC')

@section('content')
<main class="main-content-scroll">
  <!-- TIÊU ĐỀ TRANG -->
  <div class="content-header-row app-s-106">
    <div>
      <h1 class="forum-main-title app-s-419">
        <i class="fa-solid fa-handshake app-s-260"></i>
        <span>Quản lý Đề xuất & Thư ngỏ Hợp tác</span>
      </h1>
      <p class="forum-subtitle">Tiếp nhận hồ sơ năng lực, thư ngỏ doanh nghiệp, lời mời diễn giả và cơ hội kết nối chiến lược.</p>
    </div>
    <div class="app-s-27">
      <a href="{{ route('contact') }}" target="_blank" class="btn-median-read app-s-420">
        <i class="fa-solid fa-arrow-up-right-from-square"></i> Xem Form liên hệ ngoài Web
      </a>
    </div>
  </div>

  @if(session('success'))
    <div class="app-s-342">
      <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
    </div>
  @endif

  <!-- 3 THẺ THỐNG KÊ (ĐỒNG BỘ 100% DATABASE) -->
  <div class="app-s-421">
    <!-- 1. Tổng đề xuất -->
    <div class="widget-card app-s-252">
      <div class="app-s-344">TỔNG THƯ NGỎ</div>
      <div class="app-s-345">
        {{ number_format($totalProposals ?? 0) }}
      </div>
      <div class="app-s-346">Đã tiếp nhận toàn thời gian</div>
    </div>

    <!-- 2. Có tài liệu đính kèm -->
    <div class="widget-card app-s-422">
      <div class="app-s-423">CÓ TÀI LIỆU ĐÍNH KÈM</div>
      <div class="app-s-424">
        {{ number_format($attachmentProposals ?? 0) }}
      </div>
      <div class="app-s-425">Hồ sơ năng lực & tài liệu gửi kèm</div>
    </div>

    <!-- 3. Ưu tiên gắn sao -->
    <div class="widget-card app-s-426">
      <div class="app-s-427">ƯU TIÊN GẮN SAO</div>
      <div class="app-s-428">
        {{ number_format($starredProposals ?? 0) }}
      </div>
      <div class="app-s-429">Thư ngỏ quan trọng cần ưu tiên</div>
    </div>
  </div>

  <!-- BẢNG DANH SÁCH ĐỀ XUẤT HỢP TÁC -->
  <div class="widget-card app-s-356">
    <!-- TIÊU ĐỀ KHỐI + TỔNG SỐ -->
    <div class="app-s-357">
      <div>
        <h3 class="app-s-358">Danh sách hồ sơ & Thư ngỏ hợp tác</h3>
        <p class="app-s-359">Thông tin được gửi từ form đối tác tại trang Liên hệ</p>
      </div>
      <span class="app-s-360">
        Hiển thị: {{ $proposals->total() }} hồ sơ đề xuất
      </span>
    </div>

    <!-- BỘ LỌC TÌM KIẾM & PHÂN LOẠI -->
    <form class="app-s-361" method="GET" action="{{ route('admin.proposals.index') }}" id="filterProposalsForm">
      <!-- Hàng 1: Tìm kiếm từ khóa + Lọc Mục đích -->
      <div class="app-s-430">
        <div class="app-s-362">
          <input class="app-s-431" type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm theo tên người gửi, email, số điện thoại, công ty, tiêu đề thư ngỏ...">
          <i class="fa-solid fa-magnifying-glass app-s-364"></i>
        </div>

        <div>
          <select class="app-s-432" name="purpose" onchange="document.getElementById('filterProposalsForm').submit()">
            <option value="all">-- Tất cả mục đích kết nối --</option>
            <option value="Tin nhắn / Thư ngỏ riêng cho Founder" {{ request('purpose') === 'Tin nhắn / Thư ngỏ riêng cho Founder' ? 'selected' : '' }}>✉️ Tin nhắn riêng cho Founder</option>
            <option value="Hợp tác nội dung & Bài viết chuyên sâu" {{ request('purpose') === 'Hợp tác nội dung & Bài viết chuyên sâu' ? 'selected' : '' }}>Hợp tác nội dung chuyên sâu</option>
            <option value="Mời diễn giả / Cố vấn kinh tế" {{ request('purpose') === 'Mời diễn giả / Cố vấn kinh tế' ? 'selected' : '' }}>Mời Diễn giả / Cố vấn</option>
            <option value="Tài trợ Hội thảo / Sự kiện doanh nghiệp" {{ request('purpose') === 'Tài trợ Hội thảo / Sự kiện doanh nghiệp' ? 'selected' : '' }}>Tài trợ Hội thảo / Sự kiện</option>
            <option value="Giới thiệu cơ hội đầu tư & Dòng vốn" {{ request('purpose') === 'Giới thiệu cơ hội đầu tư & Dòng vốn' ? 'selected' : '' }}>Cơ hội Đầu tư & Dòng vốn</option>
            <option value="Góp ý xây dựng diễn đàn" {{ request('purpose') === 'Góp ý xây dựng diễn đàn' ? 'selected' : '' }}>Góp ý xây dựng diễn đàn</option>
            <option value="Khác" {{ request('purpose') === 'Khác' ? 'selected' : '' }}>Khác</option>
          </select>
        </div>

        <div class="app-s-433">
          <button type="submit" class="cat-pill active app-s-434">
            <i class="fa-solid fa-filter"></i> Lọc dữ liệu
          </button>
          <a href="{{ route('admin.proposals.index', array_merge(request()->except(['starred', 'page']), ['starred' => request('starred') === '1' ? null : '1'])) }}" class="cat-pill {{ request('starred') === '1' ? 'active' : '' }}" style="text-decoration: none; font-size: 0.84rem; display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.55rem 0.85rem;">
            <i class="fa-solid fa-star" style="color: {{ request('starred') === '1' ? '#f59e0b' : '#94a3b8' }};"></i>
            <span>{{ request('starred') === '1' ? 'Đang lọc: Gắn sao' : 'Thư gắn sao' }}</span>
          </a>
          @if(request()->hasAny(['keyword', 'purpose', 'starred']))
            <a href="{{ route('admin.proposals.index') }}" class="cat-pill app-s-435">
              <i class="fa-solid fa-rotate-left"></i> Xóa lọc
            </a>
          @endif
        </div>
      </div>
    </form>

    <!-- BẢNG DỮ LIỆU ĐỀ XUẤT -->
    <div class="app-s-126">
      <table class="app-s-369">
        <thead>
          <tr class="app-s-370">
            <th class="app-s-436">⭐</th>
            <th class="app-s-437">NGƯỜI GỬI & DOANH NGHIỆP</th>
            <th class="app-s-438">MỤC ĐÍCH & TIÊU ĐỀ THƯ NGỎ</th>
            <th class="app-s-371">ĐÍNH KÈM HỒ SƠ</th>
            <th class="app-s-439">THAO TÁC</th>
          </tr>
        </thead>
        <tbody>
          @forelse($proposals as $item)
            <tr class="proposal-table-row" data-proposal-id="{{ $item->id }}">
              <!-- Đánh dấu sao -->
              <td class="app-s-440">
                <form action="{{ route('admin.proposals.star', $item->id) }}" method="POST" style="margin: 0;">
                  @csrf
                  @method('PATCH')
                  <button type="submit" class="btn-star-trigger" title="{{ $item->is_starred ? 'Bỏ gắn sao' : 'Gắn sao ưu tiên' }}" style="background: none; border: none; cursor: pointer; padding: 4px; font-size: 1rem; color: {{ $item->is_starred ? '#f59e0b' : '#cbd5e1' }}; transition: transform 0.15s ease;">
                    <i class="{{ $item->is_starred ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
                  </button>
                </form>
              </td>

              <!-- Người gửi & Doanh nghiệp -->
              <td class="app-s-441">
                <div class="app-s-442">
                  {{ $item->name }}
                </div>
                @if($item->company || $item->role)
                  <div class="app-s-443">
                    @if($item->role)
                      <span class="app-s-444">{{ $item->role }}</span>
                    @endif
                    @if($item->role && $item->company) &bull; @endif
                    @if($item->company)
                      <span class="app-s-445">{{ $item->company }}</span>
                    @endif
                  </div>
                @endif
                <div class="app-s-446">
                  <a href="mailto:{{ $item->email }}" style="color: var(--text-muted); text-decoration: none; display: flex; align-items: center; gap: 0.35rem;" title="Gửi email cho đối tác">
                    <i class="fa-regular fa-envelope app-s-447"></i> {{ $item->email }}
                  </a>
                  <a href="tel:{{ $item->phone }}" style="color: var(--text-muted); text-decoration: none; display: flex; align-items: center; gap: 0.35rem;" title="Gọi điện / Zalo">
                    <i class="fa-solid fa-phone app-s-448"></i> {{ $item->phone }}
                  </a>
                </div>
              </td>

              <!-- Mục đích & Tiêu đề thư ngỏ -->
              <td class="app-s-441">
                <div class="app-s-449">
                  <span class="app-s-450">
                    <i class="fa-solid fa-tag app-s-451"></i> {{ $item->purpose }}
                  </span>
                  <span class="app-s-452">
                    {{ $item->created_at->diffForHumans() }}
                  </span>
                </div>
                <div class="app-s-453">
                  {{ $item->subject }}
                </div>
                <div class="app-s-454">
                  {{ $item->message }}
                </div>
                @if($item->admin_notes)
                  <div class="proposal-admin-notes-badge app-s-455">
                    <strong>Ghi chú:</strong> <span>{{ Str::limit($item->admin_notes, 80) }}</span>
                  </div>
                @endif
              </td>

              <!-- Đính kèm hồ sơ -->
              <td class="app-s-441">
                @if($item->attachment)
                  @php
                    $fileInfo = $item->file_icon_info;
                    $fileSize = $item->file_size_formatted;
                  @endphp
                  <a href="{{ route('admin.proposals.download', $item->id) }}" class="cat-pill" style="font-size: 0.74rem; padding: 0.35rem 0.65rem; display: inline-flex; align-items: center; gap: 0.4rem; text-decoration: none; color: {{ $fileInfo['color'] }}; background: {{ $fileInfo['bg'] }}; border: 1px solid {{ $fileInfo['color'] }}40; border-radius: 6px; font-weight: 700; transition: all 0.2s ease;" title="Bấm để tải về: {{ $item->attachment_name }}">
                    <i class="{{ $fileInfo['icon'] }} app-s-456"></i>
                    <span class="app-s-457">{{ $item->attachment_name ?? 'Tải file' }}</span>
                    @if($fileSize)
                      <span class="app-s-458">({{ $fileSize }})</span>
                    @endif
                    <i class="fa-solid fa-download app-s-459"></i>
                  </a>
                @else
                  <span class="app-s-460">Không có file</span>
                @endif
              </td>

              <!-- Thao tác -->
              <td class="app-s-461">
                <div class="app-s-462">
                  <!-- Nút xem chi tiết modal -->
                  <button type="button" class="cat-pill app-s-463" onclick="openProposalModal({{ json_encode($item) }})" title="Xem toàn văn thư ngỏ">
                    <i class="fa-regular fa-eye"></i> Chi tiết
                  </button>

                  <!-- Nút xóa: Mở Popup Modal Xác nhận -->
                  <button type="button" class="cat-pill btn-delete-proposal-trigger"
                    onclick="openDeleteProposalModal(this)"
                    data-id="{{ $item->id }}"
                    data-sender="{{ $item->name }}"
                    data-company="{{ $item->company ?? '' }}"
                    data-subject="{{ $item->subject }}"
                    data-purpose="{{ $item->purpose }}"
                    data-delete-url="{{ route('admin.proposals.destroy', $item->id) }}"
                    style="font-size: 0.78rem; padding: 0.35rem 0.55rem; background: #fff; border-color: #fecaca; color: #ef4444; cursor: pointer; border-radius: 5px;"
                    title="Xóa đề xuất">
                    <i class="fa-regular fa-trash-can"></i>
                  </button>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td class="app-s-464" colspan="5">
                <div class="app-s-465">
                  <i class="fa-solid fa-inbox"></i>
                </div>
                <div class="app-s-466">Chưa có đề xuất hoặc thư ngỏ nào phù hợp</div>
                <p class="app-s-467">Khi đối tác gửi thư ngỏ qua trang Liên hệ, toàn bộ thông tin sẽ được hiển thị và cập nhật thời gian thực tại đây.</p>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- PHÂN TRANG ĐỀ XUẤT CHUẨN MEDIAN UI -->
    <div class="app-s-390">
      <div class="app-s-2">
        <span>Hiển thị <strong>{{ $proposals->firstItem() ?? 0 }} - {{ $proposals->lastItem() ?? 0 }}</strong> trên tổng số <strong>{{ $proposals->total() }}</strong> đề xuất / thư ngỏ</span>
      </div>

      @if($proposals->hasPages())
      <nav class="app-s-159">
        {{-- Nút Về trang trước --}}
        @if($proposals->onFirstPage())
          <span class="app-s-391">
            <i class="fa-solid fa-chevron-left app-s-161"></i> Trước
          </span>
        @else
          <a href="{{ request()->fullUrlWithQuery(['page' => $proposals->currentPage() - 1]) }}" style="display: inline-flex; align-items: center; justify-content: center; height: 32px; padding: 0 0.75rem; font-size: 0.8rem; font-weight: 700; color: var(--text-title); background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; text-decoration: none; transition: all 0.2s ease;">
            <i class="fa-solid fa-chevron-left app-s-161"></i> Trước
          </a>
        @endif

        {{-- Các số trang (1, 2, 3...) --}}
        @for($p = 1; $p <= $proposals->lastPage(); $p++)
          @if($p == $proposals->currentPage())
            <span class="app-s-333">
              {{ $p }}
            </span>
          @else
            <a href="{{ request()->fullUrlWithQuery(['page' => $p]) }}" style="display: inline-flex; align-items: center; justify-content: center; min-width: 32px; height: 32px; padding: 0 0.65rem; font-size: 0.82rem; font-weight: 700; color: var(--text-title); background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; text-decoration: none; transition: all 0.2s ease;">
              {{ $p }}
            </a>
          @endif
        @endfor

        {{-- Nút Sang trang sau --}}
        @if($proposals->hasMorePages())
          <a href="{{ request()->fullUrlWithQuery(['page' => $proposals->currentPage() + 1]) }}" style="display: inline-flex; align-items: center; justify-content: center; height: 32px; padding: 0 0.75rem; font-size: 0.8rem; font-weight: 700; color: var(--text-title); background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; text-decoration: none; transition: all 0.2s ease;">
            Sau <i class="fa-solid fa-chevron-right app-s-163"></i>
          </a>
        @else
          <span class="app-s-391">
            Sau <i class="fa-solid fa-chevron-right app-s-163"></i>
          </span>
        @endif
      </nav>
      @endif
    </div>
  </div>
</main>
@endsection

@section('modals')

<!-- ======================================================================
     MODAL POPUP: CHI TIẾT ĐỀ XUẤT / THƯ NGỎ HỢP TÁC
     ====================================================================== -->
<div id="proposalDetailModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(4px); padding: 1.25rem;">
  <div class="app-s-468">
    
    <!-- Modal Header -->
    <div class="app-s-469">
      <div>
        <div class="app-s-470">
          HỒ SƠ THƯ NGỎ ĐỐI TÁC
        </div>
        <h3 class="app-s-471" id="modalSubjectText">
          Tiêu đề thư ngỏ
        </h3>
      </div>
      <button class="app-s-472" type="button" onclick="closeProposalModal()">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <!-- Modal Body (Cuộn nội dung) -->
    <div class="app-s-473">
      
      <!-- Hàng 1: Thẻ thông tin đối tác -->
      <div class="app-s-474">
        <div>
          <div class="app-s-475">Người gửi:</div>
          <div class="app-s-397" id="modalSenderName"></div>
          <div class="app-s-476" id="modalSenderRoleCompany"></div>
        </div>

        <div>
          <div class="app-s-475">Kênh liên hệ trực tiếp:</div>
          <div class="app-s-477">
            <div>
              <i class="fa-regular fa-envelope app-s-73"></i> 
              <a class="app-s-478" id="modalSenderEmail" href=""></a>
            </div>
            <div>
              <i class="fa-solid fa-phone app-s-479"></i> 
              <a class="app-s-478" id="modalSenderPhone" href=""></a>
            </div>
          </div>
        </div>

        <div class="app-s-480">
          <div>
            <strong>Mục đích:</strong> <span class="app-s-481" id="modalPurposeBadge"></span>
          </div>
          <div id="modalCreatedAtText"></div>
        </div>
      </div>

      <!-- Hàng 2: Toàn văn nội dung thư ngỏ -->
      <div>
        <div class="app-s-482">
          <i class="fa-solid fa-align-left app-s-94"></i> Nội dung trao đổi chi tiết:
        </div>
        <div class="app-s-483" id="modalMessageContent">
        </div>
      </div>

      <!-- Hàng 3: File tài liệu / Hồ sơ năng lực đính kèm -->
      <div id="modalAttachmentWrapper">
        <div class="app-s-482">
          <i class="fa-solid fa-paperclip app-s-484"></i> Hồ sơ năng lực / Tài liệu đính kèm:
        </div>
        <div class="app-s-485">
          <div class="app-s-27">
            <div class="app-s-486" id="modalAttachmentIconBox">
              <i id="modalAttachmentIcon" class="fa-solid fa-file-pdf app-s-484"></i>
            </div>
            <div>
              <div class="app-s-487" id="modalAttachmentFileName"></div>
              <div class="app-s-488" id="modalAttachmentSubText">Tài liệu gửi kèm từ đối tác &bull; Nhấp nút bên cạnh để tải về máy</div>
            </div>
          </div>
          <a id="modalAttachmentDownloadBtn" href="" class="cat-pill app-s-489">
            <i class="fa-solid fa-cloud-arrow-down"></i> Tải file về máy
          </a>
        </div>
      </div>

      <!-- Hàng 4: Ghi chú nội bộ của Admin & Đổi trạng thái -->
      <div class="modal-admin-notes-box app-s-490">
        <form id="modalAdminNotesForm" method="POST" action="">
          @csrf
          @method('PATCH')

          <div class="app-s-491">
            <label class="app-s-492" for="modalAdminNotesInput">
              <i class="fa-solid fa-note-sticky"></i> Ghi chú nội bộ Admin (Lịch hẹn / Đánh giá):
            </label>
            <span class="app-s-493">Chỉ Admin nhìn thấy</span>
          </div>

          <textarea class="app-s-494" name="admin_notes" id="modalAdminNotesInput" rows="3" placeholder="Nhập ghi chú cuộc gọi, kết quả gặp gỡ hoặc phân công xử lý..."></textarea>

          <div class="app-s-495">
            <button type="submit" class="cat-pill app-s-496">
              <i class="fa-solid fa-floppy-disk"></i> Lưu ghi chú
            </button>
          </div>
        </form>
      </div>

    </div>

    <!-- Modal Footer -->
    <div class="app-s-497">
      <button type="button" onclick="openDeleteProposalFromDetail()" class="cat-pill app-s-498">
        <i class="fa-regular fa-trash-can"></i> Xóa đề xuất này
      </button>
      <button type="button" onclick="closeProposalModal()" class="cat-pill app-s-499">
        Đóng cửa sổ
      </button>
    </div>

  </div>
</div>

<!-- ======================================================================
     MODAL POPUP: XÁC NHẬN XÓA ĐỀ XUẤT HỢP TÁC (CHUẨN MEDIAN UI)
     ====================================================================== -->
<div class="modal fade" id="deleteProposalModal" tabindex="-1" aria-labelledby="deleteProposalModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered app-s-200">
    <div class="modal-content app-s-201">
      
      <!-- Modal Header -->
      <div class="modal-header app-s-202">
        <div class="app-s-27">
          <div class="app-s-203">
            <i class="fa-solid fa-triangle-exclamation"></i>
          </div>
          <div>
            <h5 class="modal-title app-s-19" id="deleteProposalModalLabel">
              Xác nhận xóa đề xuất
            </h5>
            <p class="app-s-20">
              Thao tác này sẽ gỡ thư ngỏ khỏi hệ thống
            </p>
          </div>
        </div>
        <button type="button" class="btn-close-modal app-s-204" data-bs-dismiss="modal" onclick="closeDeleteProposalModal()" aria-label="Đóng">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <!-- Form Xác nhận Xóa -->
      <form id="deleteProposalForm" action="" method="POST">
        @csrf
        @method('DELETE')
        <div class="modal-body app-s-22">
          <p class="app-s-205">
            Bạn có chắc chắn muốn xóa hồ sơ đề xuất của <strong class="app-s-25" id="deleteProposalSenderTarget"></strong>?
          </p>

          <div class="app-s-206">
            <div class="app-s-500" id="deleteProposalSubjectTarget"></div>
            <div class="app-s-501" id="deleteProposalMetaTarget"></div>
          </div>

          <div class="app-s-209">
            <i class="fa-solid fa-circle-exclamation app-s-210"></i>
            <span class="app-s-211">
              Hồ sơ đề xuất cùng tài liệu đính kèm sẽ bị xóa vĩnh viễn và <strong>không thể khôi phục lại</strong>.
            </span>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="modal-footer app-s-212">
          <button type="button" class="btn app-s-213" onclick="closeDeleteProposalModal()" data-bs-dismiss="modal">
            Hủy bỏ
          </button>
          <button type="submit" class="btn app-s-214">
            <i class="fa-solid fa-trash-can"></i> Xác nhận xóa
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@if(isset($autoOpenProposal) && $autoOpenProposal)
<div id="autoOpenProposalData" style="display:none;" data-proposal='@json($autoOpenProposal)'></div>
@endif
@endsection

@push('scripts')
<script src="{{ asset('js/manage-proposals.js') }}?v={{ time() }}"></script>
@endpush
