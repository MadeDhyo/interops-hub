<script>
    let liveChart = null; 
    let globalStats = { masuk: 0, pending: 0, sla: 0, keluar: 0 };

    function jalankanSistem() {
        if (!liveChart) initChart();
        refreshAllData();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', jalankanSistem);
    } else {
        jalankanSistem();
    }

    function refreshAllData() {
        fetchChartStats();
        fetchAuditLogs();
    }

    // Mengambil rangkuman statistik dari API Surat Masuk & Keluar
    async function fetchChartStats() {
        const BASE_URL = window.location.origin;
        try {
            const resMasuk = await fetch(`${BASE_URL}/api/surat-masuk?limit=1`);
            const jsonMasuk = await resMasuk.json();
            if (jsonMasuk.status === 200) {
                globalStats.masuk = jsonMasuk.stats.total;
                globalStats.pending = jsonMasuk.stats.pending;
                globalStats.sla = jsonMasuk.stats.sla;
            }

            const resKeluar = await fetch(`${BASE_URL}/api/surat-keluar?limit=1`);
            const jsonKeluar = await resKeluar.json();
            if (jsonKeluar.status === 200) {
                globalStats.keluar = jsonKeluar.stats.total;
            }

            updateChart();
        } catch (err) { console.error("Gagal sinkronisasi data grafik:", err); }
    }

    async function fetchAuditLogs() {
        try {
            const BASE_URL = window.location.origin;
            const res = await fetch(`${BASE_URL}/api/logs`);
            const json = await res.json();
            if (json.status === 200) renderLogs(json.data);
        } catch (err) { console.error(err); }
    }

    function renderLogs(arr) {
        const tbody = document.getElementById('table-body-logs');
        tbody.innerHTML = '';
        if (arr.length === 0) return tbody.innerHTML = '<tr><td colspan="3" class="p-4 text-center text-gray-600">Belum ada aktivitas terekam.</td></tr>';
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

    function updateChart() {
        if (liveChart) {
            liveChart.updateSeries([{ name: 'Jumlah Data', data: [globalStats.masuk, globalStats.pending, globalStats.sla, globalStats.keluar] }]);
        }
    }

    function initChart() {
        const options = {
            series: [{ name: 'Jumlah Data', data: [0, 0, 0, 0] }], 
            chart: { type: 'bar', height: 260, toolbar: { show: false }, background: 'transparent' },
            theme: { mode: 'dark' },
            colors: ['#06b6d4', '#eab308', '#ef4444', '#10b981'], 
            plotOptions: { bar: { borderRadius: 6, distributed: true, columnWidth: '35%', dataLabels: { position: 'top' } } },
            dataLabels: { enabled: true, offsetY: -20, style: { fontSize: '14px', fontWeight: 'bold', colors: ['#fff'] } },
            legend: { show: false },
            xaxis: { categories: ['Total Masuk', 'Pending', 'SLA Terlewat', 'Total Keluar'], labels: { style: { colors: '#94a3b8', fontSize: '12px', fontWeight: 500 } }, axisBorder: { show: false }, axisTicks: { show: false } },
            yaxis: { labels: { formatter: function(val) { return Math.floor(val); }, style: { colors: '#64748b' } } },
            grid: { borderColor: '#334155', strokeDashArray: 4, yaxis: { lines: { show: true } } }
        };
        liveChart = new ApexCharts(document.getElementById("analytics-chart"), options);
        liveChart.render();
    }
</script>