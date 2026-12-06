document.addEventListener("DOMContentLoaded", () => {
    const TASAS = {
        EUR: { factor: 1, simbolo: "€", posicion: "despues" },
        USD: { factor: 1.08, simbolo: "$", posicion: "antes" },
        GBP: { factor: 0.85, simbolo: "£", posicion: "antes" }
    };

    const selectMoneda = document.getElementById("select-moneda");
    if (!selectMoneda) return;

    // Recuperamos la moneda guardada en localStorage (por defecto EUR)
    const monedaGuardada = localStorage.getItem("moneda_carrito") || "EUR";
    selectMoneda.value = TASAS[monedaGuardada] ? monedaGuardada : "EUR";

    function formatearPrecio(euros, codigoMoneda) {
        const config = TASAS[codigoMoneda] || TASAS.EUR;
        const convertido = (euros * config.factor).toFixed(2).replace(".", ",");

        return config.posicion === "antes"
            ? `${config.simbolo}${convertido}`
            : `${convertido} ${config.simbolo}`;
    }

    function actualizarPrecios(codigoMoneda) {
        document.querySelectorAll(".precio-convertible").forEach((el) => {
            const euros = parseFloat(el.dataset.eur);
            if (!isNaN(euros)) {
                el.textContent = formatearPrecio(euros, codigoMoneda);
            }
        });
    }

    // 1. Aplicamos la moneda guardada nada más cargar la página
    actualizarPrecios(selectMoneda.value);

    // 2. Cuando el usuario cambia el desplegable, guardamos en localStorage y recalculamos
    selectMoneda.addEventListener("change", () => {
        const nuevaMoneda = selectMoneda.value;
        localStorage.setItem("moneda_carrito", nuevaMoneda);
        actualizarPrecios(nuevaMoneda);
    });
});