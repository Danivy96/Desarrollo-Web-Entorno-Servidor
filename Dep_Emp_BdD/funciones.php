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
							VALUES (:codDept,:nomDept");
    $stmt->bindParam(':codDept', $cod_dpto);
    $stmt->bindParam(':nomDept', $nom_dpto);

    $stmt->execute();
}

function regEmp($conn, $dni, $nombre, $ap1, $ap2, $fecnac, $sal): void
{
    //Evitar inyección de código con prepare y bind parameters
    $stmt = $conn->prepare(
        "INSERT INTO empleado (dni, nombre, ape1, ape2, fecnac, salario)
         VALUES (:dni, :nombre, :ape1, :ape2, :fecnac, :salario)"
    );
    $stmt->bindParam(':dni', $dni);
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':ape1', $ap1);
    $stmt->bindParam(':ape2', $ap2);
    $stmt->bindParam(':fecnac', $fecnac);
    $stmt->bindParam(':salario', $sal);

    $stmt->execute();
}

?>