<h3 class="mb-3">Detail Produk</h3>

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-3">
                <img src="<?= html_escape(gambar_url($row->produk_gambar)) ?>" class="img-fluid rounded border" alt="">
            </div>
            <div class="col-md-8">
                <table class="table table-bordered">
                    <tr><th>ID</th><td><?= html_escape($row->produk_id) ?></td></tr>
                    <tr><th>Kode</th><td><?= html_escape($row->produk_kode) ?></td></tr>
                    <tr><th>Nama</th><td><?= html_escape($row->produk_name) ?></td></tr>
                    <tr><th>Kategori</th><td><?= html_escape($row->kategori_name) ?></td></tr>
                    <tr><th>Harga</th><td><?= html_escape(rupiah($row->produk_harga)) ?></td></tr>
                    <tr><th>Stok</th><td><?= html_escape($row->produk_stok) ?></td></tr>
                    <tr><th>Kondisi</th><td><?= html_escape(ucfirst($row->produk_kondisi)) ?></td></tr>
                    <tr><th>Status</th><td><?= $row->produk_status ? 'Dijual' : 'Tidak dijual' ?></td></tr>
                    <tr><th>File gambar</th><td><?= html_escape($row->produk_gambar ?: '-') ?></td></tr>
                    <tr><th>Dibuat</th><td><?= html_escape($row->created_at) ?></td></tr>
                </table>
            </div>
        </div>

        <h5>Deskripsi</h5>
        <div><?= $row->produk_deskripsi ?></div>

        <a href="<?= site_url('produk') ?>" class="btn btn-secondary mt-3">Kembali</a>
        <a href="<?= site_url('produk/ubah/'.$row->produk_id) ?>" class="btn btn-warning mt-3">Ubah</a>
    </div>
</div>