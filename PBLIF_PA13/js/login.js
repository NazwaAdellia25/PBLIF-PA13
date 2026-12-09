// Mengambil elemen dari HTML
const passwordInput = document.getElementById("password");
const togglePassword = document.getElementById("togglePassword");
const eyeIcon = document.getElementById("eyeIcon");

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
