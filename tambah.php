<?php
session_start();

// Cek login
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

$errors = [];
$nama = $email = $telepon = $alamat = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $telepon = trim($_POST['telepon']);
    $alamat = trim($_POST['alamat']);

    if (empty($nama)) $errors[] = "Nama wajib diisi.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid.";
    if (!preg_match('/^[0-9]{10,15}$/', $telepon)) $errors[] = "Telepon harus angka (10-15 digit).";

    if (!$errors) {
        $_SESSION['contacts'][] = [
            "nama" => htmlspecialchars($nama),
            "email" => htmlspecialchars($email),
            "telepon" => htmlspecialchars($telepon),
            "alamat" => htmlspecialchars($alamat)
        ];
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kontak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>

<body class="bg-main">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg shadow-sm navbar-custom">
        <div class="container">
            <a class="navbar-brand fw-bold text-white" href="index.php">Sistem Kontak</a>
            <div class="ms-auto">
                <a href="logout.php" class="btn logout-btn">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">

        <h2 class="fw-bold text-white mb-4">Tambah Kontak Baru</h2>

        <?php if ($errors): ?>
            <div class="alert alert-danger shadow-sm">
                <ul class="mb-0">
                    <?php foreach ($errors as $e): ?>
                        <li><?= $e ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- FORM -->
        <div class="card shadow-lg card-custom p-4">
            <form method="POST">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama</label>
                    <input type="text" class="form-control" name="nama" value="<?= $nama ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" class="form-control" name="email" value="<?= $email ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Telepon</label>
                    <input type="text" class="form-control" name="telepon" value="<?= $telepon ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat (opsional)</label>
                    <textarea class="form-control" name="alamat" rows="3"><?= $alamat ?></textarea>
                </div>

                <button class="btn add-btn">Simpan</button>
                <a href="index.php" class="btn btn-secondary ms-2">Batal</a>
            </form>
        </div>
    </div>

</body>
</html>