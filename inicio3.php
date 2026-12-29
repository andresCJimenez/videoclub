<?php
include_once __DIR__ . "/Dwes/ProyectoVideoclub/Videoclub.php";

use Dwes\ProyectoVideoclub\Videoclub;

$vc = new Videoclub("Severo 8A");

// incluimos unos cuantos soportes de prueba
$vc->incluirJuego("God of War", 19.99, "PS4", 1, 1);
$vc->incluirJuego("The Last of Us Part II", 49.99, "PS4", 1, 1);
$vc->incluirDVD("Torrente", 4.5, "es", "16:9");
$vc->incluirDVD("Origen", 4.5, "es,en,fr", "16:9");
$vc->incluirDVD("El Imperio Contraataca", 3, "es,en", "16:9");
$vc->incluirCintaVideo("Los cazafantasmas", 3.5, 107);
$vc->incluirCintaVideo("El nombre de la Rosa", 1.5, 140);

// listamos los productos
$vc->listarProductos();

// creamos algunos socios
$vc->incluirSocio("Amancio Ortega", 2);
$vc->incluirSocio("Pablo Picasso");

$vc->alquilaSocioProducto(1, 2)
    ->alquilaSocioProducto(1, 3)
// alquilo otra vez el soporte 2 al socio 1: no debe dejarme porque ya lo tiene
    ->alquilaSocioProducto(1, 2)
// alquilo el soporte 6 al socio 1: no se puede porque tiene 2 alquileres como máximo
    ->alquilaSocioProducto(1, 6);

// listamos los socios
$vc->listarSocios();

?>