
<?php
$hash = password_hash("petugas123", PASSWORD_DEFAULT);

echo "<pre>";

echo "INSERT INTO pengguna
(username, nama, sandi, peran)
VALUES (
    'petugas',
    'Petugas Perpustakaan',
    '$hash',
    'user'
);";

echo "</pre>";
