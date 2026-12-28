<?php
/**TODO
 * Crear clase CintaVideo
 */
class CintaVideo extends Soporte{
    function __construct( 
        string $titulo,
        float $precio,
        private float $duracion
    ){
        //$this->precio = parent::getPrecio();
        parent::__construct($titulo,$precio);
    }
    //Getters
    public function getDuracion(){
        return $this->duracion;
    }
    public  function getNumeroSoporte(){
        parent::getNumero();
    }      
    public function muestraResumen(){
        $resumen = parent::muestraResumen().' | Duración: '.$this->getDuracion();
        return $resumen;
    }
}

?>