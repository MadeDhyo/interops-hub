<script>
    let currentMode = 'masuk'; 
    let liveChart = null; 
    let searchTimeout = null; 
    
    // State Global
    let dataMasuk = [];
    let dataKeluar = [];
    
    // State Pagination
    let pageMasuk = 1;
    let pageKeluar = 1;
    let totalPageMasuk = 1;
    let totalPageKeluar = 1;

    let globalStats = { masuk: 0, pending: 0, sla: 0, keluar: 0 };

    function jalankanSistem() {
        if (!liveChart) initChart();
        refreshAllData();
        const tglInput = document.getElementById('k_tglinput');
        if (tglInput) tglInput.valueAsDate = new Date();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', jalankanSistem);
    } else {
        jalankanSistem();
    }

    function refreshAllData() {
        fetchSuratMasuk();
        fetchSuratKeluar();
        fetchAuditLogs();
    }

    // ================= TAB & PAGINATION UI LOGIC =================
    function switchTab(mode) {
        currentMode = mode;
        
        const btnM = document.getElementById('tab-btn-masuk');
        const btnK = document.getElementById('tab-btn-keluar');
        const viewM = document.getElementById('view-masuk');
        const viewK = document.getElementById('view-keluar');
        const btnTambah = document.getElementById('btn-tambah');

        if (mode === 'masuk') {
            btnM.className = "pb-3 text-sm font-bold border-b-2 border-cyber-accent text-cyber-accent transition-all";
            btnK.className = "pb-3 text-sm font-bold border-b-2 border-transparent text-gray-500 hover:text-gray-300 transition-all";
            viewM.classList.remove('hidden'); viewK.classList.add('hidden');
            
            if (btnTambah) {
                btnTambah.innerText = "+ Input Surat Masuk"; 
                btnTambah.setAttribute('onclick', 'openModalMasuk()');
            }
            
            renderMasukTable(dataMasuk);
            renderPagination(pageMasuk, totalPageMasuk);
        } else {
            btnK.className = "pb-3 text-sm font-bold border-b-2 border-cyber-accent text-cyber-accent transition-all";
            btnM.className = "pb-3 text-sm font-bold border-b-2 border-transparent text-gray-500 hover:text-gray-300 transition-all";
            viewK.classList.remove('hidden'); viewM.classList.add('hidden');
            
            if (btnTambah) {
                btnTambah.innerText = "+ Input Surat Keluar"; 
                btnTambah.setAttribute('onclick', 'openModalKeluar()');
            }
            
            renderKeluarTable(dataKeluar);
            renderPagination(pageKeluar, totalPageKeluar);
        }
    }

    function renderPagination(currentPage, totalPages) {
        const container = document.getElementById('pagination-container');
        if (!container) return; 
        container.innerHTML = '';

        if (totalPages <= 1) return;

        const btnPrev = document.createElement('button');
        btnPrev.innerText = '« Prev';
        btnPrev.disabled = currentPage === 1;
        btnPrev.className = `px-3 py-1 text-sm rounded border ${currentPage === 1 ? 'bg-gray-800 text-gray-600 border-gray-700 cursor-not-allowed' : 'bg-cyber-900 text-cyber-accent border-cyber-accent hover:bg-cyan-900/30 transition-colors'}`;
        btnPrev.onclick = () => changePage(currentPage - 1);

        const label = document.createElement('span');
        label.innerText = `Hal ${currentPage} / ${totalPages}`;
        label.className = 'px-3 py-1 text-sm text-gray-400 font-medium flex items-center';

        const btnNext = document.createElement('button');
        btnNext.innerText = 'Next »';
        btnNext.disabled = currentPage === totalPages;
        btnNext.className = `px-3 py-1 text-sm rounded border ${currentPage === totalPages ? 'bg-gray-800 text-gray-600 border-gray-700 cursor-not-allowed' : 'bg-cyber-900 text-cyber-accent border-cyber-accent hover:bg-cyan-900/30 transition-colors'}`;
        btnNext.onclick = () => changePage(currentPage + 1);

        container.append(btnPrev, label, btnNext);
    }

    function changePage(newPage) {
        if (currentMode === 'masuk') {
            pageMasuk = newPage;
            fetchSuratMasuk();
        } else {
            pageKeluar = newPage;
            fetchSuratKeluar();
        }
    }

    // ================= SERVER-SIDE FILTER & SEARCH =================
    function filterData() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            if(currentMode === 'masuk') { pageMasuk = 1; fetchSuratMasuk(); } 
            else { pageKeluar = 1; fetchSuratKeluar(); }
        }, 500); 
    }

    function resetFilter() {
        document.getElementById('input-search').value = '';
        document.getElementById('filter-start').value = '';
        document.getElementById('filter-end').value = '';
        if(currentMode === 'masuk') { pageMasuk = 1; fetchSuratMasuk(); } 
        else { pageKeluar = 1; fetchSuratKeluar(); }
    }

    // ================= SERVER-SIDE API CALLS =================
    async function fetchSuratMasuk() {
        const kw = document.getElementById('input-search').value;
        const start = document.getElementById('filter-start').value;
        const end = document.getElementById('filter-end').value;
        
        const params = new URLSearchParams({ page: pageMasuk, limit: 10 });
        if (kw) params.append('search', kw);
        if (start) params.append('start_date', start);
        if (end) params.append('end_date', end);

        const BASE_URL = window.location.origin;
        const url = `${BASE_URL}/api/surat-masuk?${params.toString()}`;

        try {
            const res = await fetch(url);
            const json = await res.json();
            
            if (json.status === 200) { 
                dataMasuk = json.data; 
                pageMasuk = json.pagination.page;
                totalPageMasuk = json.pagination.total_pages;
                
                globalStats.masuk = json.stats.total;
                globalStats.pending = json.stats.pending;
                globalStats.sla = json.stats.sla;
                updateChart(); 
                
                if (currentMode === 'masuk') {
                    renderMasukTable(dataMasuk);
                    renderPagination(pageMasuk, totalPageMasuk);
                }
            }
        } catch (err) { console.error("API Error (Masuk):", err); }
    }

    async function fetchSuratKeluar() {
        const kw = document.getElementById('input-search').value;
        const start = document.getElementById('filter-start').value;
        const end = document.getElementById('filter-end').value;
        
        const params = new URLSearchParams({ page: pageKeluar, limit: 10 });
        if (kw) params.append('search', kw);
        if (start) params.append('start_date', start);
        if (end) params.append('end_date', end);

        const BASE_URL = window.location.origin;
        try {
            const res = await fetch(`${BASE_URL}/api/surat-keluar?${params.toString()}`);
            const json = await res.json();
            if (json.status === 200) { 
                dataKeluar = json.data; 
                pageKeluar = json.pagination.page;
                totalPageKeluar = json.pagination.total_pages;
                
                globalStats.keluar = json.stats.total;
                updateChart();

                if (currentMode === 'keluar') {
                    renderKeluarTable(dataKeluar);
                    renderPagination(pageKeluar, totalPageKeluar);
                }
            }
        } catch (err) { console.error(err); }
    }

    async function fetchAuditLogs() {
        try {
            const BASE_URL = window.location.origin;
            const res = await fetch(`${BASE_URL}/api/logs`);
            const json = await res.json();
            if (json.status === 200) renderLogs(json.data);
        } catch (err) { console.error(err); }
    }

    // ================= RENDERING TABEL =================
    function renderMasukTable(arr) {
        const tbody = document.getElementById('table-body-masuk');
        tbody.innerHTML = '';
        if (arr.length === 0) return tbody.innerHTML = '<tr><td colspan="10" class="p-8 text-center text-gray-500">Data tidak ditemukan.</td></tr>';
        
        arr.forEach(s => {
            const isMandek = (s.status === 'pending' && Math.floor((new Date().getTime() - new Date(s.tanggal_masuk).getTime()) / 86400000) >= 3);
            let badge = s.status === 'pending' ? (isMandek ? '<span class="bg-red-500/20 text-red-400 border border-red-500/50 px-2 py-1 rounded text-xs font-bold animate-pulse">SLA TERLEWAT</span>' : '<span class="bg-yellow-500/20 text-yellow-400 px-2 py-1 rounded text-xs">Pending</span>') : `<span class="bg-green-500/20 text-green-400 px-2 py-1 rounded text-xs uppercase">${s.status}</span>`;
            const rowClass = isMandek ? "bg-red-900/20 hover:bg-red-900/40 cursor-pointer border-l-4 border-red-500" : "hover:bg-gray-700/80 cursor-pointer border-l-4 border-transparent";
            
            const pdfLink = s.file_pdf ? `<a href="/uploads/${s.file_pdf}" target="_blank" onclick="event.stopPropagation();" class="text-cyber-accent hover:underline font-medium text-xs bg-cyan-900/30 px-2 py-1 rounded">📄 PDF</a>` : '';
            const csvBtn = `<button onclick="exportSingleCSV(${s.id}, 'masuk', '${s.no_surat}', event)" class="text-green-400 hover:text-green-300 font-medium text-xs bg-green-900/30 hover:bg-green-800/50 px-2 py-1 rounded transition-colors">📊 CSV</button>`;

            tbody.insertAdjacentHTML('beforeend', `
                <tr onclick="openDetailModal(${s.id})" class="${rowClass}">
                    <td class="p-4">${s.kepada}</td><td class="p-4">${s.dari}</td><td class="p-4 truncate max-w-[200px]" title="${s.perihal}">${s.perihal}</td>
                    <td class="p-4 text-gray-400">${s.tanggal_masuk}</td><td class="p-4 font-medium text-white">${s.no_surat}</td>
                    <td class="p-4 text-gray-400 bg-gray-800/10">${s.no_dispo || '-'}</td><td class="p-4 text-gray-400 bg-gray-800/10">${s.disposisi_kabag || '-'}</td>
                    <td class="p-4 text-gray-400 bg-gray-800/10">${s.disposisi_kasubag || '-'}</td>
                    <td class="p-4"><div class="flex gap-2">${pdfLink} ${csvBtn}</div></td><td class="p-4">${badge}</td>
                </tr>
            `);
        });
    }

    function renderKeluarTable(arr) {
        const tbody = document.getElementById('table-body-keluar');
        tbody.innerHTML = '';
        if (arr.length === 0) return tbody.innerHTML = '<tr><td colspan="6" class="p-8 text-center text-gray-500">Data tidak ditemukan.</td></tr>';
        
        arr.forEach((s, i) => {
            const rowNumber = ((pageKeluar - 1) * 10) + i + 1;
            const pdfLink = s.file_pdf ? `<a href="/uploads/${s.file_pdf}" target="_blank" class="text-cyber-accent hover:underline font-medium text-xs bg-cyan-900/30 px-2 py-1 rounded">📄 PDF</a>` : '';
            const csvBtn = `<button onclick="exportSingleCSV(${s.id}, 'keluar', '${s.no_surat}', event)" class="text-green-400 hover:text-green-300 font-medium text-xs bg-green-900/30 hover:bg-green-800/50 px-2 py-1 rounded transition-colors">📊 CSV</button>`;

            tbody.insertAdjacentHTML('beforeend', `
                <tr class="hover:bg-gray-700/80 transition-colors text-center">
                    <td class="p-4 border-r border-gray-700/50 text-gray-400">${rowNumber}</td>
                    <td class="p-4 border-r border-gray-700/50">
                        <div class="font-medium text-white">${s.kepada}</div>
                        <div class="text-xs text-cyber-accent bg-cyber-900/50 inline-block px-2 py-0.5 rounded mt-1 border border-cyber-accent/30">${s.no_surat}</div>
                    </td>
                    <td class="p-4 border-r border-gray-700/50 text-gray-300 font-mono text-sm">${s.tanggal_surat}</td>
                    <td class="p-4 border-r border-gray-700/50">
                        <div class="text-white">${s.dari}</div>
                        <div class="text-xs text-gray-400 mt-1">Input: ${s.tanggal_input}</div>
                    </td>
                    <td class="p-4 text-left max-w-[300px] whitespace-normal leading-relaxed text-gray-300">${s.perihal}</td>
                    <td class="p-4"><div class="flex justify-center gap-2">${pdfLink} ${csvBtn}</div></td>
                </tr>
            `);
        });
    }

    function renderLogs(arr) {
        const tbody = document.getElementById('table-body-logs');
        tbody.innerHTML = '';
        if (arr.length === 0) return tbody.innerHTML = '<tr><td colspan="3" class="p-2 text-center">Belum ada aktivitas.</td></tr>';
        arr.forEach(l => {
            tbody.insertAdjacentHTML('beforeend', `
                <tr class="hover:bg-gray-800/30">
                    <td class="p-2 text-gray-500 font-mono">${l.created_at || 'Baru Saja'}</td>
                    <td class="p-2 text-cyber-accent font-semibold">${l.aksi}</td>
                    <td class="p-2 text-gray-300">${l.rincian}</td>
                </tr>
            `);
        });
    }

    // ================= ANALYTICS CHART (FIXED ANTI-CRASH) =================
    function updateChart() {
        // Cek dulu elemennya ada apa nggak sebelum nyuntik teks (Biar ga hantu)
        const elMasuk = document.getElementById('stat-total-masuk');
        if (elMasuk) elMasuk.innerText = globalStats.masuk;
        
        const elPending = document.getElementById('stat-pending');
        if (elPending) elPending.innerText = globalStats.pending;
        
        const elSla = document.getElementById('stat-sla');
        if (elSla) elSla.innerText = globalStats.sla;
        
        const elKeluar = document.getElementById('stat-keluar');
        if (elKeluar) elKeluar.innerText = globalStats.keluar;

        // Update visual chart
        if (liveChart) {
            liveChart.updateSeries([{ name: 'Jumlah Data', data: [globalStats.masuk, globalStats.pending, globalStats.sla, globalStats.keluar] }]);
        }
    }

    function initChart() {
        const options = {
            series: [{ name: 'Jumlah Data', data: [0, 0, 0, 0] }], 
            chart: { type: 'bar', height: 220, toolbar: { show: false }, background: 'transparent' },
            theme: { mode: 'dark' },
            colors: ['#06b6d4', '#eab308', '#ef4444', '#10b981'], 
            plotOptions: { bar: { borderRadius: 6, distributed: true, columnWidth: '40%', dataLabels: { position: 'top' } } },
            dataLabels: { enabled: true, offsetY: -20, style: { fontSize: '14px', fontWeight: 'bold', colors: ['#fff'] } },
            legend: { show: false },
            xaxis: { categories: ['Total Masuk', 'Pending', 'SLA Terlewat', 'Total Keluar'], labels: { style: { colors: '#94a3b8', fontSize: '12px', fontWeight: 500 } }, axisBorder: { show: false }, axisTicks: { show: false } },
            yaxis: { labels: { formatter: function(val) { return Math.floor(val); }, style: { colors: '#64748b' } } },
            grid: { borderColor: '#334155', strokeDashArray: 4, yaxis: { lines: { show: true } } }
        };
        liveChart = new ApexCharts(document.getElementById("analytics-chart"), options);
        liveChart.render();
    }

    // ================= EXPORT & MODALS =================
    async function exportSingleCSV(id, type, noSurat, event) {
        event.stopPropagation();
        try {
            const BASE_URL = window.location.origin;
            const endpoint = type === 'masuk' ? `${BASE_URL}/api/surat-masuk` : `${BASE_URL}/api/surat-keluar`;
            const res = await fetch(endpoint);
            const json = await res.json();
            const s = json.data.find(x => x.id == id);
            
            if(!s) return alert('Gagal memuat detail surat untuk diexport.');
            
            let headers, row, filename;
            if (type === 'masuk') {
                headers = ["Kepada", "Dari", "Perihal", "Tanggal Masuk", "No Surat", "No Dispo", "Disposisi Kabag", "Disposisi Kasubag", "Status"];
                row = [s.kepada, s.dari, `"${s.perihal.replace(/"/g, '""')}"`, s.tanggal_masuk, s.no_surat, s.no_dispo || '-', s.disposisi_kabag || '-', s.disposisi_kasubag || '-', s.status];
            } else {
                headers = ["Kepada", "No Surat", "Tanggal Surat", "Dari", "Tanggal Input", "Perihal"];
                row = [s.kepada, s.no_surat, s.tanggal_surat, s.dari, s.tanggal_input, `"${s.perihal.replace(/"/g, '""')}"`];
            }
            
            filename = `Detail_${type}_${noSurat.replace(/[\/\\]/g, '_')}.csv`;
            let csvContent = "data:text/csv;charset=utf-8," + headers.join(",") + "\n" + row.join(",") + "\n";
            triggerDownload(csvContent, filename);
        } catch(err) { console.error('Gagal export'); }
    }

    function triggerDownload(csvContent, filename) {
        const encodedUri = encodeURI(csvContent);
        const link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", filename);
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    function openModalMasuk() { document.getElementById('modal-masuk').classList.remove('hidden'); setTimeout(() => { document.getElementById('modal-masuk').classList.remove('opacity-0'); document.getElementById('content-masuk').classList.remove('scale-95'); }, 10); }
    function openModalKeluar() { document.getElementById('modal-keluar').classList.remove('hidden'); setTimeout(() => { document.getElementById('modal-keluar').classList.remove('opacity-0'); document.getElementById('content-keluar').classList.remove('scale-95'); }, 10); }
    
    function openDetailModal(id) { 
        const s = dataMasuk.find(x => x.id == id);
        if(!s) return alert('Data enkripsi korup atau tidak ditemukan.');
        
        // Tampilkan data statis di modal (Asal surat & nomor surat asli)
        document.getElementById('det-no').innerText = s.no_surat; 
        document.getElementById('det-dari').innerText = s.dari;
        
        // Isi value default ke dalam form input modal
        document.getElementById('dispo-id').value = s.id; 
        
        const elNo = document.getElementById('dispo-no');
        const elKabag = document.getElementById('dispo-kabag');
        const elKasubag = document.getElementById('dispo-kasubag');
        
        elNo.value = s.no_dispo || '';
        elKabag.value = s.disposisi_kabag || ''; 
        elKasubag.value = s.disposisi_kasubag || '';
        
        // Ambil role user aktif, paksa ke lowercase & buang spasi hantu biar gak lolos check
        const userRole = '<?= session()->get('role') ?>'.toLowerCase().trim();
        
        // JURUS LOCKING RBAC: Pimpinan CUMA bisa ngedit Kasubag
        if (userRole === 'pimpinan') {
            elNo.disabled = true;
            elKabag.disabled = true;
            elKasubag.disabled = false; // Hanya kolom ini yang bebas diketik pimpinan
            
            // Ubah visual styling ke mode Matte Dark (Penanda terkunci total)
            const lockedClass = "w-full bg-cyber-900/60 border border-gray-800 rounded-lg py-2 px-3 text-sm text-gray-500 cursor-not-allowed shadow-inner focus:outline-none";
            elNo.className = lockedClass;
            elKabag.className = lockedClass;
            elKasubag.className = "w-full bg-cyber-900 border border-gray-700 rounded-lg py-2 px-3 text-sm text-white focus:outline-none focus:border-tertiary shadow-inner";
        } else {
            // Kalau admin atau staf_ops yang masuk, buka semua gemboknya
            elNo.disabled = false;
            elKabag.disabled = false;
            elKasubag.disabled = false;
            
            // Kembalikan ke style input normal interops-hub
            const normalClass = "w-full bg-cyber-900 border border-gray-700 rounded-lg py-2 px-3 text-sm text-white focus:outline-none focus:border-tertiary shadow-inner";
            elNo.className = normalClass;
            elKabag.className = normalClass;
            elKasubag.className = normalClass;
        }
        
        // Munculkan modal detail disposisi
        document.getElementById('modal-detail').classList.remove('hidden'); 
        setTimeout(() => { document.getElementById('modal-detail').classList.remove('opacity-0'); document.getElementById('content-detail').classList.remove('scale-95'); }, 10);
    }
    
    function closeModal(m, c, f) { document.getElementById(m).classList.add('opacity-0'); document.getElementById(c).classList.add('scale-95'); setTimeout(() => { document.getElementById(m).classList.add('hidden'); document.getElementById(f).reset(); }, 300); }

    async function submitSuratMasuk(e) {
        e.preventDefault();
        const btn = document.getElementById('btn-submit-masuk'); btn.innerText = 'Menyimpan...'; btn.disabled = true;
        const formData = new FormData();
        formData.append('kepada', document.getElementById('m_kepada').value); formData.append('dari', document.getElementById('m_dari').value); formData.append('perihal', document.getElementById('m_perihal').value); formData.append('tanggal_masuk', document.getElementById('m_tanggal').value); formData.append('no_surat', document.getElementById('m_nosurat').value);
        const fileField = document.getElementById('m_file'); if(fileField.files.length > 0) formData.append('file_pdf', fileField.files[0]);
        
        const BASE_URL = window.location.origin;
        try { await fetch(`${BASE_URL}/api/surat-masuk`, { method: 'POST', body: formData }); closeModal('modal-masuk', 'content-masuk', 'form-masuk'); refreshAllData(); } finally { btn.innerText = 'Simpan Data'; btn.disabled = false; }
    }

    async function submitDisposisi(e) {
        e.preventDefault();
        const id = document.getElementById('dispo-id').value;
        const p = new URLSearchParams({ no_dispo: document.getElementById('dispo-no').value, disposisi_kabag: document.getElementById('dispo-kabag').value, disposisi_kasubag: document.getElementById('dispo-kasubag').value });
        
        const BASE_URL = window.location.origin;
        await fetch(`${BASE_URL}/api/surat-masuk/update/${id}`, { method: 'POST', body: p });
        closeModal('modal-detail', 'content-detail', 'form-dispo'); refreshAllData();
    }

    async function submitSuratKeluar(e) {
        e.preventDefault();
        const btn = document.getElementById('btn-submit-keluar'); btn.innerText = 'Mengirim...'; btn.disabled = true;
        const formData = new FormData();
        formData.append('kepada', document.getElementById('k_kepada').value); formData.append('no_surat', document.getElementById('k_nosurat').value); formData.append('dari', document.getElementById('k_dari').value); formData.append('tanggal_surat', document.getElementById('k_tglsurat').value); formData.append('perihal', document.getElementById('k_perihal').value); formData.append('tanggal_input', document.getElementById('k_tglinput').value);
        const fileField = document.getElementById('k_file'); if(fileField.files.length > 0) formData.append('file_pdf', fileField.files[0]);
        
        const BASE_URL = window.location.origin;
        try { await fetch(`${BASE_URL}/api/surat-keluar`, { method: 'POST', body: formData }); closeModal('modal-keluar', 'content-keluar', 'form-keluar'); refreshAllData(); } finally { btn.innerText = 'Kirim Data'; btn.disabled = false; }
    }
</script>