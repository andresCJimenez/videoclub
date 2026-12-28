<?php

class DVD extends Soporte{
    function __construct(
        string $titulo, 
        int $numero,
        float $precio,
        public string $idiomas,
        private string $formatoPantalla
    ){
        parent::__construct($titulo,$numero,$precio);
        Soporte::$numeroSoporte++;
    }

    public function getFormatoPantalla(){
        return $this->formatoPantalla;
    }
    public static function getNumeroSoporte(){
        parent::getNumeroSoporte();
    }      
    public function muestraResumen(){
        $resumen = parent::muestraResumen().' | Idiomas: '.$this->idiomas.' | Formato pantalla: '.$this->getFormatoPantalla();
        return $resumen;
    }
}

?>