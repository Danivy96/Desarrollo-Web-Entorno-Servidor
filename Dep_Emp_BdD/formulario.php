<?php
include './funciones.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $accion = $_POST['enviarReg'] ?? '';
    $conn = null;
    $mensaje ="";

    try {
        $conn = conexionBdd();
        $conn->beginTransaction();

        if ($accion === 'altaDept') {
            regDep(
                $conn,
                $_POST["codDept"] ?? '',
                $_POST["nomDept"] ?? ''
            );
            $mensaje = "Se ha dado de alta el nuevo departamento";


        } elseif ($accion === 'altaEmpleado') {
            regEmp(
                $conn,
                $_POST["dniReg"] ?? '',
                $_POST["nomReg"] ?? '',
                $_POST["ap1Reg"] ?? '',
                $_POST["ap2Reg"] ?? '',
                $_POST["fechaReg"] ?? '',
                $_POST["salReg"] ?? ''
            );
            $mensaje = "Se ha dado de alta al empleado";
        }
        $conn->commit();

    } catch (PDOException $e) {
        if ($e->errorInfo[1] == 1062) {
            if ($mensaje = ($accion === 'altaDept')) {
                echo "El departamento ya existe.";
            }else{
                echo "El empleado ya existe.";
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
    <title>Empleado</title>
</head>

<body>
    <main>

        <!-- DEPARTAMENTO -->
        <div>
            <h1>Departamento</h1>
        </div>
        <section>
            <h2>Formulario Registro Empleado</h2>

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

        <!-- EMPLEADO -->
        <div>
            <h1>Empleado</h1>
        </div>
        <section>
            <h2>Formulario Alta Empleado</h2>

            <form name='registro' action=<?php echo $_SERVER["PHP_SELF"]; ?> method='post'>
                <div>
                    <div>
                        <strong>DNI:</strong><br />
                        <input type="text" name="dniReg" value="12345678Z" required />
                    </div>
                    <div>
                        <strong>Nombre:</strong><br />
                        <input type="text" name="nomReg" required />
                    </div>
                    <div>
                        <strong>Primer apellido:</strong><br />
                        <input type="text" name="ap1Reg" required />
                    </div>
                    <div>
                        <strong>Segundo apellido:</strong><br />
                        <input type="text" name="ap2Reg" required />
                    </div>
                    <div>
                        <strong>Fecha de nacimiento:</strong><br />
                        <input type="date" name="fechaReg" required />
                    </div>
                    <div>
                        <strong>Salario</strong><br />
                        <input type="text" name="aliasReg" required />
                    </div>
                </div>
                <div>
                    <button type="submit" name="enviarReg" value="altaEmpleado">Registrar empleado</button>
                    <button type="reset">Limpiar formulario</button>
                </div>
            </form>
        </section>

    </main>
</body>

</html>

<?php

?>