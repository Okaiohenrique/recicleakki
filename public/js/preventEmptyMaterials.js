document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("form");

    form.addEventListener("submit", formSubmit => {
        const checkboxes = document.querySelectorAll('input[name="materials[]"]');
        const atLeastOneChecked = Array.from(checkboxes).some(checkbox => checkbox.checked);

        if (!atLeastOneChecked) {
            formSubmit.preventDefault();
            alert("Selecione pelo menos um tipo de resíduo antes de enviar o formulário!");
        }
    });
});