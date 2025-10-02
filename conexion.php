<?php
function conectar() {
    $host = "localhost";  
    $user = "root";       
    $pass = "";            
    $bd   = "soft";   

    $conex = mysqli_connect($host, $user, $pass, $bd);

    if (!$conex) {
        die(" Error al conectar con la base de datos: " . mysqli_connect_error());
    }

    return $conex;
}
?>