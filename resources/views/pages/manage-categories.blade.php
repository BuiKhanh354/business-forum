@extends('layouts.app')

@section('title', 'Quản lý danh mục - KẾT NỐI Admin')
@section('breadcrumb', 'WORKSPACE / QUẢN TRỊ NỘI DUNG / DANH MỤC')

@section('content')
<main class="main-content-scroll">
    <!-- TIÊU ĐỀ & ĐIỀU HƯỚNG -->
    <div class="content-header-row app-s-106">
        <div>
            <h1 class="forum-main-title app-s-107">Quản lý danh mục chuyên đề</h1>
            <p class="forum-subtitle app-s-108">
                Tạo mới, chỉnh sửa và quản lý các chủ đề thảo luận cho cộng đồng doanh nghiệp.
            </p>
        </div>
        <div class="app-s-309">
            <a href="{{ route('admin.posts') }}" class="cat-pill app-s-215">
                <i class="fa-solid fa-arrow-left"></i> Quay lại bài viết
            </a>
        </div>
    </div>

    <!-- BỐ CỤC 2 CỘT: FORM TẠO DANH MỤC (TRÁI) + DANH SÁCH DANH MỤC (PHẢI) -->
    <div class="app-s-310">
        
        <!-- ================= CỘT 1: FORM TẠO DANH MỤC MỚI ================= -->
        <div class="widget-card app-s-22">
            <div class="app-s-311">
                <i class="fa-solid fa-folder-plus app-s-94"></i>
                <span>Tạo danh mục mới</span>
            </div>
            <p class="app-s-312">
                Chuyên mục mới sẽ hiển thị tại thanh lọc và menu Sidebar toàn hệ thống.
            </p>

            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <!-- Tên danh mục -->
                <div class="app-s-313">
                    <label class="app-s-220">
                        Tên danh mục <span class="app-s-25">*</span>
                    </label>
                    <input class="app-s-314" type="text" name="name" value="{{ old('name') }}" required placeholder="Ví dụ: Chuyển đổi số & AI...">
                </div>

                <!-- Màu sắc nhận diện -->
                <div class="app-s-313">
                    <label class="app-s-220">
                        Màu nhận diện
                    </label>
                    <div class="app-s-27">
                        <input class="app-s-315" type="color" id="categoryColorPicker" name="color" value="#2563eb">
                        <span class="app-s-316" id="categoryColorHexText">#2563EB</span>
                    </div>

                    <!-- Bảng màu doanh nghiệp gợi ý nhanh -->
                    <div class="app-s-317">
                        <button type="button" class="cat-color-choice app-s-30" data-color="#2563eb" title="Executive Blue"></button>
                        <button type="button" class="cat-color-choice app-s-31" data-color="#16a34a" title="Emerald Green"></button>
                        <button type="button" class="cat-color-choice app-s-32" data-color="#d97706" title="Amber Gold"></button>
                        <button type="button" class="cat-color-choice app-s-33" data-color="#7c3aed" title="Tech Purple"></button>
                        <button type="button" class="cat-color-choice app-s-34" data-color="#0d9488" title="Teal ESG"></button>
                        <button type="button" class="cat-color-choice app-s-35" data-color="#e11d48" title="Rose Red"></button>
                        <button type="button" class="cat-color-choice app-s-318" data-color="#0891b2" title="Cyan Deep"></button>
                    </div>
                </div>

                <!-- Nút lưu -->
                <button type="submit" class="btn-publish-trigger app-s-319">
                    <i class="fa-solid fa-plus"></i> Tạo danh mục ngay
                </button>
            </form>
        </div>

        <!-- ================= CỘT 2: BẢNG DANH MỤC HIỆN CÓ ================= -->
        <div class="widget-card app-s-100">
            <div class="app-s-257">
                <div>
                    <div class="app-s-320">
                        <i class="fa-solid fa-list-check app-s-94"></i>
                        <span>Danh sách danh mục ({{ $categories->total() }})</span>
                    </div>
                    <p class="app-s-321">
                        Các chuyên đề hiển thị trực tiếp trên thanh Sidebar và bộ lọc trang chủ.
                    </p>
                </div>
            </div>

            <!-- BẢNG DANH MỤC -->
            <div class="app-s-126">
                <table class="app-s-127">
                    <thead>
                        <tr class="app-s-322">
                            <th class="app-s-130">Tên danh mục</th>
                            <th class="app-s-131">Số bài viết</th>
                            <th class="app-s-132">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $cat)
                            <tr class="app-s-323">
                                <td class="app-s-324">
                                    <div class="app-s-2">
                                        <span style="width: 12px; height: 12px; border-radius: 50%; background-color: {{ $cat->color }}; flex-shrink: 0; box-shadow: 0 0 0 1px rgba(0,0,0,0.1);"></span>
                                        <div>
                                            <div class="app-s-325">{{ $cat->name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="app-s-326">
                                    <span class="app-s-327">
                                        {{ $cat->posts_count ?? 0 }} bài
                                    </span>
                                </td>
                                <td class="app-s-328">
                                    <div class="cat-actions-inline">
                                        <!-- NÚT SỬA: MỞ MODAL SỬA DANH MỤC -->
                                        <button type="button" class="cat-pill btn-edit-category-trigger"
                                            onclick="openEditCategoryModal(this)"
                                            data-id="{{ $cat->id }}"
                                            data-name="{{ $cat->name }}"
                                            data-color="{{ $cat->color }}"
                                            data-description="{{ $cat->description }}"
                                            data-update-url="{{ route('admin.categories.update', $cat->id) }}"
                                            style="font-size: 0.76rem; padding: 0.35rem 0.65rem; color: var(--executive-blue); border-color: #bfdbfe; background: #eff6ff; cursor: pointer;"
                                            title="Chỉnh sửa danh mục">
                                            <i class="fa-solid fa-pen"></i> Sửa
                                        </button>

                                        <!-- NÚT XÓA DANH MỤC: MỞ MODAL XÁC NHẬN -->
                                        <button type="button" class="cat-pill btn-delete-category-trigger"
                                            onclick="openDeleteCategoryModal(this)"
                                            data-id="{{ $cat->id }}"
                                            data-name="{{ $cat->name }}"
                                            data-posts-count="{{ $cat->posts_count ?? 0 }}"
                                            data-delete-url="{{ route('admin.categories.destroy', $cat->id) }}"
                                            style="font-size: 0.76rem; padding: 0.35rem 0.65rem; color: #ef4444; border-color: #fecaca; background: #fff5f5; cursor: pointer;"
                                            title="Xóa danh mục">
                                            <i class="fa-solid fa-trash-can"></i> Xóa
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="app-s-329" colspan="4">
                                    <i class="fa-solid fa-folder-open app-s-330"></i>
                                    Chưa có danh mục nào. Hãy dùng form bên trái để tạo danh mục đầu tiên!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- PHÂN TRANG DANH MỤC CHUẨN MEDIAN UI -->
            <div class="app-s-331">
                <div class="app-s-2">
                    <span>Hiển thị <strong>{{ $categories->firstItem() ?? 0 }} - {{ $categories->lastItem() ?? 0 }}</strong> trên tổng số <strong>{{ $categories->total() }}</strong> danh mục</span>
                </div>

                @if($categories->hasPages())
                <nav class="app-s-159">
                    {{-- Nút Về trang trước --}}
                    @if($categories->onFirstPage())
                        <span class="app-s-332">
                            <i class="fa-solid fa-chevron-left app-s-161"></i> Trước
                        </span>
                    @else
                        <a href="{{ request()->fullUrlWithQuery(['page' => $categories->currentPage() - 1]) }}" style="display: inline-flex; align-items: center; justify-content: center; height: 32px; padding: 0 0.75rem; font-size: 0.8rem; font-weight: 700; color: var(--text-title); background: var(--bg-card); border: 1px solid var(--border-card); border-radius: 6px; text-decoration: none; transition: all 0.2s ease;">
                            <i class="fa-solid fa-chevron-left app-s-161"></i> Trước
                        </a>
                    @endif

                    {{-- Các số trang (1, 2, 3...) --}}
                    @for($p = 1; $p <= $categories->lastPage(); $p++)
                        @if($p == $categories->currentPage())
                            <span class="app-s-333">
                                {{ $p }}
                            </span>
                        @else
                            <a href="{{ request()->fullUrlWithQuery(['page' => $p]) }}" style="display: inline-flex; align-items: center; justify-content: center; min-width: 32px; height: 32px; padding: 0 0.65rem; font-size: 0.82rem; font-weight: 700; color: var(--text-title); background: var(--bg-card); border: 1px solid var(--border-card); border-radius: 6px; text-decoration: none; transition: all 0.2s ease;">
                                {{ $p }}
                            </a>
                        @endif
                    @endfor

                    {{-- Nút Sang trang sau --}}
                    @if($categories->hasMorePages())
                        <a href="{{ request()->fullUrlWithQuery(['page' => $categories->currentPage() + 1]) }}" style="display: inline-flex; align-items: center; justify-content: center; height: 32px; padding: 0 0.75rem; font-size: 0.8rem; font-weight: 700; color: var(--text-title); background: var(--bg-card); border: 1px solid var(--border-card); border-radius: 6px; text-decoration: none; transition: all 0.2s ease;">
                            Sau <i class="fa-solid fa-chevron-right app-s-163"></i>
                        </a>
                    @else
                        <span class="app-s-332">
                            Sau <i class="fa-solid fa-chevron-right app-s-163"></i>
                        </span>
                    @endif
                </nav>
                @endif
            </div>
        </div>

    </div>

</main>
@endsection

@section('modals')
<!-- ======================================================================
     MODAL POPUP: CHỈNH SỬA DANH MỤC CHUYÊN ĐỀ
     ====================================================================== -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content app-s-334">
      
      <div class="modal-header app-s-165">
        <div class="app-s-2">
          <div class="app-s-18">
            <i class="fa-solid fa-pen-to-square"></i>
          </div>
          <div>
            <h5 class="modal-title app-s-166" id="editCategoryModalLabel">
              Chỉnh sửa danh mục
            </h5>
            <p class="app-s-20">
              Cập nhật tên, màu sắc nhận diện và tóm tắt định hướng chuyên mục
            </p>
          </div>
        </div>
        <button type="button" class="btn-close app-s-21" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>

      <form id="editCategoryForm" action="" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-body app-s-22">
          
          <!-- Tên danh mục -->
          <div class="app-s-23">
            <label class="app-s-168">
              Tên danh mục <span class="app-s-25">*</span>
            </label>
            <input class="app-s-169" type="text" id="editCategoryName" name="name" required placeholder="Nhập tên danh mục...">
          </div>

          <!-- Màu nhận diện -->
          <div class="app-s-23">
            <label class="app-s-168">
              Màu nhận diện danh mục
            </label>
            <div class="app-s-27">
              <input class="app-s-28" type="color" id="editCategoryColor" name="color" value="#2563eb">
              <span class="app-s-316" id="editCategoryColorHex">#2563EB</span>
            </div>
            <!-- Bảng màu gợi ý -->
            <div class="app-s-317">
              <button type="button" class="edit-cat-color-choice app-s-30" data-color="#2563eb" title="Executive Blue"></button>
              <button type="button" class="edit-cat-color-choice app-s-31" data-color="#16a34a" title="Emerald Green"></button>
              <button type="button" class="edit-cat-color-choice app-s-32" data-color="#d97706" title="Amber Gold"></button>
              <button type="button" class="edit-cat-color-choice app-s-33" data-color="#7c3aed" title="Tech Purple"></button>
              <button type="button" class="edit-cat-color-choice app-s-34" data-color="#0d9488" title="Teal ESG"></button>
              <button type="button" class="edit-cat-color-choice app-s-35" data-color="#e11d48" title="Rose Red"></button>
              <button type="button" class="edit-cat-color-choice app-s-318" data-color="#0891b2" title="Cyan Deep"></button>
            </div>
          </div>

        </div>

        <div class="modal-footer app-s-196">
          <button type="button" class="btn btn-light app-s-197" data-bs-dismiss="modal">
            Hủy bỏ
          </button>
          <button type="submit" class="btn btn-primary app-s-198">
            <i class="fa-solid fa-check"></i> Lưu thay đổi
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ======================================================================
     MODAL POPUP: XÁC NHẬN XÓA DANH MỤC (POPUP GIAO DIỆN CHUYÊN NGHIỆP)
     ====================================================================== -->
<div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-labelledby="deleteCategoryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered app-s-335">
    <div class="modal-content app-s-201">
      
      <!-- Modal Header -->
      <div class="modal-header app-s-202">
        <div class="app-s-27">
          <div class="app-s-203">
            <i class="fa-solid fa-triangle-exclamation"></i>
          </div>
          <div>
            <h5 class="modal-title app-s-19" id="deleteCategoryModalLabel">
              Xác nhận xóa danh mục
            </h5>
            <p class="app-s-20">
              Thao tác này sẽ gỡ bỏ danh mục khỏi hệ thống
            </p>
          </div>
        </div>
        <button type="button" class="btn-close-modal app-s-204" data-bs-dismiss="modal" onclick="closeModal('deleteCategoryModal')" aria-label="Đóng">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <!-- Form Xác nhận Xóa -->
      <form id="deleteCategoryForm" action="" method="POST">
        @csrf
        @method('DELETE')
        <div class="modal-body app-s-22">
          <p class="app-s-336">
            Bạn có chắc chắn muốn xóa danh mục <span class="app-s-337" id="deleteCategoryNameTarget"></span>?
          </p>

          <!-- Cảnh báo nếu danh mục có bài viết liên kết -->
          <div id="deleteCategoryPostWarning" style="display: none; background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.3); color: #d97706; padding: 0.75rem 1rem; border-radius: 8px; font-size: 0.82rem; line-height: 1.5; margin-bottom: 0.85rem;"></div>

          <div class="app-s-338">
            <i class="fa-solid fa-shield-halved app-s-339"></i>
            <span class="app-s-211">
              Các bài viết thuộc danh mục này sẽ tự động chuyển về trạng thái <strong>Chưa phân loại</strong> để đảm bảo không bị thất thoát dữ liệu.
            </span>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="modal-footer app-s-212">
          <button type="button" class="btn app-s-213" onclick="closeModal('deleteCategoryModal')" data-bs-dismiss="modal">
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
@endsection

@push('scripts')
<script src="{{ asset('js/manage-categories.js') }}"></script>
@endpush
