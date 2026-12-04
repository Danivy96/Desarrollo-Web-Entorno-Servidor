<?php
function agregar_registro_delim($dniReg,$nomReg, $ap1Reg, $ap2Reg, $fechReg,$saldoReg)
{
    $fichero = "./formulario.txt";

    //$linea = $nombre . "##" . $apellido1 . "##" . $apellido2 . "##" . $fecnac . "##" . $localidad . PHP_EOL;
    $linea = implode("##", [$dniReg, $nomReg, $ap1Reg, $ap2Reg, $fechReg, $saldoReg]) . "\n";
    //PHP_EOL es un salto de página del propio programa

    $file = fopen($fichero, "a");
    //a de append, para evitar que borre lineas 
    fwrite($file, $linea);
    fclose($file);
}

?>