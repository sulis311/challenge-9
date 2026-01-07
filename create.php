<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="style.php">
</head>
<body>
<div class="container">
    <h2>Input Data Mahasiswa</h2>
    <form action="store.php" method="POST">
        <input type="text" name="nim" placeholder="NIM" required>
        <input type="text" name="nama" placeholder="Nama Lengkap" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="jurusan" placeholder="Jurusan" required>
        <button type="submit" class="btn btn-add">Simpan Data</button>
        <a href="index.php" style="margin-left: 10px;">Kembali</a>
    </form>
</div>
</body>
</html>