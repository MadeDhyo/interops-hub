<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
    <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">
        <h2 class="text-2xl font-bold text-white tracking-wide flex items-center gap-2">
            <span class="w-2 h-6 bg-cyber-accent rounded-sm shadow-[0_0_10px_#06b6d4]"></span>
            Executive Dashboard
        </h2>
        
        <div class="flex items-center gap-4 bg-cyber-800 border border-gray-700 px-4 py-2 rounded-lg shadow-lg">
            <span class="text-gray-400 text-sm">
                Welcome, <strong class="text-white"><?= session()->get('nama_lengkap') ?></strong> 
                <span class="text-cyber-accent bg-cyan-900/30 px-2 py-0.5 rounded text-[10px] uppercase font-bold ml-1 border border-cyan-500/30">
                    <?= session()->get('role') ?>
                </span>
            </span>
            <div class="w-px h-4 bg-gray-600"></div> 
            <a href="/logout" class="text-red-400 hover:text-white hover:bg-red-500 bg-red-900/20 border border-red-500/50 px-3 py-1 rounded text-xs font-bold transition-all shadow-inner">
                LOGOUT
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 mb-6">
        <div class="bg-cyber-800 p-6 rounded-lg border border-gray-700 shadow-lg">
            <div id="analytics-chart"></div>
        </div>
    </div>

    <div class="bg-cyber-800 rounded-lg shadow-lg border border-gray-700 p-6 space-y-4">
        <h3 class="text-lg font-bold text-white tracking-wide flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 shadow-[0_0_8px_#06b6d4]"></span>
            System Audit Trail (Log Aktivitas Terkini)
        </h3>
        <div class="overflow-y-auto max-h-64 border border-gray-700 rounded bg-cyber-900 p-2">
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

<?= $this->section('scripts') ?>
    <?= view('components/scripts_dashboard') ?>
<?= $this->endSection() ?>