<?php

function validacion($dato, $max = 255)
{
    $dato = trim($dato);
    $dato = preg_replace('/[\x00-\x1F\x7F]/', '', $dato); // quita saltos de línea y caracteres de control
    $dato = str_replace('##', '', $dato);                 // por si luego se usa en el fichero con delimitador
    return mb_strcut($dato, 0, $max);                     // corta al tamaño del campo sin partir tildes
}

function agregar_alumno_fich($nombre, $apellido1, $apellido2, $fecnac, $localidad)
{
    $f_nombre = str_pad($nombre, 40, " ", STR_PAD_RIGHT);
    $f_apellido1 = str_pad($apellido1, 41, " ", STR_PAD_RIGHT);
    $f_apellido2 = str_pad($apellido2, 42, " ", STR_PAD_RIGHT);
    $f_fecnac = str_pad($fecnac, 10, " ", STR_PAD_RIGHT);
    $f_localidad = str_pad($localidad, 27, " ", STR_PAD_RIGHT);

    $linea = $f_nombre . $f_apellido1 . $f_apellido2 . $f_fecnac . $f_localidad . "\n";

    $file = fopen("alumnos1.txt", "a");
    //a de append
    fwrite($file, $linea);
    fclose($file);

    //Otra alternativa, con una sola linea
    //file_put_contents("alumnos1.txt", $linea, FILE_APPEND);
    //por si acaso un append para no borrar las lineas, yt que escriba en la siguiente linea dejando intacto la anterior
}

function agregar_alumno_delim($nombre, $apellido1, $apellido2, $fecnac, $localidad)
{
    $fichero = "alumnos2.txt";

    //$linea = $nombre . "##" . $apellido1 . "##" . $apellido2 . "##" . $fecnac . "##" . $localidad . PHP_EOL;
    $linea = implode("##", ["$nombre", "$apellido1", "$apellido2", "$fecnac", "$localidad"]) . "\n";
    //PHP_EOL es un salto de página del propio programa

    $file = fopen($fichero, "a");
    //a de append
    fwrite($file, $linea);
    fclose($file);

    //Otra alternativa, con una sola linea
    //file_put_contents("alumnos2.txt", $linea, FILE_APPEND);
    //por si acaso un append para no borrar las lineas, yt que escriba en la siguiente linea dejando intacto la anterior
}

function leer_alumnos_fich()
{

    $fichero = "../fichero1/alumnos1.txt";

    /*
    $file = fopen($fichero, "r");
    while (($linea = fgets($file)) !== false) {
        $linea = rtrim($linea, "\r\n");
    */
    $lineas = file($fichero, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    if ($lineas === false) {
        return [];
    }

    $alumnos = [];

    foreach ($lineas as $linea) {
        $alumnos[] = [
            trim(substr($linea, 0, 40)),
            trim(substr($linea, 40, 41)),
            trim(substr($linea, 81, 42)),
            trim(substr($linea, 123, 10)),
            trim(substr($linea, 133, 27))
        ];
    }

    return $alumnos;
}

function leer_alumnos_fich_delim()
{
    $alumnos = array();
    $fichero = "../fichero2/alumnos2.txt";

    $lineas = file($fichero, FILE_IGNORE_NEW_LINES);

    if ($lineas === false) {
        return [];
    }

    foreach ($lineas as $linea) {
        if (trim($linea) === "") {
            continue;
        }
        $alumnos[] = explode("##", $linea);
    }

    return $alumnos;
}

function mostrar_fichero($fichero)
{
    return file($fichero, FILE_IGNORE_NEW_LINES);
}

function mostrar_linea($fichero, $n)
{
    $lineas = file($fichero, FILE_IGNORE_NEW_LINES);

    if ($n < 1 || $n > count($lineas)) {
        return null;
    }
    return [$lineas[$n - 1]];
}

function mostrar_n_lineas($fichero, $n)
{
    $lineas = file($fichero, FILE_IGNORE_NEW_LINES);
    return array_slice($lineas, 0, $n);
}

?>