<?php
namespace Dwes\ProyectoVideoclub;
use Exception;

include_once __DIR__ . "/Soporte.php";
include_once __DIR__ . "/CintaVideo.php";
include_once __DIR__ . "/DVD.php";
include_once __DIR__ . "/Juego.php";
include_once __DIR__ . "/Cliente.php";

class Videoclub{
    private array $productos = [];
    private array $socios = [];

    public function __construct(private string $nombre){}

    //Getters
    public function getNombre(): string{
        return $this->nombre;
    }

    //Incluir productos
    private function incluirProducto(Soporte $producto): void{
        $this->productos[] = $producto;
        echo "<br>Incluido soporte ".$producto->getNumero();
    }

    public function incluirCintaVideo(string $titulo, float $precio, int $duracion): void{
        try{
            if (empty(trim($titulo))){
                throw new Exception("Error: parámetros vacíos");
            }
            $this->incluirProducto(new CintaVideo(trim($titulo), $precio, $duracion));
        } catch(Exception $e){
            echo "<br>".$e->getMessage();
        }
    }

    public function incluirDVD(string $titulo, float $precio, string $idiomas, string $pantalla): void{
        try{
            if (empty(trim($titulo)) || empty(trim($idiomas)) || empty(trim($pantalla))){
                throw new Exception("Error: parámetros vacíos");
            }
            $this->incluirProducto(new DVD(trim($titulo), $precio, $idiomas, $pantalla));
        } catch(Exception $e){
            echo "<br>".$e->getMessage();
        }
    }

    public function incluirJuego(string $titulo, float $precio, string $consola, int $minJ, int $maxJ): void{
        try{
            if (empty(trim($titulo)) || empty(trim($consola))){
                throw new Exception("Error: parámetros vacíos");
            }
            $this->incluirProducto(new Juego(trim($titulo), $precio, $consola, $minJ, $maxJ));
        } catch(Exception $e){
            echo "<br>".$e->getMessage();
        }
    }

    //Incluir socios
    public function incluirSocio(string $nombre, int $maxAlquileresConcurrentes = 3): void{
        $socio = new Cliente(trim($nombre), $maxAlquileresConcurrentes);
        $this->socios[] = $socio;
        echo "<br>Incluido socio ".$socio->getNumero();
    }

    //Listados
    public function listarProductos(): void{
        echo "<br>Listado de los ".count($this->productos)." productos disponibles:";
        echo "<ul>";
        foreach($this->productos as $producto){
            echo "<li>".$producto->muestraResumen()."</li>";
        }
        echo "</ul>";
    }

    public function listarSocios(): void{
        echo "<br>Listado de ".count($this->socios)." socios del videoclub:";
        echo "<ul>";
        foreach($this->socios as $socio){
            echo "<li>Cliente ".$socio->getNumero().": ".$socio->getNombre()
                ." | Alquileres realizados: ".$socio->getNumSoportesAlquilados()."</li>";
        }
        echo "</ul>";
    }

    //Búsquedas
    private function buscarSocio(int $numeroCliente): ?Cliente{
        foreach($this->socios as $socio){
            if ($socio->getNumero() == $numeroCliente){
                return $socio;
            }
        }
        return null;
    }

    private function buscarProducto(int $numeroSoporte): ?Soporte{
        foreach($this->productos as $producto){
            if ($producto->getNumero() == $numeroSoporte){
                return $producto;
            }
        }
        return null;
    }

    //Alquiler
    public function alquilaSocioProducto(int $numeroCliente, int $numeroSoporte): Videoclub{
        try{
            $socio = $this->buscarSocio($numeroCliente);
            if ($socio === null){
                throw new Exception("Cliente no encontrado");
            }
            $soporte = $this->buscarProducto($numeroSoporte);
            if ($soporte === null){
                throw new Exception("Producto no encontrado");
            }
            $socio->alquilar($soporte);
        } catch(Exception $e){
            echo "<br>".$e->getMessage();
        }
        return $this;
    }
}

?>