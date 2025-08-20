<?php

defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Classe de Tratamento da Área de "Esqueceu sua senha"
 * 
 * @author Cledson Lodi cledson@imaxis.com.br>
 */
class Forgot extends CI_Controller {


    /**
     * Construtor padrão
     * 
     */
    public function __construct() {
        parent::__construct();
    }



    /**
     * Método de redirecionamento para tela padrão
     * 
     */
    public function index() {
        $this->load->view('forgot', array());
    }


    /**
     * Método para validação do CPF ou CNPJ e envio da mensagem para recuperação da senha
     * Ação é realizada por AJAX através do formulário
     * Se o CPF/CNPJ for válido e existente no sistema é encaminhado para o e-mail que esta vinculado ao cadastro
     */
    public function send() {
        if (filter_input(INPUT_POST, 'email') != null) {
            __loadCMS("PersonCtrl");
            __loadCMS("UserCtrl");

            $userCtrl = new UserCtrl();
            $user = $userCtrl->getUserFromEmail(filter_input(INPUT_POST, 'email'));

            if($user !== null){
                if($user->getEmail() != null && $user->getEmail() != ''){
                    if($user->getPerson()->getCpf() == removeSeparators(filter_input(INPUT_POST, 'cpf'))){
                        __loadCMS("Mail");
                        __loadCMS("MailMessages");
                        try {
                            $emailCtrl = new Mail();
                            $emailMsgCtrl = new MailMessages();
                            $emailCtrl->setSubject("Recuperação de Senha");
                            $emailCtrl->setMessage($emailMsgCtrl->getMessageForgotPassword($user));
                            $emailCtrl->addAddress($user->getEmail());
                            $emailCtrl->send();
                            $return = array(
                                "status" => true,
                                "message" => 'Enviamos um link pare recuperação da sua senha para o seu e-mail: '.$user->getEmail()
                            );
                        } catch (Exception $exc) {
                            $return = array(
                                "status" => false,
                                "message" => "Erro ao tentar enviar e-mail para: ".$user->getEmail()
                            );
                        }
                    }else{
                        $return = array(
                            "status" => false,
                            "message" => "O CPF informado não corresponde ao que está vinculado ao usuário. Por favor, verifique e tente novamente.",
                        ); 
                    }
                    
                }else{
                    $return = array(
                        "status" => false,
                        "message" => "O usuário vinculado ao documento ".filter_input(INPUT_POST, 'doc')." não possui e-email cadastrado, entre em contato com o suporte.",
                    );    
                }

            }else{
                $return = array(
                    "status" => false,
                    "message" => "Não encontramos um usuário cadastrado com o e-mail fornecido.",
                );  
            }
        } else {
            $return = array(
                "status" => false,
                "message" => "E-mail não informado",
            );
        }
        echo json_encode($return);
    }
}