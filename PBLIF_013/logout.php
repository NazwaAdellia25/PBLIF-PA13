<?php
session_start();

// Pastikan pengguna sudah login
if (!isset($_SESSION['id_user'])) {
    $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    header("Location: " . $basePath . "/login.php");
    exit;
}

// Simpan informasi pengguna
$role = strtolower(trim($_SESSION['role'] ?? ''));

// Tentukan lokasi folder aplikasi
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

// Tentukan halaman jika batal logout
if ($role === 'admin') {
    $cancelUrl = $basePath . '/admin/dashboard.php';
} elseif ($role === 'mahasiswa') {
    $cancelUrl = $basePath . '/mahasiswa/dashboard.php';
} else {
    $cancelUrl = $basePath . '/index.php';
}

// Proses ketika tombol Ya, Logout ditekan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validasi token keamanan
    $token = $_POST['csrf_token'] ?? '';

    if (
        !isset($_SESSION['logout_token']) ||
        !hash_equals($_SESSION['logout_token'], $token)
    ) {
        http_response_code(403);
        exit('Permintaan tidak valid. Silakan kembali dan coba lagi.');
    }

    // Hapus seluruh data session
    $_SESSION = [];

    // Hapus cookie session
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    // Hancurkan session di server
    session_destroy();

    // Hindari halaman tersimpan di cache
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");

    // Kembali ke halaman login
    header("Location: " . $basePath . "/login.php", true, 303);
    exit;
}

// Buat token keamanan untuk konfirmasi
if (empty($_SESSION['logout_token'])) {
    $_SESSION['logout_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['logout_token'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Konfirmasi Logout</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    min-height: 100vh;
    font-family: 'Segoe UI', Arial, sans-serif;
    background:
        radial-gradient(circle at 15% 20%, rgba(83, 153, 220, .20), transparent 35%),
        radial-gradient(circle at 85% 80%, rgba(72, 119, 180, .18), transparent 35%),
        linear-gradient(135deg, #edf4fc, #dce8f5, #edf3fa);
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    overflow: hidden;
    color: #24364b;
}

/* Dekorasi background */
.background-circle {
    position: fixed;
    border-radius: 50%;
    filter: blur(2px);
    pointer-events: none;
}

.circle-one {
    width: 250px;
    height: 250px;
    background: rgba(91, 151, 211, .13);
    top: -80px;
    left: -70px;
}

.circle-two {
    width: 350px;
    height: 350px;
    background: rgba(103, 150, 197, .12);
    bottom: -150px;
    right: -100px;
}

/* Kartu utama */
.logout-container {
    position: relative;
    width: 100%;
    max-width: 440px;
    background: rgba(255, 255, 255, .82);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, .9);
    border-radius: 25px;
    padding: 42px 35px 35px;
    text-align: center;
    box-shadow:
        0 25px 65px rgba(54, 85, 120, .13),
        0 5px 15px rgba(54, 85, 120, .05);
    animation: appear .55s ease;
}

@keyframes appear {
    from {
        opacity: 0;
        transform: translateY(25px) scale(.97);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* Ikon logout */
.icon-wrapper {
    width: 92px;
    height: 92px;
    margin: 0 auto 25px;
    border-radius: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(145deg, #e8f2fc, #d6e7f8);
    box-shadow: 0 10px 25px rgba(76, 133, 190, .12);
}

.icon-wrapper svg {
    width: 43px;
    height: 43px;
    stroke: #477eaf;
    stroke-width: 1.8;
    fill: none;
    stroke-linecap: round;
    stroke-linejoin: round;
}

/* Label */
.status-label {
    display: inline-block;
    padding: 7px 14px;
    background: #edf4fb;
    border: 1px solid #dce9f6;
    color: #5782a9;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.5px;
    margin-bottom: 17px;
}

h1 {
    font-size: 27px;
    color: #263d56;
    font-weight: 750;
    margin-bottom: 13px;
    letter-spacing: -.6px;
}

.description {
    font-size: 14px;
    line-height: 1.8;
    color: #7a8da2;
    margin-bottom: 30px;
}

/* Garis pemisah */
.separator {
    height: 1px;
    background: linear-gradient(to right, transparent, #dce6f0, transparent);
    margin-bottom: 25px;
}

/* Tombol */
.button-group {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.btn {
    width: 100%;
    min-height: 51px;
    border: none;
    border-radius: 13px;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: all .25s ease;
    font-family: inherit;
}

.btn svg {
    width: 18px;
    height: 18px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

/* Tombol logout */
.btn-logout {
    color: white;
    background: linear-gradient(135deg, #4d8fc5, #326fa9);
    box-shadow: 0 7px 18px rgba(57, 119, 175, .22);
}

.btn-logout:hover {
    transform: translateY(-3px);
    box-shadow: 0 11px 23px rgba(57, 119, 175, .3);
    background: linear-gradient(135deg, #397fb9, #285f95);
}

.btn-logout:active {
    transform: scale(.98);
}

/* Tombol batal */
.btn-cancel {
    color: #5c7187;
    background: #f0f4f8;
    border: 1px solid #e1e9f0;
}

.btn-cancel:hover {
    background: #e5edf5;
    color: #355d82;
    transform: translateY(-2px);
}

/* Footer */
.footer {
    margin-top: 28px;
    color: #9aaaba;
    font-size: 11px;
    letter-spacing: .3px;
}

.footer span {
    color: #6489ad;
    font-weight: 700;
}

/* Tampilan HP */
@media (max-width: 480px) {
    .logout-container {
        padding: 35px 23px 28px;
        border-radius: 21px;
    }

    h1 {
        font-size: 24px;
    }

    .icon-wrapper {
        width: 82px;
        height: 82px;
    }
}
</style>
</head>

<body>

<div class="background-circle circle-one"></div>
<div class="background-circle circle-two"></div>

<div class="logout-container">

    <div class="icon-wrapper">
        <svg viewBox="0 0 24 24">
            <path d="M10 17l5-5-5-5"/>
            <path d="M15 12H3"/>
            <path d="M12 3h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5"/>
        </svg>
    </div>

    <div class="status-label">
        KONFIRMASI KELUAR
    </div>

    <h1>Yakin ingin logout?</h1>

    <p class="description">
        Apakah kamu yakin ingin mengakhiri sesi saat ini?
        Pastikan semua aktivitas sudah selesai sebelum keluar dari akun.
    </p>

    <div class="separator"></div>

    <div class="button-group">

        <!-- Tombol konfirmasi logout -->
        <form method="POST" action="" style="width:100%;">
            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>"
            >

            <button type="submit" class="btn btn-logout">
                <svg viewBox="0 0 24 24">
                    <path d="M10 17l5-5-5-5"/>
                    <path d="M15 12H3"/>
                    <path d="M12 3h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5"/>
                </svg>
                Ya, Logout
            </button>
        </form>

        <!-- Tombol batal -->
        <a href="<?php echo htmlspecialchars($cancelUrl, ENT_QUOTES, 'UTF-8'); ?>"
           class="btn btn-cancel">

            <svg viewBox="0 0 24 24">
                <path d="M18 6L6 18"/>
                <path d="M6 6l12 12"/>
            </svg>

            Batal, Kembali
        </a>

    </div>

    <div class="footer">
        Sistem Informasi <span>Temuan Barang</span>
    </div>

</div>

</body>
</html>
