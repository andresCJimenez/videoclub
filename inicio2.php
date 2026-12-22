<?php
include_once "autoload.php";

// instanciamos un par de objetos cliente
$cliente1 = new Cliente("pepito", 23);
$cliente2 = new Cliente("juan", 33);

// mostramos el número de cada cliente creado
echo "<br>El identificador del cliente 1 es: " . $cliente1->getNumero();
echo "<br>El identificador del cliente 2 es: " . $cliente2->getNumero();

// instanciamos algunos soportes
$soporte1 = new CintaVideo("Los cazafantasmas", 23, 3.5, 107);
$soporte2 = new Juego("The Last of Us Part II", 26, 49.99, "PS4", 1, 1);
$soporte3 = new DVD("Origen", 24, 15, "es,en,fr", "16:9");
$soporte4 = new DVD("El Imperio Contraataca", 4, 3, "es,en", "16:9");

// alquilamos algunos soportes
$cliente1->alquilar($soporte1);
$cliente1->alquilar($soporte2);
$cliente1->alquilar($soporte3);

// intentamos alquilar de nuevo un soporte que ya tiene alquilado
$cliente1->alquilar($soporte1);
// el cliente tiene 3 soportes en alquiler como máximo: este no lo puede alquilar
$cliente1->alquilar($soporte4);
// este soporte no lo tiene alquilado
$cliente1->devolver(4);
// devolvemos un soporte que no está alquilado (número 2)
$cliente1->devolver(2);
// alquilamos otro soporte
$cliente1->alquilar($soporte4);
// listamos los elementos alquilados
$cliente1->listarAlquileres();
// este cliente no tiene alquileres
$cliente2->devolver(2);

?>