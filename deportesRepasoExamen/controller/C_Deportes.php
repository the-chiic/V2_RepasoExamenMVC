<?php

    require_once __DIR__."/../model/M_Deportes.php";
    require_once __DIR__."/../config/configIndex.php";

    class C_Deportes{
        private $model;
        public $vista;

        public function __construct(){
            $this->model= new M_Deportes();
        }

        public function listarDeportes(){
            $deportes=$this->model->mostrarDeportes();
            $this->vista="V_Deportes";
            return ["deportes" => $deportes];
        }

        public function formularioDeporte(){
            $this->vista="V_FormularioDeportes";
            return [];
        }

        public function introducirDeporte(){
            try{
                if(!empty($_POST["nombre"])){
                    $nombre=trim($_POST["nombre"]);
                }else{
                    throw new Exception("FALTA EL NOMBRE USUARIO");
                }
                $img=null;

                $deporte=null;
                if(isset($_FILES["imagen"]) && $_FILES["imagen"]["error"]==0){
                    $nombreImagen=$_FILES["imagen"]["name"];
                    $ruta=RUTA_IMAGENES.$nombreImagen;

                    if(file_exists($ruta)){
                        throw new Exception("IMAGEN REPETIDA");
                    }

                    if($_FILES["imagen"]["type"]!="image/png"){
                        throw new Exception("SOLO IMAGENES PNG");
                    }

                    if(move_uploaded_file($_FILES["imagen"]["tmp_name"], $ruta)){
                        $img=$nombreImagen;
                        $deporte=$this->model->insertarDeporte($nombre,$img);
                        if(is_string($deporte)){
                            throw new Exception($deporte);
                        }
                    }
                }

                if($deporte){
                    $this->vista="V_InscripcionCorrectaDeporte";
                    return [];
                }else{
                    $this->vista="V_ErrorInscripcionDeporte";
                    return ["mensajeError" => "Error al Insertar Deporte"];
                }
            }catch(Exception $e){
                $this->vista="V_ErrorInscripcionDeporte";
                    return ["mensajeError" => $e->getMessage()];
            }
        }

        public function borrarDeporte(){
            try{
                $idDeporte=!empty($_GET["id"]) ? trim($_GET["id"]) : null;

                $deporte=$this->model->mostrarDeportePorId($idDeporte);

                $deporteEliminado=null;
                if($deporte && !empty($deporte["imagen"])){
                    $ruta=RUTA_IMAGENES.$deporte["imagen"];

                    if(file_exists($ruta) && is_file($ruta)){
                        unlink($ruta);
                        $deporteEliminado=$this->model->eliminarDeporte($idDeporte);
                        if(is_string($deporteEliminado)){
                            throw new Exception($deporteEliminado);
                        }
                    }
                }

                if($deporte && $deporteEliminado){
                    $this->vista="V_BorradoDeporte";
                    return [];
                }else{
                    $this->vista="V_ErrorBorradoDeporte";
                    return ["mensajeError" => "Error al Borrar Deporte"];
                }
            }catch(Exception $e){
                $this->vista="V_ErrorBorradoDeporte";
                return ["mensajeError" => $e->getMessage()];
            }
        }

        public function modificarFormularioDeporte(){
            $idDeporte=!empty($_GET["id"]) ? trim($_GET["id"]) : null;

            $deporte=$this->model->mostrarDeportePorId($idDeporte);

            $this->vista="V_ModificarDeporte";
            return ["deporte" => $deporte];
        }

        public function modificarDeporte(){
            try{
                $idDeporte=!empty($_GET["id"]) ? trim($_GET["id"]) : null;
                if(!empty($_POST["nombre"])){
                    $nombre=trim($_POST["nombre"]);
                }else{
                    throw new Exception("FALTA EL NOMBRE USUARIO");
                }

                $deporte=$this->model->mostrarDeportePorId($idDeporte);

                $img=$deporte["imagen"];

                if(isset($_FILES["imagen"]) && $_FILES["imagen"]["error"]==0){
                    $nombreImagen=$_FILES["imagen"]["name"];
                    $rutaImagenAntigua=RUTA_IMAGENES.$img;
                    $ruta=RUTA_IMAGENES.$nombreImagen;

                    if(file_exists($ruta)){
                        $this->vista="V_ErrorModificacionDeporte";
                        return ["mensajeError" => "Imagen Repetida", "deporte" => $deporte];
                    }

                    if($_FILES["imagen"]["type"]!="image/png"){
                        $this->vista="V_ErrorModificacionDeporte";
                        return ["mensajeError" => "Solo Imagenes PNG", "deporte" => $deporte];
                    }

                    if(file_exists($rutaImagenAntigua) && is_file($rutaImagenAntigua)){
                        unlink($rutaImagenAntigua);
                    }

                    if(move_uploaded_file($_FILES["imagen"]["tmp_name"], $ruta)){
                        $img=$nombreImagen;
                        $deporte=$this->model->actualizarDeporte($idDeporte, $nombre,$img);
                        if(is_string($deporte)){
                            throw new Exception($deporte);
                        }
                    }
                }else{
                    $deporte=$this->model->actualizarDeporte($idDeporte, $nombre,$img);
                    if(is_string($deporte)){
                        throw new Exception($deporte);
                    }
                }

                if($deporte){
                    $this->vista="V_ModificacionCorrectaDeporte";
                    return [];
                }else{
                    $this->vista="V_ErrorModificacionDeporte";
                    return ["mensajeError" => "Error al Modificar Deporte", "deporte" => $deporte];
                }
            }catch(Exception $e){
                $this->vista="V_ErrorModificacionDeporte";
                return ["mensajeError" => $e->getMessage()];
            }
        }
    }

?>