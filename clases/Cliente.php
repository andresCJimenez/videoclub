<?php

class Cliente{
    static private int $numSoportesAlquilados;
    private array $soportesAlquilados;
    function __construct(
        public string $nombre,
        private int $numero,
        private int $maxAlquilerConcurrente = 3
    ){

    }
    //Getters
    public function getNumero(){
        return $this->numero;
    }
    public function getNumSoportesAlquilados(){
        return self::$numSoportesAlquilados;
    }    
       
    //Setters
        public function setNumero($numero){
        $this->numero = $numero;
    }
    //Otras funciones
    public function tieneAlquilado(Soporte $a):bool{
        $tieneAlquilado = false;
        foreach($this->soportesAlquilados as $soporte){
            if ($soporte == $a){
                $tieneAlquilado = true;
                return $tieneAlquilado;
            }
        }
        return $tieneAlquilado;
    }
    public function alquilar(Soporte $s): bool {
        //Por defecto puedeAlquilar es falso. 
        // Si se pasan los dos controles, $puedeAlquilar es verdadero.
        $puedeAlquilar = false;
        if ($s > $this->maxAlquilerConcurrente){
            return $puedeAlquilar;
        }
        foreach($this->soportesAlquilados as $soporte){
            if ($soporte == $s){

                return $puedeAlquilar;
            }
        }  
        $puedeAlquilar = true;
        array_push($this->soportesAlquilados, $s);
        self::$numSoportesAlquilados++;
        return $puedeAlquilar;     
    }
    public function devolver(int $numSoporte): bool{
        $puedeDevolver = false;
        $i =0;
        foreach($this->soportesAlquilados as $soporte){
            foreach($soporte as $valor){
                if ($valor == $numSoporte){
                    $puedeDevolver = true;
                    array_splice($this->soportesAlquilados,$i,1);
                    return $puedeDevolver;
                }
                $i++;
            }

        }  
        return $puedeDevolver;          
    }
    public function listarAlquileres(): void{
        echo 'nº Alquileres:'.count($this->soportesAlquilados);
        echo 'Alquileres:';
        foreach($this->soportesAlquilados as $soporte){
            foreach($soporte as $clave =>$valor){
                echo $clave.'=>'.$valor;
            }

        }
    }

}

?>