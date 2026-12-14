<?php
/*Inserción en tabla Prepared Statement- mysql PDO*/

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "empresa";


try {
    //1 PASO. Conexión
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    //2. Evitar inyección de código (prepare) y bind parameters
    $stmt = $conn->prepare("
    SELECT D.NOM_DPTO, E.NOMBRE, E.APE1, E.APE2
     FROM DEPARTAMENTO D, DEP_EMP DE, EMPLEADO E
     WHERE D.COD_DPTO = DE.COD_DPTO
       AND DE.DNI = E.DNI
       AND D.NOM_DPTO = :NOM_DPTO
       AND FECFIN IS NULL;
    ");
    $stmt->bindParam(':NOM_DPTO', $nombre);
    $nombre = 'MARKETING';
    $stmt->execute();
    $stmt->setFetchMode(PDO::FETCH_ASSOC); //crea un array asociativo, por eso se recorre luego con el FOREACH
    $resultado = $stmt->fetchAll();
    foreach ($resultado as $fila) {
        echo "Nombre departamento: " . $fila["NOM_DPTO"] . " |    Nombre empleado: " . $fila["NOMBRE"] . " ". $fila["APE1"] . " " . $fila["APE2"]. "<br>";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
$conn = null;

?>
