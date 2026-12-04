<?php
include './funciones.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $mensaje = "";

    try {
        $conn = conexionBdd();
        $conn->beginTransaction();

        regDep(
            $conn,
            $_POST["codDept"] ?? '',
            $_POST["nomDept"] ?? ''
        );
        $mensaje = "Se ha dado de alta el nuevo departamento";
        $conn->commit();

    } catch (PDOException $e) {
        if ($e->errorInfo[1] == 1062) {
            if ($mensaje = ($accion === 'altaDept')) {
                echo "El departamento ya existe.";
            }

        } else {
            echo "Error:  " . $e->getMessage();
        }
        $conn->rollback(); //Poner el rollback(); para poder deshacer cualquier cosa y que no pete
    }
    $conn = null;
}

?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Departamento</title>
</head>

<body>
    <main>
        <div>
            <h1>Departamento</h1>
        </div>
        <section>
            <h2>Formulario Registro Departamento</h2>

            <form name='registro' action=<?php echo $_SERVER["PHP_SELF"]; ?> method='post'>
                <div>
                    <div>
                        <strong>Código departamento:</strong><br />
                        <input type="text" name="codDept" required />
                    </div>
                    <div>
                        <strong>Nombre departamento:</strong><br />
                        <input type="text" name="nomDept" required />
                    </div>
                </div>
                <div>
                    <button type="submit" name="enviarReg" value="altaDept">Registrar departamento</button>
                    <button type="reset">Limpiar formulario</button>
                </div>
            </form>
        </section>
    </main>
</body>

</html>

<?php

?>