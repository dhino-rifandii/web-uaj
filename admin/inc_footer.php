<?php
// admin/inc_footer.php
?>
            </main>
        </div>
    </div>

    <!-- Animated Confirmation Modal Dialog -->
    <div id="admin-confirm-modal" class="admin-confirm-overlay" onclick="handleConfirmBackdrop(event)">
        <div class="admin-confirm-card">
            <div id="admin-confirm-icon-wrap" class="admin-confirm-icon-box">
                <svg id="admin-confirm-icon-svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 6h18m-2 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    <line x1="10" y1="11" x2="10" y2="17"></line>
                    <line x1="14" y1="11" x2="14" y2="17"></line>
                </svg>
            </div>
            <h3 id="admin-confirm-title" class="admin-confirm-title">Konfirmasi Hapus</h3>
            <p id="admin-confirm-message" class="admin-confirm-desc">Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.</p>
            <div class="admin-confirm-actions">
                <button type="button" id="admin-confirm-cancel-btn" onclick="closeConfirmDialog()" class="admin-confirm-btn-cancel">
                    Batal
                </button>
                <button type="button" id="admin-confirm-proceed-btn" class="admin-confirm-btn-danger">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                    <span id="admin-confirm-btn-text">Ya, Hapus</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Floating Toast Notifications Container -->
    <div id="admin-toast-container" class="admin-toast-container"></div>

    <!-- Vanilla JavaScript for Mobile Drawer Sidebar & Animated UI -->
    <script>
        (function() {
            const toggleBtn = document.getElementById('sidebar-toggle-btn');
            const closeBtn = document.getElementById('sidebar-close-btn');
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-backdrop');

            function toggleSidebar() {
                if (sidebar && backdrop) {
                    const isOpen = sidebar.classList.toggle('is-open');
                    backdrop.classList.toggle('is-open', isOpen);
                    document.body.style.overflow = isOpen ? 'hidden' : '';
                }
            }

            function closeSidebar() {
                if (sidebar && backdrop) {
                    sidebar.classList.remove('is-open');
                    backdrop.classList.remove('is-open');
                    document.body.style.overflow = '';
                }
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', toggleSidebar);
            }
            if (closeBtn) {
                closeBtn.addEventListener('click', closeSidebar);
            }
            if (backdrop) {
                backdrop.addEventListener('click', closeSidebar);
            }
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeSidebar();
                    closeConfirmDialog();
                }
            });
        })();

        // ==========================================
        // ANIMATED TOAST NOTIFICATION SYSTEM
        // ==========================================
        window.showAdminToast = function(message, type = 'success', duration = 3800) {
            const container = document.getElementById('admin-toast-container');
            if (!container) return;

            const toast = document.createElement('div');
            toast.className = 'admin-toast ' + (type === 'danger' ? 'admin-toast-danger' : 'admin-toast-success');

            const isSuccess = (type !== 'danger');
            const iconSvg = isSuccess 
                ? '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>'
                : '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>';

            const title = isSuccess ? 'Berhasil' : 'Perhatian';

            toast.innerHTML = `
                <div class="admin-toast-icon">${iconSvg}</div>
                <div class="admin-toast-body">
                    <h5 class="admin-toast-title">${title}</h5>
                    <p class="admin-toast-msg">${message}</p>
                </div>
                <button type="button" class="admin-toast-close" onclick="this.closest('.admin-toast').remove()">&times;</button>
                <div class="admin-toast-progress" style="animation-duration: ${duration}ms;"></div>
            `;

            container.appendChild(toast);

            setTimeout(() => {
                toast.classList.add('is-hiding');
                setTimeout(() => toast.remove(), 250);
            }, duration);
        };

        // Auto-toast from static admin alert on load
        document.addEventListener('DOMContentLoaded', function() {
            const staticAlert = document.querySelector('.admin-alert span');
            if (staticAlert && staticAlert.textContent.trim()) {
                const text = staticAlert.textContent.trim();
                const isError = document.querySelector('.admin-alert-danger');
                showAdminToast(text, isError ? 'danger' : 'success');
            }
        });

        // ==========================================
        // ANIMATED CONFIRMATION MODAL SYSTEM
        // ==========================================
        let currentConfirmCallback = null;

        window.showConfirmDialog = function(options) {
            const modal = document.getElementById('admin-confirm-modal');
            const titleEl = document.getElementById('admin-confirm-title');
            const msgEl = document.getElementById('admin-confirm-message');
            const btnTextEl = document.getElementById('admin-confirm-btn-text');
            const proceedBtn = document.getElementById('admin-confirm-proceed-btn');
            const iconWrap = document.getElementById('admin-confirm-icon-wrap');

            if (!modal) return;

            titleEl.textContent = options.title || 'Konfirmasi Tindakan';
            msgEl.textContent = options.message || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
            btnTextEl.textContent = options.confirmText || 'Ya, Lanjutkan';

            if (options.type === 'warning') {
                iconWrap.className = 'admin-confirm-icon-box icon-warning';
                proceedBtn.className = 'admin-confirm-btn-danger';
                proceedBtn.style.background = '#D97706';
            } else {
                iconWrap.className = 'admin-confirm-icon-box';
                proceedBtn.className = 'admin-confirm-btn-danger';
                proceedBtn.style.background = '#DC2626';
            }

            currentConfirmCallback = options.onConfirm || null;
            modal.classList.add('is-active');
            document.body.style.overflow = 'hidden';

            proceedBtn.onclick = function() {
                const cb = currentConfirmCallback;
                closeConfirmDialog();
                if (typeof cb === 'function') {
                    cb();
                }
            };
        };

        window.closeConfirmDialog = function() {
            const modal = document.getElementById('admin-confirm-modal');
            if (modal) {
                modal.classList.remove('is-active');
                document.body.style.overflow = '';
            }
            currentConfirmCallback = null;
        };

        window.handleConfirmBackdrop = function(e) {
            if (e.target.id === 'admin-confirm-modal') {
                closeConfirmDialog();
            }
        };

        // Global Click Interceptor: Automatically catches any delete / confirm link
        document.addEventListener('click', function(e) {
            const el = e.target.closest('[data-confirm], a[onclick*="confirm("], button[onclick*="confirm("]');
            if (!el) return;

            // If already confirmed by our dialog, let it run natively
            if (el._confirmed) {
                delete el._confirmed;
                return;
            }

            e.preventDefault();
            e.stopImmediatePropagation();

            let msg = el.getAttribute('data-confirm');
            if (!msg) {
                const onclickAttr = el.getAttribute('onclick') || '';
                const match = onclickAttr.match(/confirm\(\s*['"](.*?)['"]\s*\)/);
                msg = match ? match[1] : 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.';
            }

            showConfirmDialog({
                title: 'Konfirmasi Hapus',
                message: msg,
                confirmText: 'Ya, Hapus',
                cancelText: 'Batal',
                type: 'danger',
                onConfirm: function() {
                    // ponytail: native location navigation without framework, add SPA router when converted to Vue/React
                    el._confirmed = true;
                    if (el.tagName === 'A' && el.href) {
                        window.location.href = el.href;
                    } else if (el.type === 'submit' && el.form) {
                        el.form.submit();
                    } else {
                        el.click();
                    }
                }
            });
        }, true);
    </script>
</body>
</html>
