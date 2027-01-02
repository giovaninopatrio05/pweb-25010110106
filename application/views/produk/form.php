<?php
$pilih_kategori = set_value('kategori_id', $row ? $row->kategori_id : '');
$kondisi = set_value('produk_kondisi', $row ? $row->produk_kondisi : 'baru');
$status = $this->input->post('produk_status');
if ($status === NULL) {
    $status = $row ? $row->produk_status : 1;
}
?>
<h3 class="mb-3"><?= $row ? 'Ubah' : 'Tambah' ?> Produk</h3>

<div class="card">
    <div class="card-body">
        <?= validation_errors('<div class="alert alert-danger">', '</div>') ?>
        <?php if ($error): ?><div class="alert alert-danger"><?= html_escape($error) ?></div><?php endif; ?>

        <?= form_open_multipart(uri_string(), array('id' => 'form-produk')) ?>
            <div class="mb-3">
                <label class="form-label">Kode</label>
                <input type="text" name="produk_kode" class="form-control"
                       value="<?= set_value('produk_kode', $row ? $row->produk_kode : '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="produk_name" class="form-control"
                       value="<?= set_value('produk_name', $row ? $row->produk_name : '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori_id" class="form-select pilih-cari">
                    <option value="">-- Pilih kategori --</option>
                    <?php foreach ($kategori as $k): ?>
                    <option value="<?= html_escape($k->kategori_id) ?>" <?= $pilih_kategori == $k->kategori_id ? 'selected' : '' ?>><?= html_escape($k->kategori_name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="produk_harga" class="form-control"
                       value="<?= set_value('produk_harga', $row ? $row->produk_harga : '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="produk_stok" class="form-control"
                       value="<?= set_value('produk_stok', $row ? $row->produk_stok : '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label d-block">Kondisi</label>
                <div class="btn-group">
                    <input type="radio" class="btn-check" name="produk_kondisi" id="baru" value="baru" <?= $kondisi === 'baru' ? 'checked' : '' ?>>
                    <label class="btn btn-outline-primary" for="baru">Baru</label>
                    <input type="radio" class="btn-check" name="produk_kondisi" id="bekas" value="bekas" <?= $kondisi === 'bekas' ? 'checked' : '' ?>>
                    <label class="btn btn-outline-primary" for="bekas">Bekas</label>
                </div>
            </div>
            <div class="mb-3">
                <input type="hidden" name="produk_status" value="0">
                <div class="form-check form-switch">
                    <input type="checkbox" class="form-check-input" name="produk_status" id="produk_status" value="1" <?= $status == 1 ? 'checked' : '' ?>>
                    <label class="form-check-label" for="produk_status">Dijual</label>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="produk_deskripsi" class="form-control editor"><?= set_value('produk_deskripsi', $row ? $row->produk_deskripsi : '') ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Gambar (JPG/PNG, maks 2 MB)</label>
                <input type="file" name="produk_gambar" id="produk_gambar" class="form-control" accept="image/jpeg,image/png">
                <img id="gambar-preview" src="<?= html_escape(gambar_url($row ? $row->produk_gambar : NULL)) ?>" width="150" class="img-thumbnail mt-2" alt="">
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= site_url('produk') ?>" class="btn btn-secondary">Batal</a>
        <?= form_close() ?>
    </div>
</div>

<div class="modal fade" id="modal-crop" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Potong gambar</h5></div>
            <div class="modal-body">
                <div style="height:400px"><img id="crop-gambar" alt="" style="display:block;max-width:100%"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="crop-pakai">Pakai</button>
            </div>
        </div>
    </div>
</div>