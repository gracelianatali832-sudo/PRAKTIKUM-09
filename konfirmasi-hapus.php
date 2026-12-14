
<?php

require __DIR__ . "/auth.php";
butuhPeran("admin");

require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

$judulHalaman = "Konfirmasi Hapus Buku";

// Mengambil ID buku
$id = (int) ($_GET["id"] ?? $_POST["id"] ?? 0);

if ($id <= 0) {
    header("Location: index.php?status=tidak-ada");
    exit;
}

// Mengambil data buku
$buku = ambilBukuSatu($koneksi, $id);

if ($buku === false) {
    header("Location: index.php?status=tidak-ada");
    exit;
}

require __DIR__ . "/partials/header.php";
?>

<main class="konten">

    <h1>Konfirmasi Hapus Buku</h1>

    <p>Apakah kamu yakin ingin menghapus buku berikut?</p>

    <p>
        <strong>Judul:</strong>
        <?= htmlspecialchars($buku["judul"]) ?>
    </p>

    <p>
        <strong>Penulis:</strong>
        <?= htmlspecialchars($buku["penulis"]) ?>
    </p>

    <p>
        <strong>Tahun:</strong>
        <?= (int) $buku["tahun"] ?>
    </p>

    <form action="hapus.php" method="post">

        <input type="hidden" name="id"
               value="<?= (int) $id ?>">

        <input type="hidden" name="token"
               value="<?= htmlspecialchars(tokenCsrf()) ?>">

        <button type="submit" class="tombol-bahaya">
            Ya, Hapus Buku
        </button>

        <a href="index.php">Batal</a>

    </form>

</main>

<?php require __DIR__ . "/partials/footer.php"; ?>
