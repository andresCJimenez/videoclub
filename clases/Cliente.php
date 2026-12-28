<?php

class Cliente{
    private static int $contadorCliente = 0;
    private int $numSoportesAlquilados = 0;
    private array $soportesAlquilados = [];
    private int $numeroCliente = 0;
    /**
     * 
     * @param string $nombre
     * @param int $maxAlquilerConcurrente
     * El constructor de cliente aumenta el contador de objetos de la clase Cliente
     * El nº identificador de cada objeto lo obtiene en base al contador de la clase private static int $contadorCliente
     * El identificador del primer cliente valdrá 0. Es como las posiciones de un array.
     */
    function __construct(
        public string $nombre,
        private int $maxAlquilerConcurrente = 3
    ){
        self::$contadorCliente++;
        $this->numeroCliente = self::$contadorCliente;
    }

    //Getters
   public function getNombre(){
        return $this->nombre;
    }    
    public function getNumero(){
        return $this->numeroCliente;
    }
    public function getNumSoportesAlquilados(){
        return $this->numSoportesAlquilados;
    }  
    public static function getNumeroCliente(){
        return self::$numeroCliente;
    }       

    //Setters
        public function setNumero($numero){
        $this->numeroCliente = $numero;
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
        if ($this->tieneAlquilado($s)){
            echo "<br>El cliente ya tiene alquilado el soporte ".$s->titulo;
            return false;
        }
        if (count($this->soportesAlquilados) >= $this->maxAlquilerConcurrente){
            echo "<br>Este cliente tiene ".count($this->soportesAlquilados)." elementos alquilados. No puede alquilar más hasta que no devuelva algo";
            return false;
        }
        $this->soportesAlquilados[] = $s;
        $this->numSoportesAlquilados++;
        echo "<br>Alquilado soporte a: ".$this->nombre."<br>".$s->muestraResumen();
        return true;
    }
    public function devolver(int $numSoporte): bool{
        foreach($this->soportesAlquilados as $i => $soporte){
            if ($soporte->getNumero() == $numSoporte){
                array_splice($this->soportesAlquilados, $i, 1);
                echo "<br>Soporte ".$numSoporte." devuelto por ".$this->nombre;
                return true;
            }
        }
        echo "<br>No se ha podido encontrar el soporte en los alquileres de este cliente";
        return false;       
    }
    public function listarAlquileres(): void{
        echo "<br>El cliente tiene ".count($this->soportesAlquilados)." soportes alquilados";
        foreach($this->soportesAlquilados as $soporte){
            echo "<br>".$soporte->muestraResumen();
        }
    }

}

?>