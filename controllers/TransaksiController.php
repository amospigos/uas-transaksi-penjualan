<?php
include_once __DIR__ . '/../config/database.php';
include_once __DIR__ . '/../models/Transaksi.php';

class TransaksiController {
    private $db;
    private $transaksi;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->transaksi = new Transaksi($this->db);
    }

    // Menampilkan seluruh data ke tabel dashboard
    public function tampilkanSemua($search = "") {
        return $this->transaksi->read($search);
    }

    // Mengambil detail transaksi berdasarkan ID untuk dilempar ke form
    public function ambilDetail($id) {
        return $this->transaksi->getById($id);
    }

    // Memproses penyimpanan entri transaksi baru (Dengan Proteksi ID Ganda)
    public function simpanTransaksi($posts) {
        // Validasi input data agar tidak ada field kosong yang dikirim
        if(empty($posts['id']) || empty($posts['nama_barang']) || empty($posts['jumlah']) || empty($posts['harga_satuan']) || empty($posts['tanggal_transaksi'])) {
            return "Semua form input wajib diisi!";
        }

        // Pengecekan apakah ID Transaksi sudah terdaftar di database
        $cek_data = $this->ambilDetail($posts['id']);
        if (!empty($cek_data)) {
            return "duplikat"; // Kirim tanda status jika ID sudah ada
        }

        // Meneruskan data bersih ke objek model Transaksi jika lolos pengecekan
        if ($this->transaksi->create($posts['id'], $posts['nama_barang'], $posts['kategori_barang'], $posts['jumlah'], $posts['harga_satuan'], $posts['total_harga'], $posts['tanggal_transaksi'])) {
            return "sukses";
        } else {
            return "Gagal menyimpan data transaksi ke database.";
        }
    }

    // Memproses pembaruan/edit data transaksi
    public function ubahTransaksi($posts) {
        // Validasi data ubahan agar tidak ada field kosong
        if(empty($posts['id']) || empty($posts['nama_barang']) || empty($posts['jumlah']) || empty($posts['harga_satuan']) || empty($posts['tanggal_transaksi'])) {
            return "Semua form ubah data wajib diisi!";
        }

        // Meneruskan pembaruan data ke objek model Transaksi
        if ($this->transaksi->update($posts['id'], $posts['nama_barang'], $posts['kategori_barang'], $posts['jumlah'], $posts['harga_satuan'], $posts['total_harga'], $posts['tanggal_transaksi'])) {
            return "sukses_ubah";
        } else {
            return "Gagal memperbarui data transaksi di database.";
        }
    }

    // Memproses penghapusan data transaksi
    public function hapusTransaksi($id) {
        return $this->transaksi->delete($id);
    }
}
?>