// JavaScript aplikasi toko
var flash = document.getElementById('flash').dataset;

// DataTables
if (document.querySelector('#tabel-data')) {
    new DataTable('#tabel-data', {
        language: { url: flash.assets + 'js/dataTables.id.json' },
        columnDefs: [{ targets: 'tanpa-urut', orderable: false }]
    });
}

// Pesan sukses dan gagal
if (flash.success) {
    Swal.fire({ icon: 'success', title: 'Berhasil', text: flash.success });
}
if (flash.error) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: flash.error });
}

// Konfirmasi hapus
$(document).on('submit', '.form-hapus', function (e) {
    e.preventDefault();
    var form = this;
    Swal.fire({
        icon: 'warning',
        title: 'Hapus data ini?',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal'
    }).then(function (hasil) {
        if (hasil.isConfirmed) {
            form.submit();
        }
    });
});

// Validasi browser: kategori
$('#form-kategori').validate({
    rules: {
        kategori_name: { required: true, minlength: 3, maxlength: 50, normalizer: $.trim },
        kategori_keterangan: { maxlength: 255, normalizer: $.trim }
    },
    errorElement: 'div',
    errorClass: 'invalid-feedback',
    highlight: function (el) { $(el).addClass('is-invalid'); },
    unhighlight: function (el) { $(el).removeClass('is-invalid'); },
    errorPlacement: function (error, el) { el.closest('.mb-3').append(error); }
});


// Select2
$('.pilih-cari').select2({ theme: 'bootstrap-5', width: '100%' })
    .on('change', function () { $(this).valid(); });

// Summernote
$(function () {
    $('.editor').summernote({
        lang: 'id-ID',
        height: 180,
        toolbar: [['huruf', ['bold', 'italic', 'underline', 'clear']], ['paragraf', ['ul', 'ol']]],
        callbacks: { onImageUpload: function () {} }
    });
});

// Validasi browser: produk
$.validator.addMethod('hurufAngka', function (value, el) {
    return this.optional(el) || /^[a-z0-9]+$/i.test(value.trim());
}, 'Hanya boleh huruf dan angka.');

$('#form-produk').validate({
    ignore: '.note-editor *, .note-modal *',
    rules: {
        produk_kode: { required: true, hurufAngka: true, maxlength: 10, normalizer: $.trim },
        produk_name: { required: true, minlength: 3, maxlength: 100, normalizer: $.trim },
        kategori_id: { required: true },
        produk_harga: { required: true, digits: true, min: 1 },
        produk_stok: { required: true, digits: true, min: 0 },
        produk_kondisi: { required: true },
        produk_status: { required: true },
        produk_deskripsi: { maxlength: 5000 }
    },
    errorElement: 'div',
    errorClass: 'text-danger small',
    highlight: function (el) { $(el).addClass('is-invalid'); },
    unhighlight: function (el) { $(el).removeClass('is-invalid'); },
    errorPlacement: function (error, el) { el.closest('.mb-3').append(error); }
});

// Cropper
var input = document.getElementById('produk_gambar');
if (input) {
    var gambar = document.getElementById('crop-gambar');
    var modalEl = document.getElementById('modal-crop');
    var modal = new bootstrap.Modal(modalEl);
    var dipakai = new DataTransfer();
    var cropper = null;

    input.addEventListener('change', function () {
        var file = input.files[0];
        if (!file) { input.files = dipakai.files; return; }
        if (['image/jpeg', 'image/png'].indexOf(file.type) === -1) {
            input.files = dipakai.files;
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gunakan file JPG atau PNG.' });
            return;
        }
        gambar.src = URL.createObjectURL(file);
        modal.show();
    });

    modalEl.addEventListener('shown.bs.modal', function () {
        cropper = new Cropper(gambar, { aspectRatio: 1, viewMode: 1 });
    });

    modalEl.addEventListener('hidden.bs.modal', function () {
        cropper.destroy();
        input.files = dipakai.files;
    });

    document.getElementById('crop-pakai').addEventListener('click', function () {
        cropper.getCroppedCanvas({ width: 600, height: 600, fillColor: '#fff' }).toBlob(function (blob) {
            dipakai = new DataTransfer();
            dipakai.items.add(new File([blob], 'produk.jpg', { type: 'image/jpeg' }));
            document.getElementById('gambar-preview').src = URL.createObjectURL(blob);
            modal.hide();
        }, 'image/jpeg', 0.9);
    });
}