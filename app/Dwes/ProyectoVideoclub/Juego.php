<?php
namespace Dwes\ProyectoVideoclub;
use Exception;

include_once __DIR__ . "/Soporte.php";
class Juego extends Soporte{
    function __construct(
        string $titulo,
        float $precio,
        public string $consola,
        private int $minNumJugadores,
        private int $maxNumJugadores
    ){
        if ($this->minNumJugadores > $this->maxNumJugadores){
            throw new Exception('Error: el mínimo de jugadores no puede ser mayor que el máximo');
        }
        if ($this->minNumJugadores < 0 || $this->maxNumJugadores < 0){
            throw new Exception('Error: el número de jugadores no puede ser negativo');
        }
        parent::__construct($titulo, $precio);
    }

    //Otras funciones
    public function muestraJugadoresPosibles(){
        if ($this->minNumJugadores == $this->maxNumJugadores){
            if ($this->minNumJugadores == 1){
                return 'Para un jugador';
            }
            return 'Para '.$this->minNumJugadores.' jugadores';
        }
        return 'De '.$this->minNumJugadores.' a '.$this->maxNumJugadores.' jugadores';
    }

    public function muestraResumen(): string{
        return parent::muestraResumen().' | Juego para: '.$this->consola.' | '.$this->muestraJugadoresPosibles();
    }
}

?>