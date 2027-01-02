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