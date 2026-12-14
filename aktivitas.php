
<?php
require __DIR__ . "/auth.php";
butuhPeran("admin");
require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

$judulHalaman = "Riwayat Aktivitas";
$log = ambilLog($koneksi, 50);

require __DIR__ . "/partials/header.php";
?>

<main class="konten">
    <h1><?= htmlspecialchars($judulHalaman) ?></h1>

    <p class="ringkas">
        Daftar aktivitas pengguna dalam aplikasi Perpus Mini.
    </p>

    <?php if ($log === []): ?>
        <p>Belum ada aktivitas yang tercatat.</p>
    <?php else: ?>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Pengguna</th>
                    <th>Aktivitas</th>
                    <th>Keterangan</th>
                    <th>Waktu</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($log as $i => $aktivitas): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td>
                            <?= htmlspecialchars($aktivitas["nama"] ?? "-") ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($aktivitas["aksi"]) ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($aktivitas["keterangan"]) ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($aktivitas["waktu"]) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>
</main>

<?php require __DIR__ . "/partials/footer.php"; ?>
