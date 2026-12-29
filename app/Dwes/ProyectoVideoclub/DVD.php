<?php
namespace Dwes\ProyectoVideoclub;

include_once __DIR__ . "/Soporte.php";
class DVD extends Soporte{
    function __construct(
        string $titulo,
        float $precio,
        public string $idiomas,
        private string $formatoPantalla
    ){
        parent::__construct($titulo, $precio);
    }

    //Getters
    public function getFormatoPantalla(){
        return $this->formatoPantalla;
    }

    public function muestraResumen(): string{
        return parent::muestraResumen().' | Idiomas: '.$this->idiomas.' | Formato pantalla: '.$this->getFormatoPantalla();
    }
}

?>