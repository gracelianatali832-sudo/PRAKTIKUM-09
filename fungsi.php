
<?php

const NAMA_APLIKASI = "Perpus Mini";

/* ===================================
   FUNGSI STOK BUKU
   =================================== */

function labelStok(int $stok): string
{
    if ($stok === 0) {
        return "Habis";
    }

    if ($stok <= 2) {
        return "Menipis";
    }

    return "Tersedia";
}

/* ===================================
   FUNGSI KATEGORI
   =================================== */

function ambilKategori(mysqli $koneksi): array
{
    $hasil = mysqli_query(
        $koneksi,
        "SELECT id, nama FROM kategori ORDER BY nama"
    );

    $daftar = [];

    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[$baris["id"]] = $baris["nama"];
    }

    return $daftar;
}

/* ===================================
   FUNGSI MENGAMBIL DATA BUKU
   =================================== */

function ambilBuku(
    mysqli $koneksi,
    int $kategoriId = 0,
    string $kunci = ""
): array {
    $pola = "%" . $kunci . "%";

    $sql = "SELECT
                b.id,
                b.judul,
                b.penulis,
                b.tahun,
                b.stok,
                b.updated_at,
                k.nama AS kategori
            FROM buku b
            JOIN kategori k ON k.id = b.kategori_id
            WHERE (? = 0 OR b.kategori_id = ?)
              AND (b.judul LIKE ? OR b.penulis LIKE ?)
            ORDER BY b.judul";

    $stmt = mysqli_prepare($koneksi, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "iiss",
        $kategoriId,
        $kategoriId,
        $pola,
        $pola
    );

    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $daftar = [];

    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[] = $baris;
    }

    mysqli_stmt_close($stmt);

    return $daftar;
}

/* ===================================
   FUNGSI RINGKASAN
   =================================== */

function ambilRingkasan(mysqli $koneksi): array
{
    $hasil = mysqli_query(
        $koneksi,
        "SELECT COUNT(*) AS judul,
        COALESCE(SUM(stok), 0) AS stok FROM buku"
    );

    return mysqli_fetch_assoc($hasil);
}

/* ===================================
   FUNGSI PENCARIAN BUKU
   =================================== */

function cariBuku(array $daftar, string $kata): array
{
    $kata = trim($kata);

    if ($kata === "") {
        return $daftar;
    }

    return array_filter(
        $daftar,
        function (array $b) use ($kata): bool {
            $judul = strtolower($b["judul"]);

            return str_contains($judul, strtolower($kata));
        }
    );
}

/* ===================================
   FUNGSI TANGGAL SERVER
   =================================== */

function tanggalServer(): string
{
    date_default_timezone_set("Asia/Makassar");

    return date("d-m-Y");
}

/* ===================================
   TAMBAHAN PRAKTIKUM 08
   KEAMANAN CSRF
   =================================== */

// Membuat token CSRF
function tokenCsrf(): string
{
    if (empty($_SESSION["token"])) {
        $_SESSION["token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["token"];
}

// Memeriksa token CSRF
function tokenSah(): bool
{
    $kirim = $_POST["token"] ?? "";

    if (!isset($_SESSION["token"]) || $kirim === "") {
        return false;
    }

    return hash_equals($_SESSION["token"], $kirim);
}

/* ===================================
   FUNGSI MENGAMBIL SATU BUKU
   =================================== */

function ambilBukuSatu(
    mysqli $koneksi,
    int $id
): array|false {
    $sql = "SELECT
                id,
                judul,
                penulis,
                kategori_id,
                tahun,
                stok
            FROM buku
            WHERE id = ?";

    $stmt = mysqli_prepare($koneksi, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $buku = mysqli_fetch_assoc($hasil);

    mysqli_stmt_close($stmt);

    return $buku ?: false;
}

/* ===================================
   TAMBAHAN PRAKTIKUM 09
   CATAT AKTIVITAS
   =================================== */

function catatLog(
    mysqli $koneksi,
    string $aksi,
    string $keterangan
): void {
    $id = (int) ($_SESSION["id"] ?? 0);

    if ($id <= 0) {
        return;
    }

    $stmt = mysqli_prepare(
        $koneksi,
        "INSERT INTO log_aktivitas
        (pengguna_id, aksi, keterangan)
        VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "iss",
        $id,
        $aksi,
        $keterangan
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

/* ===================================
   TAMBAHAN PRAKTIKUM 09
   MENGAMBIL RIWAYAT AKTIVITAS
   =================================== */

function ambilLog(
    mysqli $koneksi,
    int $batas = 20
): array {
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT
            l.aksi,
            l.keterangan,
            l.waktu,
            p.nama
        FROM log_aktivitas l
        LEFT JOIN pengguna p
            ON p.id = l.pengguna_id
        ORDER BY l.id DESC
        LIMIT ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $batas);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $daftar = [];

    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[] = $baris;
    }

    mysqli_stmt_close($stmt);

    return $daftar;
}
