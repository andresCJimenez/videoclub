<?php
namespace Dwes\ProyectoVideoclub;
use Exception;

include_once __DIR__ . "/Resumible.php";
abstract class Soporte implements Resumible{
    private const IVA = 21;
    // Contador de objetos creados (se comparte entre todos los soportes)
    private static int $contadorSoporte = 0;
    // Número identificativo de cada soporte, se asigna automáticamente
    protected int $numero = 0;

    function __construct(
        public string $titulo,
        private float $precio
    ){
        if ($this->precio < 0){
            throw new Exception('Error: el precio no puede ser negativo');
        }
        self::$contadorSoporte++;
        $this->numero = self::$contadorSoporte;
    }

    //Getters
    public function getPrecio(){
        return $this->precio;
    }
    public function getPrecioConIVA(){
        return $this->precio + ($this->precio/100)*self::IVA;
    }
    public function getNumero(){
        return $this->numero;
    }

    //Otras funciones
    public function muestraResumen(): string{
        return 'Título: '.$this->titulo.' | Número: '.$this->getNumero().' | Precio: '.$this->getPrecio().' | Precio con IVA: '.$this->getPrecioConIVA();
    }
}

?>