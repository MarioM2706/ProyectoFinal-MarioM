<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Stark Bistro | Resumen de Pedido y Cuenta</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/pedido_cliente.css">
</head>
<body>

  <!-- Barra superior -->
  <header class="topbar">
    <div class="topbar-inner">
      <div class="brand">
        <span class="brand-badge">S.H.I.E.L.D.</span>
        <h1>STARK BISTRO</h1>
      </div>
      <nav class="nav-links">
        <a href="carta.php">Carta</a>
        <!--<a href="#datos-pedido">Finalizar Pedido</a>-->
        <a href="pedido_cliente.php" class="active">Mi pedido</a>
        <a href="historial_pedidos.php">Mis pedidos</a>
        <!--<a href="index.html" class="btn-nav">Acceso Agente</a>-->
        <a href="../includes/cerrarsesion.php" class="btn-nav">Cerrar Sesion</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <!-- Encabezado y datos de la mesa actual -->
     <h2 style="color: red;">

     <?php 
      /** Iniciamos sesion */
      session_start();

        if (isset($_SESSION['fallo']) && $_SESSION['fallo'] === true) { 
              echo "Ya has pedido la cuenta no puedes pedir mas rondas";
              unset($_SESSION['fallo']); /** Borra el aviso para que no siga saliendo si recargan la página */
          }
      ?>

     </h2><br>
    <section class="hero-banner">
      <span class="badge">COMANDA ACTIVA #104 &bull; TORRE DE LOS VENGADORES</span>
      <h2>TU PEDIDO Y TOTAL ACUMULADO</h2>
      <p>Consulta en tiempo real los platos solicitados por tu mesa, su estado de preparación y el importe total acumulado hasta el momento.</p>

      <div class="session-strip">
        <?php
          /** conectamos con la base de datos */
          include __DIR__ . '/../includes/conexion.php';

          /** Obtenemos los datos de la mesa que tiene asignada el cliente */

          /** Primero necesitamos el dni del cliente que ha iniciado la sesion */
          $cliente = $_SESSION['dni'];

          /** Luego el nombre del usuario */
          $nombre = $_SESSION['nomu'];

          /** Obtenemos todos los datos de la mesa */
          $consulta = "SELECT * FROM mesa WHERE dueño='$cliente'";
          /** echo $consulta; */
          $result = mysqli_query($conn, $consulta);

          /** Guardamos los datos de la mesa en una variable */
          $datosmesa = mysqli_fetch_assoc($result);

          /** Inicializamos $codmesa a 0 por si el cliente no tiene mesa asignada */
          $codmesa = 0;

          /** Desglosamos cada campo en una variable diferente si el array con los datos de la mesa existe */
          if ($datosmesa) {
              $codmesa = $datosmesa['codMesa'];
              $nommesa = $datosmesa['nombre'];
              $comensales = $datosmesa['comensales'];

               /** Mostramos los datos en la pagina */
              echo "<div class='strip-item'>";
                  echo "<span>Mesa asignada</span>";
                  echo "<strong>Mesa ".$codmesa." &mdash; ".$nommesa."</strong>";
              echo "</div>";
              echo "<div class='strip-item'>";
                  echo "<span>Titular</span>";
                  echo "<strong>".$nombre." (".$comensales." comensales)</strong>";
              echo "</div>";
          } else {
              echo "<div class='strip-item'>";
                  echo "<span>Mesa asignada</span>";
                  echo "<strong>Sin mesa activa</strong>";
              echo "</div>";
              echo "<div class='strip-item'>";
                  echo "<span>Titular</span>";
                  echo "<strong>".$nombre."</strong>";
              echo "</div>";
          }
        ?>
      </div> <!-- [NUEVO] Cierre correcto de session-strip -->
    </section>

    <!-- Distribución principal: Lista de artículos + Resumen económico -->
    <div class="order-layout">
        <?php
            /** Conectamos con la base de datos e iniciamos sesion */
            include __DIR__ . '/../includes/conexion.php';

            /** Obtenemos el dni del usuario que tiene la sesion abierta y la fecha de hoy */
            $cliente = $_SESSION['dni'];
            $hoy = date('Y-m-d');

            
            /** Filtramos por la mesa actual del cliente y el cliente que ha iniciado sesion */
            /** Si $codmesa es 0 (no tiene mesa), el total será 0 */
            
            $totalProductos = 0;
            if ($codmesa > 0) {
                $consulta = "SELECT SUM(cantidad) AS total 
                             FROM prodronda 
                             WHERE ronda IN (
                                 SELECT codigoRonda 
                                 FROM ronda 
                                 WHERE mesa = '$codmesa' AND cliente = '$cliente' AND fecha = '$hoy'
                             )";
                $resultado = mysqli_query($conn, $consulta);
                $fila = mysqli_fetch_assoc($resultado);

                /** Guardamos la cuenta del total de productos (0 si es NULL) */
                $totalProductos = $fila['total'] ? $fila['total'] : 0;
            }

             /** Mostramos los datos en la web */
                /** Columna izquierda: Artículos pedidos */
                echo "<section class='items-panel' aria-labelledby='titulo-articulos'>";
                echo "<header class='panel-header'>";
                    echo "<div>";
                        echo "<span class='kicker'>DESGLOSE DE CONSUMICIONES</span>";
                        echo "<h3 id='titulo-articulos'>ARTÍCULOS PEDIDOS (".$totalProductos." UNIDADES)</h3>";
                    echo "</div>";
                    echo "<a href='carta.php' class='btn-add-more'>+ PEDIR MÁS PLATOS</a>";
                echo "</header>";
      
                echo "<div class='ordered-list'>";
        ?>

        <?php
            /** Conectamos con la base de datos e iniciamos sesion */
            include __DIR__ . '/../includes/conexion.php';

            /** Obtenemos el dni del usuario que tiene la sesion abierta y la fecha de hoy */
            $cliente = $_SESSION['dni'];
            $hoy = date('Y-m-d');

            /** Solo consultamos los productos si el cliente tiene una mesa activa */
            if ($codmesa > 0) {
                /** Consulta que obtiene los datos de cada producto y la suma de cantidades pedidas hoy en esta mesa */
                $consulta = "SELECT p.nombre, p.precio, p.tag, SUM(pr.cantidad) AS cantidad_pedida
                            FROM producto p
                            INNER JOIN prodronda pr ON p.codProducto = pr.producto
                            INNER JOIN ronda r ON pr.ronda = r.codigoRonda
                            WHERE r.mesa = '$codmesa' AND r.cliente = '$cliente' AND r.fecha = '$hoy'
                            GROUP BY p.codProducto, p.nombre, p.precio, p.tag";
                $resultado = mysqli_query($conn, $consulta);

                /** Mostramos en la web */
                while ($row = mysqli_fetch_array($resultado)) {
                    $subtotal = $row['precio'] * $row['cantidad_pedida'];

                    /** Artículos */
                    echo "<article class='ordered-card'>";
                        echo "<img src='' alt='".$row['nombre']."'>";
                        echo "<div class='ordered-info'>";
                            echo "<div class='ordered-top'>";
                                echo "<span class='hero-tag tag-".$row['tag']."'>IRON MAN</span>";
                            echo "</div>";
                            echo "<h4>".$row['nombre']."</h4>";
                            echo "<p class='item-note'>".$row['precio']." € / ud.</p>";
                            echo "<div class='ordered-bottom'>";
                                echo "<span class='qty-pill'>Cantidad: <strong>".$row['cantidad_pedida']." uds.</strong></span>";
                                echo "<strong class='line-subtotal'>".number_format($subtotal, 2, ',', '.')." €</strong>";
                            echo "</div>";
                        echo "</div>";
                    echo "</article>";
                }
            }
            ?>
        </div>
      </section>
      <aside class="summary-panel">

      <!-- Formulario para solicitar la cuenta al camarero -->
       <?php
       /** Conectamos con la base de datos */
        include __DIR__ . '/../includes/conexion.php';

        /** Obtenemos la mesa y la comanda donde estan todas las rondas del cliente en ese dia */
        $cliente = $_SESSION['dni'];
        $hoy = date('Y-m-d');

        /** Obtenemos la última ronda asociada a la mesa actual del cliente */
        $consulta = "SELECT * FROM ronda 
                     WHERE mesa = '$codmesa' AND cliente = '$cliente' AND fecha = '$hoy' 
                     ORDER BY codigoRonda DESC LIMIT 1";

        /** echo $consulta; */
        $resultado = mysqli_query($conn, $consulta);
        echo mysqli_error($conn);
    
        /** Guardamos los datos de la ronda en una variable */
        $datosronda = mysqli_fetch_assoc($resultado);

        /** Desglosamos cada campo en una variable diferente */
        $cuenta = $datosronda ? $datosronda['codigoCuenta'] : "C".$cliente;

          /** Ponemos los datos en el formulario usando la mesa actual del cliente */
          echo "<form class='request-bill-form' action='comprobar_cuenta.php' method='POST'>";
          echo "<input type='hidden' name='cuenta' value='$cuenta'>"; 
          echo "<input type='hidden' name='mesa' value='$codmesa'>";  

          echo "<br>";  
       ?>

      <?php
    /** Conectamos con la base de datos */
    include __DIR__ . '/../includes/conexion.php';

    /** Obtenemos el dni del usuario que tiene la sesion abierta y la fecha de hoy */
    $cliente = $_SESSION['dni'];
    $hoy = date('Y-m-d');

    /** Variables */
    $base = 0;  /** Precio base */
    $iva = 10;  /** Porcentaje de iva */

    echo "<div class='receipt-lines'>";

    /** Calculamos las líneas del ticket filtrando por la mesa actual ($codmesa) */
    if ($codmesa > 0) {
        /** Consulta que obtiene los datos de cada producto y la suma de cantidades pedidas hoy en esta mesa */
        $consulta = "SELECT p.nombre, p.precio, p.tag, SUM(pr.cantidad) AS cantidad_pedida
                     FROM producto p
                     INNER JOIN prodronda pr ON p.codProducto = pr.producto
                     INNER JOIN ronda r ON pr.ronda = r.codigoRonda
                     WHERE r.mesa = '$codmesa' AND r.cliente = '$cliente' AND r.fecha = '$hoy'
                     GROUP BY p.codProducto, p.nombre, p.precio, p.tag";
        $resultado = mysqli_query($conn, $consulta);

        /** Recorremos solo las líneas de productos */
        while ($row = mysqli_fetch_array($resultado)) {
            $precioprod = (float)$row['precio'] * (int)$row['cantidad_pedida'];     /** Precio del total de la cantidad de cada productos */
            $base = $base + $precioprod;                                            /** Precio base sin iva */

            /** Mostramos */
            echo "<div class='receipt-row'>";
                echo "<span>".$row['cantidad_pedida']."x ".$row['nombre']."</span>";
                echo "<span>".$precioprod." €</span>";
            echo "</div>";
        }
    }

    echo "</div>";

    $precioiva = ($base * $iva) / 100;  /** Cantidad del precio total en iva */
    $total = $base + $precioiva;        /** Precio final, con todo */

    echo "<div class='receipt-breakdown'>";
        echo "<div class='breakdown-row'>";
            echo "<span>Base imponible</span>";
            echo "<span>".$base." €</span>";
        echo "</div>";
        echo "<div class='breakdown-row'>";
            echo "<span>IVA (10%)</span>";
            echo "<span>".$precioiva." €</span>";
        echo "</div>";
    echo "</div>";

    echo "<div class='grand-total-box'>";
        echo "<span>TOTAL A PAGAR</span>";
        echo "<strong>".$total." €</strong>";
    echo "</div>";
?>

  <button type="submit" class="btn-bill">PEDIR LA CUENTA AL CAMARERO</button>
  <a href="carta.php" class="btn-continue">SEGUIR PIDIENDO DE LA CARTA</a>
</form>
</aside>
</div>

  </main>

  <footer class="main-footer">
    <p>&copy; 2026 Stark Bistro &bull; Todos los derechos reservados en la Tierra-616</p>
  </footer>

</body>
</html>