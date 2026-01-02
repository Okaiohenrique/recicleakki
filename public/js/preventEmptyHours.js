addEventListener("DOMContentLoaded", () => {
    const formCooperative = document.querySelector(".form.sign-up form");

    formCooperative.addEventListener("submit", submitEvent => {
        const days = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
        let openDayComplete = false;
        let incompleteOpenDay = false;

        for(const day of days) {
            const closedCheckBox = document.getElementById(`${day}-closed`).checked;
            const openTimeInput = document.getElementById(`${day}-open`);
            const closeTimeInput = document.getElementById(`${day}-close`);
            const openTime = openTimeInput.value;
            const closeTime = closeTimeInput.value;

            if(!closedCheckBox) {
                if (openTime && closeTime) {
                    openDayComplete = true;
                } else {
                    incompleteOpenDay = true;
                }
            }
        }

        if(!openDayComplete) {
            submitEvent.preventDefault();
            alert("A cooperativa precisa funcionar em pelo menos um dia da semana.");
        } else if(incompleteOpenDay) {
            submitEvent.preventDefault();
            alert("Preencha corretamente os horários de todos os dias abertos (abertura e fechamento).");
        }
    });
});