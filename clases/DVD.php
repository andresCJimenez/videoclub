<?php

class DVD extends Soporte{
    function __construct(
        string $titulo, 
        float $precio,
        public string $idiomas,
        private string $formatoPantalla
    ){
        parent::__construct($titulo,$precio);
    }

    public function getFormatoPantalla(){
        return $this->formatoPantalla;
    }
    public function getNumeroSoporte(){
        parent::getNumero();
    }      
    public function muestraResumen(){
        $resumen = parent::muestraResumen().' | Idiomas: '.$this->idiomas.' | Formato pantalla: '.$this->getFormatoPantalla();
        return $resumen;
    }
}

?>