<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Stark Bistro | Gestión de Usuarios y Personal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/estilo_gestionusuario.css">
</head>
<body>
  <!-- Incluimos la seguridad e iniciamos sesion -->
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
        <a href="gestionUsuarios.php" class="active">Gestionar Usuarios</a>
        <a href="gestionProductos.php">Gestionar Productos</a>
        <a href="cuentas.php">Gestionar Cuentas</a>
        <a href="../includes/cerrarsesion.php" class="btn-nav">Cerrar Sesion</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <!-- Encabezado de sección -->
    <section class="hero-banner">
      <h3 style="color: red;">
            <?php 
                if (isset($_SESSION['fallo']) && $_SESSION['fallo'] === true) { 
                      echo "No te puedes bloquear a ti mismo";
                      unset($_SESSION['fallo']); /** Borra el aviso para que no siga saliendo si recargan la página */
                  } 
              ?>
          </h3><br>
      <span class="badge">CONTROL DE ACCESO S.H.I.E.L.D. &bull; NIVEL DIRECTOR</span>
      <h2>GESTIÓN DE USUARIOS Y PERSONAL</h2>
      <p>Registra nuevos camareros y encargados en el sistema o bloquea el acceso a cuentas de clientes, camareros y encargados cuando sea necesario.</p>
    </section>

    <!-- BLOQUE 1: ALTA DE NUEVOS CAMAREROS Y ENCARGADOS -->
    <section class="admin-section" aria-labelledby="titulo-alta-personal">
      <div class="section-heading">
        <div>
          <span class="section-kicker">RECLUTAMIENTO DE EQUIPO</span>
          <h3 id="titulo-alta-personal">1. DAR DE ALTA CAMARERO O ENCARGADO</h3>
        </div>
      </div>

      <form class="panel-card border-cyan" action="altas.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="accion" value="alta_personal">

        <div class="staff-form-grid">
          <div class="input-group">
            <label for="staff-nombre">Nombre</label>
            <input type="text" id="staff-nombre" name="nombre" placeholder="Ej. Natasha" required>
          </div>

          <div class="input-group">
            <label for="staff-alias">Apellidos del Agente</label>
            <input type="text" id="staff-alias" name="apellidos" placeholder="Ej. Romanoff" required>
          </div>

          <div class="input-group">
            <label for="staff-email">Correo electrónico corporativo</label>
            <input type="email" id="staff-email" name="email" placeholder="natasha@starkbistro.com" required>
          </div>

          <div class="input-group">
            <label for="staff-telefono">Id del Agente</label>
            <input 
            type="text" id="dni" name="dni" placeholder="112233445A" required maxlength="10">
          </div>

          <div class="input-group">
            <label for="staff-rol">Rol asignado</label>
            <select id="staff-rol" name="rol" required>
              <option value="1">Camarero (Control de mesas y servicio)</option>
              <option value="2">Encargado (Administración total y caja)</option>
            </select>
          </div>


          <div class="input-group">
            <label for="staff-password">Clave de autorización inicial</label>
            <input type="password" id="staff-password" name="password" placeholder="Mínimo 8 caracteres" minlength="8" required>
          </div>

          <div class="input-group">
            <label for="staff-password-confirm">Confirmar clave</label>
            <input type="password" id="staff-password-confirm" name="password_confirm" placeholder="Repite la contraseña" minlength="8" required>
          </div>
        </div>

        <div class="input-group">
            <label for="staff-password">Imagen del Agente</label>
            <input type="file" name="imagen" required>
          </div>

        <div class="form-footer-actions">
          <p class="helper-note">El nuevo miembro podrá iniciar sesión inmediatamente desde el portal principal con su correo y clave asignada.</p>

          <div class="btn-group">
            <button type="reset" class="btn-secondary">LIMPIAR CAMPOS</button>
            <button type="submit" class="btn-action btn-cyan">DAR DE ALTA EN EL SISTEMA</button>
          </div>
        </div>
      </form>
    </section>

    <!-- BLOQUE 2: DIRECTORIO Y BLOQUEO DE USUARIOS -->
    <section class="admin-section" aria-labelledby="titulo-directorio">
      <div class="section-heading">
        <div>
          <span class="section-kicker">SEGURIDAD Y PERMISOS</span>
          <h3 id="titulo-directorio">2. DIRECTORIO Y BLOQUEO DE CUENTAS</h3>
        </div>
      </div>

      <!-- Tabla de usuarios -->
      <div class="panel-card border-red">
        <div class="table-responsive">
          <table class="users-table">
            <thead>
              <tr>
                <th>Usuario</th>
                <th>Rol</th>
                <th>Correo / Información</th>
                <th>Estado</th>
                <th>Gestión de Acceso</th>
              </tr>
            </thead>
            <tbody>
              <?php
              /** Conectamos con la base de datos */
              include __DIR__ . '/../includes/conexion.php';
              
              /** Obtenemos los datos de todos los usuarios */
              $consulta="Select * from usuario";
              $result=mysqli_query($conn,$consulta);

              /** Variables */
              $cat = "";
              $rol = "";
              $cadrol = "";
              $cadestado = "ACTIVO";
              $estado = "active";
              $valorbloq = 1;
              $cadbloq = "BLOQUEO";

              
              /** Mostramos en la web todos los usuarios en la base de datos */
              while ($row=mysqli_fetch_array($result)){
                /** Comparamos el rol de cada uno */
                if($row['rol']==0){
                  $rol = "client";
                  $cadrol = "CLIENTE";
                }

                if($row['rol']==1){
                  $rol = "waiter";
                  $cadrol = "CAMARERO";
                }

                if($row['rol']==2){
                  $rol = "manager";
                  $cadrol = "ENCARGADO";
                }

                /** Comparamos el estado */
                if($row['baneado']==1){
                  $cadestado = "BLOQUEADO";
                  $estado = "blocked";
                  $cadbloq = "DESBLOQUEAR";
                  $valorbloq = 0;
                }


                echo"<tr>";
                   echo"<td>";
                     echo"<div class='user-cell'>";
                       echo"<strong>".$row['nombre']."</strong>";
                       echo"<span>ID #".$row['dni']." &bull; ".$cadrol."</span>";
                     echo"</div>";
                   echo"</td>";
                   echo"<td><span class='role-pill role-".$rol."'>".$cadrol."</span></td>";
                   echo"<td>";
                     echo"<div class='contact-cell'>";
                       echo"<span>".$row['email']."</span>";
                       echo"<small>Turno Completo</small>";
                     echo"</div>";
                   echo"</td>";
                   echo"<td><span class='status-badge status-".$estado."'>".$cadestado."</span></td>";
                   echo"<td>";
                     echo"<form class='block-form' action='actualizar_baneado.php' method='POST'>";
                       echo"<input type='hidden' name='usuario_id' value='".$row['dni']."'>";
                       echo"<input type='hidden' name='accion' value='".$valorbloq."'>";
                       echo"<button type='submit' class='btn-table btn-block'>".$cadbloq."</button>";
                     echo"</form>";
                   echo"</td>";
                 echo"</tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>
  </main>

  <footer class="main-footer">
    <p>&copy; 2026 Stark Bistro &bull; Control de Personal y Seguridad S.H.I.E.L.D.</p>
  </footer>

</body>
</html>