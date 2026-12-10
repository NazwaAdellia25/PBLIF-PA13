<?php
session_start();

// Simpan role sebelum dihapus untuk menentukan halaman tujuan
$role = $_SESSION['role'] ?? '';

// 1. Kosongkan semua variabel session
$_SESSION = [];

// 2. Hapus cookie session di browser agar benar-benar bersih
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// 3. Hancurkan session di server
session_destroy();

// 4. Arahkan sesuai peran (Admin ke login.php, Mahasiswa/publik ke index.php)
if ($role === 'admin') {
    header("Location: login.php");
} else {
    header("Location: index.php");
}
exit;
?>
