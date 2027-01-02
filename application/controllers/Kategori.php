<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }
        $this->load->model('KategoriModel');
    }

    public function index()
    {
        $this->render('kategori/index', array('rows' => $this->KategoriModel->get_all()));
    }

    public function tambah()
    {
        $this->form();
    }

    public function ubah($id = 0)
    {
        $row = $this->KategoriModel->get($id);
        if (!$row) {
            show_404();
        }
        $this->form($row);
    }

    public function delete($id = 0)
    {
        if ($this->input->method() !== 'post' || !$this->KategoriModel->get($id)) {
            show_404();
        }

        $jumlah = $this->KategoriModel->count_produk($id);
        if ($jumlah > 0) {
            $this->session->set_flashdata('error', 'Kategori masih dipakai '.$jumlah.' produk.');
        } else {
            $this->KategoriModel->delete($id);
            $this->session->set_flashdata('success', 'Kategori berhasil dihapus.');
        }
        redirect('kategori');
    }

    private function form($row = NULL)
    {
        $rules = 'trim|required|min_length[3]|max_length[50]';

        // is_unique hanya dicek saat tambah, atau saat nama diganti
        if (!$row || trim((string) $this->input->post('kategori_name')) !== $row->kategori_name) {
            $rules .= '|is_unique[kategori.kategori_name]';
        }

        $this->form_validation->set_message(val_message_id());
        $this->form_validation->set_rules('kategori_name', 'Nama kategori', $rules);
        $this->form_validation->set_rules('kategori_keterangan', 'Keterangan', 'trim|max_length[255]');

        if ($this->form_validation->run() === FALSE) {
            $this->render('kategori/form', array('row' => $row));
            return;
        }

        $data = array(
            'kategori_name'       => $this->input->post('kategori_name'),
            'kategori_keterangan' => $this->input->post('kategori_keterangan')
        );

        if ($row) {
            $this->KategoriModel->update($row->kategori_id, $data);
            $this->session->set_flashdata('success', 'Kategori berhasil diubah.');
        } else {
            $this->KategoriModel->insert($data);
            $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan.');
        }
        redirect('kategori');
    }

    private function render($view, $data)
    {
        $data['title'] = 'Kategori';
        $this->load->view('layout/header', $data);
        $this->load->view($view, $data);
        $this->load->view('layout/footer');
    }
}