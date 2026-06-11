<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="max-w-[1440px] mx-auto flex flex-col gap-6">
    
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
        <div>
            <h2 class="text-3xl font-bold text-white tracking-wide flex items-center gap-3">
                <span class="w-2 h-8 bg-cyber-accent rounded-sm shadow-[0_0_10px_#00FFFF]"></span>
                Surat Masuk
            </h2>
            <p class="text-sm text-on-surface-variant mt-1 ml-4">Manajemen dokumen masuk, pelacakan target SLA, dan instruksi disposisi komando.</p>
        </div>
        
        <?php if(session()->get('role') === 'admin' || session()->get('role') === 'staf_ops'): ?>
            <button onclick="openModalMasuk()" class="bg-cyber-accent text-cyber-900 px-6 py-3 rounded-lg font-bold text-sm flex items-center gap-2 hover:bg-white hover:text-black transition-all duration-200 neon-cyan-glow">
                <span class="material-symbols-outlined font-bold">add</span>
                Input Surat Masuk
            </button>
        <?php endif; ?>
    </div>

    <div class="glass-panel rounded-xl p-4 flex flex-col lg:flex-row gap-4 items-center justify-between shadow-lg">
        <div class="flex flex-col sm:flex-row flex-1 gap-4 items-center w-full">
            <div class="relative w-full sm:w-80">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-xl">search</span>
                <input id="input-search" oninput="filterData()" class="w-full bg-cyber-900 border border-gray-700 rounded-lg py-2 pl-10 pr-4 text-sm text-white focus:outline-none focus:border-cyber-accent shadow-inner" placeholder="Cari disposisi, nomor, perihal..." type="text"/>
            </div>
            <div class="flex items-center gap-2 text-sm w-full sm:w-auto">
                <span class="text-on-surface-variant font-medium whitespace-nowrap">Filter Tgl:</span>
                <input id="filter-start" onchange="filterData()" class="bg-cyber-900 border border-gray-700 rounded-lg py-2 px-3 text-sm text-gray-300 focus:outline-none focus:border-cyber-accent [color-scheme:dark]" type="date"/>
                <span class="text-on-surface-variant">-</span>
                <input id="filter-end" onchange="filterData()" class="bg-cyber-900 border border-gray-700 rounded-lg py-2 px-3 text-sm text-gray-300 focus:outline-none focus:border-cyber-accent [color-scheme:dark]" type="date"/>
            </div>
        </div>
        <div class="flex gap-2 w-full lg:w-auto justify-end">
            <button onclick="resetFilter()" class="border border-gray-600 text-on-surface-variant px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-800 transition-colors">Reset</button>
            <button onclick="exportBulkCSV()" class="bg-cyber-800 border border-gray-700 text-on-surface px-4 py-2 rounded-lg text-sm font-semibold flex items-center gap-2 hover:border-cyber-accent transition-colors">
                <span class="material-symbols-outlined text-green-400 text-lg">download</span>
                Export Excel (.csv)
            </button>
        </div>
    </div>

    <div class="card-surface rounded-xl overflow-hidden shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-cyber-900 border-b border-gray-700 text-on-surface-variant text-xs uppercase tracking-wider">
                        <th class="py-4 px-4 font-semibold">Kepada</th>
                        <th class="py-4 px-4 font-semibold">Dari</th>
                        <th class="py-4 px-4 font-semibold min-w-[220px]">Perihal</th>
                        <th class="py-4 px-4 font-semibold">Tgl Masuk</th>
                        <th class="py-4 px-4 font-semibold">No. Surat</th>
                        <th class="py-4 px-4 font-semibold bg-gray-800/20">No. Dispo</th>
                        <th class="py-4 px-4 font-semibold bg-gray-800/20">Disposisi (Kabag)</th>
                        <th class="py-4 px-4 font-semibold bg-gray-800/20">Disposisi (Kasubag)</th>
                        <th class="py-4 px-4 font-semibold">Berkas</th>
                        <th class="py-4 px-4 font-semibold text-center">Status</th>
                    </tr>
                </thead>
                <tbody id="table-body-masuk" class="text-sm text-on-surface divide-y divide-gray-700/60">
                    <tr>
                        <td colspan="10" class="p-8 text-center text-gray-500 font-medium">Menghubungkan ke pusat berkas komando...</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="pagination-container" class="bg-cyber-900 p-4 flex justify-between items-center border-t border-gray-700"></div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('modals') ?>
    <?= view('components/modals') ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
    <?= view('components/scripts_masuk') ?>
<?= $this->endSection() ?>