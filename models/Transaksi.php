<?php
class Transaksi {
    private $conn;
    private $table_name = "transaksi";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Read Semua Data dengan Fitur Searching
    public function read($search = "") {
        if (!empty($search)) {
            $search = $this->conn->real_escape_string($search);
            $query = "SELECT * FROM " . $this->table_name . " WHERE nama_barang LIKE '%$search%' OR kategori_barang LIKE '%$search%' ORDER BY tanggal_transaksi DESC";
        } else {
            $query = "SELECT * FROM " . $this->table_name . " ORDER BY tanggal_transaksi DESC";
        }
        return $this->conn->query($query);
    }

    // Mengambil satu data berdasarkan ID (untuk proses form edit)
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Create Data Baru dengan Kolom Harga Satuan & Total Harga
    public function create($id, $nama, $kategori, $jumlah, $harga_satuan, $total_harga, $tanggal) {
        $query = "INSERT INTO " . $this->table_name . " (id, nama_barang, kategori_barang, jumlah, harga_satuan, total_harga, tanggal_transaksi) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        // Parameter bind: s = string, i = integer, d = double/desimal
        $stmt->bind_param("sssidds", $id, $nama, $kategori, $jumlah, $harga_satuan, $total_harga, $tanggal);
        return $stmt->execute();
    }

    // Update Data Berdasarkan ID Transaksi
    public function update($id, $nama, $kategori, $jumlah, $harga_satuan, $total_harga, $tanggal) {
        $query = "UPDATE " . $this->table_name . " SET nama_barang = ?, kategori_barang = ?, jumlah = ?, harga_satuan = ?, total_harga = ?, tanggal_transaksi = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssiddss", $nama, $kategori, $jumlah, $harga_satuan, $total_harga, $tanggal, $id);
        return $stmt->execute();
    }

    // Delete Data Transaksi
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $id);
        return $stmt->execute();
    }
}
?>