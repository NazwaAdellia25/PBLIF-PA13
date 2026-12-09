<?php
/**
 * Proses logout untuk admin maupun mahasiswa.
 * Menghapus seluruh data session dan cookie session dari browser.
 */

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Hapus seluruh data session.
$_SESSION = [];

// Hapus cookie session jika cookie digunakan.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Hancurkan session di server.
session_destroy();

// Cegah halaman yang memerlukan login ditampilkan dari cache browser.
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Kembali ke halaman login admin.
header("Location: login.php?logout=berhasil");
exit;
