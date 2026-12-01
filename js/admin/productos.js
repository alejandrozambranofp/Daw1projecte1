// Clase Producto: representa cada plato de la carta en el panel de administración
class Producto {
    constructor(data) {
        this.id = Number(data.id);
        this.categoria_id = Number(data.categoria_id);
        this.nombre = data.nombre;
        this.descripcion = data.descripcion || "";
        this.precio = Number(data.precio);
        this.imagen = data.imagen || "default.png";
        this.activo = Number(data.activo ?? 1) === 1;
    }

    // Traduce el número de categoría de la base de datos a su nombre legible en la tabla
    getNombreCategoria() {
        const categorias = {
            1: "Carnes",
            2: "Bebida",
            3: "Arroces",
            4: "Empanados",
            5: "Especiales"
        };
        return categorias[this.categoria_id] || "Otros";
    }

    // Devuelve la fila HTML completa de este producto para pintarla en la tabla
    renderFilaHTML() {
        const badge = this.activo
            ? `<span class="badge-active">Activo</span>`
            : `<span class="badge-inactive">Inactivo</span>`;
        const textoToggle = this.activo ? "⏸️ Desactivar" : "▶️ Activar";

        return `
            <tr>
                <td>#${this.id}</td>
                <td>${this.getNombreCategoria()}</td>
                <td><strong>${this.nombre}</strong></td>
                <td class="price-cell">${this.precio.toFixed(2)} €</td>
                <td>${badge}</td>
                <td class="acciones-cell">
                    <button class="btn-sm btn-edit" onclick="prepararEdicionProducto(${this.id})">✏️ Editar</button>
                    <button class="btn-sm btn-toggle" onclick="cambiarEstadoProducto(${this.id}, ${this.activo ? 0 : 1})">${textoToggle}</button>
                    <button class="btn-sm btn-danger" onclick="eliminarProducto(${this.id})">🗑️</button>
                </td>
            </tr>
        `;
    }
}

// Guardamos aquí los productos descargados para cargar sus datos al pulsar "Editar"
let listaProductosCache = [];

document.addEventListener("DOMContentLoaded", () => {
    const formProducto = document.getElementById("form-producto");
    if (!formProducto) return;

    // Submit Productos: envía los datos por fetch usando POST (crear) o PUT (editar)
    formProducto.addEventListener("submit", async (e) => {
        e.preventDefault();

        const id = document.getElementById("prod-id").value;
        const categoria_id = document.getElementById("prod-categoria").value;
        const nombre = document.getElementById("prod-nombre").value;
        const descripcion = document.getElementById("prod-descripcion").value;
        const precio = document.getElementById("prod-precio").value;
        const imagen = document.getElementById("prod-imagen").value;
        const activo = document.getElementById("prod-activo").value;
        const mensajeDiv = document.getElementById("mensaje-api-prod");

        const esEdicion = id !== "";
        const url = esEdicion
            ? "index.php?controller=admin&action=api&function=editarProducto"
            : "index.php?controller=admin&action=api&function=crearProducto";
        const metodo = esEdicion ? "PUT" : "POST";

        try {
            const respuesta = await fetch(url, {
                method: metodo,
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ id, categoria_id, nombre, descripcion, precio, imagen, activo })
            });

            const resultado = await respuesta.json();

            if (resultado.success) {
                mensajeDiv.style.color = "#7ee0a8";
                mensajeDiv.textContent = "✅ " + resultado.mensaje;
                resetFormProducto();
                cargarProductos();
            } else {
                mensajeDiv.style.color = "#f1948a";
                mensajeDiv.textContent = "❌ " + resultado.mensaje;
            }
        } catch (error) {
            console.error("Error al guardar producto:", error);
        }
    });
});

// Descarga la lista de productos por GET y crea una instancia 'new Producto' por cada fila
async function cargarProductos() {
    const tbody = document.getElementById("tabla-productos");
    if (!tbody) return;

    try {
        const respuesta = await fetch("index.php?controller=admin&action=api&function=productos");
        const datos = await respuesta.json();

        listaProductosCache = datos.map((item) => new Producto(item));

        tbody.innerHTML = "";
        listaProductosCache.forEach((prod) => {
            tbody.innerHTML += prod.renderFilaHTML();
        });
    } catch (error) {
        console.error("Error cargando productos:", error);
        tbody.innerHTML = `<tr><td colspan="6">Error al conectar con la API</td></tr>`;
    }
}

// Rellena el formulario con los datos del producto seleccionado para editarlo
function prepararEdicionProducto(id) {
    const prod = listaProductosCache.find((item) => item.id === Number(id));
    if (!prod) return;

    document.getElementById("prod-id").value = prod.id;
    document.getElementById("prod-categoria").value = prod.categoria_id;
    document.getElementById("prod-nombre").value = prod.nombre;
    document.getElementById("prod-descripcion").value = prod.descripcion;
    document.getElementById("prod-precio").value = prod.precio;
    document.getElementById("prod-imagen").value = prod.imagen;
    document.getElementById("prod-activo").value = prod.activo ? 1 : 0;

    document.getElementById("titulo-form-producto").textContent = `✏️ Editando Producto #${prod.id}`;
    document.getElementById("btn-submit-prod").textContent = "Actualizar Producto";
    document.getElementById("btn-cancel-prod").style.display = "block";
    document.getElementById("mensaje-api-prod").textContent = "";
}

// Limpia el formulario y lo devuelve al modo "Añadir Producto"
function resetFormProducto() {
    document.getElementById("form-producto").reset();
    document.getElementById("prod-id").value = "";
    document.getElementById("prod-activo").value = "1";
    document.getElementById("titulo-form-producto").textContent = "🍲 Añadir Producto";
    document.getElementById("btn-submit-prod").textContent = "Guardar Producto";
    document.getElementById("btn-cancel-prod").style.display = "none";
}

// Activa o desactiva un producto mediante petición PATCH
async function cambiarEstadoProducto(id, nuevoEstado) {
    try {
        const respuesta = await fetch("index.php?controller=admin&action=api&function=cambiarEstadoProducto", {
            method: "PATCH",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: id, activo: nuevoEstado })
        });

        const resultado = await respuesta.json();
        if (resultado.success) {
            cargarProductos();
        } else {
            alert(resultado.mensaje);
        }
    } catch (error) {
        console.error("Error al cambiar estado del producto:", error);
    }
}

// Elimina el producto de la base de datos mediante petición DELETE
async function eliminarProducto(id) {
    if (!confirm("¿Seguro que quieres eliminar definitivamente este producto de la base de datos?")) return;

    try {
        const respuesta = await fetch("index.php?controller=admin&action=api&function=eliminarProducto", {
            method: "DELETE",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: id })
        });

        const resultado = await respuesta.json();
        if (resultado.success) {
            cargarProductos();
        } else {
            alert(resultado.mensaje);
        }
    } catch (error) {
        console.error("Error al eliminar producto:", error);
    }
}