            </div>
        </div>
    </main>
    <footer class="app-footer">Toko Makanan - 25010110106</footer>
</div>
<div id="flash" hidden
    data-assets="<?= base_url('assets/') ?>"
    data-success="<?= html_escape($this->session->flashdata('success')) ?>"
    data-error="<?= html_escape($this->session->flashdata('error')) ?>"></div>
<?php foreach (array('jquery.min', 'bootstrap.bundle.min', 'adminlte.min', 'dataTables.min', 'dataTables.bootstrap5.min', 'jquery.validate.min', 'jquery.validate.id.min', 'select2.min', 'select2.id', 'summernote-bs5.min', 'summernote-id-ID.min', 'cropper.min', 'sweetalert2.all.min', 'app') as $js): ?>
<script src="<?= base_url('assets/js/'.$js.'.js') ?>"></script>
<?php endforeach; ?>
</body>
</html>