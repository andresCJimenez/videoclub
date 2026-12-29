<?php
// Registra la ruta donde encontrar las clases: app/<namespace>/<Clase>.php
spl_autoload_register( function( $nombreClase ) {
    $ruta = __DIR__ . "/app/" . str_replace("\\", "/", $nombreClase) . ".php";
    if (file_exists($ruta)) {
        include_once $ruta;
    }
} );
?>
