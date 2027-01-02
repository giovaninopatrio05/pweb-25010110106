<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller
{
    private $folder = FCPATH.'assets/img/produk/';

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }
        $this->load->model(array('ProdukModel', 'KategoriModel'));
    }

    public function index()
    {
        $this->render('produk/index', array('rows' => $this->ProdukModel->get_all()));
    }

    public function detail($id = 0)
    {
        $this->render('produk/detail', array('row' => $this->cari($id)));
    }

    public function tambah()
    {
        $this->form();
    }

    public function ubah($id = 0)
    {
        $this->form($this->cari($id));
    }

    public function delete($id = 0)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }
        $row = $this->cari($id);
        $this->ProdukModel->delete($id);
        $this->hapus_gambar($row->produk_gambar);
        $this->session->set_flashdata('success', 'Produk berhasil dihapus.');
        redirect('produk');
    }

    private function cari($id)
    {
        $row = $this->ProdukModel->get($id);
        if (!$row) {
            show_404();
        }
        return $row;
    }

    private function form($row = NULL)
    {
        $kategori = $this->KategoriModel->get_all();
        $ids = implode(',', array_column($kategori, 'kategori_id'));

        // is_unique hanya dicek saat tambah, atau saat kode diganti
        $kode = 'trim|required|alpha_numeric|max_length[10]';
        if (!$row || trim((string) $this->input->post('produk_kode')) !== $row->produk_kode) {
            $kode .= '|is_unique[produk.produk_kode]';
        }

        $v = $this->form_validation;
        $v->set_message(val_message_id());
        $v->set_rules('produk_kode', 'Kode', $kode);
        $v->set_rules('produk_name', 'Nama', 'trim|required|min_length[3]|max_length[100]');
        $v->set_rules('kategori_id', 'Kategori', 'required|in_list['.$ids.']');
        $v->set_rules('produk_harga', 'Harga', 'trim|required|integer|greater_than[0]');
        $v->set_rules('produk_stok', 'Stok', 'trim|required|integer|greater_than_equal_to[0]');
        $v->set_rules('produk_kondisi', 'Kondisi', 'required|in_list[baru,bekas]');
        $v->set_rules('produk_deskripsi', 'Deskripsi', 'max_length[5000]');
        $v->set_rules('produk_status', 'Status', 'required|in_list[0,1]');

        $error = '';
        if ($v->run()) {
            $data = array();
            foreach (array('produk_kode', 'produk_name', 'kategori_id', 'produk_harga', 'produk_stok', 'produk_kondisi', 'produk_deskripsi', 'produk_status') as $f) {
                $data[$f] = $this->input->post($f);
            }

            if (isset($_FILES['produk_gambar']) && $_FILES['produk_gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
                $this->load->library('upload', array(
                    'upload_path'   => $this->folder,
                    'allowed_types' => 'jpg|jpeg|png',
                    'max_size'      => 2048,
                    'encrypt_name'  => TRUE
                ));
                if ($this->upload->do_upload('produk_gambar')) {
                    $data['produk_gambar'] = $this->upload->data('file_name');
                } else {
                    $error = 'Gambar gagal diupload. Pakai file JPG/PNG maksimal 2 MB.';
                }
            }

            if ($error === '') {
                if ($row) {
                    $this->ProdukModel->update($row->produk_id, $data);
                    if (isset($data['produk_gambar'])) {
                        $this->hapus_gambar($row->produk_gambar);
                    }
                    $this->session->set_flashdata('success', 'Produk berhasil diubah.');
                } else {
                    $this->ProdukModel->insert($data);
                    $this->session->set_flashdata('success', 'Produk berhasil ditambahkan.');
                }
                redirect('produk');
            }
        }

        $this->render('produk/form', array('row' => $row, 'kategori' => $kategori, 'error' => $error));
    }

    private function hapus_gambar($file)
    {
        if ($file && is_file($this->folder.$file)) {
            unlink($this->folder.$file);
        }
    }

    private function render($view, $data)
    {
        $data['title'] = 'Produk';
        $this->load->view('layout/header', $data);
        $this->load->view($view, $data);
        $this->load->view('layout/footer');
    }
}