<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistema de Pedidos</title>

    <link rel="stylesheet" href="EstiloFinal.css">

</head>

<body>

<div class="container">

    <!-- ENCABEZADO -->

    <div class="header">

        <div class="icon">
            P
        </div>

        <h1>Sistema de Pedidos</h1>

        <p>
            Complete la información para registrar su pedido
        </p>

    </div>


    <!-- FORMULARIO -->

    <form action="resultado.php" method="POST">


        <!-- INFORMACIÓN DEL CLIENTE -->

        <div class="section">

            <div class="section-title">

                <span>01</span>

                Información del cliente

            </div>


            <div class="form-group">

                <label for="nombre">
                    Nombre completo
                </label>

                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    placeholder="Ingrese su nombre completo"
                    required
                >

            </div>


            <div class="form-group">

                <label for="tipo_cliente">
                    Tipo de cliente
                </label>

                <select
                    id="tipo_cliente"
                    name="tipo_cliente"
                    required
                >

                    <option value="">
                        Seleccione una opción
                    </option>

                    <option value="Normal">
                        Cliente normal
                    </option>

                    <option value="Estudiante">
                        Estudiante
                    </option>

                </select>

            </div>

        </div>


        <!-- INFORMACIÓN DEL PEDIDO -->

        <div class="section">

            <div class="section-title">

                <span>02</span>

                Información del pedido

            </div>


            <div class="form-grid">


                <div class="form-group">

                    <label for="producto">
                        Producto
                    </label>

                    <select
                        id="producto"
                        name="producto"
                        required
                    >

                        <option value="">
                            Seleccione un producto
                        </option>

                        <option value="Hamburguesa">
                            Hamburguesa — $12.00
                        </option>

                        <option value="Pizza">
                            Pizza — $15.00
                        </option>

                        <option value="Tacos">
                            Tacos — $10.00
                        </option>

                        <option value="Pollo">
                            Pollo — $14.00
                        </option>

                    </select>

                </div>


                <div class="form-group">

                    <label for="cantidad">
                        Cantidad
                    </label>

                    <input
                        type="number"
                        id="cantidad"
                        name="cantidad"
                        min="1"
                        placeholder="Ej. 2"
                        required
                    >

                </div>

            </div>

        </div>


        <!-- EXTRAS -->

        <div class="section">

            <div class="section-title">

                <span>03</span>

                Extras

            </div>

            <p style="
                color:#aeb7d4;
                font-size:14px;
                margin-bottom:15px;
            ">
                Seleccione los extras que desea agregar a su pedido.
            </p>


            <div class="options">


                <div class="option">

                    <input
                        type="checkbox"
                        id="papas"
                        name="extras[]"
                        value="Papas"
                    >

                    <label for="papas">

                        Papas — $3.00

                    </label>

                </div>


                <div class="option">

                    <input
                        type="checkbox"
                        id="refresco"
                        name="extras[]"
                        value="Refresco"
                    >

                    <label for="refresco">

                        Refresco — $2.00

                    </label>

                </div>


                <div class="option">

                    <input
                        type="checkbox"
                        id="queso"
                        name="extras[]"
                        value="Queso extra"
                    >

                    <label for="queso">

                        Queso extra — $2.50

                    </label>

                </div>


                <div class="option">

                    <input
                        type="checkbox"
                        id="ninguno"
                        name="extras[]"
                        value="Sin extras"
                    >

                    <label for="ninguno">

                        Sin extras

                    </label>

                </div>

            </div>

        </div>


        <!-- ENTREGA -->

        <div class="section">

            <div class="section-title">

                <span>04</span>

                Método de entrega

            </div>


            <div class="options">


                <div class="option">

                    <input
                        type="radio"
                        id="recoger"
                        name="entrega"
                        value="Recoger en el local"
                        required
                    >

                    <label for="recoger">

                        Recoger en el local

                    </label>

                </div>


                <div class="option">

                    <input
                        type="radio"
                        id="domicilio"
                        name="entrega"
                        value="Domicilio"
                    >

                    <label for="domicilio">

                        Domicilio

                    </label>

                </div>


                <div class="option">

                    <input
                        type="radio"
                        id="express"
                        name="entrega"
                        value="Express"
                    >

                    <label for="express">

                        Entrega express

                    </label>

                </div>

            </div>

        </div>


        <!-- BOTÓN -->

        <button type="submit">

            Confirmar pedido

        </button>


    </form>


    <footer>

        Sistema de Pedidos
        <br>
        Formulario desarrollado con HTML, CSS y PHP

    </footer>

</div>

</body>

</html>