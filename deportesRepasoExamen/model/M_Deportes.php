<?php

    require_once __DIR__."/database/conectar.php";

    class M_Deportes extends Conectar{

        public function __construct(){
            parent::__construct();
        }

        public function mostrarDeportes(){
            $sql="SELECT idDeporte, nombreDep, imagen FROM deportes;";

            try{
                $resultado=$this->conexion->query($sql);

                $deportes=[];
                while($fila=$resultado->fetch_assoc()){
                    $deportes[]=$fila;
                }

                return $deportes;
            }catch(mysqli_sql_exception $e){
                return [];
            }
        }

        public function insertarDeporte($nombre, $img){
            $sql="INSERT INTO deportes(nombreDep,imagen) VALUES (?,?)";

            try{
                $stmt=$this->conexion->prepare($sql);
                $stmt->bind_param("ss",$nombre,$img);

                if($stmt->execute())
                    return true;
                return false;
            }catch(mysqli_sql_exception $e){
                if($e->getCode()==1054){
                    return "ERROR POR COLUMNA DESCONOCIDA EN LA TABLA DEPORTES";
                }else{
                    return "HA OCURRIDO UN ERROR INESPERADO";
                }
            }
        }

        public function eliminarDeporte($idDeporte){
            $sql="DELETE FROM deportes WHERE idDeporte=?";

            try{
                $stmt=$this->conexion->prepare($sql);
                $stmt->bind_param("i",$idDeporte);

                if($stmt->execute())
                    return true;
                return false;
            }catch(mysqli_sql_exception $e){
                if($e->getCode()==1054){
                    return "ERROR POR COLUMNA DESCONOCIDA EN LA TABLA DEPORTES";
                }else{
                    return "HA OCURRIDO UN ERROR INESPERADO";
                }
            }
        }

        public function mostrarDeportePorId($idDeporte){
            $sql="SELECT idDeporte, nombreDep, imagen FROM deportes WHERE idDeporte=".$idDeporte.";";

            try{
                $resultado=$this->conexion->query($sql);

                $deporte=[];
                if($fila=$resultado->fetch_assoc()){
                    $deporte=$fila;
                }

                return $deporte;
            }catch(mysqli_sql_exception $e){
                return [];
            }
        }

        public function actualizarDeporte($idDeporte, $nombre, $img){
            $sql="UPDATE deportes SET nombreDep=?, imagen=? WHERE idDeporte=?";

            try{
                $stmt=$this->conexion->prepare($sql);
                $stmt->bind_param("ssi",$nombre, $img, $idDeporte);

                if($stmt->execute())
                    return true;
                return false;
            }catch(mysqli_sql_exception $e){
                if($e->getCode()==1054){
                    return "ERROR POR COLUMNA DESCONOCIDA EN LA TABLA DEPORTES";
                }else{
                    return "HA OCURRIDO UN ERROR INESPERADO";
                }
            }
        }
    }

?>