<?php
$alamat = trim($_POST['alamat']);


if (empty($nama)) $errors[] = "Nama wajib diisi.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid.";
if (!preg_match('/^[0-9]{10,15}$/', $telepon)) $errors[] = "Telepon harus angka 10-15 digit.";


if (!$errors) {
$_SESSION['contacts'][$id] = [
'nama' => htmlspecialchars($nama),
'email' => htmlspecialchars($email),
'telepon' => htmlspecialchars($telepon),
'alamat' => htmlspecialchars($alamat)
];
header('Location: index.php');
exit;
}
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Kontak</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
<h3 class="fw-bold mb-4">Edit Kontak</h3>


<?php if ($errors): ?>
<div class="alert alert-danger">
<ul class="mb-0">
<?php foreach ($errors as $e): ?>
<li><?= $e ?></li>
<?php endforeach; ?>
</ul>
</div>
<?php endif; ?>


<form method="POST" class="card p-4 shadow-sm">
<div class="mb-3">
<label class="form-label">Nama</label>
<input type="text" name="nama" class="form-control" value="<?= $kontak['nama'] ?>">
</div>


<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control" value="<?= $kontak['email'] ?>">
</div>


<div class="mb-3">
<label class="form-label">Telepon</label>
<input type="text" name="telepon" class="form-control" value="<?= $kontak['telepon'] ?>">
</div>


<div class="mb-3">
<label class="form-label">Alamat</label>
<textarea name="alamat" class="form-control" rows="3"><?= $kontak['alamat'] ?></textarea>
</div>


<button class="btn btn-primary">Perbarui</button>
<a href="index.php" class="btn btn-secondary">Batal</a>
</form>
</div>
</body>
</html>