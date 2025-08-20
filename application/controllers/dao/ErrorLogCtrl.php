<?php

require_once APPPATH . "controllers/dao/GenericCtrl.php";
require_once APPPATH . "controllers/util/TripleDES.php";


/**
 * Classe de gravaçaõ de logs de erro
 * 
 * @author Cledson Lodi <cledson@imaxis.com.br>
 */
class ErrorLogCtrl extends GenericCtrl {

    var $model = "ErrorLog";


    /**
     * Construtor principal
     * Inicia a classe principal de controle informando o Modelo Atual
     */
    public function __construct() {
        parent::__construct($this->model);
        parent::setConnection($this->model);
    }



    /**
     * Metodo para registrar um erro em uma requisição ao sistema
     * 
     * @param Array $error
     * @param string $area
     * @param string $action
     */
    public function register($error, $area, $action) {
        $errorLog = new \Entity\ErrorLog();
        $errorLog->setAction($action);
        $errorLog->setDate(date("Y-m-d"));
        $errorLog->setTime(date("H:i:s"));
        $errorLog->setHost($_SERVER['REMOTE_ADDR']);
        $errorLog->setIp(__getRealIP());
        $errorLog->setArea($area);
        $errorLog->setMessage($error['message']);
        $errorLog->setParameter($error['parameter_name']);
        $errorLog->setType($error['type']);
        $errorLog->setPost(json_encode($_POST));
        $this->save($errorLog);
    }



    /**
     * Metodo para registrar um erro em uma requisição vinda do APP
     * 
     * @param Array $error
     * @param string $area
     * @param string $action
     * @param Object $request
     */
    public function registerAPP($error, $area, $action, $request = null) {
        $errorLog = new \Entity\ErrorLog();
        $errorLog->setAction($action);
        $errorLog->setDate(date("Y-m-d"));
        $errorLog->setTime(date("H:i:s"));
        $errorLog->setHost($_SERVER['REMOTE_ADDR']);
        $errorLog->setIp(__getRealIP());
        $errorLog->setArea($area);
        $errorLog->setMessage($error['message']);
        $errorLog->setParameter($error['parameter_name']);
        $errorLog->setType($error['type']);
        $errorLog->setPost(json_encode($request));
        $this->save($errorLog);
    }


    
    /**
     * Metodo para registrar um erro em uma requisição vinda do CRON
     * 
     * @param string $message
     * @param string $action
     * @param string $traceString
     */
    public function registerCronError($message, $action, $traceString) {
        $errorLog = new \Entity\ErrorLog();
        $errorLog->setAction($action);
        $errorLog->setDate(date("Y-m-d"));
        $errorLog->setTime(date("H:i:s"));
        $errorLog->setArea('CRON');
        $errorLog->setMessage($message);
        $errorLog->setPost($traceString);
        $this->save($errorLog);
    }
}