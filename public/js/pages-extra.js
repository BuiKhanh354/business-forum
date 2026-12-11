/* ==========================================================================
   EXTRACTED PAGE & COMPONENT SCRIPTS
   ========================================================================== */

/* --- components\topbar.blade.php --- */
function closeNotifPopup() {
                const adminMenu = document.getElementById('topbarNotifDropdown');
                const adminBtn = document.getElementById('topbarNotifBtn');
                const memberMenu = document.getElementById('memberNotifDropdown');
                const bd = document.getElementById('notifModalBackdrop');
                if (adminMenu) adminMenu.style.display = 'none';
                if (adminBtn) adminBtn.setAttribute('aria-expanded', 'false');
                if (memberMenu) memberMenu.style.display = 'none';
                if (bd) bd.classList.remove('open');
            }
function toggleMemberNotifDropdown(e) {
                if (e) e.stopPropagation();
                const d = document.getElementById('memberNotifDropdown');
                if (!d) return;
                let bd = document.getElementById('notifModalBackdrop');
                if (!bd) {
                    bd = document.createElement('div');
                    bd.id = 'notifModalBackdrop';
                    bd.className = 'notif-modal-backdrop';
                    document.body.appendChild(bd);
                }
                const willOpen = d.style.display === 'none' || d.style.display === '';
                if (willOpen && d.parentElement !== document.body) {
                    document.body.appendChild(d);
                }
                d.style.display = willOpen ? 'block' : 'none';
                bd.classList.toggle('open', willOpen);
            }
            document.addEventListener('click', function(e) {
                const btn = document.getElementById('memberNotifBtn');
                const d = document.getElementById('memberNotifDropdown');
                if (d && !d.contains(e.target) && (!btn || !btn.contains(e.target))) {
                    d.style.display = 'none';
                    const bd = document.getElementById('notifModalBackdrop');
                    if (bd) bd.classList.remove('open');
                }
            });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    const d = document.getElementById('memberNotifDropdown');
                    if (d && d.style.display === 'block') {
                        d.style.display = 'none';
                        const bd = document.getElementById('notifModalBackdrop');
                        if (bd) bd.classList.remove('open');
                    }
                }
            });

/* --- components\topbar.blade.php --- */
function toggleTopbarUserMenu(e) {
                if (e) e.stopPropagation();
                const menu = document.getElementById('topbarUserDropdownMenu');
                if (!menu) return;
                menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
            }
            document.addEventListener('click', function(e) {
                const wrap = document.querySelector('.topbar-user-dropdown-wrap');
                const menu = document.getElementById('topbarUserDropdownMenu');
                if (menu && wrap && !wrap.contains(e.target)) {
                    menu.style.display = 'none';
                }
            });

/* --- layouts\app.blade.php --- */
let pendingLogoutFormId = null;
        function openLogoutConfirmModal(formId) {
            pendingLogoutFormId = formId;
            const modal = document.getElementById('logoutConfirmModal');
            if (modal) modal.style.display = 'flex';
        }
        function closeLogoutConfirmModal() {
            pendingLogoutFormId = null;
            const modal = document.getElementById('logoutConfirmModal');
            if (modal) modal.style.display = 'none';
        }
        function submitLogoutConfirm() {
            if (pendingLogoutFormId) {
                const f = document.getElementById(pendingLogoutFormId);
                if (f) f.submit();
            }
        }
        document.getElementById('logoutConfirmModal')?.addEventListener('click', function(e) {
            if (e.target === this) closeLogoutConfirmModal();
        });

/* --- pages\manage-comments.blade.php --- */
function openReplyCommentModal(btn) {
    const modal = document.getElementById('replyCommentModal');
    const form = document.getElementById('replyCommentForm');
    document.getElementById('replyTargetAuthor').textContent = btn.dataset.author || '';
    document.getElementById('replyTargetContent').textContent = '"' + (btn.dataset.content || '') + '"';
    document.getElementById('replyCommentTextarea').value = '';
    form.action = btn.dataset.replyUrl;
    modal.style.display = 'flex';
    setTimeout(() => document.getElementById('replyCommentTextarea').focus(), 50);
  }
  function closeReplyCommentModal() {
    document.getElementById('replyCommentModal').style.display = 'none';
  }
  document.getElementById('replyCommentModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeReplyCommentModal();
  });

/* --- pages\manage-proposals.blade.php --- */
// Khai báo sớm hàm xóa để đảm bảo luôn chạy kể cả khi cache
window.openDeleteProposalModal = function(btn) {
  if (!btn) return;
  const deleteUrl = btn.getAttribute('data-delete-url');
  const sender = btn.getAttribute('data-sender');
  const company = btn.getAttribute('data-company');
  const subject = btn.getAttribute('data-subject');
  const purpose = btn.getAttribute('data-purpose');

  const form = document.getElementById('deleteProposalForm');
  const senderTarget = document.getElementById('deleteProposalSenderTarget');
  const subjectTarget = document.getElementById('deleteProposalSubjectTarget');
  const metaTarget = document.getElementById('deleteProposalMetaTarget');

  if (form) form.action = deleteUrl;
  if (senderTarget) senderTarget.textContent = sender + (company ? ' (' + company + ')' : '');
  if (subjectTarget) subjectTarget.textContent = subject || 'Thư ngỏ đề xuất';
  if (metaTarget) {
    metaTarget.innerHTML = `
      <span style="background: #e0e7ff; color: #4338ca; padding: 2px 7px; border-radius: 4px; font-weight: 700;">${purpose || 'Đề xuất'}</span>
      <span>${sender}</span>
    `;
  }

  if (typeof window.openModal === 'function') {
    window.openModal('deleteProposalModal');
  } else {
    const modal = document.getElementById('deleteProposalModal');
    if (modal) {
      modal.classList.add('show', 'active');
      modal.style.display = 'flex';
      document.body.style.overflow = 'hidden';
    }
  }
};

window.closeDeleteProposalModal = function() {
  if (typeof window.closeModal === 'function') {
    window.closeModal('deleteProposalModal');
  } else {
    const modal = document.getElementById('deleteProposalModal');
    if (modal) {
      modal.classList.remove('show', 'active');
      modal.style.display = 'none';
      document.body.style.overflow = '';
    }
  }
};

window.openDeleteProposalFromDetail = function() {
  if (!window.currentViewingProposal) return;
  const item = window.currentViewingProposal;
  if (typeof window.closeProposalModal === 'function') window.closeProposalModal();
  
  const form = document.getElementById('deleteProposalForm');
  const senderTarget = document.getElementById('deleteProposalSenderTarget');
  const subjectTarget = document.getElementById('deleteProposalSubjectTarget');
  const metaTarget = document.getElementById('deleteProposalMetaTarget');

  if (form) form.action = '/admin/de-xuat-hop-tac/' + item.id;
  if (senderTarget) senderTarget.textContent = (item.name || '') + (item.company ? ' (' + item.company + ')' : '');
  if (subjectTarget) subjectTarget.textContent = item.subject || 'Thư ngỏ đề xuất';
  if (metaTarget) {
    metaTarget.innerHTML = `
      <span style="background: #e0e7ff; color: #4338ca; padding: 2px 7px; border-radius: 4px; font-weight: 700;">${item.purpose || 'Đề xuất'}</span>
      <span>${item.name || ''}</span>
    `;
  }

  if (typeof window.openModal === 'function') {
    window.openModal('deleteProposalModal');
  } else {
    const modal = document.getElementById('deleteProposalModal');
    if (modal) {
      modal.classList.add('show', 'active');
      modal.style.display = 'flex';
      document.body.style.overflow = 'hidden';
    }
  }
};

/* --- pages\manage-users.blade.php --- */
function openUserModal(id) {
        const el = document.getElementById(id);
        if (el) el.style.display = 'flex';
    }
    function closeUserModal(id) {
        const el = document.getElementById(id);
        if (el) el.style.display = 'none';
    }
    document.getElementById('createUserModal')?.addEventListener('click', function(e) {
        if (e.target === this) closeUserModal('createUserModal');
    });

    // Lọc & tìm kiếm mượt không reload trang
    (function() {
        const container = document.getElementById('usersTableContainer');
        const filterForm = document.getElementById('usersFilterForm');
        const roleInput = document.getElementById('usersRoleInput');
        const keywordInput = document.getElementById('usersKeywordInput');
        let searchTimer = null;

        async function loadUsersTable(url) {
            if (!container) return;
            container.style.opacity = '0.55';
            try {
                const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                const html = await res.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const newContent = doc.getElementById('usersTableContainer');
                if (newContent) {
                    container.innerHTML = newContent.innerHTML;
                    window.history.replaceState({}, '', url);
                    bindPaginationLinks();
                }
            } catch (e) {
                window.location.href = url;
            } finally {
                container.style.opacity = '1';
            }
        }

        function bindPaginationLinks() {
            container?.querySelectorAll('a[href*="page="]').forEach(a => {
                a.addEventListener('click', function(e) {
                    e.preventDefault();
                    loadUsersTable(this.href);
                });
            });
        }

        document.querySelectorAll('.user-filter-pill').forEach(pill => {
            pill.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelectorAll('.user-filter-pill').forEach(p => p.classList.remove('active'));
                this.classList.add('active');
                if (roleInput) roleInput.value = this.dataset.role || '';

                const params = new URLSearchParams();
                if (roleInput?.value) params.set('role', roleInput.value);
                if (keywordInput?.value.trim()) params.set('keyword', keywordInput.value.trim());
                const url = filterForm.action + (params.toString() ? '?' + params.toString() : '');
                loadUsersTable(url);
            });
        });

        filterForm?.addEventListener('submit', function(e) {
            e.preventDefault();
            const params = new URLSearchParams(new FormData(filterForm));
            for (const [k, v] of [...params.entries()]) {
                if (!String(v).trim()) params.delete(k);
            }
            const url = filterForm.action + (params.toString() ? '?' + params.toString() : '');
            loadUsersTable(url);
        });

        keywordInput?.addEventListener('input', function() {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => filterForm?.dispatchEvent(new Event('submit')), 280);
        });

        bindPaginationLinks();
    })();

/* --- pages\post-detail.blade.php --- */
function toggleReplyForm(commentId) {
            const form = document.getElementById('replyForm-' + commentId);
            if (!form) return;
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
          }
          function loadMoreComments() {
            const hidden = Array.from(document.querySelectorAll('.extra-comment-item')).filter(el => el.style.display === 'none');
            hidden.slice(0, 5).forEach(el => {
              el.style.display = 'flex';
            });
            const remaining = hidden.length - 5;
            const loadBtn = document.getElementById('btnLoadMoreComments');
            const collapseBtn = document.getElementById('btnCollapseComments');
            const countEl = document.getElementById('remainingCommentsCount');
            if (remaining <= 0) {
              if (loadBtn) loadBtn.style.display = 'none';
            } else if (countEl) {
              countEl.textContent = remaining;
            }
            if (collapseBtn) {
              collapseBtn.style.display = 'inline-flex';
            }
          }

          function collapseComments() {
            const extras = Array.from(document.querySelectorAll('.extra-comment-item'));
            extras.forEach(el => {
              el.style.display = 'none';
            });
            const loadBtn = document.getElementById('btnLoadMoreComments');
            const collapseBtn = document.getElementById('btnCollapseComments');
            const countEl = document.getElementById('remainingCommentsCount');
            if (countEl) countEl.textContent = extras.length;
            if (loadBtn) loadBtn.style.display = 'inline-flex';
            if (collapseBtn) collapseBtn.style.display = 'none';
            const commentsSec = document.getElementById('comments');
            if (commentsSec) commentsSec.scrollIntoView({ behavior: 'smooth', block: 'start' });
          }
          function togglePostBookmark(postId, btn) {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            fetch('/bai-viet/' + postId + '/luu', {
              method: 'POST',
              headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }
            })
            .then(r => r.json())
            .then(data => {
              if (!data.success) return;
              const icon = btn.querySelector('i');
              const label = btn.querySelector('span');
              btn.classList.toggle('saved', !!data.is_saved);
              if (data.is_saved) {
                if (icon) icon.className = 'fa-solid fa-bookmark';
                if (label) label.textContent = 'Đã lưu';
                btn.title = 'Bỏ lưu bài viết';
                if (label) {
                  btn.style.color = 'var(--executive-blue)';
                  btn.style.borderColor = 'var(--executive-blue)';
                  btn.style.background = 'var(--executive-blue-light, #eff6ff)';
                }
              } else {
                if (icon) icon.className = 'fa-regular fa-bookmark';
                if (label) label.textContent = 'Lưu bài viết';
                btn.title = 'Lưu bài viết';
                btn.style.color = '';
                btn.style.borderColor = '';
                btn.style.background = '';
              }
            });
          }

/* --- pages\post-detail.blade.php --- */
function openDeleteMyCommentModal(commentId) {
    const modal = document.getElementById('deleteMyCommentModal');
    const form = document.getElementById('deleteMyCommentForm');
    if (form) form.action = '/binh-luan/' + commentId + '/xoa-cua-toi';
    if (modal) {
      if (modal.parentElement !== document.body) document.body.appendChild(modal);
      modal.style.display = 'flex';
    }
  }
  function closeDeleteMyCommentModal() {
    const modal = document.getElementById('deleteMyCommentModal');
    if (modal) modal.style.display = 'none';
  }
  function openEditMyCommentModal(btn) {
    const modal = document.getElementById('editMyCommentModal');
    const form = document.getElementById('editMyCommentForm');
    const txt = document.getElementById('editMyCommentTextarea');
    if (form) form.action = '/binh-luan/' + btn.dataset.commentId + '/sua-cua-toi';
    if (txt) txt.value = btn.dataset.content || '';
    if (modal) {
      if (modal.parentElement !== document.body) document.body.appendChild(modal);
      modal.style.display = 'flex';
    }
  }
  function closeEditMyCommentModal() {
    const modal = document.getElementById('editMyCommentModal');
    if (modal) modal.style.display = 'none';
  }
  function toggleReportCustomReason(val) {
    const wrap = document.getElementById('reportCustomReasonWrap');
    const textarea = document.getElementById('reportCustomReasonTextarea');
    if (!wrap || !textarea) return;
    const isOther = val === 'Khác';
    wrap.style.display = isOther ? 'block' : 'none';
    textarea.required = isOther;
    if (isOther) {
      textarea.focus();
    } else {
      textarea.value = '';
    }
  }
  function openReportCommentModal(commentId, author) {
    const modal = document.getElementById('reportCommentModal');
    const form = document.getElementById('reportCommentForm');
    const span = document.getElementById('reportTargetAuthor');
    const select = document.getElementById('reportReasonSelect');
    if (form) form.action = '/binh-luan/' + commentId + '/bao-cao';
    if (span) span.textContent = author || '';
    if (select) {
      select.selectedIndex = 0;
      toggleReportCustomReason(select.value);
    }
    if (modal) {
      if (modal.parentElement !== document.body) document.body.appendChild(modal);
      modal.style.display = 'flex';
    }
  }
  function closeReportCommentModal() {
    const modal = document.getElementById('reportCommentModal');
    if (modal) modal.style.display = 'none';
  }
  ['deleteMyCommentModal', 'editMyCommentModal', 'reportCommentModal'].forEach(id => {
    document.getElementById(id)?.addEventListener('click', function(e) {
      if (e.target === this) this.style.display = 'none';
    });
  });

/* --- pages\profile.blade.php --- */
// Hàm đóng/mở thẻ Mạng xã hội chính thức
window.toggleSocialLinksCard = function(forceOpen) {
    const body = document.getElementById('socialLinksCollapsibleBody');
    const arrow = document.getElementById('socialToggleArrow');
    if (!body) return;
    const isHidden = body.style.display === 'none' || getComputedStyle(body).display === 'none';
    const shouldOpen = (typeof forceOpen === 'boolean') ? forceOpen : isHidden;
    
    if (shouldOpen) {
        body.style.display = 'block';
        if (arrow) arrow.style.transform = 'rotate(0deg)';
    } else {
        body.style.display = 'none';
        if (arrow) arrow.style.transform = 'rotate(-90deg)';
    }
};

window.updateSocialCountBadge = function() {
    const container = document.getElementById('socialLinksListContainer');
    const badge = document.getElementById('socialLinksCountBadge');
    if (container && badge) {
        const count = container.querySelectorAll('.social-link-item').length;
        badge.textContent = count;
    }
};


/* --- Toggle Comment Replies --- */
function toggleCommentReplies(commentId, totalCount, btn) {
  const list = document.getElementById('replies-list-' + commentId);
  if (!list) return;
  const isHidden = list.style.display === 'none' || getComputedStyle(list).display === 'none';
  if (isHidden) {
    list.style.display = 'flex';
    if (btn) btn.innerHTML = '<i class="fa-solid fa-chevron-up"></i> <span>Thu gọn phản hồi</span>';
  } else {
    list.style.display = 'none';
    if (btn) btn.innerHTML = '<i class="fa-solid fa-turn-up fa-rotate-90"></i> <span>Xem ' + totalCount + ' phản hồi</span>';
  }
}

/* --- Copy Google Redirect URI --- */
function copyGoogleRedirectUri(btn) {
  const input = document.getElementById('googleRedirectUriInput');
  if (!input) return;
  navigator.clipboard.writeText(input.value);
  if (btn) btn.innerHTML = '<i class="fa-solid fa-check"></i> Đã sao chép';
}

/* --- Quản lý bài viết: Chuyển trạng thái & lọc mượt không tải lại trang --- */
(function initAdminPostsSmoothUX() {
  const container = document.getElementById('adminPostsContainer');
  if (!container) return;

  function loadPostsUrl(url, pushState) {
    container.classList.add('is-loading');
    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (res) { return res.text(); })
      .then(function (html) {
        const doc = new DOMParser().parseFromString(html, 'text/html');
        const nextContainer = doc.getElementById('adminPostsContainer');
        if (nextContainer) {
          container.innerHTML = nextContainer.innerHTML;
          if (pushState) {
            window.history.pushState({ adminPostsUrl: url }, '', url);
          }
        } else {
          window.location.href = url;
        }
      })
      .catch(function () {
        window.location.href = url;
      })
      .finally(function () {
        container.classList.remove('is-loading');
      });
  }

  container.addEventListener('click', function (e) {
    const filterLink = e.target.closest('#adminPostFilterTabs a.cat-pill, .app-s-159 a, a.app-s-125');
    if (!filterLink) return;
    e.preventDefault();
    loadPostsUrl(filterLink.href, true);
  });

  container.addEventListener('submit', function (e) {
    const searchForm = e.target.closest('#adminPostSearchForm');
    if (searchForm) {
      e.preventDefault();
      const params = new URLSearchParams(new FormData(searchForm)).toString();
      const url = searchForm.action + (params ? '?' + params : '');
      loadPostsUrl(url, true);
      return;
    }

    const statusForm = e.target.closest('.js-toggle-post-status-form');
    if (statusForm) {
      e.preventDefault();
      const btn = statusForm.querySelector('button[type="submit"]');
      if (btn) btn.disabled = true;

      fetch(statusForm.action, {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: new FormData(statusForm)
      })
        .then(function (res) { return res.json(); })
        .then(function (data) {
          if (!data || !data.success) return;

          const statAll = document.getElementById('adminStatTotalPosts');
          const statPub = document.getElementById('adminStatPublishedInline');
          const statDraft = document.getElementById('adminStatTotalDrafts');
          if (statAll) statAll.textContent = data.totalPosts;
          if (statPub) statPub.textContent = data.totalPublished;
          if (statDraft) statDraft.textContent = data.totalDrafts;

          container.querySelectorAll('.js-count-all').forEach(function (el) { el.textContent = data.totalPosts; });
          container.querySelectorAll('.js-count-published').forEach(function (el) { el.textContent = data.totalPublished; });
          container.querySelectorAll('.js-count-draft').forEach(function (el) { el.textContent = data.totalDrafts; });

          const activeFilter = new URLSearchParams(window.location.search).get('status');
          if ((activeFilter === 'published' && !data.is_published) || (activeFilter === 'draft' && data.is_published)) {
            loadPostsUrl(window.location.href, false);
            return;
          }

          if (btn) {
            btn.innerHTML = data.is_published
              ? '<span class="app-s-146"><i class="fa-solid fa-check"></i> Đã đăng</span>'
              : '<span class="app-s-147"><i class="fa-solid fa-pen-ruler"></i> Bản nháp</span>';
          }
        })
        .finally(function () {
          if (btn) btn.disabled = false;
        });
      return;
    }

    const pinForm = e.target.closest('.js-toggle-post-pin-form');
    if (pinForm) {
      e.preventDefault();
      const btn = pinForm.querySelector('button[type="submit"]');
      if (btn) btn.disabled = true;

      fetch(pinForm.action, {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: new FormData(pinForm)
      })
        .then(function (res) { return res.json(); })
        .then(function (data) {
          if (!data || !data.success || !btn) return;
          btn.style.color = data.is_pinned ? '#c2410c' : 'var(--text-muted)';
          btn.title = data.is_pinned ? 'Bỏ ghim khỏi đầu Trang chủ' : 'Ghim lên đầu Trang chủ';
          btn.innerHTML = '<i class="fa-solid fa-thumbtack"></i> ' + (data.is_pinned ? 'Bỏ ghim' : 'Ghim');
        })
        .finally(function () {
          if (btn) btn.disabled = false;
        });
    }
  });

  window.addEventListener('popstate', function () {
    loadPostsUrl(window.location.href, false);
  });
})();

/* --- Đề xuất hợp tác: Chuyển danh mục & lọc mượt không tải lại trang --- */
(function initAdminProposalsSmoothUX() {
  const container = document.getElementById('adminProposalsContainer');
  if (!container) return;

  function loadProposalsUrl(url, pushState) {
    container.classList.add('is-loading');
    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (res) { return res.text(); })
      .then(function (html) {
        const doc = new DOMParser().parseFromString(html, 'text/html');
        const nextContainer = doc.getElementById('adminProposalsContainer');
        if (nextContainer) {
          container.innerHTML = nextContainer.innerHTML;
          if (pushState) {
            window.history.pushState({ adminProposalsUrl: url }, '', url);
          }
        } else {
          window.location.href = url;
        }
      })
      .catch(function () {
        window.location.href = url;
      })
      .finally(function () {
        container.classList.remove('is-loading');
      });
  }

  container.addEventListener('click', function (e) {
    const link = e.target.closest('.proposal-purpose-pills a.cat-pill, .app-s-433 a.cat-pill, .app-s-159 a');
    if (!link) return;
    e.preventDefault();
    loadProposalsUrl(link.href, true);
  });

  container.addEventListener('submit', function (e) {
    const form = e.target.closest('#filterProposalsForm');
    if (!form) return;
    e.preventDefault();
    const params = new URLSearchParams(new FormData(form)).toString();
    const url = form.action + (params ? '?' + params : '');
    loadProposalsUrl(url, true);
  });

  window.addEventListener('popstate', function () {
    loadProposalsUrl(window.location.href, false);
  });
})();

/* --- Quản lý tài khoản: Lọc vai trò & tìm kiếm mượt không tải lại trang --- */
(function initAdminUsersSmoothUX() {
  const card = document.getElementById('usersPageCard');
  if (!card) return;

  function loadUsersUrl(url, pushState) {
    card.classList.add('is-loading');
    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (res) { return res.text(); })
      .then(function (html) {
        const doc = new DOMParser().parseFromString(html, 'text/html');
        const nextCard = doc.getElementById('usersPageCard');
        if (nextCard) {
          card.innerHTML = nextCard.innerHTML;
          if (pushState) {
            window.history.pushState({ adminUsersUrl: url }, '', url);
          }
        } else {
          window.location.href = url;
        }
      })
      .catch(function () {
        window.location.href = url;
      })
      .finally(function () {
        card.classList.remove('is-loading');
      });
  }

  card.addEventListener('click', function (e) {
    const link = e.target.closest('a.user-filter-pill, .app-s-544 a');
    if (!link) return;
    e.preventDefault();
    loadUsersUrl(link.href, true);
  });

  card.addEventListener('submit', function (e) {
    const form = e.target.closest('#usersFilterForm');
    if (!form) return;
    e.preventDefault();
    const params = new URLSearchParams(new FormData(form)).toString();
    const url = form.action + (params ? '?' + params : '');
    loadUsersUrl(url, true);
  });

  window.addEventListener('popstate', function () {
    loadUsersUrl(window.location.href, false);
  });
})();

/* --- Tự ẩn Toast nổi góc dưới phải sau 2.5 giây --- */
(function initFloatingToast() {
  const toast = document.getElementById('appFloatingToast');
  if (!toast) return;
  setTimeout(function () {
    toast.classList.add('is-hiding');
    setTimeout(function () { toast.remove(); }, 320);
  }, 2500);
})();
