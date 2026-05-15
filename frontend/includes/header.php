<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ferrapin 2.0 - <?php echo $titulo ?? 'Tu Ferreteria Online'; ?></title>
    <link rel="stylesheet" href="../frontend/css/style.css">
    <link rel="icon" type="image/x-icon" href="../frontend/assets/images/favicon.ico">
</head>
<body>
<header>
    <div class="container header-content">
        <a href="../frontend/index.php" class="logo">
            <h1>Ferrapin <span>2.0</span></h1>
        </a>
        <nav>
            <ul>
                <li><a href="../frontend/index.php">Inicio</a></li>
                <li><a href="../frontend/pages/catalog.php">Catalogo</a></li>
                <li><a href="../frontend/pages/cart.php">Carrito</a></li>
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <li><a href="../frontend/pages/history.php">Mis Pedidos</a></li>
                    <li><a href="../frontend/pages/logout.php">Cerrar Sesion</a></li>
                    <li><span class="user-name"><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></span></li>
                    <?php if ($_SESSION['usuario_rol'] === 'admin'): ?>
                        <li><a href="../frontend/admin/index.php" class="admin-link">Panel Admin</a></li>
                    <?php endif; ?>
                <?php else: ?>
                    <li><a href="../frontend/auth/login.php">Iniciar Sesion</a></li>
                    <li><a href="../frontend/auth/register.php" class="btn-register">Registrarse</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>
<main class="container">
