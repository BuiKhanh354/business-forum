<!-- ======================================================================
     MODAL TẠO DANH MỤC MỚI (CHO PHÉP NGƯỜI DÙNG & ADMIN TẠO CHUYÊN MỤC)
     CHẤT LƯỢNG CHUẨN MEDIAN UI - EXECUTIVE BUSINESS THEME
     ====================================================================== -->
<div class="modal fade" id="createCategoryModal" tabindex="-1" aria-labelledby="createCategoryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content app-s-16">
      
      <div class="modal-header app-s-17">
        <div class="app-s-2">
          <div class="app-s-18">
            <i class="fa-solid fa-folder-plus"></i>
          </div>
          <div>
            <h5 class="modal-title app-s-19" id="createCategoryModalLabel">
              Tạo danh mục chuyên đề
            </h5>
            <p class="app-s-20">
              Thêm chủ đề thảo luận mới cho cộng đồng doanh nghiệp
            </p>
          </div>
        </div>
        <button type="button" class="btn-close app-s-21" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>

      <form action="{{ Route::has('categories.store') ? route('categories.store') : url('/danh-muc') }}" method="POST" id="createCategoryModalForm">
        @csrf
        <div class="modal-body app-s-22">
          <!-- Tên danh mục -->
          <div class="app-s-23">
            <label class="app-s-24" for="catModalNameInput">
              Tên danh mục <span class="app-s-25">*</span>
            </label>
            <input class="app-s-26" type="text" id="catModalNameInput" name="name" required placeholder="Ví dụ: Chuyển đổi số & AI, Bất động sản công nghiệp...">
          </div>

          <!-- Màu sắc nhận diện -->
          <div class="app-s-23">
            <label class="app-s-24">
              Màu nhận diện danh mục
            </label>
            <div class="app-s-27">
              <input class="app-s-28" type="color" id="catModalColorInput" name="color" value="#2563eb">
              <div class="app-s-29">
                <button type="button" class="btn-cat-color-choice app-s-30" data-color="#2563eb" title="Executive Blue"></button>
                <button type="button" class="btn-cat-color-choice app-s-31" data-color="#16a34a" title="Emerald Green"></button>
                <button type="button" class="btn-cat-color-choice app-s-32" data-color="#d97706" title="Amber Gold"></button>
                <button type="button" class="btn-cat-color-choice app-s-33" data-color="#7c3aed" title="Tech Purple"></button>
                <button type="button" class="btn-cat-color-choice app-s-34" data-color="#0d9488" title="Teal ESG"></button>
                <button type="button" class="btn-cat-color-choice app-s-35" data-color="#e11d48" title="Rose Red"></button>
                <button type="button" class="btn-cat-color-choice app-s-36" data-color="#0284c7" title="Sky Blue"></button>
              </div>
            </div>
          </div>
        </div>

        <div class="modal-footer app-s-37">
          <button type="button" class="btn btn-light app-s-38" data-bs-dismiss="modal">
            Hủy bỏ
          </button>
          <button type="submit" class="btn btn-primary app-s-39">
            <i class="fa-solid fa-plus"></i> Tạo danh mục
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- JS moved to public/js/main.js --}}
