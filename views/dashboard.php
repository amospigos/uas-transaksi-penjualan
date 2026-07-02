<?php
session_start();
// Mekanisme Session Management untuk proteksi halaman hak akses
if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include_once __DIR__ . '/../controllers/TransaksiController.php';
$controller = new TransaksiController();

// Handler Aksi Hapus Data
if(isset($_GET['action']) && $_GET['action'] == 'delete') {
    $controller->hapusTransaksi($_GET['id']);
    header("Location: dashboard.php");
    exit();
}

$pesan = "";

// Handler Form Submit (Tambah & Edit)
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Logika Simpan Transaksi Baru
    if(isset($_POST['tambah_transaksi'])) {
        // Hitung Total Harga = Jumlah x Harga Satuan
        $_POST['total_harga'] = $_POST['jumlah'] * $_POST['harga_satuan'];
        
        $hasil = $controller->simpanTransaksi($_POST);
        if($hasil == "sukses") {
            $pesan = "<div class='alert alert-success alert-dismissible fade show' role='alert'>Data transaksi berhasil ditambahkan!</div>";
        } elseif($hasil == "duplikat") {
            // Peringatan jika ID transaksi sudah pernah digunakan
            $pesan = "<div class='alert alert-danger alert-dismissible fade show' role='alert'><strong>Gagal Menyimpan!</strong> ID Transaksi '<strong>" . htmlspecialchars($_POST['id']) . "</strong>' sudah digunakan. Silakan gunakan ID Transaksi yang berbeda!</div>";
        } else {
            $pesan = "<div class='alert alert-danger' role='alert'>$hasil</div>";
        }
    }
    
    // Logika Simpan Perubahan Edit Transaksi
    if(isset($_POST['edit_transaksi'])) {
        // Hitung Total Harga = Jumlah x Harga Satuan
        $_POST['total_harga'] = $_POST['jumlah'] * $_POST['harga_satuan'];
        
        $hasil = $controller->ubahTransaksi($_POST);
        if($hasil == "sukses_ubah") {
            $pesan = "<div class='alert alert-success alert-dismissible fade show' role='alert'>Data transaksi berhasil diperbarui!</div>";
        } else {
            $pesan = "<div class='alert alert-danger' role='alert'>$hasil</div>";
        }
    }
}

// Fungsionalitas Fitur Pencarian (Searching Kata Kunci)
$search = isset($_GET['search']) ? $_GET['search'] : "";
$data_transaksi = $controller->tampilkanSemua($search);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Transaksi Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-uppercase" href="dashboard.php" title="Kembali ke Beranda">Sistem Transaksi Penjualan</a>
        <div class="navbar-nav ms-auto align-items-center">
            <span class="navbar-text text-white me-3">Selamat Datang, <strong><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></strong></span>
            <a class="btn btn-danger btn-sm" href="logout.php">Keluar</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <?php echo $pesan; ?>

    <div class="card card-body shadow-sm mb-4">
        <h5 class="fw-bold mb-3">Tambah Transaksi Baru</h5>
        <form action="" method="POST" class="row g-3">
            <input type="hidden" name="tambah_transaksi" value="1">
            <div class="col-md-3">
                <label class="form-label">ID Transaksi</label>
                <input type="text" name="id" class="form-control" placeholder="Masukkan kode transaksi..." required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Kategori</label>
                <select name="kategori_barang" class="form-select">
                    <option value="Elektronik">Elektronik</option>
                    <option value="Pakaian">Pakaian</option>
                    <option value="Makanan & Minuman">Makanan & Minuman</option>
                    <option value="Aksesoris">Aksesoris</option>
                </select>
            </div>
            <div class="col-md-1">
                <label class="form-label">Jumlah</label>
                <input type="number" name="jumlah" class="form-control" min="1" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Harga Satuan (Rp)</label>
                <input type="number" name="harga_satuan" class="form-control" min="0" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal_transaksi" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Simpan Data</button>
            </div>
        </form>
    </div>

    <div class="row g-2 mb-3 justify-content-between">
        <div class="col-md-6">
            <form method="GET" action="" class="d-flex">
                <input type="text" name="search" class="form-control me-2" placeholder="Cari nama barang atau kategori..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-secondary">Cari</button>
                <?php if(!empty($search)): ?>
                    <a href="dashboard.php" class="btn btn-outline-dark ms-2">Reset</a>
                <?php endif; ?>
            </form>
        </div>
        <div class="col-md-auto">
            <a href="laporan_pdf.php?search=<?php echo urlencode($search); ?>" target="_blank" class="btn btn-danger fw-bold">Cetak Laporan PDF</a>
        </div>
    </div>

    <div class="table-responsive bg-white p-3 rounded shadow-sm">
        <table class="table table-striped align-middle m-0">
            <thead class="table-dark">
                <tr>
                    <th>ID Transaksi</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Jumlah</th>
                    <th>Harga Satuan</th>
                    <th>Total Harga</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if($data_transaksi->num_rows > 0): ?>
                    <?php while($row = $data_transaksi->fetch_assoc()): 
                        $harga_satuan = $row['jumlah'] > 0 ? $row['total_harga'] / $row['jumlah'] : 0;
                    ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($row['id']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                        <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kategori_barang']); ?></span></td>
                        <td><?php echo htmlspecialchars($row['jumlah']); ?></td>
                        <td>Rp <?php echo number_format($harga_satuan, 0, ',', '.'); ?></td>
                        <td class="fw-bold text-success">Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                        <td><?php echo date('d-m-Y', strtotime($row['tanggal_transaksi'])); ?></td>
                        <td>
                            <button type="button" class="btn btn-warning btn-sm fw-bold btn-edit" 
                                    data-id="<?php echo htmlspecialchars($row['id']); ?>"
                                    data-nama="<?php echo htmlspecialchars($row['nama_barang']); ?>"
                                    data-kategori="<?php echo htmlspecialchars($row['kategori_barang']); ?>"
                                    data-jumlah="<?php echo htmlspecialchars($row['jumlah']); ?>"
                                    data-satuan="<?php echo htmlspecialchars($harga_satuan); ?>"
                                    data-tanggal="<?php echo htmlspecialchars($row['tanggal_transaksi']); ?>"
                                    data-bs-toggle="modal" data-bs-target="#modalEdit">
                                Ubah
                            </button>
                            <a href="dashboard.php?action=delete&id=----" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-3">Belum ada rekaman data entri transaksi penjualan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalEdit" data-bs-backdrop="static" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title fw-bold" id="modalEditLabel">Ubah Data Transaksi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="" method="POST">
          <div class="modal-body row g-3">
              <input type="hidden" name="edit_transaksi" value="1">
              
              <div class="col-12">
                  <label class="form-label">ID Transaksi (Read Only)</label>
                  <input type="text" name="id" id="edit-id" class="form-control bg-light" readonly>
              </div>
              <div class="col-12">
                  <label class="form-label">Nama Barang</label>
                  <input type="text" name="nama_barang" id="edit-nama" class="form-control" required>
              </div>
              <div class="col-12">
                  <label class="form-label">Kategori</label>
                  <select name="kategori_barang" id="edit-kategori" class="form-select">
                      <option value="Elektronik">Elektronik</option>
                      <option value="Pakaian">Pakaian</option>
                      <option value="Makanan & Minuman">Makanan & Minuman</option>
                      <option value="Aksesoris">Aksesoris</option>
                  </select>
              </div>
              <div class="col-6">
                  <label class="form-label">Jumlah</label>
                  <input type="number" name="jumlah" id="edit-jumlah" class="form-control" min="1" required>
              </div>
              <div class="col-6">
                  <label class="form-label">Harga Satuan (Rp)</label>
                  <input type="number" name="harga_satuan" id="edit-satuan" class="form-control" min="0" required>
              </div>
              <div class="col-12">
                  <label class="form-label">Tanggal</label>
                  <input type="date" name="tanggal_transaksi" id="edit-tanggal" class="form-control" required>
              </div>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-success">Simpan Perubahan</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.btn-edit').forEach(button => {
    button.addEventListener('click', function() {
        document.getElementById('edit-id').value = this.getAttribute('data-id');
        document.getElementById('edit-nama').value = this.getAttribute('data-nama');
        document.getElementById('edit-kategori').value = this.getAttribute('data-kategori');
        document.getElementById('edit-jumlah').value = this.getAttribute('data-jumlah');
        document.getElementById('edit-satuan').value = this.getAttribute('data-satuan');
        document.getElementById('edit-tanggal').value = this.getAttribute('data-tanggal');
    });
});
</script>
</body>
</html>