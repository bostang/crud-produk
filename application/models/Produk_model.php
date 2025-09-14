<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk_model extends CI_Model {

    public function get_all_produk() {
        $query = $this->db->get('produk');
        return $query->result();
    }

    public function insert_produk($data) {
        return $this->db->insert('produk', $data);
    }

    public function get_produk_by_id($id) {
        $query = $this->db->get_where('produk', array('id' => $id));
        return $query->row();
    }

    public function update_produk($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('produk', $data);
    }

    public function delete_produk($id) {
        $this->db->where('id', $id);
        return $this->db->delete('produk');
    }
}