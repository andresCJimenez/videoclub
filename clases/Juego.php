<?php

class Juego extends Soporte{
    function __construct(
        string $titulo, 
        int $numero, 
        float $precio, 
        public string $consola,
        private int $minNumJugadores,
        private int $maxNumJugadores
    ){
        if ($this->minNumJugadores > $this->maxNumJugadores){
            throw new Exception('Error: el mínimo de jugadores debe ser menor que el máximo de jugadores');
        }
        if ($this->minNumJugadores < 0 || $this->maxNumJugadores <0){
            throw new Exception('Error: el número de jugadores no puede ser negativo');
        }       
        parent::__construct($titulo,$numero,$precio);
        Soporte::$numeroSoporte++;
    }
    //Getters
    public static function getNumeroSoporte(){
        parent::getNumeroSoporte();
    }  
    //Otras funciones
    public function muestraJugadoresPosibles(){
        if ($this->minNumJugadores == $this->maxNumJugadores){
            return 'El nº de jugadores posibles es '.$this->minNumJugadores;
        } else {
            return 'El nº de jugadores posibles es entre '.$this->minNumJugadores.' a '.$this->maxNumJugadores;
        }

    }
    public function muestraResumen(){
        $resumen = parent::muestraResumen().' | '.$this->muestraJugadoresPosibles();
        return $resumen;
    }
}

?>