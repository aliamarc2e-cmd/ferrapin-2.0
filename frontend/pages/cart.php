<?php
$titulo = 'Carrito de Compra';
require_once __DIR__ . '/../../backend/config/database.php';
require_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../auth/login.php');
    exit;
}
?>

<h2>Tu Carrito</h2>
<div id="cart-content">
    <p class="loading">Cargando carrito...</p>
</div>
<div class="cart-actions">
    <a href="../pages/catalog.php" class="btn">Seguir Comprando</a>
    <a href="checkout.php" class="btn btn-submit" id="checkout-btn">Realizar Pedido</a>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
