<?php
$titulo = 'Gestionar Usuarios';
require_once '../config/database.php';
require_once '../includes/header.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$stmt = $pdo->query("SELECT id_usuario, nombre, email, rol, created_at FROM usuarios ORDER BY created_at DESC");
$usuarios = $stmt->fetchAll();
?>

<h2>Usuarios Registrados</h2>
<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Registro</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($usuarios as $u): ?>
            <tr>
                <td><?php echo $u['id_usuario']; ?></td>
                <td><?php echo htmlspecialchars($u['nombre']); ?></td>
                <td><?php echo htmlspecialchars($u['email']); ?></td>
                <td><?php echo ucfirst($u['rol']); ?></td>
                <td><?php echo date('d/m/Y', strtotime($u['created_at'])); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>
