<h1 class="mb-4">Edit Produk</h1>
<a href="<?= site_url('produk'); ?>" class="btn btn-secondary mb-3">Kembali</a>

<form action="<?= site_url('produk/update/'.$produk->id); ?>" method="post">
    <div class="mb-3">
        <label for="nama" class="form-label">Nama Produk:</label>
        <input type="text" name="nama" value="<?= $produk->nama; ?>" class="form-control" id="nama" required>
    </div>
    <div class="mb-3">
        <label for="harga" class="form-label">Harga:</label>
        <div class="input-group">
            <span class="input-group-text">Rp</span>
            <input type="number" name="harga" step="0.01" value="<?= $produk->harga; ?>" class="form-control" id="harga" required>
        </div>
    </div>
    <div class="mb-3">
        <label for="stok" class="form-label">Stok:</label>
        <input type="number" name="stok" value="<?= $produk->stok; ?>" class="form-control" id="stok" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
</form>