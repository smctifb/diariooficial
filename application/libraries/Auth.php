<?php

defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Biblioteca para validações de Acesso
 * 
 * @property CI_Controller $ci
 * @property CI_Session $session
 * 
 */
class Auth {


    
    /**
     * Construtor padrão
     * 
     */
    public function __construct() {
        $this->ci = &get_instance();
        $this->ci->load->library('session');
    }



    /**
     * Função para verificar se a sessão está ativa e o usuário realmente logado
     * 
     * @return boolean
     */
    public function validSession() {
        if (isset($this->ci->session->accessStatus) && is_bool($this->ci->session->accessStatus) && $this->ci->session->accessStatus  == true) {
            $tokenOwner = md5('owner:' . $this->ci->session->id . '-' . strtoupper($this->ci->session->email) . '-' . $_SERVER['HTTP_USER_AGENT']);
            if ($tokenOwner == $this->ci->session->owner) {
                //__loadCMS("PersonCtrl");
               // $personCtrl = new PersonCtrl();
               // $person = $personCtrl->getObject($this->ci->session->id);
               // if ($person->getAccessToken() == $this->ci->session->token) {
                    return true;
               // } else {
               //     return false;
               // }
            } else {
                return false;
            }
        } else {
            return false;
        }
    }



    /**
     * Metodo para verificar se a área é válida para o sistema
     * 
     * @param string $_local
     */
    public function validArea($_local) {
        $valid = false;
        $directoryConfig = dir(CONFIGPATH);
        while ($file = $directoryConfig->read()) {
            $file = str_replace("yaml", "", str_replace(".", "", $file));
            if ($file == $_local) {
                $valid = true;
                break;
            }
        }
        if ($valid == false && strtoupper(substr($_local, 0, 3)) == 'REL') {
            $directoryConfig = dir(CONFIGPATH.DIRECTORY_SEPARATOR.'Reports');
            while ($file = $directoryConfig->read()) {
                $file = str_replace("yaml", "", str_replace(".", "", $file));
                if ($file == $_local) {
                    $valid = true;
                    break;
                }
            }
        }
        return $valid;
    }
}
