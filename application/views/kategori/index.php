<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Kategori</h3>
    <a href="<?= site_url('kategori/tambah') ?>" class="btn btn-primary">Tambah</a>
</div>

<div class="card">
    <div class="card-body table-responsive">
        <table id="tabel-data" class="table table-bordered table-striped w-100">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Keterangan</th>
                    <th>Jumlah Produk</th>
                    <th class="tanpa-urut">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $i => $r): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= html_escape($r->kategori_name) ?></td>
                    <td><?= html_escape($r->kategori_keterangan) ?></td>
                    <td><?= html_escape($r->jumlah_produk) ?></td>
                    <td class="text-nowrap">
                        <a href="<?= site_url('kategori/ubah/'.$r->kategori_id) ?>" class="btn btn-warning btn-sm">Ubah</a>
                        <?= form_open('kategori/delete/'.$r->kategori_id, array('class' => 'd-inline form-hapus')) ?>
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        <?= form_close() ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>