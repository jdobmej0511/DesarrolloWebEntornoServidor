<!-- Ejercicio 7: Catálogo de videojuegos con filtros (GET)
     (aquí va tu comentario con el enunciado) -->

<?php

// DATOS: lista de juegos. Cada juego es un array asociativo.
$juegos = [
    ['titulo' => 'Hollow Knight', 'genero' => 'Aventura', 'plataforma' => 'PC', 'anio' => 2017, 'precio' => 15],
    ['titulo' => 'Celeste', 'genero' => 'Plataformas', 'plataforma' => 'Switch', 'anio' => 2018, 'precio' => 20],
    ['titulo' => 'Stardew Valley', 'genero' => 'Simulación', 'plataforma' => 'PC', 'anio' => 2016, 'precio' => 14],
    ['titulo' => 'Forza Horizon 5', 'genero' => 'Carreras', 'plataforma' => 'Xbox', 'anio' => 2021, 'precio' => 60],
    ['titulo' => 'Zelda: Tears of the Kingdom', 'genero' => 'Aventura', 'plataforma' => 'Switch', 'anio' => 2023, 'precio' => 70],
    ['titulo' => 'God of War', 'genero' => 'Aventura', 'plataforma' => 'PlayStation', 'anio' => 2018, 'precio' => 40],
    ['titulo' => 'Mario Kart 8', 'genero' => 'Carreras', 'plataforma' => 'Switch', 'anio' => 2017, 'precio' => 50],
    ['titulo' => 'Cities: Skylines', 'genero' => 'Simulación', 'plataforma' => 'PC', 'anio' => 2015, 'precio' => 25],
    ['titulo' => 'Halo Infinite', 'genero' => 'Disparos', 'plataforma' => 'Xbox', 'anio' => 2021, 'precio' => 55],
    ['titulo' => 'Spider-Man', 'genero' => 'Aventura', 'plataforma' => 'PlayStation', 'anio' => 2018, 'precio' => 45],
];

// Listas de opciones válidas: sirven para generar el formulario y para validar lo que llega.
$generos = ['Aventura', 'Plataformas', 'Simulación', 'Carreras', 'Disparos'];
$plataformas = ['PC', 'Switch', 'Xbox', 'PlayStation'];

// PASO 2: leer los parámetros de la URL. Si no llegan, se usan valores por defecto:
// 'Todos' = sin filtro de género, [] = ninguna plataforma marcada, '' = sin filtro de precio, 'tabla' = vista por defecto.
$generoElegido = $_GET['genero'] ?? 'Todos';
$plataformasElegidas = $_GET['plataformas'] ?? [];
$precioMax = trim($_GET['precio_max'] ?? '');
$vista = $_GET['vista'] ?? 'tabla';

// Aquí se guarda un mensaje de error por cada parámetro inválido.
$errores = [];

// Con GET no vale mirar el método (siempre es GET). Se mira si ha llegado algún parámetro.
$enviado = !empty($_GET);

if ($enviado) {

    // Género válido: 'Todos' o uno de la lista. Si no, error y se vuelve a 'Todos' (no se filtra por género).
    if ($generoElegido !== 'Todos' && !in_array($generoElegido, $generos)) {
        $errores['genero'] = 'El género seleccionado no existe.';
        $generoElegido = 'Todos';
    }

    // Plataformas: tiene que ser un array, y cada plataforma tiene que estar en la lista.
    if (!is_array($plataformasElegidas)) {
        $errores['plataformas'] = 'Las plataformas no tienen un formato válido.';
    } else {
        foreach ($plataformasElegidas as $plataformaElegida) {
            if (!in_array($plataformaElegida, $plataformas)) {
                $errores['plataformas'] = 'Alguna de las plataformas seleccionadas no existe.';
            }
        }
    }
    // Si hubo cualquier error en plataformas, se vacía el array (no se filtra y es seguro usarlo con in_array).
    if (isset($errores['plataformas'])) {
        $plataformasElegidas = [];
    }

    // Precio: si no está vacío, debe ser un entero mayor o igual que 0. Si falla, error y sin filtro de precio.
    $opcionesPrecio = ['options' => ['min_range' => 0]];
    if ($precioMax !== '' && filter_var($precioMax, FILTER_VALIDATE_INT, $opcionesPrecio) === false) {
        $errores['precio_max'] = 'El precio máximo debe ser un entero mayor o igual que 0.';
        $precioMax = '';
    }

    // Vista: solo 'tabla' o 'tarjetas'. Si no, error y se usa 'tabla'.
    if ($vista !== 'tabla' && $vista !== 'tarjetas') {
        $errores['vista'] = 'Esa vista no es válida.';
        $vista = 'tabla';
    }
}

// PASO 4: filtrar los juegos. Se recorre la lista y se guardan en $resultados los que cumplan TODOS los filtros activos.
$resultados = [];

foreach ($juegos as $juego) {
    // Se empieza suponiendo que el juego se muestra, y cada filtro puede descartarlo.
    $mostrar = true;

    // Filtro de género: solo si hay uno elegido y el juego es de otro género.
    if ($generoElegido !== 'Todos' && $juego['genero'] !== $generoElegido) {
        $mostrar = false;
    }

    // Filtro de plataformas: solo si se marcó alguna y la del juego no está entre ellas.
    if (!empty($plataformasElegidas) && !in_array($juego['plataforma'], $plataformasElegidas)) {
        $mostrar = false;
    }

    // Filtro de precio: solo si hay precio máximo y el juego cuesta más. (int) convierte el texto a número.
    if ($precioMax !== '' && $juego['precio'] > (int) $precioMax) {
        $mostrar = false;
    }

    // Si ningún filtro lo descartó, el juego pasa a los resultados.
    if ($mostrar) {
        $resultados[] = $juego;
    }
}

// count() devuelve cuántos elementos tiene un array: aquí, cuántos juegos han pasado el filtro.
$total = count($resultados);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de videojuegos</title>
    <!-- Bootstrap por CDN: se usa para la tabla y las tarjetas -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container my-4">

        <h1>Catálogo de videojuegos</h1>

        <!-- Lista de errores: solo aparece si hay alguno -->
        <?php if (!empty($errores)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errores as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
        <?php endif ?>

        <!-- Formulario con método GET: los datos viajan en la URL -->
        <form method="get" class="mb-4">

            <!-- PASO 3: cada campo conserva lo elegido. En el select, 'selected' marca la opción que coincide. -->
            <label for="genero">Género:</label>
            <select name="genero" id="genero">
                <option value="Todos" <?= $generoElegido === 'Todos' ? 'selected' : '' ?>>Todos</option>
                <?php foreach ($generos as $genero): ?>
                    <option value="<?= $genero ?>" <?= $genero === $generoElegido ? 'selected' : '' ?>><?= $genero ?></option>
                <?php endforeach ?>
            </select>
            <br><br>

            <!-- Checkboxes: el id es único por plataforma y 'checked' se pone si está entre las elegidas -->
            <?php foreach ($plataformas as $plataforma): ?>
                <label for="plataforma_<?= $plataforma ?>"><?= $plataforma ?></label>
                <input type="checkbox" id="plataforma_<?= $plataforma ?>" name="plataformas[]" value="<?= $plataforma ?>" <?= in_array($plataforma, $plataformasElegidas) ? 'checked' : '' ?>>
                &nbsp;&nbsp;
            <?php endforeach ?>
            <br><br>

            <!-- Precio: el value conserva lo escrito, escapado con htmlspecialchars porque viene de la URL -->
            <label for="precio">Precio máximo: </label>
            <input type="number" id="precio" name="precio_max" min="0" value="<?= htmlspecialchars($precioMax) ?>">
            <br><br>

            <!-- Radios: mismo name (solo se puede elegir uno) y 'checked' en el que coincide con $vista -->
            <strong>Vista:</strong>
            <input type="radio" id="tabla" name="vista" value="tabla" <?= $vista === 'tabla' ? 'checked' : '' ?>>
            <label for="tabla">Tabla</label>
            <input type="radio" id="tarjeta" name="vista" value="tarjetas" <?= $vista === 'tarjetas' ? 'checked' : '' ?>>
            <label for="tarjeta">Tarjetas</label>
            <br><br>

            <button type="submit" class="btn btn-primary">Filtrar</button>

            <!-- PASO 5: href="?" vuelve a esta misma página sin ningún parámetro en la URL -->
            <a href="?" class="btn btn-secondary">Limpiar filtros</a>
        </form>

        <!-- PASO 5: resultados -->
        <p><strong><?= $total ?> juegos encontrados</strong></p>

        <?php if ($total === 0): ?>
            <!-- Ningún juego cumple los filtros -->
            <p>No hay juegos con esos criterios</p>

        <?php elseif ($vista === 'tabla'): ?>
            <!-- Vista tabla: una fila por juego, generada con foreach. Todo se escapa con htmlspecialchars. -->
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Género</th>
                        <th>Plataforma</th>
                        <th>Año</th>
                        <th>Precio</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resultados as $juego): ?>
                        <tr>
                            <td><?= htmlspecialchars($juego['titulo']) ?></td>
                            <td><?= htmlspecialchars($juego['genero']) ?></td>
                            <td><?= htmlspecialchars($juego['plataforma']) ?></td>
                            <td><?= htmlspecialchars($juego['anio']) ?></td>
                            <td><?= htmlspecialchars($juego['precio']) ?> €</td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>

        <?php else: ?>
            <!-- Vista tarjetas: una tarjeta Bootstrap por juego, en una fila con columnas -->
            <div class="row">
                <?php foreach ($resultados as $juego): ?>
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($juego['titulo']) ?></h5>
                                <p class="card-text">
                                    <?= htmlspecialchars($juego['genero']) ?> ·
                                    <?= htmlspecialchars($juego['plataforma']) ?> ·
                                    <?= htmlspecialchars($juego['anio']) ?>
                                </p>
                                <p class="card-text"><strong><?= htmlspecialchars($juego['precio']) ?> €</strong></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach ?>
            </div>
        <?php endif ?>

    </div>
</body>

</html>