// =========================================================================
// BLOQUE DE FUNCIONES PARA PEDIDOS (GET, PATCH, DELETE + FILTER/MAP/REDUCE)
// =========================================================================
let pedidosCache = [];

async function cargarPedidos() {
    const tbody = document.getElementById("tabla-pedidos");
    if (!tbody) return;

    try {
        const respuesta = await fetch("index.php?controller=admin&action=api&function=pedidos");
        pedidosCache = await respuesta.json();

        renderizarPedidos();

    } catch (error) {
        console.error("Error cargando pedidos:", error);
        tbody.innerHTML = `<tr><td colspan="7">Error al conectar con la API de pedidos</td></tr>`;
    }
}

function normalizarTexto(texto) {
    return (texto || "")
        .toLowerCase()
        .trim()
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "");
}

function renderizarPedidos() {
    const inputBusqueda = document.getElementById("buscador-pedidos");
    const selectEstado = document.getElementById("filtro-estado-pedidos");
    const contador = document.getElementById("contador-pedidos");
    const tbody = document.getElementById("tabla-pedidos");
    if (!tbody) return;

    // Guardar filtros activos en sessionStorage
    if (inputBusqueda) sessionStorage.setItem("admin_pedidos_busqueda", inputBusqueda.value);
    if (selectEstado) sessionStorage.setItem("admin_pedidos_estado", selectEstado.value);

    if (!pedidosCache.length) {
        tbody.innerHTML = `<tr><td colspan="7">Todavía no hay pedidos registrados en la posada.</td></tr>`;
        if (contador) contador.textContent = "Mostrando 0 de 0 pedidos";
        return;
    }

    const textoBuscado = inputBusqueda ? normalizarTexto(inputBusqueda.value).replace(/^#/, "") : "";
    const estadoBuscado = selectEstado ? normalizarTexto(selectEstado.value) : "";

    // 1. FILTER: Filtrar pedidos en memoria según texto y estado
    const pedidosFiltrados = pedidosCache.filter((ped) => {
        const codigoPedido = normalizarTexto("HYR-" + String(ped.id).padStart(4, "0"));
        const idPed = normalizarTexto(String(ped.id));
        const nombre = normalizarTexto(ped.usuario_nombre);
        const email = normalizarTexto(ped.usuario_email);
        const estado = normalizarTexto(ped.estado);

        const coincideTexto = textoBuscado === "" ||
            idPed.includes(textoBuscado) ||
            codigoPedido.includes(textoBuscado) ||
            nombre.includes(textoBuscado) ||
            email.includes(textoBuscado);

        const coincideEstado = estadoBuscado === "" || estado === estadoBuscado;

        return coincideTexto && coincideEstado;
    });

    // 2. REDUCE: Calcular el importe total de los pedidos filtrados
    const importeTotalFiltrado = pedidosFiltrados.reduce(
        (acumulado, ped) => acumulado + Number(ped.total || 0),
        0
    );

    if (contador) {
        contador.textContent = `Mostrando ${pedidosFiltrados.length} de ${pedidosCache.length} pedidos (Total filtrado: ${importeTotalFiltrado.toFixed(2)} €)`;
    }

    if (!pedidosFiltrados.length) {
        tbody.innerHTML = `
            <tr id="fila-sin-resultados">
                <td colspan="7" style="text-align:center; padding:16px; color:#b8c2b9;">
                    No hay pedidos que coincidan con los filtros aplicados.
                </td>
            </tr>`;
        return;
    }

    // 3. MAP: Transformar cada pedido filtrado en su fila HTML <tr>
    const estados = ["pendiente", "preparando", "entregado", "cancelado"];

    tbody.innerHTML = pedidosFiltrados.map((ped) => {
        const codigoPedido = "HYR-" + String(ped.id).padStart(4, "0");
        const clienteInfo = ped.usuario_nombre
            ? `<strong>${ped.usuario_nombre}</strong><br><small style="color:#b8c2b9;">${ped.usuario_email}</small>`
            : `Usuario #${ped.usuario_id}`;

        const detallesHTML = (ped.detalles && ped.detalles.length > 0)
            ? ped.detalles.map((det) => {
                const ingredientesHTML = (det.ingredientes && det.ingredientes.length > 0)
                    ? `<ul class="pedido-ingredientes-list">${det.ingredientes.map((ing) => {
                        const extraTxt = Number(ing.precio_extra) > 0
                            ? ` <span style="color:#7ee0a8;">(+${Number(ing.precio_extra).toFixed(2)} €)</span>`
                            : "";
                        return `<li>${ing.nombre_ingrediente} — <em>${ing.accion}</em>${extraTxt}</li>`;
                    }).join("")}</ul>`
                    : "";

                return `
                    <div class="pedido-plato">
                        <strong>${det.cantidad}x ${det.nombre_producto}</strong>
                        <span style="float:right; color:#e6c27a;">${Number(det.subtotal).toFixed(2)} €</span>
                        ${ingredientesHTML}
                    </div>
                `;
            }).join("")
            : `<small>Sin líneas registradas</small>`;

        const opcionesEstado = estados.map((est) =>
            `<option value="${est}" ${ped.estado === est ? "selected" : ""}>${est.charAt(0).toUpperCase() + est.slice(1)}</option>`
        ).join("");

        return `
            <tr class="fila-pedido" data-id="${ped.id}">
                <td><strong>${codigoPedido}</strong></td>
                <td>${clienteInfo}</td>
                <td style="white-space:nowrap; font-size:0.85rem;">${ped.fecha_pedido}</td>
                <td style="min-width:260px;">${detallesHTML}</td>
                <td class="price-cell">${Number(ped.total).toFixed(2)} €</td>
                <td>
                    <select class="select-estado-pedido" onchange="cambiarEstadoPedido(${ped.id}, this.value)">
                        ${opcionesEstado}
                    </select>
                </td>
                <td class="acciones-cell">
                    <button class="btn-sm btn-danger" onclick="eliminarPedido(${ped.id})" title="Eliminar pedido">🗑️</button>
                </td>
            </tr>
        `;
    }).join("");
}

async function cambiarEstadoPedido(id, nuevoEstado) {
    const mensajeDiv = document.getElementById("mensaje-api-pedido");
    try {
        const respuesta = await fetch("index.php?controller=admin&action=api&function=cambiarEstadoPedido", {
            method: "PATCH",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id, estado: nuevoEstado })
        });
        const resultado = await respuesta.json();
        mensajeDiv.style.color = resultado.success ? "#7ee0a8" : "#f1948a";
        mensajeDiv.textContent = (resultado.success ? "✅ " : "❌ ") + resultado.mensaje;

        // Actualizar también en la caché local para que los filtros mantengan el nuevo estado
        if (resultado.success) {
            const pedido = pedidosCache.find((p) => Number(p.id) === Number(id));
            if (pedido) pedido.estado = nuevoEstado;
        }
    } catch (error) {
        console.error("Error cambiando estado del pedido:", error);
    }
}

async function eliminarPedido(id) {
    if (!confirm(`¿Seguro que quieres eliminar el pedido #${id} y todos sus platos asociados?`)) return;

    const mensajeDiv = document.getElementById("mensaje-api-pedido");
    try {
        const respuesta = await fetch("index.php?controller=admin&action=api&function=eliminarPedido", {
            method: "DELETE",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id })
        });
        const resultado = await respuesta.json();
        mensajeDiv.style.color = resultado.success ? "#7ee0a8" : "#f1948a";
        mensajeDiv.textContent = (resultado.success ? "✅ " : "❌ ") + resultado.mensaje;
        if (resultado.success) cargarPedidos();
    } catch (error) {
        console.error("Error eliminando pedido:", error);
    }
}

document.addEventListener("DOMContentLoaded", () => {
    const inputBusqueda = document.getElementById("buscador-pedidos");
    const selectEstado = document.getElementById("filtro-estado-pedidos");
    const btnLimpiar = document.getElementById("btn-limpiar-pedidos");

    if (inputBusqueda && sessionStorage.getItem("admin_pedidos_busqueda")) {
        inputBusqueda.value = sessionStorage.getItem("admin_pedidos_busqueda");
    }
    if (selectEstado && sessionStorage.getItem("admin_pedidos_estado")) {
        selectEstado.value = sessionStorage.getItem("admin_pedidos_estado");
    }

    if (inputBusqueda) inputBusqueda.addEventListener("input", renderizarPedidos);
    if (selectEstado) selectEstado.addEventListener("change", renderizarPedidos);
    if (btnLimpiar) {
        btnLimpiar.addEventListener("click", () => {
            if (inputBusqueda) inputBusqueda.value = "";
            if (selectEstado) selectEstado.value = "";
            sessionStorage.removeItem("admin_pedidos_busqueda");
            sessionStorage.removeItem("admin_pedidos_estado");
            renderizarPedidos();
        });
    }
});