addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("main.form.sign-up form");
    const password = document.querySelector('.form.sign-up form #password');
    const repeatPassword = document.querySelector('.form.sign-up form #repeat-password');

    form.addEventListener("submit", formSubmit => {
        const passwordValue = password.value.trim();
        const repeatPasswordValue = repeatPassword.value.trim();

        if (passwordValue === "" || repeatPasswordValue === "") {
            formSubmit.preventDefault();
            alert("Os campos de senha não podem estar vazios ou conter apenas espaços!");
        } else if (passwordValue !== repeatPasswordValue) {
            formSubmit.preventDefault();
            alert("As senhas não coincidem. Por favor, as verifique!");
        }
    });
});