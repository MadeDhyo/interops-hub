<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">
        <div class="space-y-4">
            <div class="bg-cyber-800 p-4 rounded-lg border border-gray-700 shadow-lg">
                <div class="text-xs text-gray-400 font-bold uppercase">Total Surat Masuk</div>
                <div id="stat-total-masuk" class="text-3xl font-bold text-white mt-1">0</div>
            </div>
            <div class="bg-cyber-800 p-4 rounded-lg border border-gray-700 shadow-lg border-l-4 border-yellow-500">
                <div class="text-xs text-yellow-500 font-bold uppercase">Surat Pending</div>
                <div id="stat-pending" class="text-3xl font-bold text-white mt-1">0</div>
            </div>
            <div class="bg-cyber-800 p-4 rounded-lg border border-gray-700 shadow-lg border-l-4 border-red-500">
                <div class="text-xs text-red-400 font-bold uppercase">Melewati SLA (🚨)</div>
                <div id="stat-sla" class="text-3xl font-bold text-white mt-1">0</div>
            </div>
            <div class="bg-cyber-800 p-4 rounded-lg border border-gray-700 shadow-lg">
                <div class="text-xs text-gray-400 font-bold uppercase">Total Surat Keluar</div>
                <div id="stat-keluar" class="text-3xl font-bold text-white mt-1">0</div>
            </div>
        </div>
        <div class="lg:col-span-3 bg-cyber-800 p-4 rounded-lg border border-gray-700 shadow-lg">
            <div id="analytics-chart"></div>
        </div>
    </div>

    <div class="flex gap-6 border-b border-gray-700 pt-4">
        <button id="tab-btn-masuk" onclick="switchTab('masuk')" class="pb-3 text-sm font-bold border-b-2 border-cyber-accent text-cyber-accent transition-all">📥 Buku Surat Masuk</button>
        <button id="tab-btn-keluar" onclick="switchTab('keluar')" class="pb-3 text-sm font-bold border-b-2 border-transparent text-gray-500 hover:text-gray-300 transition-all">📤 Buku Surat Keluar</button>
    </div>

    <div class="bg-cyber-800 rounded-lg shadow-lg border border-gray-700 overflow-hidden">
        <div class="p-6 border-b border-gray-700 flex justify-between items-center bg-gray-800/50 flex-wrap gap-4">
            <div class="flex items-center gap-4 flex-1">
                <input type="text" id="input-search" oninput="filterData()" placeholder="Pencarian cepat..." class="w-64 bg-cyber-900 border border-gray-600 rounded px-4 py-2 text-sm text-white focus:outline-none focus:border-cyber-accent shadow-inner">
                
                <div class="flex items-center gap-2 text-sm border-l border-gray-700 pl-4">
                    <span class="text-gray-400 font-medium">Filter Tgl:</span>
                    <input type="date" id="filter-start" onchange="filterData()" class="bg-cyber-900 border border-gray-600 rounded px-2 py-1.5 text-gray-300 focus:outline-none focus:border-cyber-accent [color-scheme:dark]">
                    <span class="text-gray-400">-</span>
                    <input type="date" id="filter-end" onchange="filterData()" class="bg-cyber-900 border border-gray-600 rounded px-2 py-1.5 text-gray-300 focus:outline-none focus:border-cyber-accent [color-scheme:dark]">
                    <button onclick="resetFilter()" class="bg-gray-700 hover:bg-gray-600 text-gray-300 px-3 py-1.5 rounded transition-colors">Reset</button>
                </div>
                <div id="pagination-container" class="p-4 border-t border-gray-700 bg-gray-800/30 flex justify-end gap-2"> 
                    <!-- Pagination akan di-generate secara dinamis di sini -->
                </div>
            </div>
            
            <div class="flex gap-2">
                <button onclick="exportToCSV()" class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded text-sm font-bold transition-all">
                    🟢 Export Excel (.csv)
                </button>
                <button id="btn-tambah" onclick="openModalMasuk()" class="bg-cyber-accent hover:bg-cyan-400 text-cyber-900 px-5 py-2 rounded text-sm font-bold transition-all shadow-[0_0_15px_rgba(6,182,212,0.3)]">
                    + Input Surat Masuk
                </button>
            </div>
        </div>

        <div id="view-masuk" class="overflow-x-auto pb-4 block">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-gray-800 text-gray-400 text-xs uppercase tracking-wider">
                        <th class="p-4 font-medium border-b border-gray-700">Kepada</th>
                        <th class="p-4 font-medium border-b border-gray-700">Dari</th>
                        <th class="p-4 font-medium border-b border-gray-700 min-w-[200px]">Perihal</th>
                        <th class="p-4 font-medium border-b border-gray-700">Tgl Masuk</th>
                        <th class="p-4 font-medium border-b border-gray-700">No. Surat</th>
                        <th class="p-4 font-medium border-b border-gray-700 bg-gray-700/30">No. Dispo</th>
                        <th class="p-4 font-medium border-b border-gray-700 bg-gray-700/30">Disposisi (Kabag)</th>
                        <th class="p-4 font-medium border-b border-gray-700 bg-gray-700/30">Disposisi (Ka Subag)</th>
                        <th class="p-4 font-medium border-b border-gray-700">Berkas</th>
                        <th class="p-4 font-medium border-b border-gray-700">Status</th>
                    </tr>
                </thead>
                <tbody id="table-body-masuk" class="text-sm divide-y divide-gray-700"></tbody>
            </table>
        </div>

        <div id="view-keluar" class="overflow-x-auto pb-4 hidden">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-gray-800 text-gray-400 text-xs uppercase tracking-wider text-center">
                        <th class="p-4 font-medium border-b border-gray-700 border-r border-gray-700/50 w-16">No.</th>
                        <th class="p-4 font-medium border-b border-gray-700 border-r border-gray-700/50">Kepada / No Surat</th>
                        <th class="p-4 font-medium border-b border-gray-700 border-r border-gray-700/50">Tanggal Surat</th>
                        <th class="p-4 font-medium border-b border-gray-700 border-r border-gray-700/50">Dari / Tgl Input</th>
                        <th class="p-4 font-medium border-b border-gray-700 min-w-[300px] text-left">Perihal</th>
                        <th class="p-4 font-medium border-b border-gray-700">Berkas</th>
                    </tr>
                </thead>
                <tbody id="table-body-keluar" class="text-sm divide-y divide-gray-700"></tbody>
            </table>
        </div>
    </div>

    <div class="bg-cyber-800 rounded-lg shadow-lg border border-gray-700 p-6 space-y-4">
        <h3 class="text-lg font-bold text-white tracking-wide flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 shadow-[0_0_8px_#06b6d4]"></span>
            System Audit Trail (Log Aktivitas Terkini)
        </h3>
        <div class="overflow-y-auto max-h-48 border border-gray-700 rounded bg-cyber-900 p-2">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="text-gray-500 border-b border-gray-700">
                        <th class="pb-2 font-medium">Waktu System</th>
                        <th class="pb-2 font-medium">Aksi</th>
                        <th class="pb-2 font-medium">Deskripsi Kegiatan Log</th>
                    </tr>
                </thead>
                <tbody id="table-body-logs" class="divide-y divide-gray-800/50 text-gray-400">
                    <tr><td colspan="3" class="p-4 text-center text-gray-600">Memuat log sistem...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
<?= $this->endSection() ?>

<?= $this->section('modals') ?>
    <?= view('components/modals') ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
    <?= view('components/scripts') ?>
<?= $this->endSection() ?>