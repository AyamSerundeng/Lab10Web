<?php
$db = new Database();
$daftarBarang = $db->getAllBarang();
?>

<div class="page-header">
    <h2>Daftar Barang</h2>
    <a href="<?= BASE_URL ?>/barang/tambah" class="btn btn-primary">Tambah Barang</a>
</div>

<?php if (count($daftarBarang) === 0): ?>
    <p class="empty-state">Belum ada data barang tersimpan.</p>
<?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Harga Jual</th>
                    <th>Harga Beli</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($daftarBarang as $row): ?>
                    <tr>
                        <td>
                            <?php if (!empty($row["gambar"])): ?>
                                <img src="<?= BASE_URL ?>/gambar/<?= htmlspecialchars(basename($row["gambar"]), ENT_QUOTES, "UTF-8") ?>" alt="<?= htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8") ?>" class="thumb">
                            <?php else: ?>
                                <span>Tanpa gambar</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($row["kategori"], ENT_QUOTES, "UTF-8") ?></td>
                        <td>Rp <?= number_format((float)$row["harga_jual"], 0, ",", ".") ?></td>
                        <td>Rp <?= number_format((float)$row["harga_beli"], 0, ",", ".") ?></td>
                        <td><?= (int)$row["stok"] ?></td>
                        <td class="aksi">
                            <a href="<?= BASE_URL ?>/barang/ubah?id=<?= (int)$row["id_barang"] ?>" class="btn btn-edit">Ubah</a>
                            <a href="<?= BASE_URL ?>/barang/hapus?id=<?= (int)$row["id_barang"] ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus barang ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>