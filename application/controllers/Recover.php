<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Classe de Tratamento da Área de "Cadastro de Nova Senha"
 * 
 * @author Cledson Lodi cledson@imaxis.com.br>
 */
class Recover extends CI_Controller {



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
     * Valida se o HASH repassado é valido e dentro do tempo limite de 2 horas 
     * para a recuperação de senha. Somente dentro do período e para um usuário
     * válido é que permite a troca de senha.
     * 
     * @param string $hash HASH criptogrado com as informações do Usuario e Tempo para recuperação da senha
     */
    public function index($hash = null) {
        $status = false;
        $user = [];
        $message = '';
        if ($hash != null) {
            __loadCMS("TripleDES");
            $triplesDES = new TripleDES();
            $hash = explode("|", $triplesDES->decrypt($hash));
            if ($hash[0] != null && is_numeric($hash[0]) && $hash[1] != null) {
                try {
                    $objectId = $hash[0];
                    $time = $hash[1];
                    if ($time > date('d-m-Y H:i:s')) {
                        __loadCMS("UserCtrl");
                        $userCtrl = new UserCtrl();
                        $user = $userCtrl->getObject($objectId);
                        if ($user instanceof Entity\User) {
                            $status = true;
                        } else {
                            $status = false;
                            $message = 'Acesso inválido!';
                        }
                    } else {
                        $status = false;
                        $message = 'A URL de recuperação da senha que você usou está desatualizada ou é inválida.';
                    }
                } catch (Exception $exc) {
                    $status = false;
                    $message = 'Acesso inválido!';
                }
            } else {
                $status = false;
                $message = 'Acesso inválido!';
            }
        } else {
            $status = false;
            $message = 'Acesso inválido!';
        }
        $this->load->view('recover', array("status" => $status, "message" => $message, "user" => $user, "mode" => 'recover'));
    }



    /**
     * 
     * Método para troca da senha do usuário
     * Ação é realizada por AJAX através do formulário
     * 
     * 
     * @return Array
     */
    public function validate() {
        __loadCMS("UserCtrl");
        __loadCMS("TripleDES");
        __loadCMS("ActionLogCtrl");

        $hash = filter_input(INPUT_POST, 'hash');
        $mode = filter_input(INPUT_POST, 'mode');

        $return = array(
            "status" => false,
            "message" => 'Algo não saiu como esperado.'
        );

        if($hash !== null && $hash !== ''){
            $triplesDES = new TripleDES();
            $hash = explode("|", $triplesDES->decrypt($hash));
            if ($hash[0] != null && is_numeric($hash[0]) && $hash[1] != null && $hash[2] != null) {
                $userId = $hash[0];

                $timeDateTime = new DateTime($hash[1]);
                $currentDateTime = new DateTime();
                if ($timeDateTime > $currentDateTime ) {
                    try {
                        $userCtrl = new UserCtrl();
                        $triplesDES = new TripleDES();
                        $user = $userCtrl->getObject($userId);
                        if (($user instanceof Entity\User) && ($user->getPerson()->getCpf() == $hash[2])) {
                            $actionLogCtrl = new ActionLogCtrl();
                            if($mode == 'setPassword'){
                                $actionLogCtrl->saveSetPasswordEmail($user);
                                $user->setEnablePassEmail(false);
                                $user->setCheckEmail(true);
                            }else{
                                $actionLogCtrl->saveRecoverPassword($user);
                            }
                         
                            $user->setPassword($triplesDES->encrypt(filter_input(INPUT_POST, 'newPassword')));
                            $user->setUpdatedAt(date('Y-m-d'));
                            $userCtrl->save($user);

                            $return['status']  = true;
                            $return['message'] = ($mode == 'setPassword')?'Sua senha foi definida com sucesso.':'Senha alterada com sucesso.';
                        } else {
                            $return['status'] = false;
                            $return['message'] = 'Dados divergentes entre em contato com o suporte.';
                        }
                    } catch (Exception $exc) {
                        $return['status'] = false;
                        $return['message'] = 'Algo não saiu como esperado.';
                    }
                }else{
                   $return['status'] = false;
                   $return['message'] = 'O tempo para alteração de senha espirou.';
                }
            }else{
                $return['status'] = false;
                $return['message'] = 'Alguns dados não foram fornecidos corretamente, entre em contato com o suporte.';
            }
        }
        echo json_encode($return);
    }

    /**
     * Método para definir a senha do usuário em seu primeiro acesso
     * 
     * @param string $hash
     */
    
    public function setPassword($hash = null){

        $status = false;
        $user = [];
        $message = '';
        if ($hash != null) {
            __loadCMS("TripleDES");
            $triplesDES = new TripleDES();
            $hash = explode("|", $triplesDES->decrypt($hash));
            if ($hash[0] != null && is_numeric($hash[0]) && $hash[1] != null) {
                try {
                    $objectId = $hash[0];
                    $timeDateTime = new DateTime($hash[1]);
                    $currentDateTime = new DateTime();
                    if ($timeDateTime > $currentDateTime) {
                        __loadCMS("UserCtrl");
                        $userCtrl = new UserCtrl();
                        $user = $userCtrl->getObject($objectId);
                        if ($user instanceof Entity\User) {
                            if($user->getEnablePassEmail()){
                                $status = true;
                            }else{
                                $status = false;
                                $message = 'A definição de senha via link não está habilitada e/ou já foi efetuada.';
                            }
                        } else {
                            $status = false;
                            $message = 'Acesso inválido!';
                        }
                    } else { 
                        $status = false;
                        $message = 'A URL definição da senha que você usou está desatualizada ou é inválida.';
                    }
                } catch (Exception $exc) {
                    $status = false;
                    $message = 'Acesso inválido!';
                }
            } else {
                $status = false;
                $message = 'Acesso inválido!';
            }
        } else {
            $status = false;
            $message = 'Acesso inválido!';
        }
        $this->load->view('recover', array("status" => $status, "message" => $message, "user" => $user, "mode" => 'setPassword'));
        
    }
}