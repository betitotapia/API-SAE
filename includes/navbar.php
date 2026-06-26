    <!-- Dropdown Structure -->

    <?php
    $currentUser = function_exists('auth_user') ? auth_user() : null;
    $isAdmin = function_exists('auth_is_admin') ? auth_is_admin() : false;
    ?>

    <?php if ($isAdmin): ?>
      <ul id="altas-dropdown" class="dropdown-content">
        <li><a href="alta_multialmacen.php">Multialmacen</a></li>
        <li><a href="alta_productos.php">Producto</a></li>
      </ul>
    <?php endif; ?>

    <nav>
    <div class="nav-wrapper">
      <a href="index.php" class="brand-logo">SUMED-SAE_2</a>
      <a href="#!" data-target="mobile-demo" class="sidenav-trigger"><i class="material-icons">menu</i></a>
      <ul class="right hide-on-med-and-down">
        <li><a href="index.php">Inicio</a></li>
        <li><a href="back_order.php">Back-Order</a></li>
        <li><a href="ordenes_compra.php">Ordenes Compra</a></li>
        <li><a href="recepciones.php">Recepciones</a></li>
        <li><a href="productos2.php">Productos y Servicios</a></li>
        <!-- <li><a href="movimientos_inventario.php">Movimientos Inventario</a></li> -->
        <!-- <li><a href="lotes.php">Lotes</a></li> -->
        <?php if ($isAdmin): ?>
          <li><a href="clientes.php">Clientes</a></li>
          <li><a href="proveedores.php">Proveedores</a></li>
          <li><a class="dropdown-trigger" href="#!" data-target="altas-dropdown">Altas<i class="material-icons right">arrow_drop_down</i></a></li>
        <?php endif; ?>
        <li><a href="almacen.php">Almacenes</a></li>
        <?php if ($currentUser): ?>
          <li><a href="logout.php">Salir</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </nav>

  <ul class="sidenav" id="mobile-demo">
        <li><a href="index.php">INICIO</a></li>
        <li><a href="back_order.php">Back-Order</a></li>
        <li><a href="ordenes_compra.php">Ordenes Compra</a></li>
        <li><a href="recepciones.php">Recepciones</a></li>
        <li><a href="productos2.php">Productos y Servicios</a></li>
        <!-- <li><a href="movimientos_inventario.php">Movimientos Inventario</a></li> -->
        <!-- <li><a href="lotes.php">Lotes</a></li> -->
        <?php if ($isAdmin): ?>
          <li><a href="clientes.php">Clientes</a></li>
          <li><a href="proveedores.php">Proveedores</a></li>
          <li><a class="subheader">Altas</a></li>
          <li><a href="alta_multialmacen.php">Multialmacen</a></li>
          <li><a href="alta_productos.php">Producto</a></li>
        <?php endif; ?>
        <li><a href="almacen.php">Almacenes</a></li>
        <?php if ($currentUser): ?>
          <li><a href="logout.php">Salir</a></li>
        <?php endif; ?>
      </ul>

      <script>
        document.addEventListener('DOMContentLoaded', function() {
          if (!window.M || !M.Sidenav) {
            return;
          }

          var sidenavs = document.querySelectorAll('.sidenav');
          M.Sidenav.init(sidenavs);

          var dropdowns = document.querySelectorAll('.dropdown-trigger');
          M.Dropdown.init(dropdowns, {
            constrainWidth: false,
            coverTrigger: false
          });
        });
      </script>
          
