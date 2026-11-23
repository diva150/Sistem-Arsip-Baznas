/**
 * SIMBAZ - Universal Table Bulk Actions Helper
 * Mendukung Hapus Terpilih (selected) & Hapus Semua (all) dengan konfirmasi SweetAlert2.
 */
document.addEventListener('DOMContentLoaded', function () {
    const bulkContainers = document.querySelectorAll('.bulk-action-bar');

    bulkContainers.forEach(function (bar) {
        const resource = bar.getAttribute('data-resource');
        const form = bar.querySelector('.bulk-form');
        const countBadge = bar.querySelector('.bulk-count-badge');
        const btnDeleteSelected = bar.querySelector('.btn-bulk-delete-selected');
        const btnDeleteAll = bar.querySelector('.btn-bulk-delete-all');
        const checkAll = bar.querySelector('.bulk-check-all');

        // Cari tabel terkait (bisa di dalam container yang sama atau tabel pertama setelah bar)
        const table = document.querySelector(`table[data-bulk-resource="${resource}"]`) || document.querySelector('table');
        if (!table) return;

        const getCheckboxes = () => table.querySelectorAll('tbody input.check-item[type="checkbox"]');
        const tableHeadCheckAll = table.querySelector('thead input.check-all[type="checkbox"]');

        function updateSelectionState() {
            const checkboxes = getCheckboxes();
            const checked = Array.from(checkboxes).filter(cb => cb.checked);
            const count = checked.length;

            if (countBadge) {
                countBadge.textContent = `${count} dipilih`;
                if (count > 0) {
                    countBadge.classList.remove('bg-secondary', 'bg-light', 'text-dark');
                    countBadge.classList.add('bg-primary', 'text-white');
                } else {
                    countBadge.classList.remove('bg-primary', 'text-white');
                    countBadge.classList.add('bg-secondary', 'text-white');
                }
            }

            if (btnDeleteSelected) {
                btnDeleteSelected.disabled = count === 0;
                btnDeleteSelected.innerHTML = `<i class="bi bi-trash-fill me-1"></i> Hapus Terpilih (${count})`;
            }

            // Sync master checkboxes
            const allChecked = checkboxes.length > 0 && count === checkboxes.length;
            if (checkAll) checkAll.checked = allChecked;
            if (tableHeadCheckAll) tableHeadCheckAll.checked = allChecked;

            // Highlight selected rows
            checkboxes.forEach(cb => {
                const tr = cb.closest('tr');
                if (tr) {
                    if (cb.checked) {
                        tr.classList.add('table-warning-subtle', 'fw-semibold');
                    } else {
                        tr.classList.remove('table-warning-subtle', 'fw-semibold');
                    }
                }
            });
        }

        // Toggle semua dari check-all di toolbar
        if (checkAll) {
            checkAll.addEventListener('change', function () {
                const checked = this.checked;
                getCheckboxes().forEach(cb => { cb.checked = checked; });
                if (tableHeadCheckAll) tableHeadCheckAll.checked = checked;
                updateSelectionState();
            });
        }

        // Toggle semua dari check-all di header tabel
        if (tableHeadCheckAll) {
            tableHeadCheckAll.addEventListener('change', function () {
                const checked = this.checked;
                getCheckboxes().forEach(cb => { cb.checked = checked; });
                if (checkAll) checkAll.checked = checked;
                updateSelectionState();
            });
        }

        // Event listener delegasi pada tbody tabel
        table.addEventListener('change', function (e) {
            if (e.target && e.target.classList.contains('check-item')) {
                updateSelectionState();
            }
        });

        // Handler Hapus Terpilih
        if (btnDeleteSelected) {
            btnDeleteSelected.addEventListener('click', function () {
                const checked = Array.from(getCheckboxes()).filter(cb => cb.checked);
                const count = checked.length;
                if (count === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Pilih Data Terlebih Dahulu',
                        text: 'Silakan centang satu atau beberapa baris data yang ingin Anda hapus.',
                        confirmButtonColor: '#1E6B52',
                    });
                    return;
                }

                Swal.fire({
                    title: `Hapus ${count} Data Terpilih?`,
                    text: 'Data yang dihapus beserta file bukti/lampiran fisiknya akan dihapus permanen dari sistem.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#DC2626',
                    cancelButtonColor: '#6B7280',
                    confirmButtonText: `<i class="bi bi-trash3-fill me-1"></i> Ya, Hapus (${count}) Data`,
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Bersihkan input ids lama di form
                        form.querySelectorAll('input[name="ids[]"]').forEach(el => el.remove());

                        // Tambahkan ids yang dipilih ke form
                        checked.forEach(cb => {
                            const hidden = document.createElement('input');
                            hidden.type = 'hidden';
                            hidden.name = 'ids[]';
                            hidden.value = cb.value;
                            form.appendChild(hidden);
                        });

                        form.querySelector('input[name="action"]').value = 'selected';
                        form.submit();
                    }
                });
            });
        }

        // Handler Hapus Semua Data
        if (btnDeleteAll) {
            btnDeleteAll.addEventListener('click', function () {
                const label = bar.getAttribute('data-label') || 'tabel ini';

                Swal.fire({
                    title: `Hapus Seluruh Data ${label}?`,
                    html: `
                        <div class="text-danger fw-bold mb-2">
                            <i class="bi bi-exclamation-octagon-fill fs-2 d-block mb-1"></i>
                            PERHATIAN: TINDAKAN SANGAT BERBAHAYA!
                        </div>
                        <p class="small text-muted mb-3">
                            Semua rekaman data pada <strong>${label}</strong> akan dihapus permanen dari database. Tindakan ini tidak dapat dibatalkan.
                        </p>
                        <p class="small fw-semibold mb-1">Ketik kata <span class="badge bg-danger">HAPUS</span> untuk mengonfirmasi:</p>
                    `,
                    input: 'text',
                    inputPlaceholder: 'Ketik HAPUS di sini...',
                    icon: 'error',
                    showCancelButton: true,
                    confirmButtonColor: '#DC2626',
                    cancelButtonColor: '#6B7280',
                    confirmButtonText: 'Hapus Semua Data',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    preConfirm: (value) => {
                        if ((value || '').trim().toUpperCase() !== 'HAPUS') {
                            Swal.showValidationMessage('Anda harus mengetik "HAPUS" secara tepat untuk melanjutkan.');
                            return false;
                        }
                        return true;
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.querySelector('input[name="action"]').value = 'all';
                        form.submit();
                    }
                });
            });
        }

        // Jalankan initial state
        updateSelectionState();
    });
});
