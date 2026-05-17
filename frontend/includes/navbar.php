<nav class="navbar">
    <div class="container">
        <a href="/frontend/index.php" class="logo">
            <span class="logo-icon">&#9881;</span> Ferrapin 2.0
        </a>
        <button class="menu-toggle" id="menuToggle">&#9776;</button>
        <ul class="nav-menu" id="navMenu">
            <li><a href="/frontend/index.php">Inicio</a></li>
            <li><a href="/frontend/catalogo.php">Catálogo</a></li>
            <li><a href="/frontend/carrito.php">Carrito
                <?php if (isset($_SESSION['carrito']) && count($_SESSION['carrito']) > 0): ?>
                    <span class="badge"><?= count($_SESSION['carrito']) ?></span>
                <?php endif; ?>
            </a></li>
            <?php if (isset($_SESSION['usuario_id'])): ?>
                <li><a href="/frontend/perfil.php">Mi Perfil</a></li>
                <?php if (isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'admin'): ?>
                    <li><a href="/frontend/admin/index.php">Admin</a></li>
                <?php endif; ?>
                <li><a href="#" id="cerrarSesion">Cerrar Sesión</a></li>
            <?php else: ?>
                <li><a href="/frontend/login.php">Iniciar Sesión</a></li>
                <li><a href="/frontend/registro.php" class="btn-registro">Registrarse</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
<main class="container">
