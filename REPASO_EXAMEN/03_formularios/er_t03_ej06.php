<!-- Ejercicio 1: Registro de usuario con todas las validaciones

Formulario con nombre, email, edad, contraseña, repetir contraseña y casilla "acepto las condiciones".

El nombre debe tener entre 3 y 20 caracteres una vez quitados los espacios sobrantes.
El email debe ser válido y la edad un entero entre 18 y 99, los dos con filter_var.
La contraseña debe tener al menos 8 caracteres y coincidir con la repetición.
Las condiciones deben estar marcadas.
Cada campo muestra su propio mensaje de error debajo, y los campos válidos conservan su valor. Las contraseñas nunca se vuelven a escribir en el campo.
Si todo es correcto, el formulario desaparece y se muestra un resumen sin la contraseña. -->


<?php

$nombre = trim($_POST['nombre'] ?? '');
$email = trim($_POST['email'] ?? '');
$edad = trim($_POST['edad'] ?? '');
$contrasena = $_POST['contrasena'] ?? '';
$contrasena2 = $_POST['contrasena2'] ?? '';

$condiciones = isset($_POST['condiciones']);

$errores = [];

$enviado = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($enviado) {

    if (strlen($nombre) < 3 || strlen($nombre) > 20) {
        $errores['nombre'] = 'El nombre introducido debe tener entre 3 y 20 caracteres';
    }

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errores['email'] = 'El email no es valido';
    }

    $opcionesEdad = ['options' => ['min_range' => 18, 'max_range' => 99]];
    if (filter_var($edad, FILTER_VALIDATE_INT, $opcionesEdad) === false) {
        $errores['edad'] = 'La edad es incorrecta';
    }

    if (strlen($contrasena) < 8) {
        $errores['contrasena'] = 'La contraseña debe tener 8 caracteres';
    }

    if ($contrasena !== $contrasena2) {
        $errores['contrasena2'] = 'Las contraseñas no coinciden';
    }

    if (!$condiciones) {
        $errores['condiciones'] = 'Debe aceptar las condiciones';
    }
}

$correcto = empty($errores) && $enviado;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <h1>Formulario de registro</h1>

    <?php if ($correcto): ?>
        <?= 'Hola ' . htmlspecialchars($nombre) . ' tu email es ' . htmlspecialchars($email) . ' tienes ' . htmlspecialchars($edad) . ' años.' ?>

    <?php else: ?>
        <form method="post">

            <label for="nombre">Nombre: </label>
            <input type="text" name="nombre" id="nombre" value="<?= htmlspecialchars($nombre) ?>" minlength="3" maxlength="20" required>
            <?php if (isset($errores['nombre'])): ?>
                <?= $errores['nombre'] ?>
            <?php endif ?>
            <br><br>

            <label for="email">Email: </label>
            <input type="email" name="email" id="email" value="<?= htmlspecialchars($email) ?>" required>
            <?php if (isset($errores['email'])): ?>
                <?= $errores['email'] ?>
            <?php endif ?>
            <br><br>

            <label for="edad">Edad: </label>
            <input type="number" name="edad" id="edad" value="<?= htmlspecialchars($edad) ?>" min="18" max="99" required>
            <?php if (isset($errores['edad'])): ?>
                <?= $errores['edad'] ?>
            <?php endif ?>
            <br><br>

            <label for="contrasena">Contraseña: </label>
            <input type="password" name="contrasena" id="contrasena" minlength="8" required>
            <?php if (isset($errores['contrasena'])): ?>
                <?= $errores['contrasena'] ?>
            <?php endif ?>
            <br><br>

            <label for="contrasena2">Confirmar contraseña: </label>
            <input type="password" name="contrasena2" id="contrasena2" minlength="8" required>
            <?php if (isset($errores['contrasena2'])): ?>
                <?= $errores['contrasena2'] ?>
            <?php endif ?>
            <br><br>

            <input type="checkbox" name="condiciones" id="condiciones" <?= $condiciones ? 'checked' : '' ?> required>
            <label for="condiciones">Acepto las condiciones</label>
            <?php if (isset($errores['condiciones'])): ?>
                <?= $errores['condiciones'] ?>
            <?php endif ?>
            <br><br>

            <button type="submit">Enviar Registro</button>
        </form>
    <?php endif ?>
</body>

</html>