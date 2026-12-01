// Clase Ingrediente: sirve para convertir los datos sueltos que vienen en JSON de PHP en objetos ordenados
class Ingrediente {
    constructor(data) {
        this.id = Number(data.id);
        this.nombre = data.nombre;
        this.precio_extra = Number(data.precio_extra);
        // Pasamos el 1 o 0 de MySQL a booleano (true/false) para trabajar más cómodo en JS
        this.activo = Number(data.activo ?? 1) === 1;
    }

    // Método propio de la clase que devuelve el HTML de su fila <tr> listo para meter en la tabla
    renderFilaHTML() {
        const badge = this.activo
            ? `<span class="badge-active">Activo</span>`
            : `<span class="badge-inactive">Inactivo</span>`;
        const textoToggle = this.activo ? "⏸️ Desactivar" : "▶️ Activar";

        return `
            <tr>
                <td>#${this.id}</td>
                <td><strong>${this.nombre}</strong></td>
                <td class="price-cell">+${this.precio_extra.toFixed(2)} €</td>
                <td>${badge}</td>
                <td class="acciones-cell">
                    <button class="btn-sm btn-edit" onclick="prepararEdicionIngrediente(${this.id})">✏️ Editar</button>
                    <button class="btn-sm btn-toggle" onclick="cambiarEstadoIngrediente(${this.id}, ${this.activo ? 0 : 1})">${textoToggle}</button>
                    <button class="btn-sm btn-danger" onclick="eliminarIngrediente(${this.id})">🗑️</button>
                </td>
            </tr>
        `;
    }
}

// Guardamos aquí los ingredientes cargados para buscarlos rápido al pulsar "Editar" sin repetir consultas
let listaIngredientesCache = [];

document.addEventListener("DOMContentLoaded", () => {
    const formIngrediente = document.getElementById("form-ingrediente");
    if (!formIngrediente) return;

    // Submit Ingredientes (POST para crear / PUT para editar) sin recargar la página
    formIngrediente.addEventListener("submit", async (e) => {
        e.preventDefault();

        const id = document.getElementById("ing-id").value;
        const nombre = document.getElementById("ing-nombre").value;
        const precio_extra = document.getElementById("ing-precio").value;
        const mensajeDiv = document.getElementById("mensaje-api-ing");

        // Si el input oculto 'ing-id' tiene valor, estamos editando (PUT); si está vacío, creando (POST)
        const esEdicion = id !== "";
        const url = esEdicion
            ? "index.php?controller=admin&action=api&function=editarIngrediente"
            : "index.php?controller=admin&action=api&function=crearIngrediente";
        const metodo = esEdicion ? "PUT" : "POST";

        try {
            const respuesta = await fetch(url, {
                method: metodo,
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ id, nombre, precio_extra })
            });

            const resultado = await respuesta.json();

            if (resultado.success) {
                mensajeDiv.style.color = "#7ee0a8";
                mensajeDiv.textContent = "✅ " + resultado.mensaje;
                resetFormIngrediente();
                cargarIngredientes();
            } else {
                mensajeDiv.style.color = "#f1948a";
                mensajeDiv.textContent = "❌ " + resultado.mensaje;
            }
        } catch (error) {
            console.error("Error al guardar ingrediente:", error);
        }
    });
});

// Pide todos los ingredientes a la API (GET) y crea una instancia 'new Ingrediente' por cada fila
async function cargarIngredientes() {
    const tbody = document.getElementById("tabla-ingredientes");
    if (!tbody) return;

    try {
        const respuesta = await fetch("index.php?controller=admin&action=api&function=ingredientes");
        const datos = await respuesta.json();

        // Con .map() transformamos cada registro del JSON en un objeto real de la clase Ingrediente
        listaIngredientesCache = datos.map((item) => new Ingrediente(item));

        tbody.innerHTML = "";
        listaIngredientesCache.forEach((ing) => {
            tbody.innerHTML += ing.renderFilaHTML();
        });
    } catch (error) {
        console.error("Error cargando ingredientes:", error);
        tbody.innerHTML = `<tr><td colspan="5">Error al conectar con la API</td></tr>`;
    }
}

// Rellena el formulario con los datos del ingrediente elegido para editarlo
function prepararEdicionIngrediente(id) {
    const ing = listaIngredientesCache.find((item) => item.id === Number(id));
    if (!ing) return;

    document.getElementById("ing-id").value = ing.id;
    document.getElementById("ing-nombre").value = ing.nombre;
    document.getElementById("ing-precio").value = ing.precio_extra;

    document.getElementById("titulo-form-ingrediente").textContent = `✏️ Editando Ingrediente #${ing.id}`;
    document.getElementById("btn-submit-ing").textContent = "Actualizar Ingrediente";
    document.getElementById("btn-cancel-ing").style.display = "block";
    document.getElementById("mensaje-api-ing").textContent = "";
}

// Devuelve el formulario a su estado inicial (modo crear)
function resetFormIngrediente() {
    document.getElementById("form-ingrediente").reset();
    document.getElementById("ing-id").value = "";
    document.getElementById("titulo-form-ingrediente").textContent = "🌿 Añadir Ingrediente";
    document.getElementById("btn-submit-ing").textContent = "Guardar Ingrediente";
    document.getElementById("btn-cancel-ing").style.display = "none";
}

// Activa o desactiva un ingrediente usando PATCH (modificación parcial de un solo campo)
async function cambiarEstadoIngrediente(id, nuevoEstado) {
    try {
        const respuesta = await fetch("index.php?controller=admin&action=api&function=cambiarEstadoIngrediente", {
            method: "PATCH",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: id, activo: nuevoEstado })
        });

        const resultado = await respuesta.json();
        if (resultado.success) cargarIngredientes();
    } catch (error) {
        console.error("Error al cambiar estado del ingrediente:", error);
    }
}

// Borra definitivamente el ingrediente en MySQL usando DELETE
async function eliminarIngrediente(id) {
    if (!confirm("¿Seguro que quieres eliminar definitivamente este ingrediente de la base de datos?")) return;

    try {
        const respuesta = await fetch("index.php?controller=admin&action=api&function=eliminarIngrediente", {
            method: "DELETE",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: id })
        });

        const resultado = await respuesta.json();
        if (resultado.success) {
            cargarIngredientes();
        } else {
            alert(resultado.mensaje);
        }
    } catch (error) {
        console.error("Error al eliminar ingrediente:", error);
    }
}