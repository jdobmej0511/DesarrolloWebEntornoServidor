<?php

if (isset($_POST["guardar"])) {
    setcookie('nombre', $_POST["nombre"], time() + 7*24*60*60);
    header("Location: er_t05_ej01.php");
    exit;
}

if (isset($_POST["borrar"])) {
    setcookie('nombre', '', time() - 7*24*60*60);
    header("Location: er_t05_ej01.php");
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
    <?php if(isset($_COOKIE["nombre"])): ?>
        <p>Buenvenido de nuevo <?= htmlspecialchars($_COOKIE['nombre']) ?></p>
        <button type="submit" name="borrar">Borrar</button>
    <?php else: ?>
        <label for="nombre">Nombre: </label>
        <input type="text" name="nombre" id="nombre" required>
        <button type="submit" name="guardar">Guardar</button>
    <?php endif; ?>
</form>

</body>
</html>