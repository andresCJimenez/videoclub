<?php
declare(strict_types=1);
include_once "autoload.php";

class Videoclub{
    private array $productos= [];
    private array $socios = [];

    public function __construct(string $nombre){}
    private function incluirProducto(Soporte $producto){
        array_push($this->productos,$producto);
    }
    public function incluirCintaVideo($titulo, float $precio, int $duracion){
        try{
            if(empty(trim($titulo))){
                throw new Exception("Error: parámetros vacíos");
            }else{
                $cintaV = new CintaVideo(trim($titulo),$precio,$duracion);
                $this->incluirProducto($cintaV);

            }
        } catch(Exception $e){
            return $e->getMessage();
        }
    }  
    public function incluirDVD(string $titulo, float $precio,string $idiomas,string $pantalla){
        try{
            if(empty(trim($titulo)) 
                || empty(trim($idiomas))
                || empty(trim($pantalla))
            ){
                throw new Exception("Error: parámetros vacíos");
            }else{
                $cintaV = new DVD(trim($titulo),$precio,$idiomas,$pantalla);
                $this->incluirProducto($cintaV);

            }
        } catch(Exception $e){
            return $e->getMessage();
        }        
    } 
    public function incluirJuego($titulo, float $precio,$consola, int $minJ, int $maxJ){
        try{
            if(empty(trim($titulo)) || empty(trim($consola))
            ){
                throw new Exception("Error: parámetros vacíos");
            }else{
                $cintaV = new Juego(trim($titulo),$precio,$consola,$minJ,$maxJ);
                $this->incluirProducto($cintaV);

            }
        } catch(Exception $e){
            return $e->getMessage();
        }        
    }     

    public function incluirSocio($nombre, $maxAlquileresConcurrentes = 3):void{
        $cintaV = new Cliente(trim($nombre),$maxAlquileresConcurrentes);
        array_push($this->socios, $cintaV);
    }
    
    public function listarProductos(){
        foreach($this->productos as $producto){
        echo '<ul>';
        echo '<li>'.$producto->muestraResumen().'</li>';
        echo '</ul>';
        }             
        //return $this->productos;
    }        
    public function listarSocios(){
    foreach($this->socios as $socio){
        foreach($socio as $clave => $valor){
        echo '<ul>';
        echo '<li>Nombre: '.$socio->getNombre().'</li>';
        echo '<li>Nº de cliente: '.$socio->getNumero().'</li>';
        echo '<li>Nº de soportes alquilados: '.$socio->getNumSoportesAlquilados().'</li>';
        echo '</ul>';
        } 
    }        
        return $this->socios;
    }      
    public function alquilaSocioProducto($numeroCliente,$numeroSoporte){
        $socioEncontrado = false;
        $soporteEncontrado = false;
        $soporte = null;
        //1.Recorrer el array de clientes en busca de del nº del cliente.
        try{
            foreach($this->socios as $socio){
                if($socio->getNumero() == $numeroCliente){
                    $socioEncontrado = true;
                }
            }
            if ($socioEncontrado == true){
                foreach($this->productos as $producto){
                    if($producto->getNumero() == $numeroSoporte){
                        $soporteEncontrado = true;
                        $soporte = $producto;
                    }
                }
        //2.Si el cliente existe en el array, recorrer el array de soportes en busca del soporte                    
                if ($soporteEncontrado == true){
                    //Modificar el cliente almacenado en el array que coincida con el nº de cliente.
                        //Llamar a función alquilar($numeroSoporte) de ese cliente
                    
                    foreach($this->socios as $socio){
                        if($socio->getNumero() == $numeroCliente){
                            $socio->alquilar($soporte);
                        }
                    }
                    return "Alquiler exitoso";

                } else {
                    throw new Exception("Producto no encontrado");
                } 
            }else {
                throw new Exception("Cliente no encontrado");
             }        
        }catch(Exception $e){
            $e->getMessage();
        }
    }        
}

?>