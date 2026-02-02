<?php

    require_once __DIR__."/../model/M_InicioSesion.php";

    class C_InicioSesion{
        private $model;
        public $vista;

        public function __construct(){
            $this->model=new M_InicioSesion();
        }

        public function inicioSesion(){
            $this->vista="V_InicioSesion";
            return [];
        }

        public function iniciarSesion(){
            try{
                if(!empty($_POST["nombre"])){
                    $nombre=trim($_POST["nombre"]);
                }else{
                    throw new Exception("FALTA EL NOMBRE USUARIO");
                }
                if(!empty($_POST["pw"])){
                    $pw=trim($_POST["pw"]);
                }else{
                    throw new Exception("FALTA LA CONTRASEÑA");
                }

                $usuario=null;
                $admin=$this->model->buscarAdministrador($nombre,$pw);
                if(is_string($admin)){
                    throw new Exception($admin);
                }
                if(!$admin){
                    $usuario=$this->model->buscarUsuario($nombre,$pw);
                    if(is_string($usuario)){
                        throw new Exception($usuario);
                    }
                }

                if($admin){
                    session_start();
                    $_SESSION["usuario"]=$admin;
                    $this->vista="V_MenuAdmin";
                    return ["usuario" => $admin];
                }else if($usuario){
                    session_start();
                    $_SESSION["usuario"]=$usuario;
                    $this->vista="V_MenuUsuario";
                    return ["usuario" => $usuario];
                }else{
                    $this->vista="V_ErrorInicioSesion";
                    return ["mensajeError" => "NOMBRE DE USUARIO O CONTRASEÑA NO ENCONTRADOS"];
                }
            }catch(Exception $e){
                $this->vista="V_ErrorInicioSesion";
                return ["mensajeError" => $e->getMessage()];
            }
        }

        public function cerrarSesion(){
            session_start();
            session_destroy();
            $this->vista="V_Inicio";
            return [];
        }
    }

?>