<?php
$titulo = 'Panel de Administracion';
require_once __DIR__ . '/../../backend/config/database.php';
require_once __DIR__ . '/../includes/header.php';
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'admin') { header('Location: ../auth/login.php'); exit; }

$totalProductos = $pdo->query("SELECT COUNT(*) FROM productos")->fetchColumn();
$totalUsuarios = $pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
$totalPedidos = $pdo->query("SELECT COUNT(*) FROM pedidos")->fetchColumn();
$ingresos = $pdo->query("SELECT COALESCE(SUM(total), 0) FROM pedidos WHERE estado != 'cancelado'")->fetchColumn();
?>

<h2>Panel de Administracion</h2>
<div class="admin-stats">
    <div class="stat-card"><h3><?php echo $totalProductos; ?></h3><p>Productos</p><a href="products.php">Gestionar</a></div>
    <div class="stat-card"><h3><?php echo $totalUsuarios; ?></h3><p>Usuarios</p><a href="users.php">Gestionar</a></div>
    <div class="stat-card"><h3><?php echo $totalPedidos; ?></h3><p>Pedidos</p><a href="orders.php">Gestionar</a></div>
    <div class="stat-card"><h3><?php echo number_format($ingresos, 2); ?> EUR</h3><p>Ingresos Totales</p></div>
</div>
<div class="admin-links">
    <a href="products.php" class="btn btn-submit">Gestionar Productos</a>
    <a href="orders.php" class="btn btn-submit">Gestionar Pedidos</a>
    <a href="users.php" class="btn btn-submit">Gestionar Usuarios</a>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
