<?php
$titulo = 'Iniciar Sesion';
require_once __DIR__ . '/../../backend/config/database.php';
require_once __DIR__ . '/../includes/header.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Todos los campos son obligatorios.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($password, $usuario['password'])) {
            $_SESSION['usuario_id'] = $usuario['id_usuario'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_email'] = $usuario['email'];
            $_SESSION['usuario_rol'] = $usuario['rol'];
            header('Location: ../index.php');
            exit;
        } else {
            $error = 'Email o contrasena incorrectos.';
        }
    }
}
?>

<h2>Iniciar Sesion</h2>
<form method="POST" class="auth-form">
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" name="email" id="email" required>
    </div>
    <div class="form-group">
        <label for="password">Contrasena</label>
        <input type="password" name="password" id="password" required minlength="6">
    </div>
    <button type="submit" class="btn btn-submit">Iniciar Sesion</button>
    <p class="form-footer">No tienes cuenta? <a href="register.php">Registrate</a></p>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
