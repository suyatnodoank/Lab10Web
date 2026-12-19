<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

$pageTitle = 'Artikel dengan API (Fetch)';
?>
<h2>Daftar Artikel dari API</h2>

<div id="artikel-app"
     data-api="<?= e(url('api/artikel.php')) ?>"
     data-csrf="<?= e(csrfToken()) ?>">

    <p class="catatan-api">
        Data diambil dari <code>api/artikel.php</code> memakai Fetch tanpa memuat ulang halaman.
        <?php if (!Auth::check()): ?>
            Anda belum login, sehingga hanya artikel berstatus publish yang tampil dan
            pengiriman data akan ditolak server (401).
            <a href="<?= e(url('auth/login')) ?>">Login</a>
        <?php endif; ?>
    </p>

    <div id="daftar-artikel" aria-live="polite">
        Data akan dimuat...
    </div>

    <h3>Tambah atau Ubah Artikel (tanpa reload)</h3>
    <form id="form-artikel" class="form-api">
        <label for="judul">Judul</label>
        <input type="text" id="judul" name="judul" maxlength="150" required>

        <label for="kategori">Kategori</label>
        <select id="kategori" name="kategori">
            <?php foreach (daftarKategoriArtikel() as $k): ?>
                <option value="<?= e($k) ?>"><?= e($k) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="status">Status</label>
        <select id="status" name="status">
            <?php foreach (daftarStatusArtikel() as $nilai => $label): ?>
                <option value="<?= e($nilai) ?>"><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Tag</label>
        <div class="pilihan">
            <?php foreach (daftarTagArtikel() as $t): ?>
                <label><input type="checkbox" name="tag" value="<?= e($t) ?>"> <?= e($t) ?></label>
            <?php endforeach; ?>
        </div>

        <label for="isi">Isi</label>
        <textarea id="isi" name="isi" rows="5" required></textarea>

        <div class="tombol">
            <button type="submit" id="tombol-simpan">Simpan Artikel</button>
            <button type="button" id="tombol-batal" class="batal" hidden>Batal</button>
        </div>
    </form>

    <p id="pesan-api" class="alert" aria-live="polite" hidden></p>
</div>

<script src="<?= e(url('assets/js/artikel-api.js')) ?>" defer></script>
