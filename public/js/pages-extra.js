/* ==========================================================================
   EXTRACTED PAGE & COMPONENT SCRIPTS
   ========================================================================== */

/* --- components\topbar.blade.php --- */
function toggleMemberNotifDropdown(e) {
                if (e) e.stopPropagation();
                const d = document.getElementById('memberNotifDropdown');
                if (d) d.style.display = d.style.display === 'none' ? 'block' : 'none';
            }
            document.addEventListener('click', function(e) {
                const w = document.querySelector('.topbar-member-notif-wrap');
                const d = document.getElementById('memberNotifDropdown');
                if (d && w && !w.contains(e.target)) d.style.display = 'none';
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
            const wrap = document.getElementById('loadMoreCommentsWrap');
            const countEl = document.getElementById('remainingCommentsCount');
            if (remaining <= 0 && wrap) {
              wrap.style.display = 'none';
            } else if (countEl) {
              countEl.textContent = remaining;
            }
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
              if (data.is_saved) {
                icon.className = 'fa-solid fa-bookmark';
                label.textContent = 'Đã lưu';
                btn.style.color = 'var(--executive-blue)';
                btn.style.borderColor = 'var(--executive-blue)';
                btn.style.background = '#eff6ff';
              } else {
                icon.className = 'fa-regular fa-bookmark';
                label.textContent = 'Lưu bài viết';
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
  function openReportCommentModal(commentId, author) {
    const modal = document.getElementById('reportCommentModal');
    const form = document.getElementById('reportCommentForm');
    const span = document.getElementById('reportTargetAuthor');
    if (form) form.action = '/binh-luan/' + commentId + '/bao-cao';
    if (span) span.textContent = author || '';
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
