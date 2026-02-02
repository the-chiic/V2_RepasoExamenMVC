<?php

    require_once __DIR__."/database/conectar.php";

    class M_Inscripcion extends Conectar{

        public function __construct(){
            parent::__construct();
        }

        public function recogerDeportes(){
            $sql="SELECT idDeporte, nombreDep, imagen FROM deportes;";

            try{
                $resultado=$this->conexion->query($sql);

                $datos=[];

                while($fila=$resultado->fetch_assoc()){
                    $datos[]=$fila;
                }

                return $datos;
            }catch(mysqli_sql_exception $e){
                return [];
            }
        }

        public function inscribirUsuario($nombreUsuario, $apeNombre, $pw, $correo, $tel){
            $sql="INSERT INTO usuarios(nombreUsuario,apeNombre,password,correo,telefono,perfil) VALUES (?, ?, ?, ?, ?, 'u')";

            try{
                $stmt=$this->conexion->prepare($sql);
                $stmt->bind_param("sssss", $nombreUsuario, $apeNombre, $pw, $correo, $tel);

                if($stmt->execute()){
                    return $this->conexion->insert_id;
                }else{
                    return $stmt->errno;
                }
            }catch(mysqli_sql_exception $e){
                if($e->getCode()==1062){
                    return "ERROR POR NOMBRE DE USUARIO DUPLICADO";
                }else if($e->getCode()==1054){
                    return "ERROR POR COLUMNA DESCONOCIDA EN LA TABLA USUARIOS";
                }else{
                    return "HA OCURRIDO UN ERROR INESPERADO";
                }
            }
        }

        public function inscribirDeportesUsuario($idDeporte, $idUsuario){
            $sql="INSERT INTO usuarios_deportes(idDeporte, idUsuario) VALUES (?, ?)";

            try{
                $stmt=$this->conexion->prepare($sql);
                $stmt->bind_param("ii", $idDeporte, $idUsuario);

                if($stmt->execute()){
                    return true;
                }else{
                    return $stmt->errno;
                }
            }catch(mysqli_sql_exception $e){
                if($e->getCode()==1054){
                    return "ERROR POR COLUMNA DESCONOCIDA EN LA TABLA USUARIOS_DEPORTES";
                }else{
                    return "HA OCURRIDO UN ERROR INESPERADO";
                }
            }
        }

        public function eliminarUsuario($idUsuario){
            $sql="DELETE FROM usuarios WHERE idUsuario=?";

            try{
                $stmt=$this->conexion->prepare($sql);
                $stmt->bind_param("i",$idUsuario);

                if($stmt->execute())
                    return true;
                return false;
            }catch(mysqli_sql_exception $e){
                if($e->getCode()==1054){
                    return "ERROR POR COLUMNA DESCONOCIDA EN LA TABLA USUARIOS_DEPORTES";
                }else{
                    return "HA OCURRIDO UN ERROR INESPERADO";
                }
            }
        }
    }

?>