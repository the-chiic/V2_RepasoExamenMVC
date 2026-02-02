<?php

    require_once __DIR__."/../model/M_Inscripcion.php";

    class C_Inscripcion{
        private $model;
        public $vista;

        public function __construct(){
            $this->model=new M_Inscripcion();
        }

        public function inscripcion(){
            $deportes=$this->model->recogerDeportes();
            $this->vista="V_Inscripcion";
            return ["deportes" => $deportes];
        }

        public function inscribirse(){
            try{
                if(!empty($_POST["nombreUsuario"])){
                    $nombreUsuario=trim($_POST["nombreUsuario"]);
                }else{
                    throw new Exception("FALTA EL NOMBRE USUARIO");
                }
                if(!empty($_POST["apeNombre"])){
                    $apeNombre=trim($_POST["apeNombre"]);
                }else{
                    throw new Exception("FALTA EL APELLIDO Y NOMBRE");
                }
                if(!empty($_POST["pw"])){
                    $pw=trim($_POST["pw"]);
                }else{
                    throw new Exception("FALTA LA CONTRASEÑA");
                }
                if(!empty($_POST["correo"])){
                    $correo=trim($_POST["correo"]);
                }else{
                    throw new Exception("FALTA EL CORREO");
                }
                if(isset($_POST["condiciones"])){
                    $condiciones=true;
                }else{
                    throw new Exception("DEBE ACEPTAR LAS CONDICIONES");
                }

                $tel=!empty($_POST["tel"]) ? trim($_POST["tel"]) : null;
                $deportes=isset($_POST["deportes"]) ? $_POST["deportes"] : [];

                $idUsuario=$this->model->inscribirUsuario($nombreUsuario, $apeNombre, $pw, $correo, $tel);
                if(is_int($idUsuario)){
                    foreach($deportes as $deporte){
                        $deporteIntroducido=$this->model->inscribirDeportesUsuario($deporte, $idUsuario);
                        if($deporteIntroducido!==true){
                            $this->model->eliminarUsuario($idUsuario);
                            throw new Exception($deporteIntroducido);
                        }
                    }
                }else{
                    throw new Exception($idUsuario);
                }

                $this->vista="V_InscripcionCorrecta";
                return [];
            }catch(Exception $e){
                $this->vista="V_ErrorInscripcion";
                return ["mensajeError" => $e->getMessage()];
            }
        }
    }

?>