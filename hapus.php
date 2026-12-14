
<?php

require __DIR__ . "/auth.php";
butuhPeran("admin");

require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

// Penghapusan hanya boleh melalui POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Periksa token keamanan
if (!tokenSah()) {
    header("Location: index.php?status=token");
    exit;
}

// Ambil ID buku
$id = (int) ($_POST["id"] ?? 0);

if ($id <= 0) {
    header("Location: index.php?status=tidak-ada");
    exit;
}

// Ambil data buku sebelum dihapus
$buku = ambilBukuSatu($koneksi, $id);

if ($buku === false) {
    header("Location: index.php?status=tidak-ada");
    exit;
}

// Hapus data menggunakan prepared statement
$stmt = mysqli_prepare(
    $koneksi,
    "DELETE FROM buku WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) > 0) {

    // Catat aktivitas penghapusan
    catatLog(
        $koneksi,
        "hapus",
        "Menghapus buku: " . $buku["judul"]
    );

    mysqli_stmt_close($stmt);

    header("Location: index.php?status=hapus");
    exit;

} else {

    mysqli_stmt_close($stmt);

    header("Location: index.php?status=tidak-ada");
    exit;
}
