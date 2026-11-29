<?php
// includes/footer.php
if (!isset($basePath)) {
    $basePath = '';
}
$wa_num = isset($settings['whatsapp_number']) ? $settings['whatsapp_number'] : '628176671188';
$ig_url = isset($settings['instagram_url']) ? $settings['instagram_url'] : 'https://www.instagram.com/kajianuaj/';
$yt_url = isset($settings['youtube_url']) ? $settings['youtube_url'] : 'https://www.youtube.com/@UstArifinJayadiningrat';
?>
    <!-- Public Footer -->
    <footer id="site-footer" class="footer-custom">
        <div class="footer-container">
            <div class="footer-grid">
                
                <!-- Brand Info -->
                <div class="footer-col-brand">
                    <div class="footer-brand-header">
                        <div class="footer-logo-box">
                            <img src="<?= $basePath ?>assets/images/logo.png?v=<?= filemtime(__DIR__ . '/../assets/images/logo.png') ?>" alt="Logo Khusyuk Itu Mudah" class="footer-logo-img" onerror="this.style.display='none'">
                        </div>
                        <div>
                            <span class="footer-brand-title">
                                Khusyuk Itu Mudah
                            </span>
                            <span class="footer-brand-sub">
                                Ustadz Arifin Jayadiningrat
                            </span>
                        </div>
                    </div>
                    <p class="footer-desc">
                        Sebuah ikhtiar menghidupkan kembali ruh salat agar bukan sekadar rutinitas lahiriah, melainkan mi'raj ruhani yang menenangkan jiwa dan mendekatkan hati kepada Sang Khalik.
                    </p>
                    <div class="footer-org-note" style="font-size: 0.75rem; color: rgba(250, 245, 237, 0.55); margin-top: 0.5rem;">
                        Aksi Peduli Bangsa &bull; Yayasan Pendidikan Islam Al Husna
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="footer-col-nav">
                    <h4 class="footer-heading">Navigasi</h4>
                    <ul class="footer-links">
                        <li><a href="<?= $basePath ?>index.php#sinopsis">Sinopsis</a></li>
                        <li><a href="<?= $basePath ?>index.php#penulis">Profil Penulis</a></li>
                        <li><a href="<?= $basePath ?>index.php#doa">Doa Harian</a></li>
                        <li><a href="<?= $basePath ?>blog.php">Artikel &amp; Hikmah</a></li>
                        <li><a href="<?= $basePath ?>index.php#video">Video Kajian</a></li>
                        <li><a href="<?= $basePath ?>index.php#bulk-order">Pesan Buku</a></li>
                        <li><a href="<?= $basePath ?>index.php#donasi">Infaq &amp; Sedekah</a></li>
                        <li><a href="<?= $basePath ?>index.php#kontak">Kontak</a></li>
                    </ul>
                </div>

                <!-- Social & Media -->
                <div class="footer-col-contact">
                    <h4 class="footer-heading">Kajian &amp; Kontak</h4>
                    <ul class="footer-links">
                        <li>
                            <a href="<?= htmlspecialchars($ig_url) ?>" target="_blank" rel="noopener noreferrer" style="display: flex; align-items: center; gap: 0.625rem;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0; color: #E9C5BC;"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                                <span>Instagram: @kajianuaj</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= htmlspecialchars($yt_url) ?>" target="_blank" rel="noopener noreferrer" style="display: flex; align-items: center; gap: 0.625rem;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0; color: #E9C5BC;"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                                <span>YouTube: Ustadz Arifin Jayadiningrat</span>
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Copyright -->
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> Khusyuk Itu Mudah. Hak cipta dilindungi.</p>
                <div>
                    <a href="<?= $basePath ?>admin/login.php" class="footer-admin-link">Portal Admin</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Animated Feedback Success Modal -->
    <?php $feedbackSent = isset($_GET['feedback_sent']); ?>
    <div id="feedback-success-modal" class="feedback-modal-overlay <?= $feedbackSent ? 'is-active' : '' ?>" onclick="closeFeedbackModal(event)">
        <div class="feedback-modal-card">
            <div class="feedback-modal-icon-box">
                <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>
            <h3 class="feedback-modal-title">Alhamdulillah, Pesan Terkirim!</h3>
            <p class="feedback-modal-desc">
                Jazakallahu khairan. Pesan dan masukan Anda telah kami terima dengan baik. Tim Ustadz Arifin Jayadiningrat akan segera menghubungi Anda melalui nomor WhatsApp yang diberikan.
            </p>
            <button type="button" onclick="closeFeedbackModal()" class="feedback-modal-btn">
                <span>Tutup &amp; Lanjutkan</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </button>
        </div>
    </div>

    <!-- Vanilla JavaScript for interactions -->
    <script>
        // Toggle Mobile Menu
        const mobileBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        if (mobileBtn && mobileMenu) {
            mobileBtn.addEventListener('click', () => {
                const isOpen = mobileMenu.classList.toggle('is-open');
                mobileBtn.setAttribute('aria-expanded', isOpen);
            });
            // Close mobile menu on click nav link
            mobileMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    mobileMenu.classList.remove('is-open');
                    mobileBtn.setAttribute('aria-expanded', 'false');
                });
            });
        }

        // Copy to clipboard helper
        function copyText(text, btnElement, successText) {
            if (navigator.clipboard) {
                navigator.clipboard.writeText(text).then(() => {
                    const originalHtml = btnElement.innerHTML;
                    btnElement.innerHTML = `<span>✓ ${successText || 'Tersalin!'}</span>`;
                    btnElement.classList.add('bg-[#285747]', 'text-white');
                    setTimeout(() => {
                        btnElement.innerHTML = originalHtml;
                        btnElement.classList.remove('bg-[#285747]', 'text-white');
                    }, 2500);
                });
            }
        }

        // Play Kajian Video Embed on click
        function playKajianVideo(videoId) {
            const container = document.getElementById('video-player-container');
            if (container) {
                container.innerHTML = `<iframe class="w-full h-full border-0" src="https://www.youtube-nocookie.com/embed/${encodeURIComponent(videoId)}?autoplay=1" title="Video Kajian Khusyuk Itu Mudah" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>`;
            }
        }

        // Feedback Success Modal functions
        // ponytail: vanilla modal popup without swal/bootstrap, add alert library if nested modals needed
        function openFeedbackModal() {
            const modal = document.getElementById('feedback-success-modal');
            if (modal) {
                modal.classList.add('is-active');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeFeedbackModal(e) {
            if (e && e.target && e.target.id !== 'feedback-success-modal') return;
            const modal = document.getElementById('feedback-success-modal');
            if (modal) {
                modal.classList.remove('is-active');
                document.body.style.overflow = '';
            }
        }

        // Auto open if feedback_sent in URL
        if (window.location.search.indexOf('feedback_sent=1') !== -1) {
            openFeedbackModal();
            if (window.history && window.history.replaceState) {
                const cleanUrl = window.location.pathname + window.location.hash;
                window.history.replaceState(null, '', cleanUrl);
            }
        }

        // AJAX Form handler for contact form
        const contactForm = document.querySelector('.contact-form');
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const submitBtn = contactForm.querySelector('button[type="submit"]');
                const originalHtml = submitBtn ? submitBtn.innerHTML : '';
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span>Mengirim Pesan...</span>';
                }

                const formData = new FormData(contactForm);
                formData.append('ajax', '1');

                fetch(contactForm.action || 'api/feedback.php', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(res => res.json())
                .then(data => {
                    if (data && data.success) {
                        contactForm.reset();
                        openFeedbackModal();
                    } else {
                        contactForm.submit();
                    }
                })
                .catch(() => {
                    contactForm.submit();
                })
                .finally(() => {
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalHtml;
                    }
                });
            });
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeFeedbackModal();
            }
        });
    </script>
</body>
</html>
