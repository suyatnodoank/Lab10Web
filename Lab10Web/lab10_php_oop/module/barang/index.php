<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

$pageTitle = 'Daftar Barang';
$barang = $db->getAll('data_barang', 'id_barang', 'DESC');

// Tombol aksi hanya untuk pengguna yang login (pembatasan sebenarnya ada di router)
$bisaKelola = Auth::check();
?>
<h2>Daftar Barang</h2>
<?php if ($bisaKelola): ?>
    <p><a class="btn-tambah" href="<?= e(url('barang/tambah')) ?>">Tambah Barang</a></p>
<?php endif; ?>

<div class="tabel">
    <table>
        <tr>
            <th>Gambar</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Harga Jual</th>
            <th>Harga Beli</th>
            <th>Stok</th>
            <?php if ($bisaKelola): ?><th>Aksi</th><?php endif; ?>
        </tr>
        <?php if ($barang): ?>
            <?php foreach ($barang as $row): ?>
                <tr>
                    <td>
                        <?php if (!empty($row['gambar'])): ?>
                            <img src="<?= e(UPLOAD_URL . $row['gambar']) ?>" alt="<?= e($row['nama']) ?>">
                        <?php endif; ?>
                    </td>
                    <td><?= e($row['nama']) ?></td>
                    <td><?= e($row['kategori']) ?></td>
                    <td><?= formatRupiah($row['harga_jual']) ?></td>
                    <td><?= formatRupiah($row['harga_beli']) ?></td>
                    <td><?= e($row['stok']) ?></td>
                    <?php if ($bisaKelola): ?>
                        <td class="aksi">
                            <a class="ubah" href="<?= e(url('barang/ubah/' . (int) $row['id_barang'])) ?>">Ubah</a>
                            <form method="post" action="<?= e(url('barang/hapus')) ?>"
                                  onsubmit="return confirm('Yakin mau hapus data ini?')">
                                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                                <input type="hidden" name="id" value="<?= (int) $row['id_barang'] ?>">
                                <button type="submit" class="hapus">Hapus</button>
                            </form>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="<?= $bisaKelola ? 7 : 6 ?>">Belum ada data</td></tr>
        <?php endif; ?>
    </table>
</div>
