<?php
namespace Dwes\ProyectoVideoclub;

include_once __DIR__ . "/Soporte.php";
class Cliente{
    // Contador de clientes creados. El primer cliente tiene el número 1
    private static int $contadorCliente = 0;
    private int $numeroCliente = 0;
    // Total de alquileres realizados por el cliente
    private int $numSoportesAlquilados = 0;
    private array $soportesAlquilados = [];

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

    //Setters
    public function setNumero($numero){
        $this->numeroCliente = $numero;
    }

    //Otras funciones
    public function muestraResumen(): void{
        echo "<br>Cliente: ".$this->nombre." | Alquileres actuales: ".count($this->soportesAlquilados);
    }

    public function tieneAlquilado(Soporte $s): bool{
        foreach($this->soportesAlquilados as $soporte){
            if ($soporte->getNumero() == $s->getNumero()){
                return true;
            }
        }
        return false;
    }

    public function alquilar(Soporte $s): Cliente{
        if ($this->tieneAlquilado($s)){
            echo "<br>El cliente ya tiene alquilado el soporte ".$s->titulo;
            return $this;
        }
        if (count($this->soportesAlquilados) >= $this->maxAlquilerConcurrente){
            echo "<br>Este cliente tiene ".count($this->soportesAlquilados)." elementos alquilados. No puede alquilar más en este videoclub hasta que no devuelva algo";
            return $this;
        }
        $this->soportesAlquilados[] = $s;
        $this->numSoportesAlquilados++;
        echo "<br>Alquilado soporte a: ".$this->nombre."<br>".$s->muestraResumen();
        return $this;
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
        $total = count($this->soportesAlquilados);
        if ($total == 0){
            echo "<br>Este cliente no tiene alquilado ningún elemento";
            return;
        }
        echo "<br>El cliente tiene ".$total." soportes alquilados";
        foreach($this->soportesAlquilados as $soporte){
            echo "<br>".$soporte->muestraResumen();
        }
    }
}

?>