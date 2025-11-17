<?php
session_start();

// Cek login
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

// Pastikan ID valid
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Hapus data jika ada
if (isset($_SESSION['contacts'][$id])) {
    unset($_SESSION['contacts'][$id]);

    // Re-index array agar ID tetap berurutan
    $_SESSION['contacts'] = array_values($_SESSION['contacts']);
}

header("Location: index.php");
exit;