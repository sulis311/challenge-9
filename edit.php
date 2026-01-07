<?php 
include 'db.php';
if (!isset($_GET['id'])) { header("Location: index.php"); exit; }

$id = $_GET['id'];
$stmt = mysqli_prepare($conn, "SELECT * FROM mahasiswa WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($res);

if (!$data) { echo "Data tidak ditemukan!"; exit; }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="style.php">
</head>
<body>
<div class="container">
    <h2>Edit Data Mahasiswa</h2>
    <form action="update.php" method="POST">
        <input type="hidden" name="id" value="<?= $data['id']; ?>">
        
        <label>NIM:</label>
        <input type="text" name="nim" value="<?= htmlspecialchars($data['nim']); ?>" required>
        
        <label>Nama:</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" required>
        
        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($data['email']); ?>" required>
        
        <label>Jurusan:</label>
        <input type="text" name="jurusan" value="<?= htmlspecialchars($data['jurusan']); ?>" required>
        
        <button type="submit" class="btn btn-edit">Update</button>
        <a href="index.php" style="margin-left: 10px;">Batal</a>
    </form>
</div>
</body>
</html>