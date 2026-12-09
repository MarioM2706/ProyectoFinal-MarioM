<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Stark Bistro | Gestión de Categorías, Carta y Stock</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/estilo_gestionproductos.css">
</head>
<body>
  <!-- Incluimos la seguridad -->
   <?php include("seguridad_encargado.php"); ?>

  <!-- Barra de navegación principal del encargado -->
  <header class="topbar">
    <div class="topbar-inner">
      <div class="brand">
        <span class="brand-badge">S.H.I.E.L.D.</span>
        <h1>STARK BISTRO</h1>
      </div>
      <nav class="nav-links" aria-label="Menú principal de administración">
        <a href="index.php">Inicio</a>
        <a href="gestionUsuarios.php">Gestionar Usuarios</a>
        <a href="gestionProductos.php" class="active">Gestionar Productos</a>
        <a href="cuentas.php">Gestionar Cuentas</a>
        <a href="../includes/cerrarsesion.php" class="btn-nav">Cerrar Sesion</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <!-- Encabezado de sección -->
    <section class="hero-banner">
      <span class="badge">ARSENAL CULINARIO &bull; NIVEL DIRECTOR</span>
      <h2>GESTIÓN DE CATEGORÍAS, CARTA Y STOCK</h2>
      <p>Organiza las familias de platos, añade nuevas creaciones del Multiverso y controla las existencias disponibles en cocina en tiempo real.</p>
    </section>

    <!-- BLOQUE 2: ALTA DE NUEVO PRODUCTO -->
    <section class="admin-section" aria-labelledby="titulo-nuevo-producto">
      <div class="section-heading">
        <div>
          <span class="section-kicker">ALTA EN CATÁLOGO</span>
          <h3 id="titulo-nuevo-producto">1. AÑADIR PRODUCTO A LA CARTA</h3>
        </div>
      </div>

      <form class="panel-card border-cyan" action="insertar_producto.php" method="POST">
        <input type="hidden" name="accion" value="crear_producto">

        <div class="product-form-grid">
          <div class="input-group">
            <label for="prod-nombre">Nombre del plato o bebida</label>
            <input type="text" id="prod-nombre" name="producto_nombre" placeholder="Ej. Escudo del Capitán (Tarta de Arándanos)" required>
          </div>

          <div class="input-group">
            <label for="prod-categoria">Categoría asignada</label>
            <select id="prod-categoria" name="producto_categoria" required>
              <option value="3">Principales de los Vengadores</option>
              <option value="2">Especialidades del Multiverso</option>
              <option value="1">Elixires y Bebidas de Asgard</option>
              <option value="4">Postres de Wakanda</option>
            </select>
          </div>

          <div class="input-group">
            <label for="prod-heroe">Etiqueta / color</label>
             <select id="prod-tag" name="producto_tag" required>
              <option value="golden">Dorado</option>
              <option value="red">Rojo</option>
              <option value="green">Verde</option>
              <option value="cyan">Cian</option>
              <option value="purple">Violeta</option>
            </select>
          </div>

          <div class="input-group">
            <label for="prod-precio">Precio (€)</label>
            <input type="number" id="prod-precio" name="producto_precio" step="0.10" min="0.50" placeholder="12.50" required>
          </div>

          <div class="input-group">
            <label for="prod-stock">Stock inicial (unidades)</label>
            <input type="number" id="prod-stock" name="producto_stock" min="0" max="500" value="25" required>
          </div>

          <div class="input-group full-width">
            <label for="prod-descripcion">Descripción e ingredientes principales</label>
            <textarea id="prod-descripcion" name="producto_descripcion" rows="2" placeholder="Describe los ingredientes, presentación y alérgenos que verá el cliente en la carta..." required></textarea>
          </div>
        </div>

        <div class="form-footer-actions">
          <label class="checkbox-inline">
            <input type="checkbox" name="visible_carta" checked>
            <span>Publicar inmediatamente en la carta digital</span>
          </label>

          <div class="btn-group">
            <button type="reset" class="btn-secondary">LIMPIAR CAMPOS</button>
            <button type="submit" class="btn-action btn-cyan">GUARDAR PRODUCTO EN CARTA</button>
          </div>
        </div>
      </form>
    </section>

    <!-- BLOQUE 3: GESTIÓN DE PRODUCTOS Y CONTROL DE STOCK -->
    <section class="admin-section" aria-labelledby="titulo-inventario">
      <div class="section-heading">
        <div>
          <span class="section-kicker">CONTROL DE EXISTENCIAS Y PRECIOS</span>
          <h3 id="titulo-inventario">2. PRODUCTOS DE LA CARTA Y STOCK</h3>
        </div>
      </div>

      <!-- Formulario general para actualizar stock y precios masivamente -->
      <form class="panel-card border-red" action="editar_producto.php" method="POST">
        <input type="hidden" name="accion" value="actualizar_inventario">

        <div class="table-responsive">
          <table class="inventory-table">
            <thead>
              <tr>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Precio (€)</th>
                <th>Stock Disponible</th>
                <th>Estado</th>
                <th>En Carta</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <!-- Producto 1 -->
               <?php
               
                  /** Conectamos con la base de datos */
                  include __DIR__ . '/../includes/conexion.php';

                  /** Obtenemos todos los datos de la tabla productos */
                  $consulta = "SELECT * FROM producto";
                  $result=mysqli_query($conn, $consulta);
                  echo mysqli_error($conn);

                  /** Mostramos en la web */
                  while ($row=mysqli_fetch_array($result)){
                    /** Variables */
                    $categoria = "";
                    $valstock = "ok";
                    $cadstock = "OPTIMO";
                    $encarta = "checked";

                    /** Comprobamos que categoria es */
                    switch ($row['cat']) {
                      case 1:
                        $categoria = "Elixires y Bebidas de Asgard";
                        break;
                      
                      case 2:
                        $categoria = "Especialidades del Multiverso";
                        break;

                      case 3:
                        $categoria = "Principales de los Vengadores";
                        break;

                      case 4:
                        $categoria = "Postres de wakanda";
                        break;
                      
                      default:
                        $categoria = "Sin categoria";
                        break;
                    }

                    /** Comparamos la situacion del stock */
                    if($row['stock']<=10){
                      $valstock = "low";
                      $cadstock = "STOCK BAJO";
                    }

                    if($row['stock']==0){
                      $valstock = "out";
                      $cadstock = "AGOTADO";
                      $encarta = "";
                      
                    }
                    echo "<tr>";
                      echo "<form action='editar_producto.php' method='POST'>";
                        echo "<td>";
                          echo "<strong>".$row['nombre']."</strong>";
                          echo "<input type='hidden' name='id_producto' value='".$row['codProducto']."'>";
                        echo "</td>";
                        echo "<td>".$categoria."</td>";
                        echo "<td>";
                          echo "<input type='number' class='price-input' name='precio' step='0.10' min='0' value='".$row['precio']."' aria-label='".$row['nombre']."'>";
                        echo "</td>";
                        echo "<td>";
                          echo "<div class='quantity-stepper'>";
                            echo "<button type='button' class='qty-btn' onclick='this.nextElementSibling.stepDown()' aria-label='Reducir stock'>&minus;</button>";
                            echo "<input type='number' name='stock' min='0' max='500' value='".$row['stock']."' aria-label='Stock ".$row['nombre']."'>";
                            echo "<button type='button' class='qty-btn' onclick='this.previousElementSibling.stepUp()' aria-label='Aumentar stock'>&plus;</button>";
                          echo "</div>";
                        echo "</td>";
                        echo "<td><span class='stock-badge stock-".$valstock."'>".$cadstock."</span></td>";
                        echo "<td>";
                          echo "<label class='switch' aria-label='".$row['nombre']." en carta'>";
                            echo "<input type='checkbox' name='activo' ".$encarta.">";
                            echo "<span class='slider'></span>";
                          echo "</label>";
                        echo "</td>";
                        echo "<td>";
                          echo "<div class='table-actions'>";
                            echo "<button type='submit' name='editar_producto' value='".$row['codProducto']."' class='btn-mini btn-edit'>Editar</button>";
                            echo "<button type='submit' name='eliminar_producto' value='".$row['codProducto']."' class='btn-mini btn-delete'>Borrar</button>";
                          echo "</div>";
                        echo "</td>";
                      echo "</form>";
                    echo "</tr>";
                  }
               ?>
      </form>
    </section>
  </main>

  <footer class="main-footer">
    <p>&copy; 2026 Stark Bistro &bull; Gestión de Carta, Categorías e Inventario Tierra-616</p>
  </footer>

</body>
</html>