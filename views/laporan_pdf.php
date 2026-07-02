<?php
session_start();
if(!isset($_SESSION['username'])) {
    exit("Akses ilegal ditolak!");
}

require_once __DIR__ . '/../vendor/autoload.php';
include_once __DIR__ . '/../controllers/TransaksiController.php';

$controller = new TransaksiController();
$search = isset($_GET['search']) ? $_GET['search'] : "";
$data_transaksi = $controller->tampilkanSemua($search);

$html = '
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; color: #222; }
        .title { text-align: center; margin-bottom: 25px; }
        .table-pdf { width: 100%; border-collapse: collapse; }
        .table-pdf th, .table-pdf td { border: 1px solid #444; padding: 8px; font-size: 11px; }
        .table-pdf th { background-color: #e5e5e5; text-align: left; }
    </style>
</head>
<body>

    <div class="title">
        <h2>LAPORAN DATA TRANSAKSI PENJUALAN</h2>
        <p style="font-size: 13px; color:#555;">Laporan Keseluruhan Penjualan</p>
        <hr>
    </div>

    <table class="table-pdf">
        <thead>
            <tr>
                <th style="width: 20%;">ID / NIM</th>
                <th>Nama Barang</th>
                <th>Kategori Barang</th>
                <th style="width: 10%;">Jumlah</th>
                <th>Total Harga</th>
                <th>Tanggal Transaksi</th>
            </tr>
        </thead>
        <tbody>';

        if($data_transaksi->num_rows > 0) {
            while($row = $data_transaksi->fetch_assoc()) {
                $html .= '<tr>
                    <td><strong>' . $row['id'] . '</strong></td>
                    <td>' . $row['nama_barang'] . '</td>
                    <td>' . $row['kategori_barang'] . '</td>
                    <td>' . $row['jumlah'] . '</td>
                    <td>Rp ' . number_format($row['total_harga'], 0, ',', '.') . '</td>
                    <td>' . date('d-m-Y', strtotime($row['tanggal_transaksi'])) . '</td>
                </tr>';
            }
        } else {
            $html .= '<tr><td colspan="6" style="text-align:center; color:#999;">Tidak ada kecocokan data penjualan.</td></tr>';
        }

$html .= '
        </tbody>
    </table>
</body>
</html>';

$mpdf = new \Mpdf\Mpdf();
$mpdf->WriteHTML($html);
$mpdf->Output('Laporan_Transaksi_Penjualan_UAS.pdf', \Mpdf\Output\Destination::INLINE);
?>