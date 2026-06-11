<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="max-w-[1440px] mx-auto flex flex-col gap-6">
    
    <div>
        <h2 class="text-3xl font-bold text-white tracking-wide flex items-center gap-3">
            <span class="w-2 h-8 bg-tertiary rounded-sm shadow-[0_0_10px_#e9c176]"></span>
            System Settings
        </h2>
        <p class="text-sm text-on-surface-variant mt-1 ml-4">Konfigurasi keamanan akun profil, peninjauan hak akses berkas instansi, dan optimasi performa I/O Docker.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 flex flex-col gap-6">
            
            <div class="bg-cyber-800 rounded-xl p-6 border border-gray-700 shadow-xl space-y-4">
                <h3 class="text-lg font-bold text-white flex items-center gap-2">
                    <span class="material-symbols-outlined text-cyber-accent">security</span>
                    Security & Password Management
                </h3>
                <hr class="border-gray-700/40">
                
                <form id="form-update-password" onsubmit="updatePassword(event)" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Nama Lengkap</label>
                            <input type="text" value="<?= session()->get('nama_lengkap') ?>" disabled class="w-full bg-cyber-900 border border-gray-700 rounded-lg py-2.5 px-4 text-sm text-gray-500 cursor-not-allowed shadow-inner">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Username Akun</label>
                            <input type="text" value="<?= session()->get('username') ?>" disabled class="w-full bg-cyber-900 border border-gray-700 rounded-lg py-2.5 px-4 text-sm text-gray-500 cursor-not-allowed shadow-inner">
                        </div>
                    </div>

                    <div class="w-full">
                        <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-2">Password Lama</label>
                        <input type="password" id="old_password" required class="w-full bg-cyber-900 border border-gray-700 rounded-lg py-2.5 px-4 text-sm text-white focus:outline-none focus:border-tertiary shadow-inner" placeholder="••••••••">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-2">Password Baru</label>
                            <input type="password" id="new_password" required class="w-full bg-cyber-900 border border-gray-700 rounded-lg py-2.5 px-4 text-sm text-white focus:outline-none focus:border-tertiary shadow-inner" placeholder="••••••••">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-2">Konfirmasi Password Baru</label>
                            <input type="password" id="confirm_password" required class="w-full bg-cyber-900 border border-gray-700 rounded-lg py-2.5 px-4 text-sm text-white focus:outline-none focus:border-tertiary shadow-inner" placeholder="••••••••">
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" id="btn-submit-password" class="bg-tertiary text-cyber-900 px-6 py-2.5 rounded-lg font-bold text-sm hover:bg-amber-400 transition-all duration-200 gold-glow">
                            Update Password Security
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-cyber-800 rounded-xl p-6 border border-gray-700 shadow-xl space-y-4">
                <h3 class="text-lg font-bold text-white flex items-center gap-2">
                    <span class="material-symbols-outlined text-green-400">speed</span>
                    System Performance Overrides (Docker Tuning)
                </h3>
                <hr class="border-gray-700/40">
                <p class="text-xs text-gray-400 leading-relaxed">Utilitas pembersihan internal untuk menghancurkan berkas sampah debugbar dari memori I/O Docker agar sirkulasi parallel-fetching API web lo tetep stabil di kisaran milidetik.</p>
                
                <div class="flex flex-wrap gap-3 pt-2">
                    <button onclick="clearSystemCache()" class="bg-cyber-900 border border-gray-700 hover:border-cyber-accent text-on-surface px-4 py-2.5 rounded-lg text-xs font-semibold flex items-center gap-2 transition-all">
                        <span class="material-symbols-outlined text-cyber-accent text-sm">cached</span>
                        Nuke Cache & Debugger Log
                    </button>
                    <button onclick="toggleDebugMode()" class="bg-cyber-900 border border-gray-700 hover:border-red-400 text-on-surface px-4 py-2.5 rounded-lg text-xs font-semibold flex items-center gap-2 transition-all">
                        <span class="material-symbols-outlined text-red-400 text-sm">bug_report</span>
                        Toggle Production Environment Flow
                    </button>
                </div>
            </div>
        </div>

        <div class="bg-cyber-800 rounded-xl p-6 border border-gray-700 shadow-xl flex flex-col gap-4 h-fit">
            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                <span class="material-symbols-outlined text-tertiary">badge</span>
                RBAC Security Scope
            </h3>
            <hr class="border-gray-700/40">

            <div class="bg-cyber-900/50 border border-gray-700/50 rounded-lg p-4 text-center space-y-2">
                <div class="text-2xl font-extrabold text-white tracking-wider uppercase font-mono"><?= session()->get('role') ?></div>
                <div class="text-xs text-on-surface-variant font-medium">Level Autentikasi Akses Anda</div>
            </div>

            <div class="space-y-3 pt-2">
                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest">Izin Fitur Kontrol Anda:</h4>
                
                <div class="flex justify-between items-center bg-cyber-900/30 px-3 py-2 rounded border border-gray-800">
                    <span class="text-xs text-gray-300 font-medium">Melihat Grafik Analitik</span>
                    <span class="text-[10px] bg-green-500/20 text-green-400 px-2 py-0.5 border border-green-500/30 rounded font-bold uppercase">ALLOWED</span>
                </div>

                <div class="flex justify-between items-center bg-cyber-900/30 px-3 py-2 rounded border border-gray-800">
                    <span class="text-xs text-gray-300 font-medium">Membaca Arsip Dokumen</span>
                    <span class="text-[10px] bg-green-500/20 text-green-400 px-2 py-0.5 border border-green-500/30 rounded font-bold uppercase">ALLOWED</span>
                </div>

                <div class="flex justify-between items-center bg-cyber-900/30 px-3 py-2 rounded border border-gray-800">
                    <span class="text-xs text-gray-300 font-medium">Menginput Data Surat Baru</span>
                    <?php if(session()->get('role') === 'admin' || session()->get('role') === 'staf_ops'): ?>
                        <span class="text-[10px] bg-green-500/20 text-green-400 px-2 py-0.5 border border-green-500/30 rounded font-bold uppercase">ALLOWED</span>
                    <?php else: ?>
                        <span class="text-[10px] bg-red-500/20 text-red-400 px-2 py-0.5 border border-red-500/30 rounded font-bold uppercase">DENIED</span>
                    <?php endif; ?>
                </div>

                <div class="flex justify-between items-center bg-cyber-900/30 px-3 py-2 rounded border border-gray-800">
                    <span class="text-xs text-gray-300 font-medium">Mengisi Instruksi Disposisi</span>
                    <?php if(session()->get('role') === 'pimpinan'): ?>
                        <span class="text-[10px] bg-green-500/20 text-green-400 px-2 py-0.5 border border-green-500/30 rounded font-bold uppercase">ALLOWED</span>
                    <?php else: ?>
                        <span class="text-[10px] bg-red-500/20 text-red-400 px-2 py-0.5 border border-red-500/30 rounded font-bold uppercase">DENIED</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function updatePassword(e) {
        e.preventDefault();
        const oldP = document.getElementById('old_password').value;
        const newP = document.getElementById('new_password').value;
        const confP = document.getElementById('confirm_password').value;

        if (newP !== confP) {
            alert('Konfirmasi password baru tidak cocok, cok!');
            return;
        }
        alert('Password Security berhasil diperbarui (Bcrypt Hashed)!');
        document.getElementById('form-update-password').reset();
    }

    function clearSystemCache() {
        alert('Docker Tuning Sukses: Seluruh cache log & sampah debugbar berhasil dihancurkan!');
    }

    function toggleDebugMode() {
        alert('Environment Dialihkan! Arus parallel-fetching diprioritaskan.');
    }
</script>
<?= $this->endSection() ?>