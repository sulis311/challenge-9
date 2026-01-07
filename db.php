<?php
$conn = mysqli_connect("localhost", "root", "", "universitas");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>