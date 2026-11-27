<?php
session_start();
require_once "../config/koneksi.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username == "" || $password == "") {
        $error = "Username dan password wajib diisi.";
    } else {

        $query = "SELECT * FROM users WHERE username = ? AND role = 'admin'";

        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            $_SESSION["id_user"] = $user["id_user"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role"] = $user["role"];

            header("Location: ../admin/dashboard.php");
            exit;

        } else {
            $error = "Username atau password salah.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Temuan Barang Hilang</title>

    <link rel="stylesheet" href="../src/assets/css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
</head>
<body>
    <main class="login-container">

        <div class="logo">
            <img src="../src/assets/img/logo.png" alt="Logo Temuan Barang Hilang">
        </div>

        <h1>Temuan Barang Hilang</h1>

        <p class="description">
            Detail laporan barang hilang dan ditemukan
            di lingkungan kampus.
        </p>

        <form id="loginForm" method="POST" action="">

            <div class="input-group">
                <i class="fa-regular fa-user input-icon"></i>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Username"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="input-group">
                <i class="fa-solid fa-lock input-icon"></i>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Password"
                    autocomplete="current-password"
                    required
                >

                <button
                    type="button"
                    class="toggle-password"
                    id="togglePassword"
                    aria-label="Tampilkan password"
                >
                    <i class="fa-regular fa-eye" id="eyeIcon"></i>
                </button>
            </div>

            <button type="submit" class="login-button">
                Login
            </button>

            <p class="text-center mt-3">
                <a href="#" class="link-primary">Lupa Password?</a>
            </p>

            <p class="message" aria-live="polite">
                <?php echo htmlspecialchars($error); ?>
            </p>

        </form>
    </main>

    <script src="../src/assets/js/login.js"></script>
</body>
</html>
