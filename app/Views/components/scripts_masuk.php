<script>
    let searchTimeout = null; 
    let dataMasuk = [];
    let pageMasuk = 1;
    let totalPageMasuk = 1;

    // Booting awal halaman surat masuk
    document.addEventListener('DOMContentLoaded', () => {
        fetchSuratMasuk();
    });

    async function fetchSuratMasuk() {
        const kw = document.getElementById('input-search').value;
        const start = document.getElementById('filter-start').value;
        const end = document.getElementById('filter-end').value;
        
        const params = new URLSearchParams({ page: pageMasuk, limit: 10 });
        if (kw) params.append('search', kw);
        if (start) params.append('start_date', start);
        if (end) params.append('end_date', end);

        const url = `${window.location.origin}/api/surat-masuk?${params.toString()}`;

        try {
            const res = await fetch(url);
            const json = await res.json();
            
            if (json.status === 200) { 
                dataMasuk = json.data; 
                pageMasuk = json.pagination.page;
                totalPageMasuk = json.pagination.total_pages;
                
                renderMasukTable(dataMasuk);
                renderPagination(pageMasuk, totalPageMasuk);
            }
        } catch (err) { console.error("REST API Failure:", err); }
    }

    function renderMasukTable(arr) {
        const tbody = document.getElementById('table-body-masuk');
        tbody.innerHTML = '';
        if (arr.length === 0) return tbody.innerHTML = '<tr><td colspan="10" class="p-8 text-center text-gray-500">Arsip data surat masuk tidak ditemukan.</td></tr>';
        
        arr.forEach(s => {
            // Algoritma Target SLA Pelanggaran Lapangan (>= 3 Hari)
            const isMandek = (s.status === 'pending' && Math.floor((new Date().getTime() - new Date(s.tanggal_masuk).getTime()) / 86400000) >= 3);
            
            let badge = '';
            if (s.status === 'pending') {
                badge = isMandek ? 
                    '<span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-bold bg-[#330000] text-[#FF5252] border border-[#FF5252] pulse-red">SLA TERLEWAT</span>' : 
                    '<span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-bold bg-[#332200] text-[#FFB300] border border-[#FFB300]">Pending</span>';
            } else {
                badge = '<span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-bold bg-[#003311] text-[#00FF55] border border-[#00FF55] uppercase">Disposisi</span>';
            }

            const rowClass = isMandek ? "hover:bg-gray-800/40 border-l-4 border-red-500 relative bg-red-900/10" : "hover:bg-gray-800/40 border-l-4 border-transparent";
            const pdfLink = s.file_pdf ? `<a href="/uploads/${s.file_pdf}" target="_blank" onclick="event.stopPropagation();" class="text-cyber-accent hover:underline font-semibold text-xs bg-cyan-900/30 px-2 py-1 rounded border border-cyan-500/20">📄 PDF</a>` : '-';
            const csvBtn = `<button onclick="exportSingleCSV(${s.id}, '${s.no_surat}', event)" class="text-green-400 hover:text-green-300 font-semibold text-xs bg-green-900/20 border border-green-500/20 px-2 py-1 rounded ml-1">📊 CSV</button>`;

            tbody.insertAdjacentHTML('beforeend', `
                <tr onclick="openDetailModal(${s.id})" class="${rowClass} cursor-pointer transition-colors">
                    <td class="py-4 px-4 font-bold text-white">${s.kepada}</td>
                    <td class="py-4 px-4 text-gray-300">${s.dari}</td>
                    <td class="py-4 px-4 truncate max-w-xs text-gray-300" title="${s.perihal}">${s.perihal}</td>
                    <td class="py-4 px-4 text-gray-400 font-mono">${s.tanggal_masuk}</td>
                    <td class="py-4 px-4 font-mono text-xs text-cyber-accent">${s.no_surat}</td>
                    <td class="py-4 px-4 text-gray-400 bg-gray-800/5">${s.no_dispo || '-'}</td>
                    <td class="py-4 px-4 text-gray-400 bg-gray-800/5 truncate max-w-[150px]">${s.disposisi_kabag || '-'}</td>
                    <td class="py-4 px-4 text-gray-400 bg-gray-800/5 truncate max-w-[150px]">${s.disposisi_kasubag || '-'}</td>
                    <td class="py-4 px-4"><div class="flex items-center">${pdfLink} ${csvBtn}</div></td>
                    <td class="py-4 px-4 text-center">${badge}</td>
                </tr>
            `);
        });
    }

    function renderPagination(currentPage, totalPages) {
        const container = document.getElementById('pagination-container');
        if (!container) return;
        container.innerHTML = '';

        const infoSpan = document.createElement('span');
        infoSpan.className = 'text-sm text-on-surface-variant font-medium';
        infoSpan.innerText = `Menampilkan Halaman ${currentPage} / ${totalPages}`;
        container.appendChild(infoSpan);

        if (totalPages <= 1) return;

        const divControls = document.createElement('div');
        divControls.className = 'flex items-center gap-2';

        const btnPrev = document.createElement('button');
        btnPrev.className = `p-1 rounded border ${currentPage === 1 ? 'opacity-40 cursor-not-allowed text-on-surface-variant border-gray-700' : 'text-cyber-accent hover:bg-cyan-900/20 border-cyber-accent/40'}`;
        btnPrev.innerHTML = '<span class="material-symbols-outlined text-lg">chevron_left</span>';
        btnPrev.disabled = currentPage === 1;
        btnPrev.onclick = () => { pageMasuk--; fetchSuratMasuk(); };

        const btnNext = document.createElement('button');
        btnNext.className = `p-1 rounded border ${currentPage === totalPages ? 'opacity-40 cursor-not-allowed text-on-surface-variant border-gray-700' : 'text-cyber-accent hover:bg-cyan-900/20 border-cyber-accent/40'}`;
        btnNext.innerHTML = '<span class="material-symbols-outlined text-lg">chevron_right</span>';
        btnNext.disabled = currentPage === totalPages;
        btnNext.onclick = () => { pageMasuk++; fetchSuratMasuk(); };

        divControls.append(btnPrev, btnNext);
        container.appendChild(divControls);
    }

    function filterData() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            pageMasuk = 1;
            fetchSuratMasuk();
        }, 500); 
    }

    function resetFilter() {
        document.getElementById('input-search').value = '';
        document.getElementById('filter-start').value = '';
        document.getElementById('filter-end').value = '';
        pageMasuk = 1;
        fetchSuratMasuk();
    }

    // Modal Trigger Utilitas
    function openModalMasuk() { document.getElementById('modal-masuk').classList.remove('hidden'); setTimeout(() => { document.getElementById('modal-masuk').classList.remove('opacity-0'); document.getElementById('content-masuk').classList.remove('scale-95'); }, 10); }
    function closeModal(m, c, f) { document.getElementById(m).classList.add('opacity-0'); document.getElementById(c).classList.add('scale-95'); setTimeout(() => { document.getElementById(m).classList.add('hidden'); if(f) document.getElementById(f).reset(); }, 300); }
    
    function openDetailModal(id) { 
        const s = dataMasuk.find(x => x.id == id);
        if(!s) return alert('Data enkripsi korup atau tidak ditemukan.');
        
        // Tampilkan informasi statis yang aman dibaca pimpinan
        document.getElementById('det-no').innerText = s.no_surat; 
        document.getElementById('det-dari').innerText = s.dari;
        
        // Isi data default ke dalam input modal
        document.getElementById('dispo-id').value = s.id; 
        
        const elNo = document.getElementById('dispo-no');
        const elKabag = document.getElementById('dispo-kabag');
        const elKasubag = document.getElementById('dispo-kasubag');
        
        elNo.value = s.no_dispo || '';
        elKabag.value = s.disposisi_kabag || ''; 
        elKasubag.value = s.disposisi_kasubag || '';
        
        // Ambil status role dari session CI4
        const userRole = '<?= session()->get('role') ?>'.toLowerCase().trim();
        
        // Double Safety Lock Mechanism
        if (userRole === 'pimpinan') {
            elNo.disabled = true;
            elKabag.disabled = true;
            elKasubag.disabled = false; // Cuma kasubag yang bisa diutak-atik pimpinan
            
            const lockedStyle = "w-full bg-cyber-900/60 border border-gray-800 rounded px-3 py-2 text-sm text-gray-500 cursor-not-allowed shadow-inner focus:outline-none";
            elNo.className = lockedStyle;
            elKabag.className = lockedStyle;
            elKasubag.className = "w-full bg-cyber-900 border border-gray-600 rounded px-3 py-2 text-sm text-white focus:border-cyber-accent";
        } else {
            // Bebaskan hak akses kalau yang login admin / staf_ops
            elNo.disabled = false;
            elKabag.disabled = false;
            elKasubag.disabled = false;
            
            const normalStyle = "w-full bg-cyber-900 border border-gray-600 rounded px-3 py-2 text-sm text-white focus:border-cyber-accent";
            elNo.className = normalStyle;
            elKabag.className = normalStyle;
            elKasubag.className = normalStyle;
        }
        
        // Munculkan modal detail disposisi
        document.getElementById('modal-detail').classList.remove('hidden'); 
        setTimeout(() => { document.getElementById('modal-detail').classList.remove('opacity-0'); document.getElementById('content-detail').classList.remove('scale-95'); }, 10);
    }

    // Form Submissions Ajax Gateway
    async function submitSuratMasuk(e) {
        e.preventDefault();
        const btn = document.getElementById('btn-submit-masuk'); btn.innerText = 'Menyimpan...'; btn.disabled = true;
        const formData = new FormData();
        formData.append('kepada', document.getElementById('m_kepada').value); formData.append('dari', document.getElementById('m_dari').value); formData.append('perihal', document.getElementById('m_perihal').value); formData.append('tanggal_masuk', document.getElementById('m_tanggal').value); formData.append('no_surat', document.getElementById('m_nosurat').value);
        const fileField = document.getElementById('m_file'); if(fileField.files.length > 0) formData.append('file_pdf', fileField.files[0]);
        
        try { 
            await fetch(`${window.location.origin}/api/surat-masuk`, { method: 'POST', body: formData }); 
            closeModal('modal-masuk', 'content-masuk', 'form-masuk'); 
            fetchSuratMasuk(); 
        } finally { btn.innerText = 'Simpan Data'; btn.disabled = false; }
    }

    async function submitDisposisi(e) {
        e.preventDefault();
        const id = document.getElementById('dispo-id').value;
        const p = new URLSearchParams({ no_dispo: document.getElementById('dispo-no').value, disposisi_kabag: document.getElementById('dispo-kabag').value, disposisi_kasubag: document.getElementById('dispo-kasubag').value });
        await fetch(`${window.location.origin}/api/surat-masuk/update/${id}`, { method: 'POST', body: p });
        closeModal('modal-detail', 'content-detail', 'form-dispo'); 
        fetchSuratMasuk();
    }

    // File Data Exports Utilitas
    async function exportBulkCSV() {
        try {
            const res = await fetch(`${window.location.origin}/api/surat-masuk?limit=1000`);
            const json = await res.json();
            let headers = ["Kepada", "Dari", "Perihal", "Tanggal Masuk", "No Surat", "No Dispo", "Status"];
            let rows = json.data.map(s => [s.kepada, s.dari, `"${s.perihal}"`, s.tanggal_masuk, s.no_surat, s.no_dispo || '-', s.status]);
            let csvContent = "data:text/csv;charset=utf-8," + headers.join(",") + "\n" + rows.map(e => e.join(",")).join("\n");
            const link = document.createElement("a"); link.setAttribute("href", encodeURI(csvContent)); link.setAttribute("download", "Arsip_Buku_Surat_Masuk.csv");
            document.body.appendChild(link); link.click(); document.body.removeChild(link);
        } catch (err) { alert('Gagal ekspor arsip'); }
    }

    function exportSingleCSV(id, noSurat, event) {
        event.stopPropagation();
        const s = dataMasuk.find(x => x.id == id);
        if(!s) return alert('Gagal memuat baris surat.');
        let headers = ["Kepada", "Dari", "Perihal", "Tanggal Masuk", "No Surat", "No Dispo", "Disposisi Kabag", "Disposisi Kasubag", "Status"];
        let row = [s.kepada, s.dari, `"${s.perihal.replace(/"/g, '""')}"`, s.tanggal_masuk, s.no_surat, s.no_dispo || '-', s.disposisi_kabag || '-', s.disposisi_kasubag || '-', s.status];
        let csvContent = "data:text/csv;charset=utf-8," + headers.join(",") + "\n" + row.join(",") + "\n";
        const link = document.createElement("a"); link.setAttribute("href", encodeURI(csvContent)); link.setAttribute("download", `Detail_SuratMasuk_${noSurat.replace(/[\/\\]/g, '_')}.csv`);
        document.body.appendChild(link); link.click(); document.body.removeChild(link);
    }
</script>