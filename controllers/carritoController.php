<?php
require_once "models/ProductoDAO.php";
require_once "models/IngredienteDAO.php";
require_once "models/PedidoDAO.php";

class carritoController
{
    /**
     * Motor centralizado de cálculo del carrito:
     * - Calcula el subtotal bruto
     * - Aplica oferta 2ª unidad al 50% en productos repetidos
     * - Aplica cupón promocional si hay uno activo en sesión (HYRULE10 / TRIFORCE5)
     * - Calcula gastos de envío (gratis a partir de 20,00 €)
     */
    private function calcularResumenCarrito($carrito)
    {
        $subtotal = 0.0;
        $agrupadoPorProducto = [];

        foreach ($carrito as $item) {
            $lineaTotal = (float) $item['precio_unitario'] * (int) $item['cantidad'];
            $subtotal += $lineaTotal;

            $prodId = (int) $item['id_producto'];
            if (!isset($agrupadoPorProducto[$prodId])) {
                $agrupadoPorProducto[$prodId] = [
                    'nombre'   => $item['nombre'],
                    'unidades' => 0,
                    'precios'  => []
                ];
            }

            for ($i = 0; $i < (int) $item['cantidad']; $i++) {
                $agrupadoPorProducto[$prodId]['unidades']++;
                $agrupadoPorProducto[$prodId]['precios'][] = (float) $item['precio_unitario'];
            }
        }

        // 1. Oferta: 2ª unidad al 50% en cada pareja de platos iguales
        $descuento2x50 = 0.0;
        $promosAplicadas = [];

        foreach ($agrupadoPorProducto as $datosProd) {
            if ($datosProd['unidades'] >= 2) {
                // Ordenamos de menor a mayor precio para descontar la unidad más barata de cada pareja
                sort($datosProd['precios']);
                $parejas = intdiv($datosProd['unidades'], 2);

                $ahorroProducto = 0.0;
                for ($p = 0; $p < $parejas; $p++) {
                    $ahorroProducto += $datosProd['precios'][$p] * 0.50;
                }

                $descuento2x50 += $ahorroProducto;
                $promosAplicadas[] = "2ª ud. al 50% en " . $datosProd['nombre'] . " (-" . number_format($ahorroProducto, 2, ',', '.') . " €)";
            }
        }

        $baseTrasPromo = max(0.0, $subtotal - $descuento2x50);

        // 2. Cupón promocional en sesión
        $cuponCodigo = $_SESSION['cupon'] ?? '';
        $descuentoCupon = 0.0;

        if ($cuponCodigo === 'HYRULE10') {
            $descuentoCupon = round($baseTrasPromo * 0.10, 2);
            $promosAplicadas[] = "Cupón HYRULE10 (-10%): -" . number_format($descuentoCupon, 2, ',', '.') . " €";
        } elseif ($cuponCodigo === 'TRIFORCE5' && $baseTrasPromo >= 12.0) {
            $descuentoCupon = 5.00;
            $promosAplicadas[] = "Cupón TRIFORCE5 (-5,00 €)";
        }

        $baseConDescuentos = max(0.0, $baseTrasPromo - $descuentoCupon);

        // 3. Envío gratuito a partir de 20,00 € (si hay productos)
        $gastosEnvio = 0.0;
        if ($baseConDescuentos > 0 && $baseConDescuentos < 20.0) {
            $gastosEnvio = 2.50;
        }

        $totalFinal = round($baseConDescuentos + $gastosEnvio, 2);

        return [
            'subtotal'        => round($subtotal, 2),
            'descuento_2x50'  => round($descuento2x50, 2),
            'descuento_cupon' => round($descuentoCupon, 2),
            'cupon_codigo'    => $cuponCodigo,
            'promos'          => $promosAplicadas,
            'envio'           => $gastosEnvio,
            'total'           => $totalFinal
        ];
    }

    /**
     * Muestra la vista del carrito (?controller=carrito&action=index)
     */
    public function index()
    {
        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }

        $resumen = $this->calcularResumenCarrito($_SESSION['carrito']);

        $view = "views/carrito/index.php";
        include_once "views/main.php";
    }

    /**
     * Valida y aplica un código de cupón promocional en la sesión
     */
    public function aplicarCupon()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $codigo = strtoupper(trim($_POST['cupon'] ?? ''));
            $cuponesValidos = ['HYRULE10', 'TRIFORCE5'];

            if (in_array($codigo, $cuponesValidos, true)) {
                $_SESSION['cupon'] = $codigo;
                header("Location: index.php?controller=carrito&action=index&cupon_ok=1");
                exit();
            } else {
                unset($_SESSION['cupon']);
                header("Location: index.php?controller=carrito&action=index&cupon_err=1");
                exit();
            }
        }

        header("Location: index.php?controller=carrito&action=index");
        exit();
    }

    /**
     * Recibe por POST el formulario de show.php (?controller=carrito&action=add)
     */
    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_producto'])) {
            $idProducto = (int) $_POST['id_producto'];
            $ingredientesEnviados = $_POST['ingredientes'] ?? [];

            $producto = ProductoDAO::getById($idProducto);

            if ($producto) {
                $precioTotalPlato = (float) $producto->getPrecio();
                $ingredientesBase = IngredienteDAO::getIdsPorProducto($idProducto);
                $todosLosIngredientes = IngredienteDAO::getAllActivos();
                $detalleIngredientes = [];

                foreach ($todosLosIngredientes as $ing) {
                    $idIng = (int) $ing->getId();
                    $cantidadElegida = isset($ingredientesEnviados[$idIng]) ? (int) $ingredientesEnviados[$idIng] : 0;

                    if ($cantidadElegida < 0) $cantidadElegida = 0;
                    if ($cantidadElegida > 5) $cantidadElegida = 5;

                    $cantidadGratis = in_array($idIng, $ingredientesBase) ? 1 : 0;
                    $unidadesCobrables = max(0, $cantidadElegida - $cantidadGratis);
                    $precioTotalPlato += $unidadesCobrables * (float) $ing->getPrecioExtra();

                    if ($cantidadElegida > 0) {
                        $detalleIngredientes[] = [
                            "id"       => $idIng,
                            "nombre"   => $ing->getNombre(),
                            "cantidad" => $cantidadElegida
                        ];
                    }
                }

                if (!isset($_SESSION['carrito'])) {
                    $_SESSION['carrito'] = [];
                }

                $_SESSION['carrito'][] = [
                    "id_producto"     => $idProducto,
                    "nombre"          => $producto->getNombre(),
                    "imagen"          => $producto->getImagen(),
                    "precio_unitario" => $precioTotalPlato,
                    "cantidad"        => 1,
                    "ingredientes"    => $detalleIngredientes
                ];
            }
        }

        header("Location: index.php?controller=carrito&action=index");
        exit();
    }

    public function remove()
    {
        if (isset($_GET['index']) && isset($_SESSION['carrito'][$_GET['index']])) {
            unset($_SESSION['carrito'][$_GET['index']]);
            $_SESSION['carrito'] = array_values($_SESSION['carrito']);
        }

        header("Location: index.php?controller=carrito&action=index");
        exit();
    }

    public function deleteAll()
    {
        unset($_SESSION['carrito'], $_SESSION['cupon']);
        header("Location: index.php?controller=carrito&action=index");
        exit();
    }

    /**
     * Finaliza la compra aplicando las ofertas calculadas
     */
    public function confirmar()
    {
        if (empty($_SESSION['carrito'])) {
            header("Location: index.php?controller=carrito&action=index");
            exit();
        }

        if (!isset($_SESSION['usuario'])) {
            header("Location: index.php?controller=usuario&action=login");
            exit();
        }

        $resumen = $this->calcularResumenCarrito($_SESSION['carrito']);
        $usuarioId = (int) $_SESSION['usuario']['id'];

        $pedidoId = PedidoDAO::crearPedido($usuarioId, $_SESSION['carrito'], $resumen['total'], $resumen['subtotal']);

        if ($pedidoId) {
            $resumenPedido = [
                "numero"   => "HYR-" . str_pad($pedidoId, 4, "0", STR_PAD_LEFT),
                "fecha"    => date("d/m/Y H:i"),
                "items"    => $_SESSION['carrito'],
                "subtotal" => $resumen['subtotal'],
                "promos"   => $resumen['promos'],
                "envio"    => $resumen['envio'],
                "total"    => $resumen['total']
            ];

            unset($_SESSION['carrito'], $_SESSION['cupon']);

            $view = "views/carrito/confirmado.php";
            include_once "views/main.php";
        } else {
            header("Location: index.php?controller=carrito&action=index&error=1");
            exit();
        }
    }
}