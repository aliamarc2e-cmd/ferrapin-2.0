function mostrarError(input, mensaje) {
    var error = $(input).siblings('.error-message');
    $(input).addClass('error');
    error.text(mensaje);
}

function limpiarError(input) {
    var error = $(input).siblings('.error-message');
    $(input).removeClass('error');
    error.text('');
}

function validarCampo(input, validador, mensaje) {
    var valor = $(input).val().trim();
    if (!validador(valor)) {
        mostrarError(input, mensaje);
        return false;
    }
    limpiarError(input);
    return true;
}

$(document).ready(function() {
    $('#formRegistro').submit(function(e) {
        e.preventDefault();
        var valido = true;

        var nombre = $('#nombre').val().trim();
        if (nombre.length < 2) {
            mostrarError('#nombre', 'El nombre debe tener al menos 2 caracteres');
            valido = false;
        } else {
            limpiarError('#nombre');
        }

        var email = $('#email').val().trim();
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            mostrarError('#email', 'Correo electrónico no válido');
            valido = false;
        } else {
            limpiarError('#email');
        }

        var password = $('#password').val();
        if (password.length < 8) {
            mostrarError('#password', 'La contraseña debe tener al menos 8 caracteres');
            valido = false;
        } else {
            limpiarError('#password');
        }

        var confirmar = $('#confirmar_password').val();
        if (confirmar !== password) {
            mostrarError('#confirmar_password', 'Las contraseñas no coinciden');
            valido = false;
        } else {
            limpiarError('#confirmar_password');
        }

        if (!valido) return;

        $.post('/backend/api/auth/registro.php', {
            nombre: nombre,
            email: email,
            password: password
        }).done(function(resp) {
            alert(resp.mensaje);
            window.location.href = '/frontend/login.php';
        }).fail(function(xhr) {
            var err = xhr.responseJSON || { error: 'Error en el registro' };
            alert(err.error);
        });
    });

    $('#formLogin').submit(function(e) {
        e.preventDefault();
        var email = $('#email').val().trim();
        var password = $('#password').val();

        if (!email) {
            mostrarError('#email', 'El correo es requerido');
            return;
        }
        limpiarError('#email');

        if (!password) {
            mostrarError('#password', 'La contraseña es requerida');
            return;
        }
        limpiarError('#password');

        $.post('/backend/api/auth/login.php', {
            email: email,
            password: password
        }).done(function(resp) {
            window.location.href = '/frontend/index.php';
        }).fail(function(xhr) {
            var err = xhr.responseJSON || { error: 'Credenciales incorrectas' };
            alert(err.error);
        });
    });

    $('input').on('input', function() {
        limpiarError(this);
    });
});
