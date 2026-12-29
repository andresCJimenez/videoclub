<?php
namespace Dwes\ProyectoVideoclub;

include_once __DIR__ . "/Soporte.php";
class CintaVideo extends Soporte{
    function __construct(
        string $titulo,
        float $precio,
        private float $duracion
    ){
        parent::__construct($titulo, $precio);
    }

    //Getters
    public function getDuracion(){
        return $this->duracion;
    }

    public function muestraResumen(): string{
        return parent::muestraResumen().' | Duración: '.$this->getDuracion().' minutos';
    }
}

?>