addEventListener("DOMContentLoaded", () => {
    const cepInput = document.querySelector(".form-container .address .field.cep-field #cep");
    const streetInput = document.querySelector(".form-container .address .field.street-field #street");
    const complementInput = document.querySelector(".form-container .address .field.complement-field #complement");
    const hoodInput = document.querySelector(".form-container .address .field.hood-field #hood");
    const cityInput = document.querySelector(".form-container .address .field.city-field #city");
    const stateSelect = document.querySelector(".form-container .address .field.state-field #state");
    const spinnerLoader = document.querySelector(".field.cep-field .spinner-container .spinner");
    const cepNotFound = document.querySelector(".form-container .address .field.cep-field p")

    cepInput.addEventListener("input", fetchCep);

    async function fetchCep(event) {
        const cep = event.target.value;

        spinnerLoader.style.display = "inline-block";

        if (cep.length <= 0 || cep.length > 8) {
            spinnerLoader.style.display = "none";
        }

        if (cep.length < 8) {
            cepNotFound.style.display = "none"
            streetInput.value = "";
            complementInput.value = "";
            hoodInput.value = "";
            cityInput.value = "";
            stateSelect.value = "";
        }

        if (cep.length === 8) {
            try {
                const response = await fetch(`https://viacep.com.br/ws/${cep}/json/`);
                const data = await response.json();

                if (data.erro) {
                    cepNotFound.style.display = "block";
                } else {
                    cepNotFound.style.display = "none";
                }

                streetInput.value = data.logradouro || "";
                complementInput.value = data.complemento || "";
                hoodInput.value = data.bairro || "";
                cityInput.value = data.localidade || "";
                stateSelect.value = data.uf || "";
            } catch (err) {
                console.log("Ocorreu um erro: ", err);
            } finally {
                spinnerLoader.style.display = "none";
            }
        }
    }
});