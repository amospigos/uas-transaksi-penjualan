<?php
include_once __DIR__ . '/../config/database.php';
include_once __DIR__ . '/../models/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$pesan = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_POST['password'] === $_POST['confirm_password']) {
        if ($user->register($_POST['nama_lengkap'], $_POST['username'], $_POST['password'])) {
            $pesan = "<div class='alert alert-success'>Registrasi sukses! Silakan <a href='login.php'>Login</a></div>";
        } else {
            $pesan = "<div class='alert alert-danger'>Registrasi gagal! Username sudah digunakan.</div>";
        }
    } else {
        $pesan = "<div class='alert alert-danger'>Konfirmasi kata sandi tidak cocok.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-secondary d-flex align-items-center justify-content-center" style="height: 100vh;">
<div class="card p-4 shadow" style="width: 400px;">
    <h3 class="text-center text-primary mb-3">Registrasi Akun</h3>
    <?php echo $pesan; ?>
    <form action="" method="POST">
        <div class="mb-3">
            <label class="form-label">Nama Lengkap *</label>
            <input type="text" name="nama_lengkap" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Username *</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password *</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Konfirmasi Password *</label>
            <input type="password" name="confirm_password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 mb-2">Daftar</button>
        <p class="text-center small m-0">Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </form>
</div>
</body>
</html>