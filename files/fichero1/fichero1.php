<?php
include 'funciones.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = validacion($_POST['nombre'] ?? '', 40);
    $apellido1 = validacion($_POST['apellido1'] ?? '', 41);
    $apellido2 = validacion($_POST['apellido2'] ?? '', 42);
    $fecnac = validacion($_POST['fecnac'] ?? '', 10);
    $localidad = validacion($_POST['localidad'] ?? '', 27);

    $fecha = DateTime::createFromFormat('Y-m-d', $fecnac); //comprobación de fecha que sea real

    // Guardar en el fichero alumnos1.txt con campos de longitud fija
    if (
        $nombre === '' || $apellido1 === '' || $apellido2 === '' || $localidad === ''
        || !$fecha || $fecha->format('Y-m-d') !== $fecnac
    ) {
        echo "Todos los campos son obligatorios y la fecha debe ser válida<br>";
    } else {
        $fecnac = $fecha->format('d/m/Y'); // dd/mm/aaaa = 10 caracteres

        // Guardar en el fichero alumnos1.txt con campos de longitud fija
        agregar_alumno_fich($nombre, $apellido1, $apellido2, $fecnac, $localidad);

        echo "Alumno añadido a alumnos1.txt<br>";
    }
}

?>
<html>

<head>
    <TITLE>FICHERO 1 - ALUMNOS</TITLE>
</head>

<body>

    <form name='alumnos' action="" method='post'>
        Nombre:<BR>
        <input type='text' name='nombre' size=40 maxlength=40 required><BR>
        Apellido 1:<BR>
        <input type='text' name='apellido1' size=41 maxlength=41 required><BR>
        Apellido 2:<BR>
        <input type='text' name='apellido2' size=42 maxlength=42 required><BR>
        Fecha nacimiento:<BR>
        <input type='date' name='fecnac' required><BR>
        Localidad:<BR>
        <input type='text' name='localidad' size=25 maxlength=27 required><BR><BR>

        <input type="submit" value="Guardar alumno">
        <input type="reset" value="Limpiar">
</form>
</body>

</html>