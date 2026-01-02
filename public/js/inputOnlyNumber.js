/* addEventListener("DOMContentLoaded", () => {
    const inputCPF = document.querySelector("input#cpf");
    const inputCNPJ = document.querySelector("input#cnpj");
    const inputPhone = document.querySelector("input#phone");
    const inputLandlinePhone= document.querySelector("input#landlinePhone");
    const inputCEP = document.querySelector("input#cep");
    const inputNumber = document.querySelector("input#number");

    inputCPF.addEventListener("input", function() { this.value = this.value.replace(/[^0-9]/g,'') });
    inputCNPJ.addEventListener("input", function() { this.value = this.value.replace(/[^0-9]/g,'') });
    inputPhone.addEventListener("input", function() { this.value = this.value.replace(/[^0-9]/g,'') });
    inputLandlinePhone.addEventListener("input", function() { this.value = this.value.replace(/[^0-9]/g,'') });
    inputCEP.addEventListener("input", function() { this.value = this.value.replace(/[^0-9]/g,'') });
    inputNumber.addEventListener("input", function() { this.value = this.value.replace(/[^0-9]/g,'') });
}); */

document.addEventListener("DOMContentLoaded", () => {
    const inputs = [
        "cpf",
        "cnpj",
        "phone",
        "landlinePhone",
        "cep",
        "number"
    ];

    inputs.forEach(id => {
        const input = document.getElementById(id);
        if (input) {
            input.addEventListener("input", function () {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        }
    });
});