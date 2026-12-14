
<?php
require __DIR__ . "/koneksi.php";

$username = "petugas";
$password = "Petugas123!";

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = mysqli_prepare(
    $koneksi,
    "UPDATE pengguna SET sandi = ? WHERE username = ?"
);

mysqli_stmt_bind_param($stmt, "ss", $hash, $username);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) >= 0) {
    echo "Password PETUGAS berhasil diatur ulang.";
} else {
    echo "Gagal mengatur ulang password.";
}

mysqli_stmt_close($stmt);
