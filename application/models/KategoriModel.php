<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class KategoriModel extends CI_Model
{
    public function get_all()
    {
        return $this->db
            ->select('kategori.*, COUNT(produk.produk_id) AS jumlah_produk')
            ->from('kategori')
            ->join('produk', 'produk.kategori_id = kategori.kategori_id', 'left')
            ->group_by('kategori.kategori_id')
            ->order_by('kategori.kategori_name')
            ->get()->result();
    }

    public function get($id)
    {
        return $this->db->get_where('kategori', array('kategori_id' => $id))->row();
    }

    public function insert($data)
    {
        return $this->db->insert('kategori', $data);
    }

    public function update($id, $data)
    {
        return $this->db->update('kategori', $data, array('kategori_id' => $id));
    }

    public function delete($id)
    {
        return $this->db->delete('kategori', array('kategori_id' => $id));
    }

    public function count_produk($id)
    {
        return $this->db->where('kategori_id', $id)->count_all_results('produk');
    }
}