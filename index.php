
<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

$judulHalaman = "Katalog Buku";
$kategoriTerpilih = (int) ($_GET["kategori"] ?? 0);
$kunci = trim($_GET["cari"] ?? "");
$status = $_GET["status"] ?? "";

$teksStatus = [
    "tambah" => ["Buku berhasil disimpan.", "pesan-sukses"],
    "ubah" => ["Perubahan berhasil disimpan.", "pesan-sukses"],
    "hapus" => ["Buku berhasil dihapus.", "pesan-sukses"],
    "tidak-ada" => ["Buku tidak ditemukan.", "pesan-error"],
    "token" => ["Token formulir tidak sah.", "pesan-error"],
];

$pesan = "";
$kelasPesan = "";

if (isset($teksStatus[$status])) {
    [$pesan, $kelasPesan] = $teksStatus[$status];
}

$kategori = [];
$buku = [];
$ringkasan = ["judul" => 0, "stok" => 0];

try {
    $kategori = ambilKategori($koneksi);
    $buku = ambilBuku($koneksi, $kategoriTerpilih, $kunci);
    $ringkasan = ambilRingkasan($koneksi);
} catch (mysqli_sql_exception $e) {
    error_log("Katalog gagal dimuat: " . $e->getMessage());
    $pesan = "Katalog buku gagal dimuat. Coba lagi beberapa saat.";
    $kelasPesan = "pesan-error";
}

require __DIR__ . "/partials/header.php";
?>

<main class="konten">
    <h1><?= $judulHalaman ?></h1>

    <p class="ringkas">
        Menampilkan <?= count($buku) ?>
        dari <?= $ringkasan["judul"] ?> judul

        <?php if ($kunci !== ""): ?>
            untuk kata kunci
            &ldquo;<?= htmlspecialchars($kunci) ?>&rdquo;
        <?php endif; ?>
    </p>

    <?php if ($pesan !== ""): ?>
        <p class="<?= $kelasPesan ?>">
            <?= htmlspecialchars($pesan) ?>
        </p>
    <?php endif; ?>

    <?php if ($buku === []): ?>
        <p class="ringkas">
            Tidak ada buku yang cocok. Coba kata kunci lain.
        </p>
    <?php else: ?>
    
<table class="tabel-data">
    <caption>Koleksi <?= NAMA_APLIKASI ?></caption>

    <thead>
        <tr>
            <th scope="col">Judul</th>
            <th scope="col">Penulis</th>
            <th scope="col">Kategori</th>
            <th scope="col">Tahun</th>
            <th scope="col">Stok</th>
            <th scope="col">Terakhir Diubah</th>
            <th scope="col">Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($buku as $b): ?>
            <tr>
                <td class="judul-buku">
                    <?= htmlspecialchars($b["judul"]) ?>
                </td>

                <td>
                    <?= htmlspecialchars($b["penulis"]) ?>
                </td>

                <td>
                    <?= htmlspecialchars($b["kategori"]) ?>
                </td>

                <td>
                    <?= (int) $b["tahun"] ?>
                </td>

                <td>
                    <?= (int) $b["stok"] ?> -
                    <?= labelStok((int) $b["stok"]) ?>
                </td>

                <td>
                    <?= htmlspecialchars(
                        date("d-m-Y H:i", strtotime($b["updated_at"]))
                    ) ?>
                </td>

                <td class="aksi">
                    <a href="ubah.php?id=<?= (int) $b["id"] ?>">
                        Ubah
                    </a>

                    <a href="konfirmasi-hapus.php?id=<?= (int) $b["id"] ?>"
                       class="tombol-bahaya">
                        Hapus
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>


    <?php endif; ?>
</main>

<?php require __DIR__ . "/partials/sidebar.php"; ?>
<?php require __DIR__ . "/partials/footer.php"; ?>

