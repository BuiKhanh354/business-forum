(function () {
    const formEl = document.getElementById('postEditorForm');
    if (!formEl || typeof CKEDITOR === 'undefined') return;

    const uploadUrl = formEl.getAttribute('data-upload-url') || '';
    let sharedFonts = ['default'];
    try {
        const parsed = JSON.parse(formEl.getAttribute('data-fonts') || '[]');
        if (Array.isArray(parsed) && parsed.length > 0) sharedFonts = parsed;
    } catch (e) {}

    class LaravelUploadAdapter {
        constructor(loader) {
            this.loader = loader;
        }
        upload() {
            return this.loader.file.then(file => new Promise((resolve, reject) => {
                const data = new FormData();
                data.append('upload', file);
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

                fetch(uploadUrl, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                    body: data
                })
                .then(res => res.json())
                .then(result => {
                    if (result.url) {
                        resolve({ default: result.url });
                    } else {
                        reject(result.message || 'Không thể tải ảnh lên.');
                    }
                })
                .catch(err => reject(err));
            }));
        }
        abort() {}
    }

    function LaravelUploadAdapterPlugin(editor) {
        editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
            return new LaravelUploadAdapter(loader);
        };
    }

    const sharedFontSizes = [12, 14, 15, 'default', 18, 20, 22, 24, 28, 32];
    const sharedRemovePlugins = [
        'AIAssistant', 'CKBox', 'CKFinder', 'EasyImage',
        'MultiLevelList', 'RealTimeCollaborativeComments',
        'RealTimeCollaborativeTrackChanges', 'RealTimeCollaborativeRevisionHistory',
        'PresenceList', 'Comments', 'TrackChanges', 'TrackChangesData',
        'RevisionHistory', 'Pagination', 'WProofreader', 'MathType',
        'SlashCommand', 'Template', 'DocumentOutline', 'FormatPainter',
        'TableOfContents', 'PasteFromOfficeEnhanced', 'CaseChange',
        'ExportPdf', 'ExportWord'
    ];
    const editorInstances = [];

    function initMiniCkEditor(selector, placeholderText) {
        const el = document.querySelector(selector);
        if (!el) return;
        CKEDITOR.ClassicEditor.create(el, {
            toolbar: {
                items: [
                    'fontFamily', 'fontSize', 'fontColor', 'fontBackgroundColor', '|',
                    'bold', 'italic', 'underline', 'strikethrough', '|',
                    'undo', 'redo'
                ],
                shouldNotGroupWhenFull: true
            },
            fontFamily: { options: sharedFonts, supportAllValues: true },
            fontSize: { options: sharedFontSizes, supportAllValues: true },
            removePlugins: sharedRemovePlugins,
            placeholder: placeholderText
        }).then(ed => editorInstances.push(ed)).catch(err => console.error(err));
    }

    initMiniCkEditor('#ckeditorTitle', 'Nhập tiêu đề bài viết thu hút, súc tích...');
    initMiniCkEditor('#ckeditorExcerpt', 'Tóm tắt ngắn gọn những luận điểm chính hiển thị ở trang chủ...');

    const contentEl = document.querySelector('#ckeditorContent');
    if (contentEl) {
        CKEDITOR.ClassicEditor
            .create(contentEl, {
                extraPlugins: [LaravelUploadAdapterPlugin],
                toolbar: {
                    items: [
                        'heading', '|',
                        'fontFamily', 'fontSize', 'fontColor', 'fontBackgroundColor', '|',
                        'bold', 'italic', 'underline', 'strikethrough', '|',
                        'alignment', '|',
                        'link', 'bulletedList', 'numberedList', '|',
                        'blockQuote', 'insertTable', 'uploadImage', '|',
                        'undo', 'redo'
                    ],
                    shouldNotGroupWhenFull: true
                },
                fontFamily: { options: sharedFonts, supportAllValues: true },
                fontSize: { options: sharedFontSizes, supportAllValues: true },
                removePlugins: sharedRemovePlugins,
                placeholder: 'Soạn thảo nội dung chi tiết bài viết tại đây...'
            })
            .then(ed => editorInstances.push(ed))
            .catch(error => console.error('CKEditor error:', error));
    }

    formEl.addEventListener('submit', function () {
        editorInstances.forEach(ed => ed.updateSourceElement());
    });
})();
