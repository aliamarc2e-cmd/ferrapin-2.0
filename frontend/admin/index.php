<?php
require_once __DIR__ . '/../../backend/config/session.php';
require_once __DIR__ . '/../../backend/middleware/auth.php';
verificarAdmin();
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/navbar.php'; ?>

<section class="admin">
    <h2>Panel de Administración</h2>
    <div class="admin-grid">
        <a href="/frontend/admin/productos.php" class="admin-card">
            <div class="admin-icon">&#128230;</div>
            <h3>Gestión de Productos</h3>
            <p>Añadir, modificar y eliminar productos del catálogo.</p>
        </a>
        <a href="/frontend/admin/pedidos.php" class="admin-card">
            <div class="admin-icon">&#128203;</div>
            <h3>Gestión de Pedidos</h3>
            <p>Ver y actualizar el estado de los pedidos.</p>
        </a>
        <a href="/frontend/admin/usuarios.php" class="admin-card">
            <div class="admin-icon">&#128101;</div>
            <h3>Usuarios</h3>
            <p>Ver usuarios registrados en la plataforma.</p>
        </a>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
