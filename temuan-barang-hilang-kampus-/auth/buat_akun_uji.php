
<?php
require_once "../config/koneksi.php";

// Memeriksa apakah akun admin sudah tersedia
$cekAdmin = mysqli_query(
    $conn,
    "SELECT id_user FROM users WHERE username = 'admin'"
);

if (mysqli_num_rows($cekAdmin) == 0) {

    $username = "admin";
    $password = password_hash("Admin123!", PASSWORD_DEFAULT);
    $role = "admin";

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO users (username, password, role)
         VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $username,
        $password,
        $role
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "Akun Admin berhasil dibuat.";
    } else {
        echo "Gagal membuat akun Admin.";
    }

    mysqli_stmt_close($stmt);

} else {
    echo "Akun Admin sudah tersedia.";
}

?>
