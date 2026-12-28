<?php
spl_autoload_register( function( $nombreClase ) {
    $ruta = __DIR__ . "/clases/" . str_replace("\\", "/", $nombreClase) . ".php";
    if (file_exists($ruta)) {
        include_once $ruta;
    }
} );
?>