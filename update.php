<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $jurusan = $_POST['jurusan'];

    $stmt = mysqli_prepare($conn, "UPDATE mahasiswa SET nim=?, nama=?, email=?, jurusan=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "ssssi", $nim, $nama, $email, $jurusan, $id);
    mysqli_stmt_execute($stmt);

    header("Location: index.php");
    exit();
}
?>