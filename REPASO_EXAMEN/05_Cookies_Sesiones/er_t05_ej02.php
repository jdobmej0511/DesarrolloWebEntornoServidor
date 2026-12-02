<?php

session_start();

$usuarioCorrecto = 'admin';
$contrasenaCorrecta = '1234';

if (isset($_POST['entrar'])) {
    if ($_POST['usuario'] === $usuarioCorrecto && $_POST['contrasena'] === $contrasenaCorrecta) {
        $_SESSION['usuario'] = $usuarioCorrecto;
        header("Location: er_t05_ej02.php");
        exit;
    }
}

if (isset($_POST['salir'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: er_t05_ej02.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form method="post">
    <?php if(isset($_SESSION['usuario'])): ?>
        <p>Hola <?= htmlspecialchars($_SESSION['usuario']) ?></p>
        <button type="submit" name="salir">Salir</button>
    <?php else: ?>
        <label for="usuario">Usuario: </label>
        <input type="text" name="usuario" id="usuario" required><br><br>

        <label for="contrasena">Contraseña: </label>
        <input type="password" name="contrasena" id="contrasena" required><br><br>

        <button type="submit" name="entrar">Entrar</button>
    <?php endif; ?>
</form>

</body>
</html>