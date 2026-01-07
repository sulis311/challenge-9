<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Sistem Mahasiswa</title>
    <link rel="stylesheet" href="style.php">
</head>
<body>
<div class="container">
    <h2>Daftar Mahasiswa</h2>
    <a href="create.php" class="btn btn-add">+ Tambah Mahasiswa</a>
    <table>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>
        <?php
        $sql = "SELECT * FROM mahasiswa ORDER BY id DESC";
        $result = mysqli_query($conn, $sql);
        while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= htmlspecialchars($row['nim']); ?></td>
            <td><?= htmlspecialchars($row['nama']); ?></td>
            <td><?= htmlspecialchars($row['email']); ?></td>
            <td><?= htmlspecialchars($row['jurusan']); ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-edit">Edit</a>
                <a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>