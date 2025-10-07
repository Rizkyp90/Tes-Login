<?php
require 'config.php';

$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$no_telp = $_POST['no_telp'];
$email = $_POST['email'];
$password = $_POST['password'];

if (empty($nama) || empty($alamat) || empty($no_telp) || empty($email) || empty($password)) {
    die("Harap isi semua field.");
}

$stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    die("Email sudah terdaftar.");
}
mysqli_stmt_close($stmt);

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = mysqli_prepare($conn, "INSERT INTO users (nama, alamat, no_telp, email, password) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sssss", $nama, $alamat, $no_telp, $email, $hashed_password);

if (mysqli_stmt_execute($stmt)) {
    header("Location: login.php?status=sukses_registrasi");
} else {
    echo "Error: " . mysqli_error($conn);
}
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>