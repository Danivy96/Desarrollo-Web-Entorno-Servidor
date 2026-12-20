<?php
include 'funciones.php';

$nombres = nombres_valores_fich();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['valor'] ?? '');
    $valor = buscar_valor_fich($nombre);

    if ($valor === null) {
        echo "No se ha encontrado el valor seleccionado<br>";
    } else {
        //posiciones del array: 1 = último, 5 = máximo, 6 = mínimo
        $ultimo = a_numero($valor[1]);
        $maximo = a_numero($valor[5]);
        $minimo = a_numero($valor[6]);
    }
}

?>
<html>

<head>
    <TITLE>BOLSA 3 - ÚLTIMO, MÁXIMO Y MÍNIMO</TITLE>
</head>

<body>

    <h2>Último, máximo y mínimo de un valor</h2>

    <form name='bolsa' action="" method='post'>
        Valor bursátil:<BR>
        <select name='valor'>
            <?php foreach ($nombres as $n): ?>
                <option value="<?= htmlspecialchars($n) ?>" <?= (($_POST['valor'] ?? '') === $n) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($n) ?>
                </option>
            <?php endforeach; ?>
        </select><BR><BR>

        <input type="submit" value="Visualizar">
        <input type="button" value="Borrar" onclick="window.location.href='bolsa3.php'">
    </form>

    <?php if (isset($ultimo)): ?>
        <h3>Resultado</h3>
        El valor <b>Cotización</b> de <?= htmlspecialchars($valor[0]) ?> es <?= $ultimo ?><br>
        <b>Cotización Máxima</b> de <?= htmlspecialchars($valor[0]) ?> es <?= $maximo ?><br>
        <b>Cotización Mínima</b> de <?= htmlspecialchars($valor[0]) ?> es <?= $minimo ?><br>
    <?php endif; ?>

</body>

</html>
