
// Mengambil elemen dari HTML
const loginForm = document.getElementById("loginForm");
const passwordInput = document.getElementById("password");
const togglePassword = document.getElementById("togglePassword");
const eyeIcon = document.getElementById("eyeIcon");
const message = document.getElementById("message");
const forgotPassword = document.getElementById("forgotPassword");
const forgotMessage = document.getElementById("forgotMessage");

// Menampilkan atau menyembunyikan password
togglePassword.addEventListener("click", function () {
    const passwordIsHidden =
        passwordInput.type === "password";

    passwordInput.type = passwordIsHidden
        ? "text"
        : "password";

    eyeIcon.classList.toggle(
        "fa-eye",
        !passwordIsHidden
    );

    eyeIcon.classList.toggle(
        "fa-eye-slash",
        passwordIsHidden
    );

    togglePassword.setAttribute(
        "aria-label",
        passwordIsHidden
            ? "Sembunyikan password"
            : "Tampilkan password"
    );
});

// tombol Login
loginForm.addEventListener("submit", function (event) {
    event.preventDefault();

    message.textContent = "";

    const username =
        document.getElementById("username").value.trim();

    if (username === "") {
        message.textContent = "Username wajib diisi.";
        return;
    }

    if (passwordInput.value === "") {
        message.textContent = "Password wajib diisi.";
        return;
    }


    message.textContent =
    "Form berhasil diperiksa.";

window.location.href = "dashboard.html";
});

forgotPassword.addEventListener("click", function (event) {
    event.preventDefault();

    forgotMessage.textContent =
        "Silakan hubungi administrator sistem untuk membantu pemulihan password.";

});