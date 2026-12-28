<?php
/**TODO
 * Crear clase CintaVideo
 */
class CintaVideo extends Soporte{
    function __construct( 
        string $titulo,
        int $numero,
        float $precio,
        private float $duracion
    ){
        //$this->precio = parent::getPrecio();
        parent::__construct($titulo,$numero,$precio);
        Soporte::$numeroSoporte++;
    }
    //Getters
    public function getDuracion(){
        return $this->duracion;
    }
    public static function getNumeroSoporte(){
        parent::getNumeroSoporte();
    }      
    public function muestraResumen(){
        $resumen = parent::muestraResumen().' | Duración: '.$this->getDuracion();
        return $resumen;
    }
}

?>