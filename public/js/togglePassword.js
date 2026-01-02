document.addEventListener("DOMContentLoaded", () => {
    const togglePasswordClose = document.querySelectorAll(".toggle-password .eye.password");
    const toggleRepeatPasswordClose = document.querySelectorAll(".repeat-password-field .toggle-password .eye");

    const passwordInput = document.querySelector(".password-field #password");
    const repeatPasswordInput = document.querySelector(".repeat-password-field #repeat-password");

    const openEye = document.querySelector(".toggle-password .open.eye.password");
    const closeEye = document.querySelector(".toggle-password .close.eye.password");

    const openEyeRepeat = document.querySelector(".toggle-password .open.eye.repeat-password");
    const closeEyeRepeat = document.querySelector(".toggle-password .close.eye.repeat-password");

    togglePasswordClose.forEach(event => {
        event.addEventListener("click", () => {
            if (passwordInput.type === "password") {
                closeEye.style.display = "none";
                openEye.style.display = "block";
                passwordInput.type = "text";
            } else {
                closeEye.style.display = "block";
                openEye.style.display = "none";
                passwordInput.type = "password";
            }
        });
    });

    toggleRepeatPasswordClose.forEach(event => {
        event.addEventListener("click", () => {
            if (repeatPasswordInput.type === "password") {
                closeEyeRepeat.style.display = "none";
                openEyeRepeat.style.display = "block";
                repeatPasswordInput.type = "text";
            } else {
                closeEyeRepeat.style.display = "block";
                openEyeRepeat.style.display = "none";
                repeatPasswordInput.type = "password";
            }
        });
    });
});