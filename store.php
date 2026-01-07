<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $jurusan = $_POST['jurusan'];

    $stmt = mysqli_prepare($conn, "INSERT INTO mahasiswa (nim, nama, email, jurusan) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $nim, $nama, $email, $jurusan);
    mysqli_stmt_execute($stmt);
    
    header("Location: index.php");
    exit();
}
?>