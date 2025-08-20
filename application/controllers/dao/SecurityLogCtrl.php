<?php

require_once APPPATH . "controllers/dao/GenericCtrl.php";

/**
 * Classe para controle de logs de Segurança ao Sistema
 * 
 * @author Cledson Lodi <cledson@imaxis.com.br>
 */
class SecurityLogCtrl extends GenericCtrl {

    var $model = "SecurityLog";

    /**
     * Construtor principal
     */
    public function __construct() {
        parent::__construct($this->model);
        parent::setConnection($this->model);
    }



    /**
     * Método para gravar uma possível quebra de segurança no sistema
     * 
     * @param string $area
     * @param string $action
     */
    public function register($area, $action) {
        $segurityLog = new \Entity\SecurityLog();
        $segurityLog->setArea($area);
        $segurityLog->setAction($action);
        $segurityLog->setDate(date("Y-m-d"));
        $segurityLog->setGet(json_encode($_GET));
        $segurityLog->setTime(date("H:i:s"));
        $segurityLog->setIp(__getRealIP());
        $segurityLog->setPost(json_encode($_POST));
        $this->save($segurityLog);
    }
    


    /**
     * Metodo para registrar um erro em uma requisição vinda do CRON
     *
     */
    public function registerError404() {
        $link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
        $segurityLog = new \Entity\SecurityLog();
        $segurityLog->setArea($link);
        $segurityLog->setAction('404');
        $segurityLog->setDate(date("Y-m-d"));
        $segurityLog->setGet(json_encode($_GET));
        $segurityLog->setTime(date("H:i:s"));
        $segurityLog->setIp(__getRealIP());
        $segurityLog->setPost(json_encode($_POST));
        $this->save($segurityLog);
    }
}