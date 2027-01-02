<h3 class="mb-3"><?= $row ? 'Ubah' : 'Tambah' ?> Kategori</h3>

<div class="card">
    <div class="card-body">
        <?= validation_errors('<div class="alert alert-danger">', '</div>') ?>

        <?= form_open(uri_string(), array('id' => 'form-kategori')) ?>
            <div class="mb-3">
                <label for="kategori_name" class="form-label">Nama kategori</label>
                <input type="text" name="kategori_name" id="kategori_name" class="form-control"
                       value="<?= set_value('kategori_name', $row ? $row->kategori_name : '') ?>">
            </div>
            <div class="mb-3">
                <label for="kategori_keterangan" class="form-label">Keterangan</label>
                <input type="text" name="kategori_keterangan" id="kategori_keterangan" class="form-control"
                       value="<?= set_value('kategori_keterangan', $row ? $row->kategori_keterangan : '') ?>">
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= site_url('kategori') ?>" class="btn btn-secondary">Batal</a>
        <?= form_close() ?>
    </div>
</div>