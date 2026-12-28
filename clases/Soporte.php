<?php

class Soporte{
    protected static int $numeroSoporte =0;
    private const IVA = 21;
    function __construct(
        public string $titulo,
        protected int $numero,
        private float $precio
    ){
        if ($this->numero < 0){
            throw new Exception('Error: el número de soporte no puede ser negativo');
        }    
        if ($this->precio < 0){
            throw new Exception('Error: el precio  no puede ser negativo');
        }            
    }

    //Getters
    public function getPrecio(){
        return $this->precio;
    }
    public function getPrecioConIVA(){
        return $this->precio + ($this->precio/100)*self::IVA ;
    }
    public function getNumero(){
        return $this->numero;
    }   
    public static function getNumeroSoporte(){
        return Soporte::$numeroSoporte;
    }     
    //Otras funciones
    public function muestraResumen(){
        return 'Título: '. $this->titulo.' | Número: '. $this->numero.' | Precio: '. $this->precio.' | Precio con IVA: '.$this->getPrecioConIVA();
    }              
}

?>