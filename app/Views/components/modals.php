<?php 
    // Deteksi role secara permanen dari server side
    $isPimpinan = (strtolower(trim(session()->get('role') ?? '')) === 'pimpinan'); 
?>

<div id="modal-masuk" class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 hidden opacity-0 transition-opacity duration-300">
    <div class="bg-cyber-800 rounded-lg border border-gray-600 w-full max-w-2xl p-6 shadow-2xl transform scale-95 transition-transform duration-300" id="content-masuk">
        <h3 class="text-xl font-bold text-white mb-4 border-b border-gray-700 pb-3">Entry Surat Masuk</h3>
        <form id="form-masuk" onsubmit="submitSuratMasuk(event)" enctype="multipart/form-data">
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div><label class="block text-xs font-medium text-gray-400 mb-1">Kepada</label><input type="text" id="m_kepada" required class="w-full bg-cyber-900 border border-gray-600 rounded px-3 py-2 text-sm text-white focus:border-cyber-accent"></div>
                <div><label class="block text-xs font-medium text-gray-400 mb-1">Dari</label><input type="text" id="m_dari" required class="w-full bg-cyber-900 border border-gray-600 rounded px-3 py-2 text-sm text-white focus:border-cyber-accent"></div>
                <div class="col-span-2"><label class="block text-xs font-medium text-gray-400 mb-1">Perihal</label><textarea id="m_perihal" rows="2" required class="w-full bg-cyber-900 border border-gray-600 rounded px-3 py-2 text-sm text-white focus:border-cyber-accent"></textarea></div>
                <div><label class="block text-xs font-medium text-gray-400 mb-1">Tanggal Masuk</label><input type="date" id="m_tanggal" required class="w-full bg-cyber-900 border border-gray-600 rounded px-3 py-2 text-sm text-white focus:border-cyber-accent [color-scheme:dark]"></div>
                <div><label class="block text-xs font-medium text-gray-400 mb-1">Nomor Surat</label><input type="text" id="m_nosurat" required class="w-full bg-cyber-900 border border-gray-600 rounded px-3 py-2 text-sm text-white focus:border-cyber-accent"></div>
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-cyber-accent mb-1">Upload Berkas Scan Surat (PDF)</label>
                    <input type="file" id="m_file" accept=".pdf" class="w-full bg-cyber-900 border border-gray-600 rounded px-3 py-1.5 text-sm text-gray-300 focus:outline-none focus:border-cyber-accent file:bg-gray-700 file:border-none file:text-white file:text-xs file:px-3 file:py-1 file:rounded file:mr-3 file:cursor-pointer">
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-3 border-t border-gray-700">
                <button type="button" onclick="closeModal('modal-masuk', 'content-masuk', 'form-masuk')" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded text-sm font-medium">Batal</button>
                <button type="submit" id="btn-submit-masuk" class="px-4 py-2 bg-cyber-accent hover:bg-cyan-400 text-cyber-900 rounded text-sm font-bold">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<div id="modal-detail" class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 hidden opacity-0 transition-opacity duration-300">
    <div class="bg-cyber-800 rounded-lg border border-gray-600 w-full max-w-2xl p-6 shadow-2xl transform scale-95 transition-transform duration-300" id="content-detail">
        <div class="flex justify-between items-center border-b border-gray-700 pb-3 mb-4">
            <h3 class="text-xl font-bold text-white">Detail & Disposisi</h3>
            <button onclick="closeModal('modal-detail', 'content-detail', 'form-dispo')" class="text-gray-400 hover:text-white text-2xl leading-none">&times;</button>
        </div>
        <div class="mb-4 bg-cyber-900 p-4 rounded border border-gray-700 text-sm">
            <p class="text-gray-400">No: <span id="det-no" class="text-white"></span> | Asal: <span id="det-dari" class="text-white"></span></p>
        </div>
        <form id="form-dispo" onsubmit="submitDisposisi(event)">
            <input type="hidden" id="dispo-id">
            <div class="grid grid-cols-2 gap-4 mb-4">
                
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-cyber-accent mb-1">Nomor Disposisi</label>
                    <input type="text" id="dispo-no" <?= $isPimpinan ? 'disabled class="w-full bg-cyber-900/60 border border-gray-800 rounded px-3 py-2 text-sm text-gray-500 cursor-not-allowed shadow-inner focus:outline-none"' : 'class="w-full bg-cyber-900 border border-gray-600 rounded px-3 py-2 text-sm text-white focus:border-cyber-accent"' ?>>
                </div>
                
                <div>
                    <label class="block text-xs font-medium text-cyber-accent mb-1">Instruksi Kabag</label>
                    <select id="dispo-kabag" <?= $isPimpinan ? 'disabled class="w-full bg-cyber-900/60 border border-gray-800 rounded px-3 py-2 text-sm text-gray-500 cursor-not-allowed shadow-inner focus:outline-none"' : 'class="w-full bg-cyber-900 border border-gray-600 rounded px-3 py-2 text-sm text-white focus:outline-none focus:border-cyber-accent"' ?>>
                        <option value="">-- Pilih Instruksi --</option>
                        <option value="Tindak Lanjuti (TLJ)">Tindak Lanjuti (TLJ)</option>
                        <option value="Untuk Diketahui & Dilaksanakan (UDK)">Untuk Diketahui & Dilaksanakan (UDK)</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-xs font-medium text-cyber-accent mb-1">Instruksi Kasubag</label>
                    <textarea id="dispo-kasubag" rows="1" class="w-full bg-cyber-900 border border-gray-600 rounded px-3 py-2 text-sm text-white focus:border-cyber-accent"></textarea>
                </div>
                
            </div>
            <div class="flex justify-end gap-2 pt-3 border-t border-gray-700">
                <button type="submit" id="btn-submit-dispo" class="px-4 py-2 bg-green-500 hover:bg-green-400 text-gray-900 rounded text-sm font-bold">Beri Disposisi</button>
            </div>
        </form>
    </div>
</div>

<div id="modal-keluar" class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 hidden opacity-0 transition-opacity duration-300">
    <div class="bg-cyber-800 rounded-lg border border-gray-600 w-full max-w-2xl p-6 shadow-2xl transform scale-95 transition-transform duration-300" id="content-keluar">
        <h3 class="text-xl font-bold text-white mb-4 border-b border-gray-700 pb-3">Entry Surat Keluar</h3>
        <form id="form-keluar" onsubmit="submitSuratKeluar(event)" enctype="multipart/form-data">
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div><label class="block text-xs font-medium text-gray-400 mb-1">Kepada</label><input type="text" id="k_kepada" required class="w-full bg-cyber-900 border border-gray-600 rounded px-3 py-2 text-sm text-white focus:border-cyber-accent"></div>
                <div><label class="block text-xs font-medium text-gray-400 mb-1">Nomor Surat</label><input type="text" id="k_nosurat" required class="w-full bg-cyber-900 border border-gray-600 rounded px-3 py-2 text-sm text-white focus:border-cyber-accent"></div>
                <div><label class="block text-xs font-medium text-gray-400 mb-1">Dari</label><input type="text" id="k_dari" required class="w-full bg-cyber-900 border border-gray-600 rounded px-3 py-2 text-sm text-white focus:border-cyber-accent"></div>
                <div><label class="block text-xs font-medium text-gray-400 mb-1">Tanggal Surat</label><input type="date" id="k_tglsurat" required class="w-full bg-cyber-900 border border-gray-600 rounded px-3 py-2 text-sm text-white focus:border-cyber-accent [color-scheme:dark]"></div>
                <div class="col-span-2"><label class="block text-xs font-medium text-gray-400 mb-1">Perihal</label><textarea id="k_perihal" rows="2" required class="w-full bg-cyber-900 border border-gray-600 rounded px-3 py-2 text-sm text-white focus:border-cyber-accent"></textarea></div>
                <div><label class="block text-xs font-medium text-gray-400 mb-1">Tanggal Input (Otomatis)</label><input type="date" id="k_tglinput" required class="w-full bg-gray-700 border border-gray-600 rounded px-3 py-2 text-sm text-gray-300" readonly></div>
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-cyber-accent mb-1">Upload Arsip Surat Keluar (PDF)</label>
                    <input type="file" id="k_file" accept=".pdf" class="w-full bg-cyber-900 border border-gray-600 rounded px-3 py-1.5 text-sm text-gray-300 focus:outline-none focus:border-cyber-accent file:bg-gray-700 file:border-none file:text-white file:text-xs file:px-3 file:py-1 file:rounded file:mr-3 file:cursor-pointer">
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-3 border-t border-gray-700">
                <button type="button" onclick="closeModal('modal-keluar', 'content-keluar', 'form-keluar')" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded text-sm font-medium">Batal</button>
                <button type="submit" id="btn-submit-keluar" class="px-4 py-2 bg-cyber-accent hover:bg-cyan-400 text-cyber-900 rounded text-sm font-bold">Kirim Data</button>
            </div>
        </form>
    </div>
</div>