document.addEventListener('DOMContentLoaded', function () {
    // Toggle sidebar mobile
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('dsmSidebar');
    const backdrop = document.getElementById('dsmBackdrop');
    if (toggleBtn && sidebar && backdrop) {
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            backdrop.classList.toggle('show');
        });
        backdrop.addEventListener('click', () => {
            sidebar.classList.remove('show');
            backdrop.classList.remove('show');
        });
    }

    // POS Payment Calculator
    const payForm = document.getElementById('posPayForm');
    if (payForm) {
        const sisa = parseFloat(payForm.dataset.sisa || '0');
        const total = parseFloat(payForm.dataset.total || '0');
        const nominalInput = document.getElementById('nominalBayarInput');
        const refGroup = document.getElementById('refNonTunaiGroup');
        const kembalianEl = document.getElementById('calcKembalian');
        const kembalianLabel = document.getElementById('calcKembalianLabel');
        const methodCards = payForm.querySelectorAll('.pay-method-card');
        const methodInput = document.getElementById('metodePembayaranId');

        const formatRp = (num) => 'Rp ' + Math.round(num).toLocaleString('id-ID');

        function getSelectedKode() {
            const active = payForm.querySelector('.pay-method-card.active');
            return active ? active.dataset.kode : 'tunai';
        }

        function updateCalc() {
            const kode = getSelectedKode();
            const val = parseFloat(nominalInput.value || '0');

            if (refGroup) {
                refGroup.style.display = (kode === 'kartu' || kode === 'qris') ? 'block' : 'none';
            }

            if (total === 0) {
                kembalianLabel.textContent = 'Klaim DSM';
                kembalianEl.textContent = 'Rp 0 (Gratis)';
                kembalianEl.className = 'fw-bold text-success fs-5';
                return;
            }

            if (val > sisa) {
                if (kode === 'tunai') {
                    kembalianLabel.textContent = 'Kembalian';
                    kembalianEl.textContent = formatRp(val - sisa);
                    kembalianEl.className = 'fw-bold text-success fs-5';
                } else {
                    kembalianLabel.textContent = 'Melebihi tagihan';
                    kembalianEl.textContent = formatRp(val - sisa);
                    kembalianEl.className = 'fw-bold text-danger fs-5';
                }
            } else if (val > 0 && val < sisa) {
                kembalianLabel.textContent = 'Sisa Tunggakan';
                kembalianEl.textContent = formatRp(sisa - val);
                kembalianEl.className = 'fw-bold text-warning fs-5';
            } else if (val === sisa) {
                kembalianLabel.textContent = 'Kembalian';
                kembalianEl.textContent = 'Rp 0 (Uang pas)';
                kembalianEl.className = 'fw-bold text-success fs-5';
            } else {
                kembalianLabel.textContent = 'Kembalian';
                kembalianEl.textContent = 'Rp 0';
                kembalianEl.className = 'fw-bold text-muted fs-5';
            }
        }

        methodCards.forEach((card) => {
            card.addEventListener('click', () => {
                methodCards.forEach((c) => c.classList.remove('active'));
                card.classList.add('active');
                methodInput.value = card.dataset.id;

                if (card.dataset.kode === 'klaim_dsm' && total === 0) {
                    nominalInput.value = 0;
                } else if (card.dataset.kode !== 'tunai' && parseFloat(nominalInput.value || '0') > sisa) {
                    nominalInput.value = sisa;
                }
                updateCalc();
            });
        });

        payForm.querySelectorAll('.quick-amt-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                nominalInput.value = btn.dataset.amt;
                updateCalc();
            });
        });

        if (nominalInput) {
            nominalInput.addEventListener('input', updateCalc);
        }

        updateCalc();
    }

    // Live filter layanan di modal tambah item
    const layananSelect = document.getElementById('layananSelect');
    const qtyInput = document.getElementById('itemQty');
    const previewSubtotal = document.getElementById('previewSubtotal');
    if (layananSelect && qtyInput && previewSubtotal) {
        const calcSub = () => {
            const opt = layananSelect.options[layananSelect.selectedIndex];
            const harga = parseFloat(opt?.dataset?.harga || '0');
            const qty = Math.max(1, parseInt(qtyInput.value || '1', 10));
            previewSubtotal.textContent = 'Rp ' + Math.round(harga * qty).toLocaleString('id-ID');
        };
        layananSelect.addEventListener('change', calcSub);
        qtyInput.addEventListener('input', calcSub);
        calcSub();
    }
});
