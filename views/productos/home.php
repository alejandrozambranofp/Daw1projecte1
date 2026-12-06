<style>
    .home-contenedor {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f9fafb;
        color: #111827;
    }

    /* 1. BANNER HERO */
    .home-hero {
        position: relative;
        width: 100%;
        max-height: 440px;
        overflow: hidden;
        background-color: #1a1205;
    }
    .home-hero img {
        width: 100%;
        height: 440px;
        object-fit: cover;
        display: block;
    }
    .home-hero-cta {
        position: absolute;
        bottom: 28px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
        justify-content: center;
    }
    .btn-hero-principal {
        background-color: #eab339;
        color: #111827;
        padding: 12px 26px;
        border-radius: 6px;
        font-weight: 800;
        font-size: 14px;
        text-decoration: none;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.35);
        transition: transform 0.2s, background-color 0.2s;
    }
    .btn-hero-principal:hover {
        background-color: #facc15;
        transform: translateY(-2px);
    }

    /* 2. SECCIÓN ACCESOS RÁPIDOS CON TUS ICONOS */
    .home-seccion {
        max-width: 1200px;
        margin: 0 auto;
        padding: 45px 20px;
    }
    .home-titulo-bloque {
        text-align: center;
        margin-bottom: 30px;
    }
    .home-titulo-bloque img.ornamento {
        height: 36px;
        margin-bottom: 8px;
    }
    .home-titulo-bloque h2 {
        font-size: 26px;
        font-weight: 800;
        margin: 0 0 6px 0;
        color: #111827;
    }
    .home-titulo-bloque p {
        font-size: 14px;
        color: #6b7280;
        margin: 0;
    }

    .grid-accesos {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    .card-acceso {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 24px 16px;
        text-align: center;
        text-decoration: none;
        color: #111827;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        transition: transform 0.2s, border-color 0.2s, box-shadow 0.2s;
    }
    .card-acceso:hover {
        transform: translateY(-4px);
        border-color: #eab339;
        box-shadow: 0 8px 18px rgba(234, 179, 57, 0.2);
    }
    .card-acceso img {
        width: 58px;
        height: 58px;
        object-fit: contain;
        margin-bottom: 12px;
    }
    .card-acceso h3 {
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 4px 0;
    }
    .card-acceso span {
        font-size: 12px;
        color: #6b7280;
    }

    /* 3. BLOQUE PROMOCIONAL ESPECIAL (Link + Gourmet Cheesy Meat) */
    .banner-especial-hyrule {
        background: linear-gradient(135deg, #1f1606 0%, #3d2c0b 100%);
        color: #ffffff;
        border-radius: 14px;
        padding: 35px 40px;
        display: grid;
        grid-template-columns: 1fr 1.3fr 1fr;
        align-items: center;
        gap: 25px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }
    .banner-especial-hyrule img.link-chef {
        max-height: 240px;
        width: 100%;
        object-fit: contain;
    }
    .banner-especial-hyrule img.plato-promo {
        max-height: 220px;
        width: 100%;
        object-fit: contain;
    }
    .banner-especial-centro {
        text-align: center;
    }
    .banner-especial-centro .etiqueta {
        display: inline-block;
        background: #eab339;
        color: #111827;
        font-size: 11px;
        font-weight: 800;
        padding: 4px 12px;
        border-radius: 20px;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .banner-especial-centro h2 {
        font-size: 26px;
        margin: 0 0 10px 0;
        color: #fef08a;
    }
    .banner-especial-centro p {
        font-size: 14px;
        line-height: 1.5;
        color: #e5e7eb;
        margin: 0 0 20px 0;
    }

    /* 4. PLATOS DESTACADOS DE LA CARTA */
    .grid-destacados {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }
    .card-plato-home {
        background: #ffffff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.07);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .card-plato-home img {
        width: 100%;
        height: 210px;
        object-fit: cover;
    }
    .card-plato-body {
        padding: 18px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }
    .card-plato-body h3 {
        font-size: 18px;
        margin: 0 0 8px 0;
    }
    .card-plato-body p {
        font-size: 13px;
        color: #6b7280;
        line-height: 1.4;
        margin: 0 0 16px 0;
        flex-grow: 1;
    }
    .card-plato-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #f3f4f6;
        padding-top: 12px;
    }
    .card-plato-precio {
        font-size: 17px;
        font-weight: 800;
        color: #111827;
    }
    .btn-pedir-home {
        background: #111827;
        color: #ffffff;
        padding: 8px 16px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: background-color 0.2s;
    }
    .btn-pedir-home:hover {
        background: #eab339;
        color: #111827;
    }

    /* 5. GALERÍA DE REGIONES DE HYRULE (imagenes-*.png / webp / avif) */
    .grid-regiones {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }
    .card-region {
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        height: 220px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    .card-region img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }
    .card-region:hover img {
        transform: scale(1.06);
    }
    .card-region-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.78) 0%, rgba(0, 0, 0, 0.1) 60%);
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 18px;
        color: #ffffff;
    }
    .card-region-overlay h3 {
        margin: 0 0 4px 0;
        font-size: 18px;
        color: #fde047;
    }
    .card-region-overlay p {
        margin: 0;
        font-size: 12px;
        color: #f3f4f6;
    }

    @media (max-width: 900px) {
        .grid-accesos { grid-template-columns: repeat(2, 1fr); }
        .banner-especial-hyrule { grid-template-columns: 1fr; text-align: center; }
        .grid-destacados, .grid-regiones { grid-template-columns: 1fr; }
    }
</style>

<div class="home-contenedor">

    <!-- 1. BANNER PRINCIPAL -->
    <section class="home-hero">
        <img src="imagenes/banner.png" alt="The Link's Recipe - La cocina de Hyrule">
        <div class="home-hero-cta">
            <a href="index.php?controller=producto&action=verCarta" class="btn-hero-principal">
                Explorar toda la carta
            </a>
        </div>
    </section>

    <!-- 2. ACCESOS RÁPIDOS DE LA POSADA -->
    <section class="home-seccion">
        <div class="home-titulo-bloque">
            <img src="imagenes/diseños-tipo1.png" alt="Emblema Hyrule" class="ornamento">
            <h2>¿Qué te apetece hoy, viajero?</h2>
            <p>Elige tu ruta gastronómica y personaliza cada receta con tus ingredientes favoritos</p>
        </div>

        <div class="grid-accesos">
            <a href="index.php?controller=producto&action=verCarta" class="card-acceso">
                <img src="imagenes/icono-menu.png" alt="Carta completa">
                <h3>Carta Completa</h3>
                <span>Todas las recetas disponibles</span>
            </a>

            <a href="index.php?controller=producto&action=verCarta&orden=precio_asc" class="card-acceso">
                <img src="imagenes/icono-oferta del dia.png" alt="Ofertas del día">
                <h3>Ofertas del Día</h3>
                <span>2ª unidad al 50% y cupones</span>
            </a>

            <a href="index.php?controller=producto&action=verCarta&categoria=5" class="card-acceso">
                <img src="imagenes/icono-especials.png" alt="Especiales">
                <h3>Especiales de Link</h3>
                <span>Platos únicos de temporada</span>
            </a>

            <a href="index.php?controller=producto&action=verCarta&orden=nombre_asc" class="card-acceso">
                <img src="imagenes/icono-mas comprado.png" alt="Más comprados">
                <h3>Los Más Pedidos</h3>
                <span>Favoritos de los aventureros</span>
            </a>
        </div>
    </section>

    <!-- 3. BLOQUE PROMOCIONAL DESTACADO -->
    <section class="home-seccion" style="padding-top: 0;">
        <div class="banner-especial-hyrule">
            <img src="imagenes/imagenes-link sujetando boul.png" alt="Link cocinando" class="link-chef">

            <div class="banner-especial-centro">
                <span class="etiqueta">⭐ Recomendación del Chef</span>
                <h2>Gourmet Cheesy Meat Bowl</h2>
                <p>
                    Carne tierna sellada a la parrilla sobre arroz caliente de Hyrule con queso fundido artesanal.
                    Recuerda: tienes <strong>envío gratuito</strong> en pedidos superiores a 20,00 €.
                </p>
                <a href="index.php?controller=producto&action=verCarta&busqueda=Cheesy" class="btn-hero-principal">
                    Pedir esta receta
                </a>
            </div>

            <img src="imagenes/imagenes-gourmet cheesy meat promocional.png" alt="Gourmet Cheesy Meat Bowl" class="plato-promo">
        </div>
    </section>

    <!-- 4. PLATOS DESTACADOS DESDE LA BASE DE DATOS -->
    <?php if (!empty($destacados)): ?>
        <section class="home-seccion">
            <div class="home-titulo-bloque">
                <h2>Recién salidos de la cacerola</h2>
                <p>Personaliza cada ingrediente antes de añadirlo a tu alforja</p>
            </div>

            <div class="grid-destacados">
                <?php foreach ($destacados as $plato): ?>
                    <article class="card-plato-home">
                        <img src="imagenes/<?= htmlspecialchars($plato->getImagen(), ENT_QUOTES, 'UTF-8') ?>"
                             alt="<?= htmlspecialchars($plato->getNombre(), ENT_QUOTES, 'UTF-8') ?>">
                        <div class="card-plato-body">
                            <h3><?= htmlspecialchars($plato->getNombre(), ENT_QUOTES, 'UTF-8') ?></h3>
                            <p><?= htmlspecialchars($plato->getDescripcion(), ENT_QUOTES, 'UTF-8') ?></p>
                            <div class="card-plato-footer">
                                <span class="card-plato-precio">
                                    <?= number_format((float)$plato->getPrecio(), 2, ',', '.') ?> €
                                </span>
                                <a href="index.php?controller=producto&action=show&id=<?= (int)$plato->getId() ?>" class="btn-pedir-home">
                                    Personalizar
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- 5. INSPIRACIÓN POR REGIONES DE HYRULE -->
    <section class="home-seccion" style="padding-top: 10px;">
        <div class="home-titulo-bloque">
            <h2>Sabores de cada rincón de Hyrule</h2>
            <p>Ingredientes frescos traídos directamente de nuestras aldeas asociadas</p>
        </div>

        <div class="grid-regiones">
            <div class="card-region">
                <img src="imagenes/imagenes-kakariko village.avif" alt="Aldea Kakariko">
                <div class="card-region-overlay">
                    <h3>Aldea Kakariko</h3>
                    <p>Calabazas rellenas, verduras de huerta y arroces tradicionales</p>
                </div>
            </div>

            <div class="card-region">
                <img src="imagenes/imagenes-gerudo valley.webp" alt="Valle Gerudo">
                <div class="card-region-overlay">
                    <h3>Valle Gerudo</h3>
                    <p>Carnes especiadas al fuego, currys intensos y filetes a la pimienta</p>
                </div>
            </div>

            <div class="card-region">
                <img src="imagenes/imagenes-lurelin village.png" alt="Aldea Onaona">
                <div class="card-region-overlay">
                    <h3>Aldea Onaona (Lurelin)</h3>
                    <p>Risottos de cangrejo, pasteles de pescado y marisco recién capturado</p>
                </div>
            </div>
        </div>
    </section>

</div>