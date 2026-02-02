<?php

    require_once __DIR__."/../model/M_Menu.php";

    class C_Menu{
        private $model;
        public $vista;

        public function __construct(){
            $this->model=new M_Menu();
        }

        public function volverMenu(){
            session_start();
            $this->vista="V_MenuAdmin";
            return ["usuario" => $_SESSION["usuario"]];
        }

        public function deportesUsuarios(){
            try{
                $datos=$this->model->mostrarDatosUsuarios();
                if(is_string($datos)){
                    throw new Exception($datos);
                }
                $this->vista="V_DeportesUsuarios";
                return ["datos" => $datos];
            }catch(Exception $e){
                $this->vista="V_ErrorMenu";
                return ["mensajeError" => $e->getMessage()];
            }
        }

        public function totalDeportes(){
            try{
                $dato=$this->model->totalDeportesPorAlumno();
                if(is_string($dato)){
                    throw new Exception($dato);
                }
                $this->vista="V_TotalDeportes";
                return ["dato" => $dato];
            }catch(Exception $e){
                $this->vista="V_ErrorMenu";
                return ["mensajeError" => $e->getMessage()];
            }
        }

        public function usuariosDeportes(){
            try{
                $datos=$this->model->mostrarUsuariosPorDeporte();
                    if(is_string($datos)){
                        throw new Exception($datos);
                    }
                $this->vista="V_UsuariosDeportes";
                return ["datos" => $datos];
            }catch(Exception $e){
                $this->vista="V_ErrorMenu";
                return ["mensajeError" => $e->getMessage()];
            }
        }
    }

?>