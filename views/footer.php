<style>
    .site-footer {
        background-color: #ffffff;
        color: #111827;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        border-top: 1px solid #e5e7eb;
        margin-top: 50px;
    }

    /* Franja superior con selector de país/moneda */
    .footer-top-bar {
        border-bottom: 1px solid #e5e7eb;
        padding: 18px 0;
    }
    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 30px;
    }
    .footer-region-selector {
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        gap: 45px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        padding: 8px 14px;
        font-size: 13px;
        font-weight: 600;
        color: #111827;
        background-color: #ffffff;
    }
    .footer-region-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Cuerpo principal de 4 columnas */
    .footer-main {
        padding: 40px 0 45px 0;
    }
    .footer-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
    }
    .footer-col h4 {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #111827;
        margin: 0 0 16px 0;
    }
    .footer-col ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .footer-col li {
        margin-bottom: 10px;
    }
    .footer-col a {
        text-decoration: none;
        color: #374151;
        font-size: 13px;
        line-height: 1.4;
        transition: color 0.2s;
    }
    .footer-col a:hover {
        color: #eab339;
        text-decoration: underline;
    }

    /* Franja inferior legal y pagos */
    .footer-bottom {
        border-top: 1px solid #e5e7eb;
        padding: 22px 0 30px 0;
        font-size: 12px;
        color: #374151;
    }
    .footer-bottom-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 20px;
    }
    .footer-legal-links {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 6px;
    }
    .footer-legal-links a {
        color: #111827;
        text-decoration: none;
    }
    .footer-legal-links a:hover {
        text-decoration: underline;
    }
    .footer-pagos-social {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 10px;
    }
    .footer-pagos {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .badge-pago {
        border: 1px solid #d1d5db;
        border-radius: 5px;
        padding: 3px 9px;
        font-size: 11px;
        font-weight: 800;
        background: #ffffff;
        color: #111827;
        display: inline-flex;
        align-items: center;
        height: 22px;
    }
    .footer-social {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .social-icon {
        width: 22px;
        height: 22px;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }

    @media (max-width: 900px) {
        .footer-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .footer-pagos-social {
            align-items: flex-start;
        }
    }
    @media (max-width: 550px) {
        .footer-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<footer class="site-footer">

    <!-- COLUMNAS DE ENLACES -->
    <div class="footer-main">
        <div class="footer-container">
            <div class="footer-grid">
                
                <!-- Columna 1: PRODUCTOS -->
                <div class="footer-col">
                    <h4>Productos</h4>
                    <ul>
                        <li><a href="index.php?controller=producto&action=verCarta&busqueda=Pepper+steak">Pepper steak</a></li>
                        <li><a href="index.php?controller=producto&action=verCarta&busqueda=Fish+pie">Fish pie</a></li>
                        <li><a href="index.php?controller=producto&action=verCarta&busqueda=Meaty+rice+balls">Meaty rice balls</a></li>
                        <li><a href="index.php?controller=producto&action=verCarta&busqueda=Crab+risotto">Crab risotto</a></li>
                        <li><a href="index.php?controller=producto&action=verCarta">Últimas novedades</a></li>
                        <li><a href="index.php?controller=producto&action=verCarta&orden=precio_asc">Ofertas exclusivas</a></li>
                        <li><a href="index.php?controller=producto&action=verCarta&categoria=5">Recetas exclusivas</a></li>
                    </ul>
                </div>

                <!-- Columna 2: REGIONES -->
                <div class="footer-col">
                    <h4>Regiones</h4>
                    <ul>
                        <li><a href="index.php?controller=producto&action=verCarta">Hyrule</a></li>
                        <li><a href="index.php?controller=producto&action=verCarta">Zora’s Domain</a></li>
                        <li><a href="index.php?controller=producto&action=verCarta">Lurelin village</a></li>
                        <li><a href="index.php?controller=producto&action=verCarta">Gerudo Valley</a></li>
                        <li><a href="index.php?controller=producto&action=verCarta">Hateno village</a></li>
                        <li><a href="index.php?controller=producto&action=verCarta">Kakariko village</a></li>
                        <li><a href="index.php?controller=producto&action=verCarta">Hatelia village</a></li>
                        <li><a href="index.php?controller=producto&action=verCarta">Goron village</a></li>
                        <li><a href="index.php?controller=producto&action=verCarta">Orni village</a></li>
                        <li><a href="index.php?controller=producto&action=verCarta">Arkadia village</a></li>
                    </ul>
                </div>

                <!-- Columna 3: ATENCIÓN AL CLIENTE -->
                <div class="footer-col">
                    <h4>Atención al cliente</h4>
                    <ul>
                        <li><a href="index.php?controller=producto&action=index">Ayuda y preguntas frecuentes</a></li>
                        <li><a href="index.php?controller=producto&action=index">Contacto del fabricante e información de seguridad del producto</a></li>
                        <li><a href="index.php?controller=producto&action=index">Declaración de accesibilidad</a></li>
                        <li><a href="index.php?controller=producto&action=index">Eliminación del servicio</a></li>
                        <li><a href="index.php?controller=producto&action=index">Reglamento de Datos</a></li>
                    </ul>
                </div>

                <!-- Columna 4: ACERCA DE -->
                <div class="footer-col">
                    <h4>Acerca de</h4>
                    <ul>
                        <li><a href="index.php?controller=producto&action=index">The Link's Recipe Store</a></li>
                        <li><a href="index.php?controller=usuario&action=perfil">Mi Cuenta</a></li>
                        <li><a href="index.php?controller=producto&action=verCarta">Carta Completa</a></li>
                        <li><a href="index.php?controller=producto&action=index">Empleo en la Posada</a></li>
                    </ul>
                </div>

            </div>
        </div>
    </div>

    <!-- PIE LEGAL, MÉTODOS DE PAGO Y REDES -->
    <div class="footer-bottom">
        <div class="footer-container">
            <div class="footer-bottom-row">
                <div>
                    <div class="footer-legal-links">
                        <span>© 2026 The Link's Recipe</span>
                        <a href="#">Términos y condiciones</a>
                        <a href="#">Privacidad y cookies</a>
                    </div>
                    <div>
                        <a href="#" style="color: #111827; text-decoration: none;">Información de la empresa</a>
                    </div>
                </div>

                <div class="footer-pagos-social">
                    <div class="footer-pagos">
                        <span style="font-weight: 600; margin-right: 4px;">Paga de forma segura con</span>
                        <span class="badge-pago" style="color: #1a1f71;">VISA</span>
                        <span class="badge-pago" style="color: #eb001b;">Mastercard</span>
                        <span class="badge-pago"> Pay</span>
                        <span class="badge-pago" style="color: #003087;">PayPal</span>
                        <span class="badge-pago">G Pay</span>
                    </div>

                    <div class="footer-social">
                        <a href="#" class="social-icon" style="background: #e1306c;" title="Instagram">IG</a>
                        <a href="#" class="social-icon" style="background: #1877f2;" title="Facebook">f</a>
                        <a href="#" class="social-icon" style="background: #ff0000;" title="YouTube">▶</a>
                        <a href="#" class="social-icon" style="background: #9146ff;" title="Twitch">Tw</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
</body>
</html>