/* ── Clock ─────────────────────────────────── */
const days   = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
function pad(n){ return String(n).padStart(2,'0'); }
function tick(){
    const now = new Date();
    document.getElementById('hh').textContent = pad(now.getHours());
    document.getElementById('mm').textContent = pad(now.getMinutes());
    document.getElementById('ss').textContent = pad(now.getSeconds());
    document.getElementById('clockDate').textContent =
        days[now.getDay()] + ', ' + now.getDate() + ' ' + months[now.getMonth()] + ' ' + now.getFullYear();
}
tick(); setInterval(tick, 1000);

/* ── Tabs ───────────────────────────────────── */
let activeTab = 'hadir';
function switchTab(tab){
    activeTab = tab;
    document.getElementById('sectionHadir').style.display = (tab === 'hadir') ? '' : 'none';
    document.getElementById('sectionBelum').style.display = (tab === 'belum') ? '' : 'none';
    document.getElementById('sectionSakit').style.display = (tab === 'sakit') ? '' : 'none';
    document.getElementById('sectionIzin').style.display = (tab === 'izin') ? '' : 'none';

    document.getElementById('tabHadir').className = 'tab-btn' + ((tab === 'hadir') ? ' active-hadir' : '');
    document.getElementById('tabBelum').className = 'tab-btn' + ((tab === 'belum') ? ' active-belum' : '');
    document.getElementById('tabSakit').className = 'tab-btn' + ((tab === 'sakit') ? ' active-sakit' : '');
    document.getElementById('tabIzin').className = 'tab-btn' + ((tab === 'izin') ? ' active-izin' : '');

    // reset search
    document.getElementById('searchInput').value = '';
    filterCards();
}

/* ── Search / filter ─────────────────────────── */
function filterCards(){
    const q = document.getElementById('searchInput').value.toLowerCase().trim();

    if(activeTab === 'hadir'){
        document.querySelectorAll('#gridHadir .student-card').forEach(c => {
            const match = !q || c.dataset.name.includes(q);
            c.style.display = match ? '' : 'none';
        });
    } else {
        const gridId = activeTab === 'belum' ? 'gridBelum' : (activeTab === 'sakit' ? 'gridSakit' : 'gridIzin');
        let visibleByGroup = {};
        document.querySelectorAll('#' + gridId + ' .belum-card').forEach(c => {
            const match = !q || c.dataset.name.includes(q);
            c.style.display = match ? '' : 'none';
            const grp = c.dataset.kelas;
            if(!visibleByGroup[grp]) visibleByGroup[grp] = 0;
            if(match) visibleByGroup[grp]++;
        });
        // Hide group headers with no visible cards
        document.querySelectorAll('#' + gridId + ' .kelas-header').forEach(h => {
            const grp = h.dataset.group.toLowerCase();
            h.style.display = (visibleByGroup[grp] > 0) ? '' : 'none';
        });
    }
}

/* ── RFID auto-submit (AJAX) Queue System ────── */
let queue = [];
let busy = false;
let toastTimeout;
const inp = document.getElementById('uidInput');
const frm = document.getElementById('formScan');

let rfidBuffer = '';
let rfidTimer;

// Tangkap ketikan dari RFID secara global agar tidak terpotong saat form kehilangan fokus
document.addEventListener('keydown', (e) => {
    const searchInput = document.getElementById('searchInput');
    
    // Jangan ganggu jika user sedang mengetik di kolom pencarian
    if (document.activeElement === searchInput) {
        return;
    }

    if (e.key === 'Enter') {
        e.preventDefault(); // Cegah submit bawaan jika ada
        let uid = rfidBuffer.trim();
        rfidBuffer = ''; // Reset buffer
        inp.value = ''; // Reset input fallback
        
        if (uid.length > 0) {
            queue.push(uid);
            processQueue();
        }
    } else if (e.key.length === 1) { // Hanya tangkap karakter
        rfidBuffer += e.key;
        
        // Bersihkan buffer jika ketikan terlalu lambat (RFID mengetik sangat cepat <50ms)
        clearTimeout(rfidTimer);
        rfidTimer = setTimeout(() => {
            rfidBuffer = '';
        }, 150); 
    }
});

// Fallback jika form tersubmit manual (meskipun jarang terjadi dengan buffer global di atas)
frm.addEventListener('submit', (e) => {
    e.preventDefault(); 
    let uid = inp.value.trim();
    inp.value = ''; 
    if(uid.length > 0) {
        queue.push(uid);
        processQueue();
    }
});

function setScanState(state, text) {
    const hint = document.getElementById('scanHint');
    const label = document.getElementById('scanHintText');
    if (!hint || !label) return;

    hint.classList.remove('is-loading', 'is-success', 'is-error');

    if (state === 'loading') {
        hint.classList.add('is-loading');
        label.innerHTML = '<span class="scan-spinner"></span> ' + (text || 'Memproses Kartu...');
    } else if (state === 'success') {
        hint.classList.add('is-success');
        label.innerHTML = text || '✅ Terbaca!';
    } else if (state === 'error') {
        hint.classList.add('is-error');
        label.innerHTML = text || '❌ Gagal Tap';
    } else {
        label.textContent = 'Tempelkan kartu RFID';
    }
}

function processQueue() {
    if(busy || queue.length === 0) return;
    busy = true;
    setScanState('loading', 'Memproses Kartu...');
    
    let uid = queue.shift(); // Ambil antrean pertama
    
    let formData = new FormData(frm);
    formData.set('uid', uid);

    fetch(frm.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.text())
    .then(html => {
        setScanState('success', '✅ Kartu Terbaca!');

        let parser = new DOMParser();
        let doc = parser.parseFromString(html, 'text/html');

        // 1. Update Toast
        let newToastContainer = doc.getElementById('toastContainer');
        let currentContainer = document.getElementById('toastContainer');
        if(newToastContainer && currentContainer) {
            currentContainer.innerHTML = newToastContainer.innerHTML;
            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
                let t = document.getElementById('currentToast');
                if(t) t.remove();
            }, 3500);
        }

        // 2. Update Tab Counts
        document.getElementById('countHadir').innerHTML = doc.getElementById('countHadir').innerHTML;
        document.getElementById('countBelum').innerHTML = doc.getElementById('countBelum').innerHTML;
        document.getElementById('countSakit').innerHTML = doc.getElementById('countSakit').innerHTML;
        document.getElementById('countIzin').innerHTML = doc.getElementById('countIzin').innerHTML;

        // 3. Update Grids
        document.getElementById('gridHadir').innerHTML = doc.getElementById('gridHadir').innerHTML;
        document.getElementById('gridBelum').innerHTML = doc.getElementById('gridBelum').innerHTML;
        document.getElementById('gridSakit').innerHTML = doc.getElementById('gridSakit').innerHTML;
        document.getElementById('gridIzin').innerHTML = doc.getElementById('gridIzin').innerHTML;

        // 4. Re-apply filter if searching
        filterCards();
    })
    .catch(err => {
        console.error('AJAX Error:', err);
        setScanState('error', '⚠️ Gagal Terhubung');

        // Tampilkan pesan error ke layar jika jaringan putus
        let currentContainer = document.getElementById('toastContainer');
        if(currentContainer) {
            currentContainer.innerHTML = `<div class="toast-wrap"><div class="toast toast-danger" style="animation: toastIn .5s cubic-bezier(.34,1.56,.64,1) forwards; background: linear-gradient(135deg, #ef4444, #dc2626);"><span style="display:flex; align-items:center; gap:14px; font-weight:700; color:#fff;">⚠️ Koneksi Terputus! Coba Tap Ulang.</span></div></div>`;
            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
                let t = document.getElementById('currentToast');
                if(t) t.remove();
                else currentContainer.innerHTML = '';
            }, 4000);
        }
    })
    .finally(() => {
        busy = false;
        inp.focus();
        if (queue.length > 0) {
            processQueue(); // Lanjut ke antrean berikutnya
        } else {
            setTimeout(() => {
                if(!busy && queue.length === 0) {
                    setScanState('idle');
                }
            }, 750);
        }
    });
}

// Hide initial toast if present
toastTimeout = setTimeout(() => {
    let t = document.getElementById('currentToast');
    if(t) t.remove();
}, 3500);

inp.focus();
setInterval(() => { if(!busy) inp.focus(); }, 800);
