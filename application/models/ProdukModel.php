<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ProdukModel extends CI_Model
{
    public function get_all()
    {
        return $this->db
            ->select('produk.*, kategori.kategori_name')
            ->from('produk')
            ->join('kategori', 'kategori.kategori_id = produk.kategori_id')
            ->order_by('produk.produk_name')
            ->get()->result();
    }

    public function get($id)
    {
        return $this->db
            ->select('produk.*, kategori.kategori_name')
            ->from('produk')
            ->join('kategori', 'kategori.kategori_id = produk.kategori_id')
            ->where('produk.produk_id', $id)
            ->get()->row();
    }

    public function insert($data)
    {
        return $this->db->insert('produk', $data);
    }

    public function update($id, $data)
    {
        return $this->db->update('produk', $data, array('produk_id' => $id));
    }

    public function delete($id)
    {
        return $this->db->delete('produk', array('produk_id' => $id));
    }
}