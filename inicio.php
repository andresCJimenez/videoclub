<?php
include_once __DIR__ . "/Dwes/ProyectoVideoclub/CintaVideo.php";
include_once __DIR__ . "/Dwes/ProyectoVideoclub/DVD.php";
include_once __DIR__ . "/Dwes/ProyectoVideoclub/Juego.php";

use Dwes\ProyectoVideoclub\CintaVideo;
use Dwes\ProyectoVideoclub\DVD;
use Dwes\ProyectoVideoclub\Juego;

echo "<h2>CintaVideo</h2>";
$miCinta = new CintaVideo("Los cazafantasmas", 3.5, 107);
echo "<strong>" . $miCinta->titulo . "</strong>";
echo "<br>Precio: " . $miCinta->getPrecio() . " euros";
echo "<br>Precio IVA incluido: " . $miCinta->getPrecioConIVA() . " euros";
echo "<br>" . $miCinta->muestraResumen();

echo "<h2>DVD</h2>";
$miDvd = new DVD("Origen", 15, "es,en,fr", "16:9");
echo "<strong>" . $miDvd->titulo . "</strong>";
echo "<br>Precio: " . $miDvd->getPrecio() . " euros";
echo "<br>Precio IVA incluido: " . $miDvd->getPrecioConIVA() . " euros";
echo "<br>" . $miDvd->muestraResumen();

echo "<h2>Juego</h2>";
$miJuego = new Juego("The Last of Us Part II", 49.99, "PS4", 1, 1);
echo "<strong>" . $miJuego->titulo . "</strong>";
echo "<br>Precio: " . $miJuego->getPrecio() . " euros";
echo "<br>Precio IVA incluido: " . $miJuego->getPrecioConIVA() . " euros";
echo "<br>" . $miJuego->muestraResumen();

?>