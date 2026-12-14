<?php
function conexionBdd($servername = "localhost", $username = "root", $password = "", $dbname = "empresa")
{

    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    return $conn; //para empezar a manipular tablas

}

function regDep($conn, $cod_dpto, $nom_dpto)
{

    //Evitar inyección de código con prepare y bind parameters
    $stmt = $conn->prepare("INSERT INTO DEPARTAMENTO (cod_dpto,nom_dpto) 
							VALUES (:codDept,:nomDept)");
    $stmt->bindParam(':codDept', $cod_dpto);
    $stmt->bindParam(':nomDept', $nom_dpto);

    $stmt->execute();
}

function mostrarDep($conn)
{

    $stmt = $conn->prepare("
    SELECT COD_DPTO, NOM_DPTO FROM DEPARTAMENTO ORDER BY COD_DPTO");
    $stmt->execute();
    $stmt->setFetchMode(PDO::FETCH_ASSOC); //crea un array asociativo, por eso se recorre luego con el FOREACH
    $resultado = $stmt->fetchAll();
    if (count($resultado) === 0) {
        echo "No existe ningún departamento todavía";
    }
    foreach ($resultado as $fila) {
        echo "Código departamento: " . $fila["COD_DPTO"] . " |    Nombre departamneto: " . $fila["NOM_DPTO"] . "<br>";
    }

}

function nuevoCodDpto($conn)
{
    $stmt = $conn->prepare("SELECT MAX(COD_DPTO) AS ULTIMO
                            FROM DEPARTAMENTO
                            WHERE COD_DPTO LIKE 'D___'
                            FOR UPDATE");
    $stmt->execute();
    $fila = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($fila["ULTIMO"] === null) {
        $numero = 1; //Si no existe ningún departmento, empieza por 1 automáticamente
    } else {
        $numero = (int) substr($fila["ULTIMO"], 1) + 1; //Va añadiendo dígitos al final
    }

    if ($numero < 10) {
        $mensaje = "D00" . $numero;
    } elseif ($numero < 100) {
        $mensaje = "D0" . $numero;
    } else {
        $mensaje = "D" . $numero;
    }
    return $mensaje;

}

?>