
<?php

require __DIR__ . "/koneksi.php";

$username = "petugas";
$nama = "Petugas";
$password = "Petugas123!";
$peran = "user";

// Periksa apakah username sudah digunakan
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT id FROM pengguna WHERE username = ?"
);

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($hasil) > 0) {
    mysqli_stmt_close($stmt);
    exit("Username petugas sudah tersedia.");
}

mysqli_stmt_close($stmt);

// Hash password
$hash = password_hash($password, PASSWORD_DEFAULT);

// Simpan akun petugas
$stmt = mysqli_prepare(
    $koneksi,
    "INSERT INTO pengguna (username, nama, sandi, peran)
     VALUES (?, ?, ?, ?)"
);

mysqli_stmt_bind_param(
    $stmt,
    "ssss",
    $username,
    $nama,
    $hash,
    $peran
);

if (mysqli_stmt_execute($stmt)) {
    echo "Akun PETUGAS berhasil dibuat.";
} else {
    echo "Gagal membuat akun PETUGAS: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
