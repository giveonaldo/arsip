import "./bootstrap";
import Alpine from "alpinejs";
import Dropzone from "dropzone";

// Impor CSS Dropzone
import "dropzone/dist/dropzone.css";

// Matikan autoDiscover agar kita bisa mengontrolnya secara manual
Dropzone.autoDiscover = false;

window.Alpine = Alpine;
Alpine.start();

// Custom JavaScript untuk login
document.addEventListener("DOMContentLoaded", function () {
    const loginForm = document.getElementById("loginForm");
    if (loginForm) {
        loginForm.addEventListener("submit", function () {
            document.getElementById("loading-overlay").dataset.active = "true";
        });
    }

    const passwordInput = document.getElementById("password");
    const toggleBtn = document.getElementById("togglePassword");
    const eyeClosed = document.getElementById("eyeClosed");
    const eyeOpen = document.getElementById("eyeOpen");

    if (toggleBtn) {
        toggleBtn.addEventListener("click", () => {
            const isPassword = passwordInput.type === "password";
            passwordInput.type = isPassword ? "text" : "password";

            eyeClosed.classList.toggle("hidden", !isPassword);
            eyeOpen.classList.toggle("hidden", isPassword);
        });
    }
});
