<?php
session_start();
require_once "koneksi.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $passwordBaru = $_POST["password_baru"] ?? "";
    $konfirmasiPassword = $_POST["konfirmasi_password"] ?? "";

    if ($username === "" || $passwordBaru === "" || $konfirmasiPassword === "") {
        $error = "Semua kolom wajib diisi.";
    } elseif (strlen($passwordBaru) < 6) {
        $error = "Password baru minimal 6 karakter.";
    } elseif ($passwordBaru !== $konfirmasiPassword) {
        $error = "Konfirmasi password tidak cocok.";
    } else {
        $cekStmt = mysqli_prepare($conn, "SELECT id_user FROM users WHERE username = ? AND role = 'admin' LIMIT 1");
        mysqli_stmt_bind_param($cekStmt, "s", $username);
        mysqli_stmt_execute($cekStmt);
        $cekResult = mysqli_stmt_get_result($cekStmt);
        $user = mysqli_fetch_assoc($cekResult);
        mysqli_stmt_close($cekStmt);

        if (!$user) {
            $error = "Username admin tidak ditemukan.";
        } else {
            // Sesuaikan dengan format penyimpanan password di login.php kamu saat ini.
            // Jika login.php memakai password_verify(), ganti baris bawah menjadi:
            // $passwordSimpan = password_hash($passwordBaru, PASSWORD_DEFAULT);
            $passwordSimpan = $passwordBaru;

            $updateStmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id_user = ?");
            mysqli_stmt_bind_param($updateStmt, "si", $passwordSimpan, $user["id_user"]);

            if (mysqli_stmt_execute($updateStmt)) {
                $success = "Password berhasil diperbarui. Silakan login kembali.";
            } else {
                $error = "Gagal memperbarui password. Coba lagi.";
            }
            mysqli_stmt_close($updateStmt);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Temuan Barang Hilang</title>
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
</head>
<body>
    <main class="login-container">
        <div class="logo">
            <img src="img/logo.png" alt="Logo Temuan Barang Hilang">
        </div>

        <h1>Reset Password Admin</h1>

        <p class="description">
            Masukkan username admin dan password baru Anda.
        </p>

        <form method="POST" action="">
            <div class="input-group">
                <i class="fa-regular fa-user input-icon"></i>
                <input
                    type="text"
                    name="username"
                    placeholder="Username admin"
                    value="<?= htmlspecialchars($_POST["username"] ?? "") ?>"
                    required
                >
            </div>

            <div class="input-group">
                <i class="fa-solid fa-lock input-icon"></i>
                <input
                    type="password"
                    name="password_baru"
                    placeholder="Password baru"
                    required
                >
            </div>

            <div class="input-group">
                <i class="fa-solid fa-key input-icon"></i>
                <input
                    type="password"
                    name="konfirmasi_password"
                    placeholder="Konfirmasi password baru"
                    required
                >
            </div>

            <button type="submit" class="login-button">
                Simpan Password Baru
            </button>

            <p class="text-center mt-3">
                <a href="login.php" class="link-primary">Kembali ke Login</a>
            </p>

            <?php if ($error !== ""): ?>
                <p class="message" aria-live="polite" style="color: #c62828;">
                    <?= htmlspecialchars($error) ?>
                </p>
            <?php endif; ?>

            <?php if ($success !== ""): ?>
                <p class="message" aria-live="polite" style="color: #1b5e20;">
                    <?= htmlspecialchars($success) ?>
                </p>
            <?php endif; ?>
        </form>
    </main>
</body>
</html>