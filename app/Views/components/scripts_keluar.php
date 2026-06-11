<script>
    let searchTimeout = null; 
    let dataKeluar = [];
    let pageKeluar = 1;
    let totalPageKeluar = 1;

    // Booting awal saat halaman siap
    document.addEventListener('DOMContentLoaded', () => {
        fetchSuratKeluar();
        const tglInput = document.getElementById('k_tglinput');
        if (tglInput) tglInput.valueAsDate = new Date();
    });

    async function fetchSuratKeluar() {
        const kw = document.getElementById('input-search').value;
        const start = document.getElementById('filter-start').value;
        const end = document.getElementById('filter-end').value;
        
        const params = new URLSearchParams({ page: pageKeluar, limit: 10 });
        if (kw) params.append('search', kw);
        if (start) params.append('start_date', start);
        if (end) params.append('end_date', end);

        const url = `${window.location.origin}/api/surat-keluar?${params.toString()}`;

        try {
            const res = await fetch(url);
            const json = await res.json();
            
            if (json.status === 200) { 
                dataKeluar = json.data; 
                pageKeluar = json.pagination.page;
                totalPageKeluar = json.pagination.total_pages;
                
                renderKeluarTable(dataKeluar);
                renderPagination(pageKeluar, totalPageKeluar);
            }
        } catch (err) { console.error("REST API Failure:", err); }
    }

    function renderKeluarTable(arr) {
        const tbody = document.getElementById('table-body-keluar');
        tbody.innerHTML = '';
        if (arr.length === 0) return tbody.innerHTML = '<tr><td colspan="6" class="p-8 text-center text-gray-500">Arsip arsip surat keluar tidak ditemukan.</td></tr>';
        
        arr.forEach((s, i) => {
            const rowNumber = ((pageKeluar - 1) * 10) + i + 1;
            const pdfLink = s.file_pdf ? `<a href="/uploads/${s.file_pdf}" target="_blank" class="text-cyber-accent hover:underline font-semibold text-xs bg-cyan-900/30 px-2 py-1 rounded border border-cyan-500/20">📄 PDF</a>` : '-';
            const csvBtn = `<button onclick="exportSingleCSV(${s.id}, '${s.no_surat}', event)" class="text-green-400 hover:text-green-300 font-semibold text-xs bg-green-900/20 border border-green-500/20 px-2 py-1 rounded ml-1">📊 CSV</button>`;

            tbody.insertAdjacentHTML('beforeend', `
                <tr class="hover:bg-gray-800/40 transition-colors text-center">
                    <td class="py-4 px-4 border-r border-gray-700/50 text-gray-400 font-mono">${rowNumber}</td>
                    <td class="py-4 px-4 border-r border-gray-700/50 text-left">
                        <div class="font-bold text-white">${s.kepada}</div>
                        <div class="text-xs text-cyber-accent bg-cyber-900/50 inline-block px-2 py-0.5 rounded mt-1 border border-cyber-accent/30 font-mono">${s.no_surat}</div>
                    </td>
                    <td class="py-4 px-4 border-r border-gray-700/50 text-gray-300 font-mono text-sm">${s.tanggal_surat}</td>
                    <td class="py-4 px-4 border-r border-gray-700/50">
                        <div class="text-white font-medium">${s.dari}</div>
                        <div class="text-[11px] text-gray-400 mt-1 font-mono">Input: ${s.tanggal_input}</div>
                    </td>
                    <td class="py-4 px-4 text-left max-w-[300px] whitespace-normal leading-relaxed text-gray-300">${s.perihal}</td>
                    <td class="py-4 px-4"><div class="flex justify-center items-center">${pdfLink} ${csvBtn}</div></td>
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
        btnPrev.onclick = () => { pageKeluar--; fetchSuratKeluar(); };

        const btnNext = document.createElement('button');
        btnNext.className = `p-1 rounded border ${currentPage === totalPages ? 'opacity-40 cursor-not-allowed text-on-surface-variant border-gray-700' : 'text-cyber-accent hover:bg-cyan-900/20 border-cyber-accent/40'}`;
        btnNext.innerHTML = '<span class="material-symbols-outlined text-lg">chevron_right</span>';
        btnNext.disabled = currentPage === totalPages;
        btnNext.onclick = () => { pageKeluar++; fetchSuratKeluar(); };

        divControls.append(btnPrev, btnNext);
        container.appendChild(divControls);
    }

    function filterData() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            pageKeluar = 1;
            fetchSuratKeluar();
        }, 500); 
    }

    function resetFilter() {
        document.getElementById('input-search').value = '';
        document.getElementById('filter-start').value = '';
        document.getElementById('filter-end').value = '';
        pageKeluar = 1;
        fetchSuratKeluar();
    }

    function closeModal(m, c, f) { document.getElementById(m).classList.add('opacity-0'); document.getElementById(c).classList.add('scale-95'); setTimeout(() => { document.getElementById(m).classList.add('hidden'); if(f) document.getElementById(f).reset(); }, 300); }

    // Form Kirim Surat Keluar Ajax Flow
    async function submitSuratKeluar(e) {
        e.preventDefault();
        const btn = document.getElementById('btn-submit-keluar'); btn.innerText = 'Mengirim...'; btn.disabled = true;
        const formData = new FormData();
        formData.append('kepada', document.getElementById('k_kepada').value); formData.append('no_surat', document.getElementById('k_nosurat').value); formData.append('dari', document.getElementById('k_dari').value); formData.append('tanggal_surat', document.getElementById('k_tglsurat').value); formData.append('perihal', document.getElementById('k_perihal').value); formData.append('tanggal_input', document.getElementById('k_tglinput').value);
        const fileField = document.getElementById('k_file'); if(fileField.files.length > 0) formData.append('file_pdf', fileField.files[0]);
        
        try { 
            await fetch(`${window.location.origin}/api/surat-keluar`, { method: 'POST', body: formData }); 
            closeModal('modal-keluar', 'content-keluar', 'form-keluar'); 
            fetchSuratKeluar(); 
        } finally { btn.innerText = 'Kirim Data'; btn.disabled = false; }
    }

    // Bulk Export
    async function exportBulkCSV() {
        try {
            const res = await fetch(`${window.location.origin}/api/surat-keluar?limit=1000`);
            const json = await res.json();
            let headers = ["Kepada", "No Surat", "Tanggal Surat", "Dari", "Tanggal Input", "Perihal"];
            let rows = json.data.map(s => [s.kepada, s.no_surat, s.tanggal_surat, s.dari, s.tanggal_input, `"${s.perihal}"`]);
            let csvContent = "data:text/csv;charset=utf-8," + headers.join(",") + "\n" + rows.map(e => e.join(",")).join("\n");
            const link = document.createElement("a"); link.setAttribute("href", encodeURI(csvContent)); link.setAttribute("download", "Arsip_Buku_Surat_Keluar.csv");
            document.body.appendChild(link); link.click(); document.body.removeChild(link);
        } catch (err) { alert('Gagal ekspor arsip'); }
    }

    function exportSingleCSV(id, noSurat, event) {
        event.stopPropagation();
        const s = dataKeluar.find(x => x.id == id);
        if(!s) return alert('Gagal memuat baris surat.');
        let headers = ["Kepada", "No Surat", "Tanggal Surat", "Dari", "Tanggal Input", "Perihal"];
        let row = [s.kepada, s.no_surat, s.tanggal_surat, s.dari, s.tanggal_input, `"${s.perihal.replace(/"/g, '""')}"`];
        let csvContent = "data:text/csv;charset=utf-8," + headers.join(",") + "\n" + row.join(",") + "\n";
        const link = document.createElement("a"); link.setAttribute("href", encodeURI(csvContent)); link.setAttribute("download", `Detail_SuratKeluar_${noSurat.replace(/[\/\\]/g, '_')}.csv`);
        document.body.appendChild(link); link.click(); document.body.removeChild(link);
    }
</script>