<?php

class DVD extends Soporte{
    function __construct(
        string $titulo, 
        int $numero, 
        public string $idiomas,
        private string $formatoPantalla
    ){
        parent::__construct($titulo,$numero,parent::getPrecio());
    }

    public function getFormatoPantalla(){
        return $this->formatoPantalla;
    }
    public function muestraResumen(){
        $resumen = parent::muestraResumen().' | Idiomas: '.$this->idiomas.' | Formato pantalla: '.$this->getFormatoPantalla();
        return $resumen;
    }
}

?>