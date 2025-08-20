<?php

defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Classe de Tratamento da Área de "Login"
 * @author Cledson Lodiinei@imaxis.com.br>
 * @property CI_Session $session
 */
class Login extends CI_Controller {

    public function __construct() {
        parent::__construct();
    }


    /**
     * Método de redirecionamento para tela padrão
     * O controller Padrão que redirecionar para a tela de login
     */
    public function index() {
        if($this->checkLoggedIn()){
            redirect(base_url() . 'admin/Init');
        }else{
            $this->load->library('user_agent');
            $this->load->view('login', array());
        }
    }



    /**
     * Método para tratamento e realização do Login do Sistema
     * Ação é realizada por AJAX através do formulário
     * 
     * Ambos os parametros são recebidos por POST: "email" e "senha"
     * 
     */

    public function validate() {
        try {
            // se a requisição não for por AJAX não é respondida
            if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                //se a requisição vir de fora do sistema não é respondida
                if (isset($_SERVER['HTTP_REFERER']) && strpos(strtolower($_SERVER['HTTP_REFERER']), strtolower(base_url())) === false) {
                    $return = array(
                        "status" => false,
                        "error" => array(
                            "message" => "Requisição Não Permitida - BASE",
                            "parameter_name" => "not_allowed",
                            "type" => "access"
                        )
                    );
                } else {
                    if ($_POST['_action'] != null && $_POST['_action'] == '_login') { 
                     
                            __loadCMS("Validation");
                            $validation = new Validation();
                            $return = $validation->validateLogin();
                            if ($return['status'] == true) { 
                             
                                __loadCMS("UserCtrl");
                                $userCtrl = new UserCtrl();
                                $return = $userCtrl->validateLoginUser(filter_input(INPUT_POST, 'email'), filter_input(INPUT_POST, 'password'));

                                if ($return['status'] == true) {

                                    //Conversão para um objeto
                                    $returnObject = json_decode($return['sessionData']);
                               
                                    $this->load->library('session');

                                    //Valores legados
                                    $this->session->level = $returnObject->person->level;
                                    $this->session->id = $returnObject->person->id;
                                    $this->session->name = $returnObject->person->name;
                                    $this->session->email = $returnObject->person->contact->email;
                                    $this->session->permissions  = $returnObject->person->permissions;

                                    //Valores novos
                                    $this->session->userId = $returnObject->person->user->id;
                                    $this->session->person = $returnObject->person;
                                    $this->session->accessStatus = true;
                                    $this->session->owner = md5('owner:' . $returnObject->person->id . '-' . strtoupper($returnObject->person->contact->email) . '-' . $_SERVER['HTTP_USER_AGENT']);
                                    
                                    $return = array("status" => true);
                                } 
                            }
                        
                    } else {
                        $security = true;
                        $_action = "_action";
                        $return = array(
                            "status" => false,
                            "error" => array(
                                "message" => "Requisição Não Permitida",
                                "parameter_name" => "not_allowed",
                                "type" => "access"
                            )
                        );
                    }
                }
            } else {
                $security = true;
                $_action = "ajax";
                $return = array(
                    "status" => false,
                    "error" => array(
                        "message" => "Requisição Não Permitida",
                        "parameter_name" => "not_allowed",
                        "type" => "access"
                    )
                );
            }
        } catch (Exception $ex) {  
            echo $ex->getMessage();
            $return = array(
                "status" => false,
                "error" => array(
                    "message" => "Erro ao efetuar login",
                    "parameter_name" => "system",
                    "type" => "login"
                )
            );
        }      
        echo json_encode($return);
    }

    /**
     * Método que verificar se existe uma sessão ativa
     * 
     */
    private function checkLoggedIn() {
        $this->load->library('session');
        if( $this->session->id != null && $this->session->id != "" ){
            return true;
        }
    }
}