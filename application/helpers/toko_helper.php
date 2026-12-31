<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function val_message_id()
{
    return array(
        'required'              => '{field} wajib diisi.',
        'min_length'            => '{field} minimal {param} karakter.',
        'max_length'            => '{field} maksimal {param} karakter.',
        'is_unique'             => '{field} sudah dipakai.',
        'alpha_numeric'         => '{field} hanya boleh huruf dan angka.',
        'integer'               => '{field} harus berupa bilangan bulat.',
        'greater_than'          => '{field} harus lebih besar dari {param}.',
        'greater_than_equal_to' => '{field} minimal {param}.',
        'in_list'               => '{field} berisi pilihan yang tidak valid.',
        'valid_email'           => '{field} harus berupa email yang valid.'
    );
}

function rupiah($angka)
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

function gambar_url($file = NULL)
{
    if ($file && is_file(FCPATH . 'assets/img/produk/' . $file)) {
        return base_url('assets/img/produk/' . $file);
    }
    return base_url('assets/img/default.jpg');
}