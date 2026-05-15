<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ferrapin 2.0 - <?php echo $titulo ?? 'Tu Ferretería Online'; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
</head>
<body>
<header>
    <div class="container header-content">
        <a href="index.php" class="logo">
            <h1>Ferrapin <span>2.0</span></h1>
        </a>
        <nav>
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="products/catalog.php">Catálogo</a></li>
                <li><a href="cart/cart.php">Carrito</a></li>
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <li><a href="orders/history.php">Mis Pedidos</a></li>
                    <li><a href="auth/logout.php">Cerrar Sesión</a></li>
                    <li><span class="user-name"><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></span></li>
                    <?php if ($_SESSION['usuario_rol'] === 'admin'): ?>
                        <li><a href="admin/" class="admin-link">Panel Admin</a></li>
                    <?php endif; ?>
                <?php else: ?>
                    <li><a href="auth/login.php">Iniciar Sesión</a></li>
                    <li><a href="auth/register.php" class="btn-register">Registrarse</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>
<main class="container">
