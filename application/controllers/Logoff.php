<?php

defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Classe de Tratamento do "Logoff"
 * 
 * @author Cledson Lodi <cledson@imaxis.com.br>
 */
class Logoff extends CI_Controller {
    

    /**
     * Método padrão para logoff no sistema
     * Destroi a sessão atual não permitindo mais o acesso
     */
    public function index() {
        $this->load->helper('url');
        $this->session->sess_destroy();
        redirect(base_url('login'), 'location');
    }
}