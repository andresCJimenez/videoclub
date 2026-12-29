<?php
include_once __DIR__ . "/Dwes/ProyectoVideoclub/Cliente.php";
include_once __DIR__ . "/Dwes/ProyectoVideoclub/CintaVideo.php";
include_once __DIR__ . "/Dwes/ProyectoVideoclub/Juego.php";
include_once __DIR__ . "/Dwes/ProyectoVideoclub/DVD.php";

use Dwes\ProyectoVideoclub\CintaVideo;
use Dwes\ProyectoVideoclub\Cliente;
use Dwes\ProyectoVideoclub\DVD;
use Dwes\ProyectoVideoclub\Juego;

// instanciamos un par de objetos cliente
$cliente1 = new Cliente("Bruce Wayne");
$cliente2 = new Cliente("Clark Kent");

// mostramos el número de cada cliente creado
echo "<br>El identificador del cliente 1 es: " . $cliente1->getNumero();
echo "<br>El identificador del cliente 2 es: " . $cliente2->getNumero();

// instanciamos algunos soportes (números 1, 2, 3 y 4)
$soporte1 = new CintaVideo("Los cazafantasmas", 3.5, 107);
$soporte2 = new Juego("The Last of Us Part II", 49.99, "PS4", 1, 1);
$soporte3 = new DVD("Origen", 15, "es,en,fr", "16:9");
$soporte4 = new DVD("El Imperio Contraataca", 3, "es,en", "16:9");

// alquilamos algunos soportes
$cliente1->alquilar($soporte1)
        ->alquilar($soporte2)
        ->alquilar($soporte3);

// intentamos alquilar de nuevo un soporte que ya tiene alquilado
$cliente1->alquilar($soporte1)
        ->alquilar($soporte4);
// este soporte (nº 4) no lo tiene alquilado
$cliente1->devolver(4);
// devolvemos un soporte que sí tiene alquilado (nº 2)
$cliente1->devolver(2);
// alquilamos otro soporte
$cliente1->alquilar($soporte4);
// listamos los elementos alquilados
$cliente1->listarAlquileres();
// este cliente no tiene alquileres
$cliente2->devolver(2);

?>