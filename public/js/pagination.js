class DOMPagination {
    constructor(table, options = {}) {
        this.table = table;
        this.tbody = table.querySelector('tbody');
        if (!this.tbody) return;

        this.rows = Array.from(this.tbody.querySelectorAll('tr'));
        // Abaikan row kosong (seperti "Data tidak ditemukan")
        if (this.rows.length === 1 && this.rows[0].querySelector('td[colspan]')) return;
        if (this.rows.length === 0) return;

        this.perPageOptions = options.perPageOptions || [10, 20, 50, 100];
        this.perPage = options.perPage || 50;
        this.currentPage = 1;

        this.init();
    }

    init() {
        // Buat Kontainer Pembungkus jika belum ada
        if (!this.table.parentNode.classList.contains('dom-pagination-wrapper')) {
            const wrapper = document.createElement('div');
            wrapper.className = 'dom-pagination-wrapper';
            this.table.parentNode.insertBefore(wrapper, this.table);
            wrapper.appendChild(this.table);
        }

        // Kontrol Atas (Dropdown Baris)
        this.topControls = document.createElement('div');
        this.topControls.className = 'd-flex justify-content-between align-items-center mb-3 pagination-controls';
        
        const selectWrapper = document.createElement('div');
        selectWrapper.innerHTML = `
            <span class="text-muted small me-2">Tampilkan:</span>
            <select class="form-select form-select-sm d-inline-block w-auto border-0 shadow-sm rounded-pill fw-bold bg-light">
                ${this.perPageOptions.map(opt => `<option value="${opt}" ${opt === this.perPage ? 'selected' : ''}>${opt}</option>`).join('')}
            </select>
            <span class="text-muted small ms-2">Baris</span>
        `;
        
        const select = selectWrapper.querySelector('select');
        select.addEventListener('change', (e) => {
            this.perPage = parseInt(e.target.value);
            this.currentPage = 1;
            this.render();
        });

        this.topControls.appendChild(selectWrapper);

        // Kontrol Bawah (Navigasi Halaman)
        this.bottomControls = document.createElement('div');
        this.bottomControls.className = 'd-flex justify-content-between align-items-center mt-4 pagination-controls';
        
        this.infoText = document.createElement('div');
        this.infoText.className = 'text-muted small fw-medium';
        this.bottomControls.appendChild(this.infoText);

        this.nav = document.createElement('nav');
        this.bottomControls.appendChild(this.nav);

        // Sisipkan ke DOM
        this.table.parentNode.insertBefore(this.topControls, this.table);
        this.table.parentNode.appendChild(this.bottomControls);

        this.render();
    }

    render() {
        const totalRows = this.rows.length;
        const totalPages = Math.ceil(totalRows / this.perPage);
        
        if (this.currentPage > totalPages) this.currentPage = totalPages;
        if (this.currentPage < 1) this.currentPage = 1;

        const startIndex = (this.currentPage - 1) * this.perPage;
        const endIndex = startIndex + this.perPage;

        // Tampilkan/Sembunyikan Baris
        this.rows.forEach((row, index) => {
            if (index >= startIndex && index < endIndex) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });

        // Update Info Text
        const endRowDisplay = Math.min(endIndex, totalRows);
        this.infoText.innerHTML = `Menampilkan <b class="text-dark">${totalRows > 0 ? startIndex + 1 : 0}</b> - <b class="text-dark">${endRowDisplay}</b> dari <b class="text-dark">${totalRows}</b> baris`;

        // Update Navigasi
        this.renderNav(totalPages);
    }

    renderNav(totalPages) {
        if (totalPages <= 1) {
            this.nav.innerHTML = '';
            return;
        }

        let html = '<ul class="pagination pagination-sm m-0 shadow-sm">';
        
        // Tombol Prev
        html += `
            <li class="page-item ${this.currentPage === 1 ? 'disabled' : ''}">
                <button class="page-link border-0" data-page="${this.currentPage - 1}"><i class="bi bi-chevron-left"></i></button>
            </li>
        `;

        // Tombol Angka Halaman
        for (let i = 1; i <= totalPages; i++) {
            // Batasi tampilan angka jika terlalu banyak
            if (totalPages > 7) {
                if (i !== 1 && i !== totalPages && Math.abs(i - this.currentPage) > 1) {
                    if (i === 2 || i === totalPages - 1) {
                        html += `<li class="page-item disabled"><span class="page-link border-0">...</span></li>`;
                    }
                    continue;
                }
            }
            
            html += `
                <li class="page-item ${i === this.currentPage ? 'active' : ''}">
                    <button class="page-link border-0 ${i === this.currentPage ? 'rounded-3 shadow' : ''}" data-page="${i}">${i}</button>
                </li>
            `;
        }

        // Tombol Next
        html += `
            <li class="page-item ${this.currentPage === totalPages ? 'disabled' : ''}">
                <button class="page-link border-0" data-page="${this.currentPage + 1}"><i class="bi bi-chevron-right"></i></button>
            </li>
        `;

        html += '</ul>';
        this.nav.innerHTML = html;

        // Pasang Event Listener
        this.nav.querySelectorAll('button[data-page]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                this.currentPage = parseInt(btn.getAttribute('data-page'));
                this.render();
            });
        });
    }

    destroy() {
        this.rows.forEach(row => row.style.display = '');
        this.table.parentNode.querySelectorAll('.pagination-controls').forEach(el => el.remove());
    }
}

// Inisialisasi Otomatis
function initUniversalPagination() {
    document.querySelectorAll('.table').forEach(table => {
        // Cek apakah tabel ada di dalam form Vue atau sudah dipaginasi
        if (table.closest('#app')) return; // Lewati Vue app (Status Siswa)
        if (table.dataset.paginated) return;
        if (table.classList.contains('dataTable')) return; // Lewati tabel yang dikelola DataTables
        if (table.dataset.noPagination) return; // Lewati tabel dengan penanda eksplisit
        
        // Cek jika jumlah baris, kita tampilkan saja meskipun sedikit agar user tahu fiturnya aktif
        const tbody = table.querySelector('tbody');
        if (tbody) {
            new DOMPagination(table);
            table.dataset.paginated = "true";
        }
    });
}

document.addEventListener('DOMContentLoaded', initUniversalPagination);
