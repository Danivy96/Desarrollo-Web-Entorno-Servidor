<?php

function leer_bolsa_fich()
{
    $fichero = __DIR__ . "/../ibex35.txt";

    $lineas = file($fichero, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    if ($lineas === false) {
        return [];
    }

    //la primera línea es la cabecera (Valor, Último, Var. %...), no es un valor bursátil
    array_shift($lineas);

    $valores = [];

    foreach ($lineas as $linea) {
        //por si el fichero no está en UTF-8 (tildes de TELEFÓNICA, etc.)
        if (!mb_check_encoding($linea, 'UTF-8')) {
            $linea = mb_convert_encoding($linea, 'UTF-8', 'Windows-1252');
        }

        if (trim($linea) === "") {
            continue;
        }

        //separa por espacios; los 9 últimos trozos son: último, var%, var, ac.% año, máx, mín, vol, capit, hora
        $partes = preg_split('/\s+/', trim($linea));

        if (count($partes) < 10) {
            continue;
        }

        //el nombre es todo lo que queda antes de los 9 campos (puede tener espacios)
        $nombre = implode(" ", array_slice($partes, 0, -9));
        $campos = array_slice($partes, -9);

        //se guardan nombre + 8 campos, sin la hora (último campo)
        $valores[] = array_merge([$nombre], array_slice($campos, 0, 8));
    }

    return $valores;
}

//busca un valor bursátil por su nombre (sin distinguir mayúsculas/minúsculas)
//devuelve el array con sus datos o null si no existe
function buscar_valor_fich($nombre)
{
    $nombre = mb_strtoupper(trim($nombre));

    foreach (leer_bolsa_fich() as $valor) {
        if (mb_strtoupper($valor[0]) === $nombre) {
            return $valor;
        }
    }

    return null;
}

?>
