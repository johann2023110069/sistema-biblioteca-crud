document.addEventListener("DOMContentLoaded", function () {

    const formulario = document.querySelector("form");

    if (formulario) {
        formulario.addEventListener("submit", function (e) {

            const titulo = document.querySelector("input[name='titulo']").value.trim();
            const autor = document.querySelector("input[name='autor']").value.trim();
            const anio = document.querySelector("input[name='anio']").value;

            if (titulo.length < 3) {
                alert("El título debe tener al menos 3 caracteres.");
                e.preventDefault();
                return;
            }

            if (autor === "") {
                alert("El autor no puede estar vacío.");
                e.preventDefault();
                return;
            }

            if (anio <= 0 || anio > new Date().getFullYear()) {
                alert("Ingrese un año válido.");
                e.preventDefault();
                return;
            }

        });
    }

});