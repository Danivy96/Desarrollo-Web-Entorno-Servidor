<?php
include './funciones.php';

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $conn = null;

    try {
        $conn = conexionBdd();
        $conn->beginTransaction();

        $codDpto = nuevoCodDpto($conn);

        regDep(
            $conn,
            $codDpto,
            trim($_POST["nomDept"] ?? '')
        );

        $conn->commit();
        $mensaje = "Se ha dado de alta el departamento con código " . $codDpto;



    } catch (PDOException $e) {
        if ($conn !== null && $conn->inTransaction()) {
            $conn->rollback(); //Deshacer si algo ha fallado
        }

        if (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062) {
            $mensaje = "El departamento ya existe.";
        } else {
            $mensaje = "Error: " . $e->getMessage();
        }
    }
    $conn = null;
}
try {
    $conn = conexionBdd();
    mostrarDep($conn);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
$conn = null;
?>


<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Alta Departamento</title>
</head>

<body>
    <main>
        <div>
            <h1>Departamento</h1>
        </div>
        <section>
            <h2>Formulario Alta Departamento</h2>

            <form name='altaDpto' action="<?php echo $_SERVER["PHP_SELF"]; ?>" method='post'>
                <div>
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