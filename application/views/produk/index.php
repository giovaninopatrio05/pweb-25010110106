<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Produk</h3>
    <a href="<?= site_url('produk/tambah') ?>" class="btn btn-primary">Tambah</a>
</div>

<div class="card">
    <div class="card-body table-responsive">
        <table id="tabel-data" class="table table-bordered table-striped w-100">
            <thead>
                <tr>
                    <th>No</th>
                    <th class="tanpa-urut">Gambar</th>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th class="tanpa-urut">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $i => $r): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><img src="<?= html_escape(gambar_url($r->produk_gambar)) ?>" width="50" height="50" style="object-fit:cover" alt=""></td>
                    <td><?= html_escape($r->produk_kode) ?></td>
                    <td><?= html_escape($r->produk_name) ?></td>
                    <td><?= html_escape($r->kategori_name) ?></td>
                    <td data-order="<?= html_escape($r->produk_harga) ?>"><?= html_escape(rupiah($r->produk_harga)) ?></td>
                    <td><?= html_escape($r->produk_stok) ?></td>
                    <td>
                        <?php if ($r->produk_status): ?>
                            <span class="badge text-bg-success">Dijual</span>
                        <?php else: ?>
                            <span class="badge text-bg-secondary">Tidak dijual</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-nowrap">
                        <a href="<?= site_url('produk/detail/'.$r->produk_id) ?>" class="btn btn-info btn-sm">Detail</a>
                        <a href="<?= site_url('produk/ubah/'.$r->produk_id) ?>" class="btn btn-warning btn-sm">Ubah</a>
                        <?= form_open('produk/delete/'.$r->produk_id, array('class' => 'd-inline form-hapus')) ?>
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        <?= form_close() ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>