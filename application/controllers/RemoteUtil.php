<?php


defined('BASEPATH') or exit('No direct script access allowed');
require_once APPPATH . "controllers/dao/GenericCtrl.php";

/**
 * Classe para tratamento de requisições remotas auxiliares remota
 * 
 * @author Rauany Esperandim
 * @property CI_Session $session
 * @property Auth $auth
 */
class RemoteUtil extends CI_Controller {



    /**
     * Lista de métodos permitidos
     *
     * @var array
     */
    private $actions_array = array(
        'getUserDepartments',
        'publishEdition',
    );

    

    /**
     * Método padrão para atualização de campos remotos
     *
     */
    public function index() {
        $return = array();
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
                if (filter_input(INPUT_POST, '_action') != null) {
                    if (in_array(filter_input(INPUT_POST, '_action'), $this->actions_array)) {
                        if ($this->auth->validSession()) {
                            switch (filter_input(INPUT_POST, '_action')) {
                                case 'getUserDepartments':
                                    $return = $this->getUserDepartments();
                                break;   

                                case 'publishEdition':
                                    $return = $this->publishEdition();
                                break;   

                                default:
                                    $return = array(
                                        "status" => false,
                                        "message" => "Ação inválida"
                                    );
                                break;
                            }
                        } 
                    } else {
                        $return = array(
                            "status" => false
                        );
                    }
                } 
            }
        } else {
            $return = array(
                "status" => false,
                "error" => array(
                    "message" => "Requisição Não Permitida",
                    "parameter_name" => "not_allowed",
                    "type" => "access"
                )
            );
        }

        echo json_encode($return);
    }



    /**
     * Retorna a lista de Órgãos públicos vinculados a um Ata
     *
     * @return Array
     */               
    private function getUserDepartments() {
        $return = array();
        try {
            __loadCMS("GenericCtrl");
            $documentCtrl = new GenericCtrl("Document");
            $userDepartmentCtrl = new GenericCtrl("UserDepartment");
            $userDepartments = $userDepartmentCtrl->getObjectByField("userId", $this->session->userId);
            $departmentId = 0;
            if(filter_input(INPUT_POST, 'documentId') != "0"){
                $document = $documentCtrl->getObject(filter_input(INPUT_POST, 'documentId'));
                $departmentId = $document->getDepartment()->getId();
            }
            
            $arrayReturn = [];
            foreach($userDepartmentCtrl->getObjectByField("userId", $this->session->userId) as $ud){ 
                $arrayReturn[] = array("id" => $ud->getDepartment()->getId(), 
                                        "name" => $ud->getDepartment()->getName(),
                                        "selected" => $ud->getDepartment()->getId() == $departmentId);
            }
            $return = array(
                "status" => true,
                "items" => $arrayReturn
            );
        } catch (Exception $ex) {
            $return = array(
                "status" => false,
                "error" => $ex->getMessage()
            );
        }
        return $return;
    } 



    /**
     * Aciona o método de publicação da edição
     * 
     * @return object
     */
    private function publishEdition(){        
        __loadCMS("EditionCtrl");
        $editionId = filter_input(INPUT_POST, 'editionId');
        $editionCtrl = new EditionCtrl();
        return (array) $editionCtrl->publishEdition($editionId, filter_input(INPUT_POST, 'password'));
    }



    /**
     * Pesquisa documentos publicados
     * 
     * @return object
     */
    private function searchDocuments(){        
        __loadCMS("EditionCtrl");
        $array = [];
        $editionCtrl = new EditionCtrl();
        $result = $editionCtrl->searchDocuments(filter_input(INPUT_POST, 'department'), 
                                             filter_input(INPUT_POST, 'type'), 
                                             filter_input(INPUT_POST, 'title'),
                                             filter_input(INPUT_POST, 'word'),
                                             filter_input(INPUT_POST, 'dateIni'),
                                             filter_input(INPUT_POST, 'dateEnd'));
        foreach($result as $d){
            $array[] = [
                            "department" => $d->getDepartment()->getName(),
                            "type"  => $d->getType()->getName(),
                            "title" => $d->getTitle(),
                            "hash"  => $d->getHash(),
                            "date"  => $d->getPublicationDate()->format("d/m/Y")
            ];
        }
        return ["status" => true, "results" => $array];
    }

}