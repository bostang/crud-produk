<h1 class="mb-4">Daftar Produk</h1>
<a href="<?= site_url('produk/tambah'); ?>" class="btn btn-primary mb-3">Tambah Produk Baru</a>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($produk)): ?>
                <?php foreach ($produk as $item): ?>
                    <tr>
                        <td><?= $item->id; ?></td>
                        <td><?= $item->nama; ?></td>
                        <td>Rp <?= number_format($item->harga, 2, ',', '.'); ?></td>
                        <td><?= $item->stok; ?></td>
                        <td>
                            <a href="<?= site_url('produk/edit/'.$item->id); ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="<?= site_url('produk/hapus/'.$item->id); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?');">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">Belum ada data produk.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>