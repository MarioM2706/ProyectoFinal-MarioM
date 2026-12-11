<?php
  /** Incluimos la seguridad del usuario y la conexion con la base de datos */
  include("seguridad_user.php");
  include __DIR__ . '/../includes/conexion.php';

  /** Variable del cliente que tiene la sesion abierta */
  $cliente = $_SESSION['dni'];
  $nombreCliente = $_SESSION['nomu'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Stark Bistro | Historial de Pedidos del Agente</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/estilo_historialP.css">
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
        <a href="pedido_cliente.php">Mi pedido</a>
        <a href="historial_pedidos.php" class="active">Mis pedidos</a>
        <!--<a href="index.html" class="btn-nav">Acceso Agente</a>-->
        <a href="../includes/cerrarsesion.php" class="btn-nav">Cerrar Sesion</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <!-- Encabezado y resumen del cliente -->
    <section class="hero-banner">
      <span class="badge">ARCHIVO DE MISIONES &bull; PERFIL DE AGENTE</span>
      <h2>HISTORIAL DE PEDIDOS ANTERIORES</h2>
      <p>Consulta todas tus visitas y pedidos realizados en Stark Bistro, revisa los platos consumidos y vuelve a pedir tus favoritos en un clic.</p>

      <div class="stats-strip">
        <div class="stat-box">
          <span>Agente / Cliente</span>
          <strong><?php echo $nombreCliente; ?></strong>
        </div>
        <div class="stat-box">
          <span>Pedidos Completados</span>
          <strong class="text-cyan">Historial Activo</strong>
        </div>
        <div class="stat-box">
          <span>DNI Agente</span>
          <strong class="text-gold"><?php echo $cliente;  ?></strong>
        </div>
      </div>
    </section>

    <!-- Listado de pedidos anteriores -->
    <section class="history-list" aria-label="Listado de pedidos anteriores">

       <?php
            /** Consulta 1 obtenemos la fecha, la hora, el numero de mesa, el nombre de la mesa, */
            /** la suma total de articulos pedidos, el precio base de la cuenta pedida y el total de la cuenta */
            $consulta = "SELECT c.idPago, c.dia AS fecha, c.hora, m.codMesa AS numero_mesa, m.nombre AS nombre_mesa,
                        SUM(pr.cantidad) AS total_articulos, SUM(pr.cantidad * p.precio) AS base_imponible, ROUND(SUM(pr.cantidad * p.precio) * 1.10, 2) AS total_cuenta
                        FROM cerrada c
                        INNER JOIN mesa m ON c.mesa = m.codMesa
                        INNER JOIN ronda r ON r.pago = c.idPago
                        INNER JOIN prodronda pr ON pr.ronda = r.codigoRonda
                        INNER JOIN producto p ON p.codProducto = pr.producto
                        WHERE r.cliente = '$cliente'
                        GROUP BY c.idPago, c.dia, c.hora, m.codMesa, m.nombre
                        ORDER BY c.dia DESC, c.hora DESC";

            $result = mysqli_query($conn, $consulta);
            echo mysqli_error($conn);

            /** Recorremos cada cuenta cerrada del cliente */
            while ($row = mysqli_fetch_array($result)) {

                /** Obtenemos el idPago de la fila actual */
                $idPago = $row['idPago'];

                echo "<article class='history-card'>";
                    echo "<header class='card-header'>";
                      echo "<div class='order-identity'>";
                          echo "<span class='order-number'>CUENTA #".$idPago."</span>";
                          echo "<h3> ".$row['fecha']." &bull; ".$row['hora']." H</h3>";
                          echo "<span class='order-location'>En sala: <strong>Mesa ".$row['numero_mesa']." &mdash; ".$row['nombre_mesa']."</strong></span>";
                      echo "</div>";
                      echo "<div class='order-summary-right'>";
                          echo "<span class='status-badge status-completed'>✓ PAGADO</span>";
                          echo "<strong class='order-total'>".$row['total_cuenta']." €</strong>";
                      echo "</div>";
                    echo "</header>";

                    /** Consulta 2 obtenemos los productos de este idPago */
                    $consulta2 = "SELECT p.nombre AS nombre_producto, p.tag, SUM(pr.cantidad) AS cantidad_pedida, p.precio AS precio_unitario, SUM(pr.cantidad * p.precio) AS subtotal_producto
                                  FROM ronda r
                                  INNER JOIN prodronda pr ON pr.ronda = r.codigoRonda
                                  INNER JOIN producto p ON p.codProducto = pr.producto
                                  WHERE r.pago = '$idPago'
                                  GROUP BY p.codProducto, p.nombre, p.tag, p.precio
                                  ORDER BY p.nombre ASC";

                    $result2 = mysqli_query($conn, $consulta2);
                    echo mysqli_error($conn);

                    echo "<div class='card-items'>";
                    while ($prod = mysqli_fetch_array($result2)) {
                        echo "<div class='mini-item'>";
                          echo "<span class='item-qty'>".$prod['cantidad_pedida']."x</span>";
                          echo "<span class='item-title'>".$prod['nombre_producto']."</span>";
                          echo "<span class='hero-tag tag-".$prod['tag']."'>STARK</span>";
                          echo "<span class='item-price'>".$prod['subtotal_producto']." €</span>";
                        echo "</div>";
                    }
                    echo "</div>";

                    echo "<footer class='card-footer'>";
                      echo "<span class='footer-note'>".$row['total_articulos']." artículos en total &bull; IVA (10%) incluido</span>";
                      echo "<div class='reorder-form'>";
                      /** Pasamos el idPago por la url para obtenerlo en la pagina donde se generara el pdf de esa cuenta */
                        echo "<a href='generar_pdf_cuenta.php?idPago=".$idPago."' target='_blank' class='btn-reorder'>VER / DESCARGAR PDF</a>";
                      echo "</div>";
                    echo "</footer>";

                echo "</article>";
            }
       ?>

    </section>
  </main>

  <footer class="main-footer">
    <p>&copy; 2026 Stark Bistro &bull; Archivo Histórico de Agentes Tierra-616</p>
  </footer>

</body>
</html>