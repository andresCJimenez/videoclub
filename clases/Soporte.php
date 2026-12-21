<?php

class Soporte{
    static private const float IVA = 21;
    function __construct(
        public string $titulo,
        protected int $numero,
        private float $precio
    ){}

    //Getters
    public function getPrecio(){
        return $this->precio;
    }
    public function getPrecioConIVA(){
        return $this->precio + ($this->precio/100)*static::IVA ;
    }
    public function getNumero(){
        return $this->numero;
    }        
    //Otras funciones
    public function muestraResumen(){
        return 'Título: '. $this->titulo.' | Número: '. $this->numero.' | Precio: '. $this->precio.' |  Precio con IVA:'.$this->precio + ($this->precio/100)*static::IVA ;
    }            
}

?>