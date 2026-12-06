<section style="max-width: 1000px; margin: 35px auto; padding: 0 20px;">
    
    <!-- Cabecera de perfil y edición de datos -->
    <div style="background: #fff; border: 1px solid #e6d8b5; border-left: 6px solid #eab339; border-radius: 8px; padding: 24px; margin-bottom: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 18px;">
            
            <div class="barra-volver" style="max-width: 1200px; margin: 12px auto 0; padding: 0 20px;">
                <button type="button" id="btn-volver-carta" style="background: #fff; border: 1px solid #ccc; padding: 6px 14px; border-radius: 4px; cursor: pointer; font-size: 13px; color: #333;">
                    ← Volver a la carta
                </button>
            </div>

            <div>
                <h1 style="margin: 0 0 6px 0; color: #3a2b0c; font-size: 1.6rem;">
                    🛡️ Bitácora del Aventurero: <?= htmlspecialchars($usuario['nombre']) ?>
                </h1>
                <p style="margin: 0; color: #666; font-size: 0.95rem;">
                    <strong>Correo:</strong> <?= htmlspecialchars($usuario['email']) ?> &nbsp;|&nbsp;
                    <strong>Rango:</strong> <?= htmlspecialchars(ucfirst($usuario['rol'])) ?>
                </p>
            </div>

            <div style="display: flex; gap: 10px;">
                <?php if (($usuario['rol'] ?? '') === 'admin'): ?>
                    <a href="index.php?controller=admin&action=index" style="background: #eab339; color: #3a2b0c; text-decoration: none; padding: 10px 16px; border-radius: 6px; font-weight: 700; font-size: 0.9rem;">
                        ⚙️ Panel Admin
                    </a>
                <?php endif; ?>
                <a href="index.php?controller=producto&action=verCarta" style="background: #2f5d3a; color: #fff; text-decoration: none; padding: 10px 16px; border-radius: 6px; font-weight: 700; font-size: 0.9rem;">
                    🍲 Seguir pidiendo
                </a>
                <a href="index.php?controller=usuario&action=logout" style="background: #a93226; color: #fff; text-decoration: none; padding: 10px 16px; border-radius: 6px; font-weight: 700; font-size: 0.9rem;">
                    Cerrar sesión
                </a>
            </div>
        </div>

        <?php if (!empty($mensaje)): ?>
            <div style="background: #eafaf1; color: #1e8449; border: 1px solid #a9dfbf; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; font-weight: 600;">
                ✅ <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div style="background: #fdedec; color: #922b21; border: 1px solid #f5b7b1; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; font-weight: 600;">
                ⚠️ <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- Formulario para editar nombre y correo -->
        <form method="POST" action="index.php?controller=usuario&action=perfil" style="border-top: 1px solid #eee; padding-top: 16px; display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end;">
            <div style="flex: 1; min-width: 200px;">
                <label for="nombre" style="display: block; font-size: 0.85rem; font-weight: 700; color: #3a2b0c; margin-bottom: 4px;">Nombre de usuario</label>
                <input type="text" id="nombre" name="nombre" required value="<?= htmlspecialchars($usuario['nombre']) ?>" style="width: 100%; padding: 9px 12px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;">
            </div>
            <div style="flex: 1; min-width: 220px;">
                <label for="email" style="display: block; font-size: 0.85rem; font-weight: 700; color: #3a2b0c; margin-bottom: 4px;">Correo electrónico</label>
                <input type="email" id="email" name="email" required value="<?= htmlspecialchars($usuario['email']) ?>" style="width: 100%; padding: 9px 12px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;">
            </div>
            <button type="submit" style="background: #eab339; color: #3a2b0c; border: none; padding: 10px 18px; border-radius: 6px; font-weight: 700; cursor: pointer;">
                💾 Guardar cambios
            </button>
        </form>
    </div>

    <!-- Historial de pedidos -->
    <h2 style="color: #3a2b0c; margin-bottom: 16px; font-size: 1.3rem;">
        📜 Mis Pedidos en la Posada (<?= count($pedidos) ?>)
    </h2>

    <?php if (empty($pedidos)): ?>
        <div style="background: #fff; border: 1px dashed #ccc; border-radius: 8px; padding: 40px 20px; text-align: center; color: #666;">
            <p style="font-size: 1.1rem; margin-bottom: 15px;">Todavía no has realizado ningún pedido en <strong>The Link's Recipe</strong>.</p>
            <a href="index.php?controller=producto&action=verCarta" style="background: #eab339; color: #3a2b0c; text-decoration: none; padding: 10px 20px; border-radius: 6px; font-weight: 700;">
                Explorar la Carta
            </a>
        </div>
    <?php else: ?>
        <div style="display: flex; flex-direction: column; gap: 18px;">
            <?php foreach ($pedidos as $ped): ?>
                <?php
                    $codigo = "HYR-" . str_pad((string)$ped['id'], 4, "0", STR_PAD_LEFT);
                    $estado = $ped['estado'] ?? 'pendiente';
                    $coloresEstado = [
                        'pendiente'  => ['bg' => '#fef5e7', 'txt' => '#b9770e'],
                        'preparando' => ['bg' => '#ebf5fb', 'txt' => '#21618c'],
                        'entregado'  => ['bg' => '#eafaf1', 'txt' => '#1e8449'],
                        'cancelado'  => ['bg' => '#fdedec', 'txt' => '#922b21']
                    ];
                    $badge = $coloresEstado[$estado] ?? ['bg' => '#f2f3f4', 'txt' => '#555'];
                ?>
                <article style="background: #fff; border: 1px solid #e5e5e5; border-radius: 8px; padding: 20px; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 12px; margin-bottom: 14px; flex-wrap: wrap; gap: 10px;">
                        <div>
                            <strong style="font-size: 1.05rem; color: #3a2b0c;">Pedido <?= $codigo ?></strong>
                            <span style="color: #888; font-size: 0.85rem; margin-left: 10px;">📅 <?= htmlspecialchars($ped['fecha_pedido']) ?></span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <span style="background: <?= $badge['bg'] ?>; color: <?= $badge['txt'] ?>; padding: 4px 12px; border-radius: 20px; font-size: 0.82rem; font-weight: 700;">
                                <?= ucfirst($estado) ?>
                            </span>
                            <strong style="font-size: 1.1rem; color: #1e8449;">
                                <?= number_format((float)$ped['total'], 2) ?> €
                            </strong>
                        </div>
                    </div>

                    <!-- Platos del pedido -->
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <?php foreach ($ped['detalles'] as $det): ?>
                            <div style="background: #fafafa; padding: 10px 14px; border-radius: 6px;">
                                <div style="display: flex; justify-content: space-between; font-weight: 600; color: #222;">
                                    <span><?= (int)$det['cantidad'] ?>x <?= htmlspecialchars($det['nombre_producto']) ?></span>
                                    <span><?= number_format((float)$det['subtotal'], 2) ?> €</span>
                                </div>

                                <?php if (!empty($det['ingredientes'])): ?>
                                    <ul style="margin: 6px 0 0 18px; padding: 0; font-size: 0.85rem; color: #555;">
                                        <?php foreach ($det['ingredientes'] as $ing): ?>
                                            <li>
                                                <?= htmlspecialchars($ing['nombre_ingrediente']) ?> — <em><?= htmlspecialchars($ing['accion']) ?></em>
                                                <?php if ((float)$ing['precio_extra'] > 0): ?>
                                                    <span style="color: #1e8449; font-weight: 600;">(+<?= number_format((float)$ing['precio_extra'], 2) ?> €)</span>
                                                <?php endif; ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<script src="js/carta.js"></script>