<?php
session_start();

// Cek login
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Initialize kontak jika belum ada
if (!isset($_SESSION['contacts'])) {
    $_SESSION['contacts'] = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Kontak</title>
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

        <!-- HEADER TITLE + BUTTON -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-white">Daftar Kontak</h2>
            <a href="tambah.php" class="btn add-btn">+ Tambah Kontak</a>
        </div>

        <!-- CARD LIST -->
        <div class="card shadow-lg card-custom">
            <div class="card-header card-header-custom text-white fw-semibold">
                Kontak Tersimpan
            </div>

            <div class="card-body">

                <?php if (empty($_SESSION['contacts'])): ?>
                    <p class="text-muted">Belum ada kontak ditambahkan.</p>

                <?php else: ?>

                    <table class="table table-hover table-custom">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($_SESSION['contacts'] as $i => $kontak): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= htmlspecialchars($kontak['nama']) ?></td>
                                    <td><?= htmlspecialchars($kontak['email']) ?></td>
                                    <td><?= htmlspecialchars($kontak['telepon']) ?></td>

                                    <td>
                                        <a href="edit.php?id=<?= $i ?>" class="btn action-btn edit">Edit</a>
                                        <a href="delete.php?id=<?= $i ?>" 
                                           class="btn action-btn delete"
                                           onclick="return confirm('Yakin ingin menghapus kontak ini?')">
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>

                <?php endif; ?>

            </div>
        </div>
    </div>

</body>
</html>