<?php require_once __DIR__ . '/includes/header.php'; ?>
<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<section class="form-section">
    <div class="form-container">
        <h2>Crear Cuenta</h2>
        <p>Regístrate para empezar a comprar en Ferrapin 2.0</p>
        <form id="formRegistro" novalidate>
            <div class="form-group">
                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" required minlength="2" placeholder="Tu nombre">
                <span class="error-message"></span>
            </div>
            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" required placeholder="correo@ejemplo.com">
                <span class="error-message"></span>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required minlength="8" placeholder="Mínimo 8 caracteres">
                <span class="error-message"></span>
            </div>
            <div class="form-group">
                <label for="confirmar_password">Confirmar contraseña</label>
                <input type="password" id="confirmar_password" required placeholder="Repite la contraseña">
                <span class="error-message"></span>
            </div>
            <button type="submit" class="btn btn-primary btn-full">Registrarse</button>
        </form>
        <p class="form-footer">¿Ya tienes cuenta? <a href="/frontend/login.php">Inicia sesión</a></p>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
