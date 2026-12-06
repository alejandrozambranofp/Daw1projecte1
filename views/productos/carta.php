<style>
    /* Reset local y estilos generales */
    .contenedor-principal {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f7f7f7;
        color: #333;
        padding: 20px;
    }

    /* Breadcrumbs y Cabecera */
    .breadcrumbs {
        font-size: 12px;
        color: #777;
        margin-bottom: 15px;
    }
    
    .cabecera-carta {
        background: #fff;
        padding: 25px 30px;
        border-radius: 4px;
        margin-bottom: 30px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .cabecera-carta h1 {
        margin: 0 0 10px 0;
        font-size: 28px;
        font-weight: 800;
    }
    .cabecera-carta p {
        margin: 0;
        color: #555;
        font-size: 14px;
    }

    /* Layout Principal (Sidebar + Grid) */
    .layout-catalogo {
        display: flex;
        gap: 25px;
    }

    /* Sidebar de Filtros */
    .sidebar-filtros {
        width: 240px;
        flex-shrink: 0;
    }
    .sidebar-filtros .conteo-resultados {
        font-size: 13px;
        font-weight: bold;
        margin-bottom: 10px;
    }
    .sidebar-filtros h3 {
        font-size: 14px;
        margin-bottom: 15px;
    }
    .campo-filtro {
        margin-bottom: 12px;
    }
    .campo-filtro select, 
    .campo-filtro input[type="text"] {
        width: 100%;
        padding: 8px 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 13px;
        background-color: #fff;
        box-sizing: border-box;
    }
    .btn-aplicar-filtro {
        width: 100%;
        background-color: #eab339;
        border: none;
        color: #fff;
        padding: 10px;
        font-weight: bold;
        border-radius: 4px;
        cursor: pointer;
        font-size: 12px;
        transition: background-color 0.2s;
    }
    .btn-aplicar-filtro:hover {
        background-color: #d8a228;
    }

    /* Grid de Productos */
    .grid-productos {
        flex-grow: 1;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    /* Tarjeta Banner Promocional */
    .tarjeta-banner-promo {
        background-color: #eab339;
        color: #fff;
        border-radius: 6px;
        padding: 25px 20px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        box-shadow: 0 2px 5px rgba(0,0,0,0.08);
    }
    .tarjeta-banner-promo h2 {
        font-size: 22px;
        line-height: 1.2;
        margin-bottom: 15px;
    }
    .tarjeta-banner-promo p {
        font-size: 13px;
        line-height: 1.4;
        opacity: 0.9;
    }

    /* Tarjeta de Producto */
    .tarjeta-producto {
        background: #fff;
        border-radius: 6px;
        overflow: hidden;
        box-shadow: 0 2px 5px rgba(0,0,0,0.08);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .imagen-wrapper {
        position: relative;
        width: 100%;
        background-color: #eee;
    }
    .imagen-wrapper img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        display: block;
    }
    .badge-nuevo {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: #000;
        color: #fff;
        font-size: 10px;
        text-align: center;
        padding: 3px 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .info-producto {
        padding: 15px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .categoria-tag {
        font-size: 10px;
        color: #888;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .titulo-producto {
        font-size: 16px;
        font-weight: bold;
        margin: 0 0 10px 0;
    }
    .label-ingredientes {
        font-size: 9px;
        font-weight: bold;
        color: #999;
        margin-bottom: 3px;
    }
    .descripcion-producto {
        font-size: 10px;
        color: #555;
        text-transform: uppercase;
        line-height: 1.3;
        margin-bottom: 15px;
        flex-grow: 1;
    }
    .footer-tarjeta {
        border-top: 1px solid #eee;
        padding-top: 10px;
    }
    .uds-info {
        font-size: 10px;
        color: #aaa;
    }
    .precio-info {
        font-size: 12px;
        font-weight: bold;
        color: #111;
    }

    .tarjeta-acciones {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-top: auto;
        padding-top: 0.65rem;
    }

    .btn-ver {
        flex: 1;
        display: inline-block;
        padding: 0.5rem 0.75rem;
        font-size: 0.85rem;
        font-weight: 600;
        color: #ffffff;
        background-color: #000000;
        border-radius: 6px;
        text-decoration: none;
        text-align: center; 
        transition: background-color 0.2s ease, transform 0.1s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .btn-ver:hover {
        background-color: #333333;
        transform: translateY(-1px);
    }

    .form-anadir-rapido {
        flex: 1;
        margin: 0;
    }

    .btn-anadir-rapido {
        width: 100%;
        padding: 0.5rem 0.75rem;
        font-size: 0.85rem;
        font-weight: 700;
        color: #111827;
        background-color: #eab339;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        text-align: center;
        transition: background-color 0.2s ease, transform 0.1s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .btn-anadir-rapido:hover {
        background-color: #d8a228;
        transform: translateY(-1px);
    }
</style>

<div class="contenedor-principal">
    
    <!-- Breadcrumbs -->
    <div class="breadcrumbs">
        Inicio / Menú / Ver todos los productos
    </div>

    <!-- Cabecera Informativa -->
    <div class="cabecera-carta">
        <h1>Ver todos los productos de The Link's Recipe</h1>
        <p>Explora todo el catálogo de recetas de Link recreadas en la vida real. ¡Disfruta de envío gratuito para pedidos de más de 20,00 €!</p>
    </div>

    <div class="layout-catalogo">

        <!-- Sidebar de Filtros Funcional en PHP (GET) -->
        <aside class="sidebar-filtros">
            <div class="conteo-resultados">
                <?= count($productos) ?> Resultados
            </div>
            <h3>Filtrar y ordenar</h3>

            <form id="form-filtros-carta" method="GET" action="index.php">
                <input type="hidden" name="controller" value="producto">
                <input type="hidden" name="action" value="verCarta">

                <!-- Ordenar -->
                <div class="campo-filtro">
                    <select name="orden">
                        <option value="">Orden por defecto</option>
                        <option value="precio_asc" <?= (($_GET['orden'] ?? '') === 'precio_asc') ? 'selected' : '' ?>>Precio: menor a mayor</option>
                        <option value="precio_desc" <?= (($_GET['orden'] ?? '') === 'precio_desc') ? 'selected' : '' ?>>Precio: mayor a menor</option>
                        <option value="nombre_asc" <?= (($_GET['orden'] ?? '') === 'nombre_asc') ? 'selected' : '' ?>>Nombre: A - Z</option>
                    </select>
                </div>

                <!-- Búsqueda por texto -->
                <div class="campo-filtro">
                    <input 
                        type="text" 
                        name="busqueda" 
                        placeholder="Buscar receta o ingrediente..." 
                        value="<?= htmlspecialchars($_GET['busqueda'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    >
                </div>

                <!-- Filtro por Categoría -->
                <div class="campo-filtro">
                    <select name="categoria">
                        <option value="0">Todas las categorías</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= (int)$cat['id'] ?>" <?= ((int)($_GET['categoria'] ?? 0) === (int)$cat['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['nombre'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Filtro por Precio Máximo -->
                <div class="campo-filtro">
                    <select name="precio_max">
                        <option value="0">Cualquier precio</option>
                        <option value="9" <?= ((float)($_GET['precio_max'] ?? 0) == 9) ? 'selected' : '' ?>>Hasta 9,00 €</option>
                        <option value="12" <?= ((float)($_GET['precio_max'] ?? 0) == 12) ? 'selected' : '' ?>>Hasta 12,00 €</option>
                        <option value="15" <?= ((float)($_GET['precio_max'] ?? 0) == 15) ? 'selected' : '' ?>>Hasta 15,00 €</option>
                    </select>
                </div>

                <button class="btn-aplicar-filtro" type="submit">APLICAR Y VER</button>

                <?php if (!empty($_GET['busqueda']) || !empty($_GET['categoria']) || !empty($_GET['precio_max']) || !empty($_GET['orden'])): ?>
                    <a href="index.php?controller=producto&action=verCarta" class="btn-limpiar-carta" style="display: block; text-align: center; margin-top: 10px; font-size: 12px; color: #666; text-decoration: underline;">
                        Limpiar filtros
                    </a>
                <?php endif; ?>
            </form>
        </aside>

        <!-- Rejilla de Productos -->
        <main class="grid-productos">

            <?php if (empty($productos)): ?>
                <div style="grid-column: 1 / -1; background: #fff; padding: 30px; border-radius: 6px; text-align: center; color: #666;">
                    <p style="margin-bottom: 12px;">No hay recetas que coincidan con esos filtros.</p>
                    <a href="index.php?controller=producto&action=verCarta" class="btn-ver btn-limpiar-carta">Ver toda la carta</a>
                </div>
            <?php else: ?>

                <?php 
                $contador = 0;
                foreach ($productos as $producto): 
                    $contador++;
                ?>
                    
                    <!-- Tarjeta Promocional en la posición 2 del Grid -->
                    <?php if ($contador === 2): ?>
                        <div class="tarjeta-banner-promo">
                            <h2>¡Descubre el sabor de las recetas de Link!</h2>
                            <p>¡Disfruta de el sabor real de cada una de las recetas que prepara Link en el juego!</p>
                        </div>
                    <?php endif; ?>

                    <!-- Tarjeta de Producto Dinámica -->
                    <div class="tarjeta-producto">
                        <div class="imagen-wrapper">
                            <img src="imagenes/<?= htmlspecialchars($producto->getImagen(), ENT_QUOTES, 'UTF-8') ?>" 
                                 alt="<?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?>">
                            <div class="badge-nuevo">NUEVO</div>
                        </div>

                        <div class="info-producto">
                            <span class="categoria-tag"><?= htmlspecialchars(get_class($producto), ENT_QUOTES, 'UTF-8') ?></span>
                            <h3 class="titulo-producto"><?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?></h3>
                            
                            <div class="label-ingredientes">INGREDIENTES:</div>
                            <div class="descripcion-producto">
                                <?= htmlspecialchars($producto->getDescripcion(), ENT_QUOTES, 'UTF-8') ?>
                            </div>

                            <div class="footer-tarjeta">
                                <div class="uds-info">1 UDS</div>
                                <div class="precio-info">
                                    <?= number_format((float)$producto->getPrecio(), 2, ',', '.') ?>€ <span style="font-size: 9px; font-weight: normal; color: #777;">(IVA INCLUIDO)</span>
                                </div>
                                <div class="tarjeta-acciones">
                                    <a href="?controller=producto&action=show&id=<?= (int) $producto->getId() ?>" class="btn-ver">
                                        Personalizar
                                    </a>
                                    <form method="POST" action="index.php?controller=carrito&action=add" class="form-anadir-rapido">
                                        <input type="hidden" name="id_producto" value="<?= (int) $producto->getId() ?>">
                                        <input type="hidden" name="cantidad" value="1">
                                        <button type="submit" class="btn-anadir-rapido">Añadir</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </main>
    </div>
</div>

<script src="js/carta.js"></script>