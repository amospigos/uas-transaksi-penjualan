<?php
session_start();
include_once __DIR__ . '/../config/database.php';
include_once __DIR__ . '/../models/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$pesan = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $log_user = $user->login($_POST['username'], $_POST['password']);
    if ($log_user) {
        $_SESSION['username'] = $log_user['username'];
        $_SESSION['nama_lengkap'] = $log_user['nama_lengkap'];
        header("Location: dashboard.php");
        exit();
    } else {
        $pesan = "<div class='alert alert-danger'>Username atau password salah!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Sistem</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-secondary d-flex align-items-center justify-content-center" style="height: 100vh;">
<div class="card p-4 shadow" style="width: 360px;">
    <div class="text-center mb-3">
        <h4 class="text-primary fw-bold m-0">Manajemen Anggota</h4>
        <small class="text-muted">Silakan login untuk melanjutkan</small>
    </div>
    <?php echo $pesan; ?>
    <form action="" method="POST">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 mb-2">Login</button>
        <p class="text-center small m-0">Belum punya akun? <a href="register.php">Registrasi</a></p>
    </form>
</div>
</body>
</html>