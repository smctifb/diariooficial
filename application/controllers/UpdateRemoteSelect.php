<?php

defined('BASEPATH') or exit('No direct script access allowed');
require_once APPPATH . "controllers/dao/GenericCtrl.php";

/**
 * Classe para tratamento das requisições de Campos com Atualização Remota
 * 
 * @author Cledson Lodi <cledson@imaxis.com.br>
 * @property CI_Session $session
 * @property Auth $auth
 */
class UpdateRemoteSelect extends CI_Controller {



    /**
     * Lista de métodos permitidos
     *
     * @var array
     */
    private $actions_array = array(
        'get_relation_data',
        'get_entity_data',
        'get_entity_user_link',
        'get_supplier_by_arp',
        'search_person_agent',
        'get_price_agreement_by_public_agency',
    );

    

    /**
     * Método padrão para atualizaçao de campos remotos
     *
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
                        if ($this->auth->validSession()) {
                            switch (filter_input(INPUT_POST, '_action')) {
                                case 'get_relation_data':
                                    $return = $this->getRelationData();
                                break;

                                case 'get_entity_data':
                                    $return = $this->getEntityData();
                                break;
                                
                                case 'get_entity_user_link': 
                                    $return = $this->getEntityUserLink();
                                break;

                                case 'search_person_agent':
                                    $return = $this->searchPersonAgent();
                                break;    
                                
                                case 'get_price_agreement_by_public_agency':
                                    $return = $this->getPriceAgreementByPublicAgency();
                                break;

                                default:
                                    $security = true;
                                    $_action = "switch";
                                    $return = array(
                                        "status" => false
                                    );
                                break;
                            }
                        } else {
                            $security = true;
                            $_action = "session";
                            $return = array(
                                "status" => false
                            );
                        }
                    } else {
                        $security = true;
                        $_action = "_action";
                        $return = array(
                            "status" => false
                        );
                    }
                } else {
                    $security = true;
                    $_action = "_action";
                    $return = array(
                        "status" => false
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

    private function getPriceAgreementByPublicAgency() {
        try {
            __loadCMS("PriceAgreementCtrl");

            $priceAgreementCtrl = new PriceAgreementCtrl();

            $priceAgreements = $priceAgreementCtrl->getPricesAgreementsByPublicAgency(
                $this->session->person->representedAgent->id
            );

            $arrayReturn = array();
            if (count($priceAgreements) > 0) {
                foreach ($priceAgreements as $pa) {
                    $arrayReturn[] = array('label' => $pa->getName(), 'value' => $pa->getId());
                }

                $return = array(
                    "status" => true,
                    "itens" => $arrayReturn
                );

            } else {
                $return = array(
                    "status" => false,
                    "message" => "não foi encontrado atas",
                );
            }
            
        } catch (\Throwable $ex) {
            echo $ex->getMessage();
            $return = array(
                "status" => false,
                "message" => "err",
            );
        }
        return $return;
    }


    /**
     * Retorna os registros de acordo com os parâmetros de relacionamentos informados
     * 
     */
    private function getRelationData() {
        try {
            __loadCMS("PermissionCtrl");
            __loadCMS("CMSFunctions");
            $functions = new CMSFunctions();
            $sessionVar = filter_input(INPUT_POST, 'sessionVar');
            if (isset($sessionVar) and ($sessionVar != '')) {
                $value = @$_SESSION[$sessionVar];
            }else{
                $value = filter_input(INPUT_POST, 'value');
            }

            $daoCtrl = new GenericCtrl(filter_input(INPUT_POST, 'remoteRelation'));
            $retornos = $daoCtrl->getObjectByField(filter_input(INPUT_POST, 'compareRemoteField'), $value);
            if (count($retornos) > 0) {
                $arrayReturn = array();
                foreach ($retornos as $retorno) {
                    $class = "Entity\\" . filter_input(INPUT_POST, 'remoteRelation');
                    $instance = new $class();
                    $reflectionClass = new \ReflectionClass($instance);
                    $labels[] = filter_input(INPUT_POST, 'valueFormField');
                    $labels[] = filter_input(INPUT_POST, 'labelFormField');
                    $objectArray = array();
                    foreach ($labels as $label) {

                        $label = trim($label);
                        if (strpos($label, '.') !== false) { 
                            $objectArray = $objectArray + array('label' => strtoupper($functions->getRelationWithObject($label, $retorno)));
                        }else{
                            $typeProperty = $reflectionClass->getProperty($label);
                            $typeProperty->setAccessible(true);
                            
                            if ($label == trim(filter_input(INPUT_POST, 'valueFormField'))) {
                                $objectArray = $objectArray + array('value' => strtoupper($typeProperty->getValue($retorno)));
                            } else if ($label == trim(filter_input(INPUT_POST, 'labelFormField'))) {
                                if (strpos($label, '.') !== false) { 
                                    $objectArray = $objectArray + array('label' => strtoupper($functions->getRelationWithObject($label, $retorno)));
                                }else{
                                    $objectArray = $objectArray + array('label' => strtoupper($typeProperty->getValue($retorno)));
                                }
                            }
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
                    "status" => false,
                    "message" => "Nenhum registro encontrado"
                );
            }
        } catch (Exception $ex) {
            $return = array(
                "status" => false,
                "message" => $ex->getMessage()
            );
        }
        return $return;
    }


     /**
     * Retorna os dados da entidade de acordo com o lc informado e levando em conta o nível de permissão do usuários
     * obs.: value deve conter "Id" e "from" => institution ou grade 
     */ 
    private function getEntityData() {
        try {
       
            __loadCMS("GenericCtrl");
            __loadCMS("CMSFunctions");

            $function = new CMSFunctions();

            $value = filter_input(INPUT_POST, 'value');
            $value = json_decode($value);
            $selectedEntityId = '';

            if($value->id != '' && $value->id != '0'){
                $daoCtrl = new GenericCtrl($value->lc);
                $dao = $daoCtrl->getObject($value->id);
            }
            


            $entityCtrl = new GenericCtrl("Entity");
            
            $arrayReturn = array();
            $isSelected  = false;


            switch ($value->lc){
                
                case 'Department':
                    if($this->session->level == Entity\User::LEVEL_ADMINISTRATOR){
                        $entities = $entityCtrl->getAllObjectsCMS();
                        if($value->id != '' && $value->id != '0'){
                            $selectedEntityId = $dao->getAdministrativeUnit()->getEntity()->getId();
                        }
                        if (count($entities) > 0) {
                            foreach ($entities as $entity) {        
                                if($entity->getId() == $selectedEntityId){
                                    $isSelected = true;
                                }else{
                                    $isSelected = false;
                                }
                                $arrayReturn[] = array('label' => $entity->getName(), 
                                                        'value' => $entity->getId(), 
                                                        'info1' => 'CNPJ',
                                                        'info2' => $function->formatCpfCnpj($entity->getCnpj()),
                                                        'selected' => $isSelected);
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
                    }else{
                       // $institution = $institutionCtrl->getObject($student->getCurrentInstitution()->getId());

                        if($value->id != '' && $value->id != '0'){
                            $selectedEntity = $dao->getAdministrationUnit()->getEntity()->getId();
                        }else{
                            //$selectedEntity = $this->session->institution->getId();
                        }

                       $arrayReturn[] = array('label' => $$selectedEntity->getName(), 'value' => $$selectedEntity->getId(), 'selected' => true);
                    }
                 
                    
                break;    


                default:
                    $return = array(
                        "status" => false
                    );
            }
          
        } catch (Exception $ex) {
           $return = array(
               "status" => false
           );
       }
       return $return;
    }


    /**
     * Retorna os dados da entidade de acordo com o lc informado e levando em conta o nível de permissão do usuários
     * obs.: value deve conter "Id" e "from" => institution ou grade 
     */ 
    private function getEntityUserLink() {
        try {

            $value = filter_input(INPUT_POST, 'value');
            $value = json_decode($value);
           
            __loadCMS("GenericCtrl");
            __loadCMS("CMSFunctions");

            $entities = array();
            $function = new CMSFunctions();

            $genericEntityCtrl = new GenericCtrl($value->lc, false);
       
           
            $arrayReturn = array();
            $isSelected  = false;


            if($this->session->person->level == Entity\User::LEVEL_ADMINISTRATOR){
                if(($value->lc == Entity\User::LEVEL_ADMINISTRATOR && $this->session->person->representedAgent->isSuper) || ($value->lc != Entity\User::LEVEL_ADMINISTRATOR )){ 
                    $entities = $genericEntityCtrl->getAllObjects();
                }else{
                    $entities[] = $genericEntityCtrl->getObject($this->session->person->representedAgent->id);
                }
            }else{
                switch ($value->lc){
                  
                    case Entity\User::LEVEL_CONSORTIUM:
                        if($this->session->person->level == Entity\User::LEVEL_CONSORTIUM){
                            $entities[] = $genericEntityCtrl->getObject($this->session->person->representedAgent->id);
                        }
                    break;
    
                    case Entity\User::LEVEL_PUBLIC_AGENCY:
                        if($this->session->person->level == Entity\User::LEVEL_CONSORTIUM){
                            $consortium = $genericEntityCtrl->getObject($this->session->person->representedAgent->id);
                            $entities = $consortium->getPublicAgencies();
                        }else  if($this->session->person->level == Entity\User::LEVEL_PUBLIC_AGENCY){
                            $entities[] = $genericEntityCtrl->getObject($this->session->person->representedAgent->id);
                        } 
                    break;
    
                    case Entity\User::LEVEL_SUPPLIER:
                        if($this->session->person->level == Entity\User::LEVEL_SUPPLIER){
                            $entities[] = $genericEntityCtrl->getObject($this->session->person->representedAgent->id);
                        }
                    break;
    
                    default:
                        $entities = [];
                    break;
                }
            }

            if (count($entities) > 0) {
                foreach ($entities as $entity) {        
                  
                    $arrayReturn[] = array('label' => $entity->getName(), 
                                            'value' => $entity->getId(), 
                                            'info1' => 'CNPJ',
                                            'info2' => $function->formatCpfCnpj($entity->getCnpj()),
                                            'selected' => $isSelected);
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
           $return = array(
               "status" => false
           );
       }
       return $return;
    }


     /**
     * Retorna uma pessoa de acordo com um termo buscado
     */ 
    private function searchPersonAgent() {
        try {

            $value = filter_input(INPUT_POST, 'value');
            $value = json_decode($value);
           
            __loadCMS("PersonCtrl");
            __loadCMS("CMSFunctions");

            $entities = array();
            $function = new CMSFunctions();

            $personCtrl = new PersonCtrl();
       
            $arrayReturn = array();
            $isSelected  = false;

            $person = $personCtrl->getPersonFromCpf($value->term);
        
            if (!is_null($person)) {
                
                $arrayReturn[] = array('label' => $person->getName(), 
                                        'value' => $person->getId(), 
                                        'info1' => 'CPF',
                                        'info2' => $function->formatCpfCnpj($person->getCpf()),
                                        'selected' => $isSelected);
                
                $return = array(
                    "status" => true,
                    "itens" => $arrayReturn
                );
            }else{
                $return = array(
                    "status" => false,
                    "itens" => $arrayReturn
                );
            } 
                    
              
            
          
        } catch (Exception $ex) {
           $return = array(
               "status" => false
           );
       }
       return $return;
    }    

}