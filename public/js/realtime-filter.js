document.addEventListener('DOMContentLoaded', () => {
    const ajaxForms = document.querySelectorAll('form[method="GET"]');

    ajaxForms.forEach(form => {
        let timeout = null;

        // Cek apakah form ini memiliki input pencarian/filter
        const inputs = form.querySelectorAll('input, select');
        if (inputs.length === 0) return;

        // Tandai form
        form.classList.add('ajax-filter-active');

        // Sembunyikan tombol submit jika ada, karena form otomatis
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.style.display = 'none';
        }

        // Tambahkan loader kecil di dekat form (opsional, diletakkan jika belum ada)
        const loader = document.createElement('span');
        loader.className = 'spinner-border spinner-border-sm text-primary ms-2 d-none';
        loader.setAttribute('role', 'status');
        form.appendChild(loader);

        inputs.forEach(input => {
            // Gunakan event 'input' untuk text/search, dan 'change' untuk select/date
            const eventType = (input.tagName === 'SELECT' || input.type === 'date') ? 'change' : 'input';
            
            input.addEventListener(eventType, () => {
                clearTimeout(timeout);
                
                // Debounce 500ms agar server tidak kebanjiran request saat user mengetik cepat
                timeout = setTimeout(() => {
                    const url = new URL(form.action || window.location.href);
                    const formData = new FormData(form);
                    
                    // Bersihkan URL params lama
                    url.search = '';
                    for(let [key, val] of formData.entries()) {
                        if(val) url.searchParams.set(key, val);
                    }

                    // Tampilkan indikator loading di tabel
                    const tables = document.querySelectorAll('.table-responsive');
                    tables.forEach(t => {
                        t.style.opacity = '0.4';
                        t.style.transition = 'opacity 0.2s';
                    });
                    loader.classList.remove('d-none');

                    fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(res => res.text())
                    .then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        
                        // Cari semua area tabel di dokumen yang baru
                        const newTables = doc.querySelectorAll('.table-responsive');
                        const currentTables = document.querySelectorAll('.table-responsive');
                        
                        // Ganti isi tabel
                        currentTables.forEach((currentTable, index) => {
                            if (newTables[index]) {
                                currentTable.innerHTML = newTables[index].innerHTML;
                            }
                            currentTable.style.opacity = '1';
                        });

                        // Ganti badge / info tambahan jika ada (misal badge tanggal)
                        const newBadges = doc.querySelectorAll('.badge');
                        const currentBadges = document.querySelectorAll('.badge');
                        currentBadges.forEach((badge, idx) => {
                             if(newBadges[idx] && badge.parentElement.tagName === 'DIV' && badge.parentElement.classList.contains('card-header')) {
                                 badge.innerHTML = newBadges[idx].innerHTML;
                             }
                        });

                        loader.classList.add('d-none');

                        // Perbarui URL browser tanpa me-refresh halaman
                        window.history.pushState({}, '', url);
                        
                        // Re-inisialisasi DOM Pagination pada tabel baru
                        if (typeof initUniversalPagination === 'function') {
                            initUniversalPagination();
                        }
                    })
                    .catch(err => {
                        console.error('AJAX Filter Error:', err);
                        tables.forEach(t => t.style.opacity = '1');
                        loader.classList.add('d-none');
                    });
                }, 400); // 400ms delay
            });
        });
        
        // Prevent form submission via enter key
        form.addEventListener('submit', (e) => {
            e.preventDefault();
        });
    });
});
