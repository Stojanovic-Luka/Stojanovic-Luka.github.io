document.addEventListener("DOMContentLoaded", () => {
    const btnSblocca = document.getElementById("btn-sblocca");
    const btnSalva = document.getElementById("btn-salva");
    const formRiepilogo = document.getElementById("form-riepilogo");

    if (btnSblocca && formRiepilogo) {
        btnSblocca.addEventListener("click", () => {
            
            const inputs = formRiepilogo.querySelectorAll('input');
            inputs.forEach(input => {
                input.removeAttribute('readonly');
            });

            const selectSesso = formRiepilogo.querySelector('#sesso');
            if (selectSesso) {
                selectSesso.removeAttribute('disabled');
            }

            if (btnSalva) {
                btnSalva.style.display = "block";
            }

            btnSblocca.style.display = "none";
            const avvisoErrore = document.querySelector(".avviso-errore");
            if (avvisoErrore) {
                avvisoErrore.style.display = "none";
            }
        });
    }
});
