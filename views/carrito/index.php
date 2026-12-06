<style>
    .carrito-contenedor {
        max-width: 900px;
        margin: 2rem auto;
        padding: 0 1rem;
    }

    .carrito-cabecera-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        border-bottom: 2px solid #d8af1d;
        padding-bottom: 0.5rem;
        margin-bottom: 1rem;
    }

    .carrito-titulo {
        font-size: 1.8rem;
        color: #111827;
        margin: 0;
    }

    .select-moneda {
        background: #ffffff;
        border: 2px solid #d8af1d;
        border-radius: 8px;
        padding: 0.45rem 0.85rem;
        font-size: 0.9rem;
        font-weight: 700;
        color: #111827;
        cursor: pointer;
        outline: none;
    }

    .select-moneda:focus {
        background: #fef9e7;
    }

    .banner-promos-info {
        background: #fef9e7;
        border: 1px solid #f7dc6f;
        border-left: 5px solid #d8af1d;
        padding: 0.85rem 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        font-size: 0.9rem;
        color: #5c4308;
    }

    .carrito-tabla {
        width: 100%;
        border-collapse: collapse;
        background: #ffffff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .carrito-tabla th {
        background-color: #111827;
        color: #ffffff;
        text-align: left;
        padding: 1rem;
        font-size: 0.9rem;
        text-transform: uppercase;
    }

    .carrito-tabla td {
        padding: 1rem;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: middle;
    }

    .carrito-producto-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .carrito-producto-info img {
        width: 65px;
        height: 65px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
    }

    .carrito-ingredientes-lista {
        margin: 0.35rem 0 0 0;
        padding-left: 1.1rem;
        font-size: 0.85rem;
        color: #4b5563;
    }

    .btn-quitar {
        display: inline-block;
        padding: 0.45rem 0.8rem;
        background-color: #fee2e2;
        color: #b91c1c;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.85rem;
        transition: background-color 0.2s;
    }

    .btn-quitar:hover {
        background-color: #fecaca;
    }

    .carrito-resumen {
        margin-top: 1.5rem;
        background: #ffffff;
        padding: 1.5rem;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: flex-end;
        gap: 1.5rem;
    }

    .desglose-precios {
        min-width: 280px;
        font-size: 0.95rem;
        color: #374151;
    }

    .desglose-fila {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.4rem;
    }

    .desglose-promo {
        color: #15803d;
        font-weight: 600;
        font-size: 0.88rem;
    }

    .carrito-total-texto {
        font-size: 1.4rem;
        font-weight: 700;
        color: #111827;
        border-top: 2px solid #e5e7eb;
        padding-top: 0.6rem;
        margin-top: 0.6rem;
        display: flex;
        justify-content: space-between;
    }

    .carrito-botones {
        display: flex;
        gap: 0.8rem;
        flex-wrap: wrap;
    }

    .btn-secundario {
        padding: 0.7rem 1.2rem;
        background-color: #f3f4f6;
        color: #111827;
        text-decoration: none;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.95rem;
    }

    .btn-secundario:hover {
        background-color: #e5e7eb;
    }

    .btn-vaciar {
        padding: 0.7rem 1.2rem;
        background-color: #ef4444;
        color: #ffffff;
        text-decoration: none;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.95rem;
    }

    .btn-vaciar:hover {
        background-color: #dc2626;
    }

    .btn-confirmar {
        padding: 0.7rem 1.5rem;
        background-color: #000000;
        color: #ffffff;
        text-decoration: none;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: background-color 0.2s;
    }

    .btn-confirmar:hover {
        background-color: #d8af1d;
        color: #000000;
    }

    .carrito-vacio {
        text-align: center;
        padding: 3rem 2rem;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
</style>

<div class="barra-volver" style="max-width: 1200px; margin: 12px auto 0; padding: 0 20px;">
    <button type="button" id="btn-volver-carta" style="background: #fff; border: 1px solid #ccc; padding: 6px 14px; border-radius: 4px; cursor: pointer; font-size: 13px; color: #333;">
        ← Volver a la carta
    </button>
</div>

<div class="carrito-contenedor">
    <div class="carrito-cabecera-flex">
        <h1 class="carrito-titulo">Tu Alforja de Pedido</h1>
        <div>
            <label for="select-moneda" style="font-size: 0.85rem; font-weight: 600; color: #4b5563; margin-right: 6px;">Moneda:</label>
            <select id="select-moneda" class="select-moneda">
                <option value="EUR">🇪🇺 Euros (€)</option>
                <option value="USD">🇺🇸 Dólares ($)</option>
                <option value="GBP">🇬🇧 Libras (£)</option>
            </select>
        </div>
    </div>

    <div class="banner-promos-info">
        🔥 <strong>Promociones activas en la Posada:</strong>
        2ª unidad al <strong>50% de descuento</strong> en platos iguales ·
        Envío <strong>GRATIS</strong> en pedidos desde 20,00 € ·
        Cupones: <code>HYRULE10</code> (-10%) o <code>TRIFORCE5</code> (-5 € desde 12 €).
    </div>

    <?php if (isset($_GET['cupon_ok'])): ?>
        <div style="background: #dcfce7; color: #166534; padding: 0.75rem 1rem; border-radius: 6px; margin-bottom: 1rem; font-weight: 600;">
            ✅ Cupón aplicado correctamente a tu pedido.
        </div>
    <?php elseif (isset($_GET['cupon_err'])): ?>
        <div style="background: #fee2e2; color: #991b1b; padding: 0.75rem 1rem; border-radius: 6px; margin-bottom: 1rem; font-weight: 600;">
            ⚠️ El código introducido no es válido. Prueba con HYRULE10 o TRIFORCE5.
        </div>
    <?php endif; ?>

    <?php $carrito = $_SESSION['carrito'] ?? []; ?>

    <?php if (!empty($carrito)): ?>
        <table class="carrito-tabla">
            <thead>
                <tr>
                    <th>Plato y personalización</th>
                    <th>Precio</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($carrito as $indice => $item): ?>
                    <?php $subtotalLinea = $item['precio_unitario'] * $item['cantidad']; ?>
                    <tr>
                        <td>
                            <div class="carrito-producto-info">
                                <img src="imagenes/<?= htmlspecialchars($item['imagen'], ENT_QUOTES, 'UTF-8') ?>" 
                                     alt="<?= htmlspecialchars($item['nombre'], ENT_QUOTES, 'UTF-8') ?>">
                                <div>
                                    <strong><?= htmlspecialchars($item['nombre'], ENT_QUOTES, 'UTF-8') ?></strong>

                                    <?php if (!empty($item['ingredientes'])): ?>
                                        <ul class="carrito-ingredientes-lista">
                                            <?php foreach ($item['ingredientes'] as $ing): ?>
                                                <li>
                                                    <?= htmlspecialchars($ing['nombre'], ENT_QUOTES, 'UTF-8') ?> 
                                                    (x<?= (int) $ing['cantidad'] ?>)
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php else: ?>
                                        <p style="margin: 0.3rem 0 0 0; font-size: 0.85rem; color: #6b7280;">Sin ingredientes seleccionados</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>

                        <td>
                            <strong class="precio-convertible" data-eur="<?= $subtotalLinea ?>">
                                <?= number_format($subtotalLinea, 2, ',', '.') ?> €
                            </strong>
                        </td>

                        <td>
                            <a href="?controller=carrito&action=remove&index=<?= $indice ?>" class="btn-quitar">Quitar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="carrito-resumen">
            <div>
                <!-- Formulario de cupón promocional -->
                <form method="POST" action="index.php?controller=carrito&action=aplicarCupon" style="display: flex; gap: 0.5rem; margin-bottom: 1rem;">
                    <input 
                        type="text" 
                        name="cupon" 
                        placeholder="Código promocional..." 
                        value="<?= htmlspecialchars($resumen['cupon_codigo'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        style="padding: 0.5rem 0.75rem; border: 1px solid #d1d5db; border-radius: 6px; text-transform: uppercase;"
                    >
                    <button type="submit" style="background: #eab339; color: #111827; border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 700; cursor: pointer;">
                        Aplicar
                    </button>
                </form>

                <!-- Desglose económico -->
                <div class="desglose-precios">
                    <div class="desglose-fila">
                        <span>Subtotal platos:</span>
                        <span class="precio-convertible" data-eur="<?= $resumen['subtotal'] ?>">
                            <?= number_format($resumen['subtotal'], 2, ',', '.') ?> €
                        </span>
                    </div>

                    <?php if (!empty($resumen['promos'])): ?>
                        <?php foreach ($resumen['promos'] as $promoTexto): ?>
                            <div class="desglose-fila desglose-promo">
                                <span>🎉 <?= htmlspecialchars($promoTexto, ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <div class="desglose-fila">
                        <span>Gastos de envío:</span>
                        <span>
                            <?php if ($resumen['envio'] > 0): ?>
                                <span class="precio-convertible" data-eur="<?= $resumen['envio'] ?>">
                                    <?= number_format($resumen['envio'], 2, ',', '.') ?> €
                                </span>
                            <?php else: ?>
                                <strong style="color:#15803d;">GRATIS</strong>
                            <?php endif; ?>
                        </span>
                    </div>

                    <div class="carrito-total-texto">
                        <span>Total a pagar:</span>
                        <span class="precio-convertible" data-eur="<?= $resumen['total'] ?>">
                            <?= number_format($resumen['total'], 2, ',', '.') ?> €
                        </span>
                    </div>
                </div>
            </div>

            <div class="carrito-botones">
                <a href="?controller=producto&action=verCarta" class="btn-secundario">Seguir pidiendo</a>
                <a href="?controller=carrito&action=deleteAll" class="btn-vaciar">Vaciar alforja</a>
                <a href="?controller=carrito&action=confirmar" class="btn-confirmar">Confirmar pedido</a>
            </div>
        </div>

    <?php else: ?>
        <div class="carrito-vacio">
            <h2>Tu alforja está vacía</h2>
            <p>Aún no has añadido ningún manjar de la posada a tu pedido.</p>
            <br>
            <a href="?controller=producto" class="btn-confirmar">Ir a la carta</a>
        </div>
    <?php endif; ?>
</div>

<script src="js/carta.js"></script>
<script src="js/moneda.js"></script>