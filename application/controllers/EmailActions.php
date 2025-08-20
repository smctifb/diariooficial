<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Classe de Tratamento da Área de "Cadastro de Nova Senha"
 * 
 * @author Rauany Esperandim rauany@imaxis.com.br>
 */
class EmailActions extends CI_Controller {



    /**
     * Construtor padrão
     * 
     */
    public function __construct() {
        parent::__construct();
    }



    /**
     * 
     * Método para troca da senha do usuário
     * Ação é realizada por AJAX através do formulário
     * 
     * 
     * @return Array
     */
    public function confirm($hash) {
        __loadCMS("GenericCtrl");
        __loadCMS("TripleDES");
        __loadCMS("ActionLogCtrl");

       
      
    
        $return = array(
            "status" => false,
            "message" => 'Algo não saiu como esperado.'
        );

        if($hash !== null && $hash !== ''){
            $triplesDES = new TripleDES();
            $hash = explode("|", $triplesDES->decrypt($hash));
            if ($hash[0] != null && is_numeric($hash[0]) && $hash[1] != null && $hash[2] != null) {
                $personId = $hash[0];
                $time = $hash[1];
                if ($time > date('d-m-Y H:i:s')) {
                    try {
                        $personCtrl = new GenericCtrl("Person");
                        $triplesDES = new TripleDES();
                        $person = $personCtrl->getObject($personId);
                        if (($person instanceof Entity\Person) && ($person->getDoc() == $hash[2])) {
                            $actionLogCtrl = new ActionLogCtrl();
                            $actionLogCtrl->saveRecoverPassword($person);
                            $person->setPassword($triplesDES->encrypt(filter_input(INPUT_POST, 'newPassword')));
                            $person->setUpdatedAt(date('Y-m-d'));
                            $personCtrl->save($person);

                            $return['status']  = true;
                            $return['message'] = 'Senha alterada com sucesso.';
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
}