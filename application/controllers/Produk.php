<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Produk_model');
        $this->load->helper('url');
    }

    // Tampilkan daftar produk
    public function index() {
        $data['title'] = 'Daftar Produk'; // Tambahkan title untuk header
        $data['produk'] = $this->Produk_model->get_all_produk();
        
        $this->load->view('layout/header', $data); // Muat header dengan data title
        $this->load->view('produk_list', $data);
        $this->load->view('layout/footer');
    }

    // Tampilkan form tambah produk
    public function tambah() {
        $data['title'] = 'Tambah Produk'; // Tambahkan title
        $this->load->view('layout/header', $data); // Muat header
        $this->load->view('produk_tambah');
        $this->load->view('layout/footer'); // Muat footer
    }

    // Simpan data produk baru
    public function simpan() {
        $data = array(
            'nama'  => $this->input->post('nama'),
            'harga' => $this->input->post('harga'),
            'stok'  => $this->input->post('stok')
        );
        $this->Produk_model->insert_produk($data);
        redirect('produk');
    }

    // Tampilkan form edit produk
    public function edit($id) {
        $data['title'] = 'Edit Produk'; // Tambahkan title
        $data['produk'] = $this->Produk_model->get_produk_by_id($id);
        
        $this->load->view('layout/header', $data); // Muat header
        $this->load->view('produk_edit', $data);
        $this->load->view('layout/footer'); // Muat footer
    }

    // Update data produk
    public function update($id) {
        $data = array(
            'nama'  => $this->input->post('nama'),
            'harga' => $this->input->post('harga'),
            'stok'  => $this->input->post('stok')
        );
        $this->Produk_model->update_produk($id, $data);
        redirect('produk');
    }

    // Hapus data produk
    public function hapus($id) {
        $this->Produk_model->delete_produk($id);
        redirect('produk');
    }
}