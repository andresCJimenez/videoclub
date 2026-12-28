<?php


declare(strict_types=1);
class Videoclub{
    private array $productos= [];
    private array $socios = [];

    public function __construct(string $nombre){}
    private function incluirProducto(Soporte $producto){
        array_push($this->productos,$producto);
    }
    public function incluirCintaVideo($titulo, float $precio,$duracion){
        try{
            if(empty(trim($titulo)) || gettype($precio) !== 'integer' ||  gettype($precio) !== 'double' 
                || gettype($duracion) !== 'integer'  || gettype($duracion) !== 'double'
            ){
                throw new Exception("Error: parámetros vacíos");
            }else{
                $cintaV = new CintaVideo(trim($titulo),CintaVideo::getNumeroSoporte(),$precio,$duracion);
                $this->incluirProducto($cintaV);

            }
        } catch(Exception $e){
            return $e->getMessage();
        }
    }  
    public function incluirDVD($titulo, $precio,$idiomas,$pantalla){
        try{
            if(empty(trim($titulo)) || gettype($precio) !== 'integer' ||  gettype($precio) !== 'double' 
                || gettype($precio) !== 'integer'  || gettype($precio) !== 'double'
                || empty(trim($idiomas))
                || empty(trim($pantalla))
            ){
                throw new Exception("Error: parámetros vacíos");
            }else{
                $cintaV = new DVD(trim($titulo),DVD::getNumeroSoporte(),$precio,$idiomas,$pantalla);
                $this->incluirProducto($cintaV);

            }
        } catch(Exception $e){
            return $e->getMessage();
        }        
    } 
    public function incluirJuego($titulo, $precio,$consola,$minJ,$maxJ){
        try{
            if(empty(trim($titulo)) || gettype($precio) !== 'integer' ||  gettype($precio) !== 'double' 
                || gettype($precio) !== 'integer'  || gettype($precio) !== 'double'
                || empty(trim($consola))
                || gettype($minJ) !== 'integer'
                || gettype($maxJ) !== 'integer'
            ){
                throw new Exception("Error: parámetros vacíos");
            }else{
                $cintaV = new Juego(trim($titulo),Juego::getNumeroSoporte(),$precio,$consola,$minJ,$maxJ);
                $this->incluirProducto($cintaV);

            }
        } catch(Exception $e){
            return $e->getMessage();
        }        
    }     
    public function incluirSocio($nombre, $maxAlquileresConcurrentes = 3){
                $cintaV = new Cliente(trim($nombre),$maxAlquileresConcurrentes);
                array_push($this->socios, $cintaV);
    }
    
    public function listarProductos(){
        return $this->productos;
    }        
    public function listarSocios(){
      
        // foreach($this->socios as $socio){
        //     echo '<ul>';
        //     echo '<li>'.$socio->getNombre().'</li>';
        //     echo '<li>'.$socio->getNumero().'</li>';
        //     echo '<li>'.$socio->getNumSoportesAlquilados().'</li>';
        //     echo '</ul>';
        // }
        return $this->socios;
       
       
    }      
    public function alquilaSocioProducto($numeroCliente,$numeroSoporte){
        $socioEncontrado = false;
        $soporteEncontrado = false;
        $soporte = null;
        //1.Recorrer el array de clientes en busca de del nº del cliente.
        try{
            foreach($this->socios as $socio){
                if($socio["numeroCliente"] == $numeroCliente){
                    $socioEncontrado = true;
                }
            }
            if ($socioEncontrado == true){
                foreach($this->productos as $producto){
                    if($producto["numero"] == $numeroSoporte){
                        $soporteEncontrado = true;
                        $soporte = $producto;
                    }
                }    
                if ($soporteEncontrado == true){
                    //Modificar el cliente almacenado en el array que coincida con el nº de cliente.
                        //Llamar a función alquilar($numeroSoporte) de ese cliente
                    
                    foreach($this->socios as $socio){
                        if($socio["numero"] == $numeroCliente){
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