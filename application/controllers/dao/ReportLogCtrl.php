<?php

require_once APPPATH . "controllers/dao/GenericCtrl.php";

/**
 * Classe de gravação de logs de relatórios
 * 
 * @author Cledson Lodi <cledson@imaxis.com.br>
 */
class ReportLogCtrl extends GenericCtrl {

    var $model = "ReportLog";



    /**
     * Construtor principal
     */
    public function __construct() {
        parent::__construct($this->model);
        parent::setConnection($this->model);
    }



    /**
     * Metodo para registrar a geração de relatorio no sistema
     * 
     * @param String $model
     */
    public function register($model) {
        $personCtrl = new GenericCtrl("Person");
        $person = $personCtrl->getObject($_SESSION['id']);
        $reportLog = new \Entity\ReportLog();
        $reportLog->setDate(date("Y-m-d"));
        $reportLog->setTime(date("H:i:s"));
        $reportLog->setHost($_SERVER['REMOTE_ADDR']);
        $reportLog->setIp(__getRealIP());
        $reportLog->setModel($model);
        $reportLog->setPerson($person);
        $reportLog->setPost(json_encode($_POST));
        return $this->save($reportLog);
    }
}