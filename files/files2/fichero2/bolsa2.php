<?php
include './funciones.php';

$etiquetas = ["Valor", "Último", "Variación %", "Variación", "Ac. % año", "Máximo", "Mínimo", "Volumen", "Capitalización"];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');

    if ($nombre === '') {
        echo "Debes introducir el nombre de un valor<br>";
    } else {
        $valor = buscar_valor_fich($nombre);
    }
}

?>
<html>

<head>
    <TITLE>BOLSA 2 - BUSCAR UN VALOR</TITLE>
</head>

<body>

    <h2>Buscar un valor por su nombre</h2>

    <form name='bolsa' action="" method='post'>
        Nombre del valor:<BR>
        <input type='text' name='nombre' size=30 maxlength=30 required
            value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>"><BR>
        Ejemplo: ACCIONA, AENA, BBVA...<BR><BR>

        <input type="submit" value="Buscar valor">
        <input type="reset" value="Limpiar">
    </form>

    <?php if (isset($valor)): ?>

        <?php if ($valor === null): ?>
            No se ha encontrado el valor "<?= htmlspecialchars($nombre) ?>" en ibex35.txt<br>
        <?php else: ?>
            <h3>Datos de cotización de <?= htmlspecialchars($valor[0]) ?></h3>
            <table border="1" cellpadding="4">
                <?php foreach ($valor as $cont => $dato): ?>
                    <tr>
                        <td><b><?= $etiquetas[$cont] ?>:</b></td>
                        <td><?= htmlspecialchars($dato) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>

    <?php endif; ?>

</body>

</html>
