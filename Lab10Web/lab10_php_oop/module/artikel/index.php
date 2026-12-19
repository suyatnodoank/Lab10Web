<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

$pageTitle = 'Daftar Artikel';
// Tamu hanya melihat artikel berstatus publish
$artikel = $db->getArtikelList(!Auth::check());
?>
<h2>Daftar Artikel</h2>

<?php if (Auth::check()): ?>
    <p><a class="btn-tambah" href="<?= e(url('artikel/tambah')) ?>">Tambah Artikel</a></p>
<?php endif; ?>

<?php if (!$artikel): ?>
    <p>Belum ada artikel.</p>
<?php endif; ?>

<?php foreach ($artikel as $a): ?>
    <?php $tags = ((string) $a['tag'] !== '') ? explode(',', $a['tag']) : []; ?>
    <article class="artikel">
        <h3><?= e($a['judul']) ?></h3>
        <p class="meta">
            <?= e($a['kategori']) ?>
            &middot; <?= e($a['penulis'] ?? 'Tidak diketahui') ?>
            &middot; <?= e(date('d/m/Y H:i', strtotime($a['created_at']))) ?>
            <?php if (Auth::check()): ?>
                <span class="badge <?= $a['status'] === 'publish' ? 'ok' : '' ?>"><?= e($a['status']) ?></span>
            <?php endif; ?>
        </p>
        <p><?= e(ringkasTeks($a['isi'], 160)) ?></p>

        <?php if ($tags): ?>
            <p>
                <?php foreach ($tags as $t): ?>
                    <span class="tag"><?= e($t) ?></span>
                <?php endforeach; ?>
            </p>
        <?php endif; ?>

        <?php if (bolehKelolaArtikel($a)): ?>
            <div class="aksi">
                <a class="ubah" href="<?= e(url('artikel/ubah/' . (int) $a['id'])) ?>">Ubah</a>
                <form method="post" action="<?= e(url('artikel/hapus')) ?>"
                      onsubmit="return confirm('Yakin mau hapus artikel ini?')">
                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                    <button type="submit" class="hapus">Hapus</button>
                </form>
            </div>
        <?php endif; ?>
    </article>
<?php endforeach; ?>
