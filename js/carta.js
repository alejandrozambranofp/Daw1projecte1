document.addEventListener("DOMContentLoaded", () => {
    //Botón volver a la carta (funciona en carrito, detalle de plato, etc.)
    const btnVolver = document.getElementById("btn-volver-carta");
    if (btnVolver) {
        btnVolver.addEventListener("click", () => {
            const filtrosGuardados = sessionStorage.getItem("carta_filtros_activos");
            if (filtrosGuardados) {
                window.location.href = "index.php?controller=producto&action=verCarta&" + filtrosGuardados;
            } else {
                window.location.href = "index.php?controller=producto&action=verCarta";
            }
        });
    }

    //Lógica exclusiva de la vista de la Carta
    const formFiltros = document.getElementById("form-filtros-carta");
    if (!formFiltros) return;

    const paramsURL = new URLSearchParams(window.location.search);
    const tieneFiltrosEnURL =
        paramsURL.has("orden") ||
        paramsURL.has("busqueda") ||
        paramsURL.has("categoria") ||
        paramsURL.has("precio_max");

    //Si entramos a la carta limpia (por ejemplo desde el menú), recuperamos los filtros
    if (!tieneFiltrosEnURL) {
        const filtrosGuardados = sessionStorage.getItem("carta_filtros_activos");
        if (filtrosGuardados) {
            window.location.replace("index.php?controller=producto&action=verCarta&" + filtrosGuardados);
            return;
        }
    }

    //Al pulsar APLICAR Y VER, guardamos los filtros en sessionStorage
    formFiltros.addEventListener("submit", () => {
        const datos = new FormData(formFiltros);
        const query = new URLSearchParams();

        for (const [clave, valor] of datos.entries()) {
            if (clave !== "controller" && clave !== "action" && valor !== "" && valor !== "0") {
                query.append(clave, valor);
            }
        }

        if (query.toString()) {
            sessionStorage.setItem("carta_filtros_activos", query.toString());
        } else {
            sessionStorage.removeItem("carta_filtros_activos");
        }
    });

    //Al pulsar Limpiar filtros o Ver toda la carta, borramos el sessionStorage
    document.querySelectorAll(".btn-limpiar-carta").forEach(enlace => {
        enlace.addEventListener("click", () => {
            sessionStorage.removeItem("carta_filtros_activos");
        });
    });
});