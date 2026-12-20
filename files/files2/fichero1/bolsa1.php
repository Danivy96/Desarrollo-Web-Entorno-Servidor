<?php
include './funciones.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $valores = leer_bolsa_fich();
}

?>
<html>

<head>
    <TITLE>BOLSA 1 - VALORES DEL IBEX35</TITLE>
</head>

<body>

    <h2>Mostrar todos los valores del IBEX35</h2>

    <form name='bolsa' action="" method='post'>
        <input type="submit" value="Mostrar valores del IBEX35">
    </form>

    <?php if (isset($valores)): ?>

        <?php if (count($valores) == 0): ?>
            No se han podido leer los valores de ibex35.txt<br>
        <?php else: ?>
            <h3>Valores del IBEX35</h3>
            <table border="1" cellpadding="4">
                <tr>
                    <th>Valor</th>
                    <th>Último</th>
                    <th>Var. %</th>
                    <th>Var.</th>
                    <th>Ac. % año</th>
                    <th>Máx.</th>
                    <th>Mín.</th>
                    <th>Vol.</th>
                    <th>Capit.</th>
                </tr>
                <?php foreach ($valores as $valor): ?>
                    <tr>
                        <?php foreach ($valor as $dato): ?>
                            <td><?= htmlspecialchars($dato) ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </table>
            <br>
            Total de valores mostrados: <?= count($valores) ?>
        <?php endif; ?>

    <?php endif; ?>

</body>

</html>