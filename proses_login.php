<?php
session_start();
require 'config.php';

$email = $_POST['email'];
$password = $_POST['password'];

if (empty($email) || empty($password)) {
    die("Harap isi email dan password.");
}

$stmt = mysqli_prepare($conn, "SELECT id, nama, password FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($user = mysqli_fetch_assoc($result)) {
    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        header("Location: index.php");
        exit();
    }
}

header("Location: login.php?error=1");
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>