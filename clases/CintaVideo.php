<?php
/**TODO
 * Crear clase CintaVideo
 */
class CintaVideo extends Soporte{
    function __construct( 
        string $titulo,
        int $numero,
        private float $duracion
    ){
        //$this->precio = parent::getPrecio();
        parent::__construct($titulo,$numero,parent::getPrecio());
    }
    //Getters
    public function getDuracion(){
        return $this->duracion;
    }
    public function muestraResumen(){
        $resumen = parent::muestraResumen().' | Duración: '.$this->getDuracion();
        return $resumen;
    }
}

?>