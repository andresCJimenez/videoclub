<?php

class Soporte{
    //Contador de objetos herederos de Soporte
    protected static int $contadorSoporte =0;
    //Valor numérico identificativo de cada objeto heredero de Soporte
    protected int $numero = 0;
    private const float IVA = 21;
    //Con cada objeto heredero de Soporte, el contador aumenta
    function __construct(
        public string $titulo,
        private float $precio
    ){
        if ($this->numero < 0){
            throw new Exception('Error: el número de soporte no puede ser negativo');
        }    
        if ($this->precio < 0){
            throw new Exception('Error: el precio  no puede ser negativo');
        } else{
            self::$contadorSoporte++;
            $this->numero= Soporte::$contadorSoporte;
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
    //Otras funciones
    public function muestraResumen(){
        return 'Título: '. $this->titulo.' | Número: '. $this-> getNumero().' | Precio: '. $this->getPrecio().' | Precio con IVA: '.$this->getPrecioConIVA();
    }              
}

?>