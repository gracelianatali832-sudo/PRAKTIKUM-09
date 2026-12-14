<?php
require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

echo "<pre>";
print_r(ambilKategori($koneksi));
print_r(ambilRingkasan($koneksi));
echo count(ambilBuku($koneksi)) . " buku";