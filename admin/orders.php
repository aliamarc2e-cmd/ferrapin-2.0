<?php
$titulo = 'Gestionar Pedidos';
require_once '../config/database.php';
require_once '../includes/header.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['estado'])) {
    $id = (int)$_POST['id'];
    $estado = $_POST['estado'];
    $stmt = $pdo->prepare("UPDATE pedidos SET estado = ? WHERE id_pedido = ?");
    $stmt->execute([$estado, $id]);
    $mensaje = 'Estado del pedido actualizado.';
}

$stmt = $pdo->query("SELECT p.*, u.nombre AS usuario_nombre, u.email FROM pedidos p JOIN usuarios u ON p.usuario_id = u.id_usuario ORDER BY p.fecha DESC");
$pedidos = $stmt->fetchAll();
?>

<h2>Gestionar Pedidos</h2>
<?php if ($mensaje): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($mensaje); ?></div>
<?php endif; ?>

<table class="admin-table">
    <thead>
        <tr>
            <th>Nº Pedido</th>
            <th>Usuario</th>
            <th>Fecha</th>
            <th>Total</th>
            <th>Estado</th>
            <th>Acción</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($pedidos as $pedido): ?>
            <tr>
                <td>#<?php echo str_pad($pedido['id_pedido'], 6, '0', STR_PAD_LEFT); ?></td>
                <td><?php echo htmlspecialchars($pedido['usuario_nombre']); ?></td>
                <td><?php echo date('d/m/Y H:i', strtotime($pedido['fecha'])); ?></td>
                <td><?php echo number_format($pedido['total'], 2); ?> €</td>
                <td class="status-<?php echo $pedido['estado']; ?>"><?php echo ucfirst($pedido['estado']); ?></td>
                <td>
                    <form method="POST" class="status-form">
                        <input type="hidden" name="id" value="<?php echo $pedido['id_pedido']; ?>">
                        <select name="estado">
                            <option value="pendiente" <?php echo $pedido['estado'] === 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                            <option value="confirmado" <?php echo $pedido['estado'] === 'confirmado' ? 'selected' : ''; ?>>Confirmado</option>
                            <option value="enviado" <?php echo $pedido['estado'] === 'enviado' ? 'selected' : ''; ?>>Enviado</option>
                            <option value="entregado" <?php echo $pedido['estado'] === 'entregado' ? 'selected' : ''; ?>>Entregado</option>
                            <option value="cancelado" <?php echo $pedido['estado'] === 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                        </select>
                        <button type="submit" class="btn btn-sm">Actualizar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>
