<?php

defined('BASEPATH') or exit('No direct script access allowed');
require_once APPPATH . "controllers/dao/GenericCtrl.php";

/**
 * Classe para tratamento das requisições assíncronas sem validação de sessão
 * 
 * 
 * @author Rauany Esperandim
 * 
 * 
 */

class RemoteUtilExternal extends CI_Controller {


    /**
     * Lista de métodos permitidos
     *
     * @var array
     */
    private $actions_array = array(
        'validatePublication',
        'getRelationData',
        'searchDocuments',
        'searchEditions',
        'getDepartments',
    );



    /**
     * Método de carregamento de dados das solicitações de remote select
     *
     * @return void
     */
    public function index() {
        $_action = '';
        $security = false;
        // se a requisição não for por AJAX não é respondida
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            //se a requisição vir de fora do sistema não é respondida
            if (isset($_SERVER['HTTP_REFERER']) && strpos(strtolower($_SERVER['HTTP_REFERER']), strtolower(base_url())) === false) {
                $security = true;
                $_action = "base";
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
                       
                        switch (filter_input(INPUT_POST, '_action')) {
                            case 'getRelationData':
                                $return = $this->getRelationData();
                                break;
                        
                            case 'validatePublication':
                                $return = $this->validatePublication();
                                break;     

                            case 'searchDocuments':
                                $return = $this->searchDocuments();
                            break;   

                            case 'searchEditions':
                                $return = $this->searchEditions();
                            break;   

                            case 'getDepartments':
                                $return = $this->getDepartments();
                            break;  

                            default:
                                $security = true;
                                $_action = "switch";
                                $return = array(
                                    "status" => false,
                                    "message" => "Option not found"
                                );
                                break;
                        }
                        
                    } else {
                        $security = true;
                        $_action = "_action";
                        $return = array(
                            "status" => false,
                            "message" => "Action not allowed"
                        );
                    }
                } else {
                    $security = true;
                    $_action = "_action";
                    $return = array(
                        "status" => false,
                        "message" => "Action not defined"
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
        echo json_encode($return);
    }


    /**
     * Retorna os dados de acordo com dependência dos campos
     *
     * @return Array
     */
    private function getRelationData() {
        try {
            __loadCMS("PermissionCtrl");
            $daoCtrl = new GenericCtrl(filter_input(INPUT_POST, 'relation'));
            $fields = explode(",", filter_input(INPUT_POST, 'field'));
            $objects = $daoCtrl->handleRelationData($fields, $_POST['q']['term']);
            if (count($objects) > 0) {
                $arrayReturn = array();
                foreach ($objects as $obj) {
                    $class = "Entity\\" . filter_input(INPUT_POST, 'relation');
                    $instance = new $class();
                    $reflectionClass = new \ReflectionClass($instance);
                    $labels = explode(",", filter_input(INPUT_POST, 'returnFields'));
                    $labels[] = 'id';
                    $objectArray = array();
                    foreach ($labels as $label) {
                        $label = trim($label);
                        $typeProperty = $reflectionClass->getProperty($label);
                        $typeProperty->setAccessible(true);
                        if ($typeProperty->getValue($obj) instanceof DateTime) {
                            $objectArray = $objectArray + array($label => strtoupper($typeProperty->getValue($obj)->format('d/m/Y')));
                        } else {
                            $objectArray = $objectArray + array($label => strtoupper($typeProperty->getValue($obj)));
                        }
                    }
                    array_push($arrayReturn, $objectArray);
                }
                $return = array(
                    "status" => true,
                    "itens" => $arrayReturn
                );
            } else {
                $return = array(
                    "status" => false
                );
            }
        } catch (Exception $ex) {
            echo $ex->getMessage();
            $return = array(
                "status" => false
            );
        }
        return $return;
    }



    /**
     * Retorna cidades a medida de acordo com um termo e se informado um estado
     * 
     * @return Array
     */
    private function validatePublication() {
        try {
            __loadCMS("EditionCtrl");
            $editionCtrl = new EditionCtrl();
            $code = filter_input(INPUT_POST, 'code');
            if(!empty($code)){
                $type = substr($code, 0, 1);
                if($type == "D"){
                    $document = $editionCtrl->getDocumentByCode($code);
                    if($document instanceof \Entity\Document){
                        $result = ["status"=> true, "type" => "DOCUMENT", "hash" => $document->getHash(), "message" => "Documento encontrado."];
                    } else {
                        $result = ["status"=> false, "message" => "Documento não encontrado."];
                    }
                } else {
                    $result = ["status"=> false, "message" => "Código inválido."];
                }
            } else {
                $result = ["status"=> false, "message" => "Código inválido."];
            }           
        } catch (Exception $ex) {
            $result = ["status" => false, "message" => $ex->getMessage()];
        }
        return $result;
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
                                                filter_input(INPUT_POST, 'power'), 
                                                filter_input(INPUT_POST, 'title'),
                                                filter_input(INPUT_POST, 'word'),
                                                filter_input(INPUT_POST, 'dateIni'),
                                                filter_input(INPUT_POST, 'dateEnd'),
                                                filter_input(INPUT_POST, 'page'));
        foreach($result as $d){
            $array[] = [
                            "department" => $d->getDepartment()->getName(),
                            "power" => $d->getDepartment()->getPower(),
                            "type"  => $d->getType()->getName(),
                            "title" => $d->getTitle(),
                            "hash"  => $d->getHash(),
                            "nextPage"  => (filter_input(INPUT_POST, 'page') + 1),
                            "date"  => $d->getPublicationDate()->format("d/m/Y")
            ];
        }
        return ["status" => true, "results" => $array];
    }


    /**
     * Pesquisa documentos publicados
     * 
     * @return object
     */
    private function searchEditions(){        
        __loadCMS("EditionCtrl");
        $array = [];
        $editionCtrl = new EditionCtrl();
        $result = $editionCtrl->searchEditions(filter_input(INPUT_POST, 'mode'), 
                                               filter_input(INPUT_POST, 'dateIni'),
                                               filter_input(INPUT_POST, 'dateEnd'),
                                               filter_input(INPUT_POST, 'page'));
        foreach($result as $e){
            $array[] = [
                    "type"  => $e->getType() == \Entity\Edition::TYPE_ORDINARY ? "Ordinária" : "Extraordinária",
                    "title" => $e->getTitle(),
                    "hash"  => $e->getHash(),
                    "date"  => $e->getPublicationDate()->format("d/m/Y")
            ];
        }
        return ["status" => true, "results" => $array, "nextPage" => (filter_input(INPUT_POST, 'page') + 1),];
    }

        /**
     * Pesquisa documentos publicados
     * 
     * @return object
     */
    private function getDepartments(){        
        __loadCMS("GenericCtrl");
        $array = [];
        $departmentCtrl = new GenericCtrl("Department", false);
        $result = $departmentCtrl->getObjectByField("power", filter_input(INPUT_POST, 'power'));
        foreach($result as $d){
            $array[] = ["id" => $d->getId(),"label"  => $d->getName()];
        }
        return ["status" => true, "results" => $array];
    }
}