// Clase Usuario: convierte cada usuario que llega del JSON de PHP en un objeto ordenado
class Usuario {
    constructor(data) {
        this.id = Number(data.id);
        this.nombre = data.nombre;
        this.email = data.email;
        this.rol = data.rol;
        // Pasamos el 1 o 0 de MySQL a booleano (true/false) para trabajar más cómodo en JS
        this.activo = Number(data.activo ?? 1) === 1;
    }

    // Método propio de la clase que devuelve la fila <tr> HTML lista para pintar en la tabla
    renderFilaHTML() {
        const badge = this.activo
            ? `<span class="badge-active">Activo</span>`
            : `<span class="badge-inactive">Bloqueado</span>`;
        const textoToggle = this.activo ? "⏸️ Bloquear" : "▶️ Activar";
        const rolBadge = this.rol === "admin" ? "👑 Admin" : "🧝 Usuario";

        return `
            <tr>
                <td>#${this.id}</td>
                <td><strong>${this.nombre}</strong></td>
                <td>${this.email}</td>
                <td>${rolBadge}</td>
                <td>${badge}</td>
                <td class="acciones-cell">
                    <button class="btn-sm btn-edit" onclick="prepararEdicionUsuario(${this.id})">✏️ Editar</button>
                    <button class="btn-sm btn-toggle" onclick="cambiarEstadoUsuario(${this.id}, ${this.activo ? 0 : 1})">${textoToggle}</button>
                    <button class="btn-sm btn-danger" onclick="eliminarUsuario(${this.id})">🗑️</button>
                </td>
            </tr>
        `;
    }
}

// Guardamos aquí los usuarios cargados para rellenar el formulario al pulsar "Editar" sin repetir consultas
let listaUsuariosCache = [];

document.addEventListener("DOMContentLoaded", () => {
    const formUsuario = document.getElementById("form-usuario");
    if (!formUsuario) return;

    // Submit Usuarios: envía los datos con fetch usando POST (crear) o PUT (editar) sin recargar
    formUsuario.addEventListener("submit", async (e) => {
        e.preventDefault();

        const id = document.getElementById("usuario-id").value;
        const nombre = document.getElementById("usuario-nombre").value;
        const email = document.getElementById("usuario-email").value;
        const password = document.getElementById("usuario-contrasena").value;
        const rol = document.getElementById("usuario-rol").value;
        const activo = document.getElementById("usuario-activo").value;
        const mensajeDiv = document.getElementById("mensaje-api-usuario");

        // Si el input oculto 'usuario-id' tiene valor, estamos editando (PUT); si está vacío, creando (POST)
        const esEdicion = id !== "";
        const url = esEdicion
            ? "index.php?controller=admin&action=api&function=editarUsuario"
            : "index.php?controller=admin&action=api&function=crearUsuario";
        const metodo = esEdicion ? "PUT" : "POST";

        try {
            const respuesta = await fetch(url, {
                method: metodo,
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ id, nombre, email, password, rol, activo })
            });

            const resultado = await respuesta.json();

            if (resultado.success) {
                mensajeDiv.style.color = "#7ee0a8";
                mensajeDiv.textContent = "✅ " + resultado.mensaje;
                resetFormUsuario();
                cargarUsuarios();
            } else {
                mensajeDiv.style.color = "#f1948a";
                mensajeDiv.textContent = "❌ " + resultado.mensaje;
            }
        } catch (error) {
            console.error("Error al guardar usuario:", error);
        }
    });
});

// Pide todos los usuarios a la API (GET) y crea una instancia 'new Usuario' por cada fila
async function cargarUsuarios() {
    const tbody = document.getElementById("tabla-usuarios");
    if (!tbody) return;

    try {
        const respuesta = await fetch("index.php?controller=admin&action=api&function=usuarios");
        const datos = await respuesta.json();

        // Con .map() transformamos cada registro del JSON en un objeto real de la clase Usuario
        listaUsuariosCache = datos.map((item) => new Usuario(item));

        tbody.innerHTML = "";
        listaUsuariosCache.forEach((usr) => {
            tbody.innerHTML += usr.renderFilaHTML();
        });
    } catch (error) {
        console.error("Error cargando usuarios:", error);
        tbody.innerHTML = `<tr><td colspan="6">Error al conectar con la API</td></tr>`;
    }
}

// Carga los datos del usuario elegido en el formulario para editarlo
function prepararEdicionUsuario(id) {
    const usr = listaUsuariosCache.find((item) => item.id === Number(id));
    if (!usr) return;

    document.getElementById("usuario-id").value = usr.id;
    document.getElementById("usuario-nombre").value = usr.nombre;
    document.getElementById("usuario-email").value = usr.email;
    document.getElementById("usuario-rol").value = usr.rol;
    document.getElementById("usuario-activo").value = usr.activo ? 1 : 0;

    // Al editar, la contraseña deja de ser obligatoria por si solo queremos cambiar nombre o rol
    const inputPass = document.getElementById("usuario-contrasena");
    inputPass.value = "";
    inputPass.required = false;

    document.getElementById("titulo-form-usuario").textContent = `✏️ Editando Usuario #${usr.id}`;
    document.getElementById("btn-submit-usuario").textContent = "Actualizar Usuario";
    document.getElementById("btn-cancel-usuario").style.display = "block";
    document.getElementById("mensaje-api-usuario").textContent = "";
}

// Limpia el formulario y vuelve a exigir contraseña para crear usuarios nuevos
function resetFormUsuario() {
    document.getElementById("form-usuario").reset();
    document.getElementById("usuario-id").value = "";
    document.getElementById("usuario-activo").value = "1";
    document.getElementById("usuario-contrasena").required = true;
    document.getElementById("titulo-form-usuario").textContent = "👤 Añadir Usuario";
    document.getElementById("btn-submit-usuario").textContent = "Guardar Usuario";
    document.getElementById("btn-cancel-usuario").style.display = "none";
}

// Bloquea o activa el acceso de un usuario mediante PATCH (modificación parcial de un campo)
async function cambiarEstadoUsuario(id, nuevoEstado) {
    try {
        const respuesta = await fetch("index.php?controller=admin&action=api&function=cambiarEstadoUsuario", {
            method: "PATCH",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: id, activo: nuevoEstado })
        });

        const resultado = await respuesta.json();
        if (resultado.success) {
            cargarUsuarios();
        } else {
            alert(resultado.mensaje);
        }
    } catch (error) {
        console.error("Error al cambiar estado del usuario:", error);
    }
}

// Elimina definitivamente el usuario en MySQL mediante DELETE
async function eliminarUsuario(id) {
    if (!confirm("¿Seguro que quieres eliminar definitivamente este usuario de la base de datos?")) return;

    try {
        const respuesta = await fetch("index.php?controller=admin&action=api&function=eliminarUsuario", {
            method: "DELETE",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: id })
        });

        const resultado = await respuesta.json();
        if (resultado.success) {
            cargarUsuarios();
        } else {
            alert(resultado.mensaje);
        }
    } catch (error) {
        console.error("Error al eliminar usuario:", error);
    }
}