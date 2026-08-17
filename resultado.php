<?php

/* =========================================================
   RECEPCIÓN DE DATOS
   ========================================================= */

$nombre = $_POST["nombre"] ?? "";
$tipo_cliente = $_POST["tipo_cliente"] ?? "";
$producto = $_POST["producto"] ?? "";
$cantidad = $_POST["cantidad"] ?? 0;
$extras = $_POST["extras"] ?? [];
$entrega = $_POST["entrega"] ?? "";


/* =========================================================
   VALIDACIÓN
   ========================================================= */

if (
    empty($nombre) ||
    empty($tipo_cliente) ||
    empty($producto) ||
    empty($cantidad) ||
    empty($entrega)
) {

    die("
        <div style='
            font-family: Arial;
            text-align:center;
            padding:50px;
        '>

            <h1>Datos incompletos</h1>

            <p>
                Debe completar todos los campos obligatorios.
            </p>

            <a href='pedido.php'>
                Regresar al formulario
            </a>

        </div>
    ");

}


/* =========================================================
   PRECIOS DE LOS PRODUCTOS
   ========================================================= */

if ($producto == "Hamburguesa") {

    $precio_producto = 12.00;

} elseif ($producto == "Pizza") {

    $precio_producto = 15.00;

} elseif ($producto == "Tacos") {

    $precio_producto = 10.00;

} elseif ($producto == "Pollo") {

    $precio_producto = 14.00;

} else {

    $precio_producto = 0;

}


/* =========================================================
   CÁLCULO DEL PRODUCTO
   ========================================================= */

$subtotal_producto = $precio_producto * $cantidad;


/* =========================================================
   CÁLCULO DE EXTRAS
   ========================================================= */

$total_extras = 0;

$lista_extras = [];


if (is_array($extras)) {

    foreach ($extras as $extra) {

        if ($extra == "Papas") {

            $total_extras += 3.00;

            $lista_extras[] = "Papas";

        } elseif ($extra == "Refresco") {

            $total_extras += 2.00;

            $lista_extras[] = "Refresco";

        } elseif ($extra == "Queso extra") {

            $total_extras += 2.50;

            $lista_extras[] = "Queso extra";

        }

    }

}


/* =========================================================
   SUBTOTAL GENERAL
   ========================================================= */

$subtotal = $subtotal_producto + $total_extras;


/* =========================================================
   REGLA 1
   DESCUENTO POR CANTIDAD
   ========================================================= */

$descuento_cantidad = 0;

if ($cantidad >= 3) {

    $descuento_cantidad = $subtotal * 0.10;

} elseif ($cantidad < 2) {

    $descuento_cantidad = 0;

} else {

    $descuento_cantidad = 0;

}


/* =========================================================
   REGLA 2
   DESCUENTO DE ESTUDIANTE
   ========================================================= */

$descuento_estudiante = 0;

if ($tipo_cliente == "Estudiante") {

    $descuento_estudiante = $subtotal * 0.05;

} else {

    $descuento_estudiante = 0;

}


/* =========================================================
   TOTAL DE DESCUENTOS
   ========================================================= */

$total_descuentos =
    $descuento_cantidad +
    $descuento_estudiante;


/* =========================================================
   TOTAL DESPUÉS DE DESCUENTOS
   ========================================================= */

$total_con_descuento =
    $subtotal -
    $total_descuentos;


/* =========================================================
   REGLA 3
   COSTO DE ENTREGA
   ========================================================= */

$costo_entrega = 0;

$mensaje_entrega = "";


/* Si el total supera $50, el envío es gratis */

if ($total_con_descuento >= 50) {

    $costo_entrega = 0;

    $mensaje_entrega = "Envío gratis";

} elseif ($entrega == "Recoger en el local") {

    $costo_entrega = 0;

    $mensaje_entrega = "Sin costo de entrega";

} elseif ($entrega == "Domicilio") {

    $costo_entrega = 4.00;

    $mensaje_entrega = "Costo de domicilio: $4.00";

} elseif ($entrega == "Express") {

    $costo_entrega = 7.00;

    $mensaje_entrega = "Entrega express: $7.00";

}


/* =========================================================
   TOTAL FINAL
   ========================================================= */

$total_final =
    $total_con_descuento +
    $costo_entrega;


/* =========================================================
   PREPARAR EXTRAS PARA MOSTRAR
   ========================================================= */

if (empty($lista_extras)) {

    $texto_extras = "Sin extras";

} else {

    $texto_extras = implode(", ", $lista_extras);

}

?>

<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Resultado del Pedido</title>

    <link rel="stylesheet"
          href="EstiloFinal.css">

</head>

<body>

<div class="container resultado-card">


    <!-- ENCABEZADO -->

    <div class="header">

        <div class="resultado-icon">
            OK
        </div>

        <h1>Pedido confirmado</h1>

        <p>
            El pedido ha sido procesado correctamente.
        </p>

    </div>


    <!-- INFORMACIÓN DEL CLIENTE -->

    <div class="section">

        <div class="section-title">

            <span>01</span>

            Información del cliente

        </div>


        <div class="resumen">

            <div class="resumen-row">

                <span>Cliente</span>

                <span>
                    <?php echo htmlspecialchars($nombre); ?>
                </span>

            </div>


            <div class="resumen-row">

                <span>Tipo de cliente</span>

                <span>
                    <?php echo htmlspecialchars($tipo_cliente); ?>
                </span>

            </div>

        </div>

    </div>


    <!-- INFORMACIÓN DEL PEDIDO -->

    <div class="section">

        <div class="section-title">

            <span>02</span>

            Detalle del pedido

        </div>


        <div class="resumen">

            <div class="resumen-row">

                <span>Producto</span>

                <span>
                    <?php echo htmlspecialchars($producto); ?>
                </span>

            </div>


            <div class="resumen-row">

                <span>Precio unitario</span>

                <span>
                    $<?php echo number_format($precio_producto, 2); ?>
                </span>

            </div>


            <div class="resumen-row">

                <span>Cantidad</span>

                <span>
                    <?php echo $cantidad; ?>
                </span>

            </div>


            <div class="resumen-row">

                <span>Extras</span>

                <span>
                    <?php echo htmlspecialchars($texto_extras); ?>
                </span>

            </div>


            <div class="resumen-row">

                <span>Entrega</span>

                <span class="entrega">
                    <?php echo htmlspecialchars($entrega); ?>
                </span>

            </div>

        </div>

    </div>


    <!-- RESUMEN ECONÓMICO -->

    <div class="section">

        <div class="section-title">

            <span>03</span>

            Resumen del pago

        </div>


        <div class="resumen">


            <div class="resumen-row">

                <span>Subtotal</span>

                <span>
                    $<?php echo number_format($subtotal, 2); ?>
                </span>

            </div>


            <div class="resumen-row">

                <span>Descuento por cantidad</span>

                <span class="descuento">

                    -$<?php
                    echo number_format(
                        $descuento_cantidad,
                        2
                    );
                    ?>

                </span>

            </div>


            <div class="resumen-row">

                <span>Descuento de estudiante</span>

                <span class="descuento">

                    -$<?php
                    echo number_format(
                        $descuento_estudiante,
                        2
                    );
                    ?>

                </span>

            </div>


            <div class="resumen-row">

                <span>Entrega</span>

                <span class="entrega">

                    <?php

                    if ($costo_entrega == 0) {

                        echo "Gratis";

                    } else {

                        echo "$" .
                        number_format(
                            $costo_entrega,
                            2
                        );

                    }

                    ?>

                </span>

            </div>

        </div>


        <!-- TOTAL -->

        <div class="total-box">

            <div class="total-label">

                Total a pagar

            </div>

            <div class="total">

                $<?php echo number_format(
                    $total_final,
                    2
                ); ?>

            </div>

        </div>

    </div>


    <!-- BOTÓN -->

    <a
        href="pedido.php"
        class="btn btn-secondary"
    >

        Realizar nuevo pedido

    </a>


    <footer>

        Sistema de Pedidos
        <br>
        HTML · CSS · PHP

    </footer>


</div>

</body>

</html>