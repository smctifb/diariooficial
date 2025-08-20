<?php

defined('BASEPATH') or exit('No direct script access allowed');
require_once APPPATH . "controllers/dao/GenericCtrl.php";

/**
 * Classe para tratamento das requisições assíncronas em campos inputs do tipo select  
 * 
 * @author Rauany Esperandim
 * 
 * @property Auth $auth
 * @property CI_Session $session
 */

class RemoteSelect extends CI_Controller {


    /**
     * Lista de métodos permitidos
     *
     * @var array
     */
    private $actions_array = array(
        'get_relation_data',
        'get_notifications',
        'get_relation_city',
        'get_users',
        'get_supplier_by_arp',
        'get_arp',
        'get_public_agency_by_request',
        'get_public_agency_by_intention',
        'get_public_agencies_by_name',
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
                        if ($this->auth->validSession()) {
                            switch (filter_input(INPUT_POST, '_action')) {
                                case 'get_relation_data':
                                    $return = $this->getRelationData();
                                break;

                                case 'get_notifications':
                                    $return = $this->getNotifications();
                                break;

                                case 'get_relation_city':
                                    $return = $this->getRelationCity();
                                break; 

                                case 'get_supplier_by_arp':
                                    $return = $this->getSupplierByARP();
                                break; 

                                case 'get_arp':
                                    $return = $this->getARP();
                                break; 
                                
                                case 'get_public_agency_by_request':
                                    $return = $this->getPublicAgencyByRequest();
                                break;  
                                
                                case 'get_public_agency_by_intention':
                                    $return = $this->getPublicAgencyByIntention();
                                break;
                                
                                case 'get_users':
                                    $return = $this->getUsers();
                                break;    
                                    
                                case 'get_public_agencies_by_name':
                                    $return = $this->getPublicAgenciesByName();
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
                            $_action = "session";
                            $return = array(
                                "status" => false,
                                "message" => "Session not found"
                            );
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
                    $returnFields = explode(",", filter_input(INPUT_POST, 'returnFields'));
                    $returnFields[] = 'id';
                    $objectArray = array();

                    foreach ($returnFields as $fieldSettings) {
                        $fieldSettings = explode('|', $fieldSettings);
                        if(isset($fieldSettings[1])) {
                            $auxFunction = $fieldSettings[1];
                        }else{
                            $auxFunction = function($param) {
                                return $param;
                            };
                        }

                        $field = trim($fieldSettings[0]);
                        $typeProperty = $reflectionClass->getProperty($field);
                        $method = "get" . ucfirst($field);
                               
                      
                        $typeProperty->setAccessible(true);
                        if ($typeProperty->getValue($obj) instanceof DateTime) {
                            $objectArray = $objectArray + array($field => strtoupper($typeProperty->getValue($obj)->format('d/m/Y')));
                        } else {
                            $objectArray = $objectArray + array($field => strtoupper($auxFunction($obj->$method())));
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
     * Undocumented function
     *
     * @return void
     */
    public function getNotifications() {
        try {
            __loadCMS("NotificationCtrl");
            __loadCMS("TripleDES");
            $tripleDES = new TripleDES();
            $notificationCtrl = new NotificationCtrl();
            $notification = $notificationCtrl->getObject(filter_input(INPUT_POST, '_id'));
            if ($notification instanceof Entity\Notification) {
                if (!$notification->getViewed()) {
                    $notification->setViewed(true);
                    //$notification->setViewedDate(date('Y-m-d'));
                    //$notification->setViewedTime(date('H:i:s'));
                    $notificationCtrl->save($notification);
                }
                $notificationArray = array(
                    "id" => $notification->getId(),
                    "title" => $notification->getTitle(),
                    "message" => $notification->getMessage(),
                    "type" => $notification->getType(),
                    "viewed" => $notification->getViewed(),
                    //"viewedDate" => ($notification->getViewed() ? relativeTime($notification->getViewedDate()->format('Y-m-d') . ' ' . $notification->getViewedTime()->format('H:i:s')) : ''),
                    //"sentDate" => ($notification->getViewed() ? relativeTime($notification->getSentDate()->format('Y-m-d') . ' ' . $notification->getSentTime()->format('H:i:s')) : ''),
                );
                $return = array(
                    "status" => true,
                    "notifications" => $notificationArray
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
     * Retorna cidades a medida de acordo com um termo e se informado um estado
     * 
     * @return Array
     */
    private function getRelationCity() {
        try {
        
            __loadCMS("CityCtrl");
            $uf = filter_input(INPUT_POST, 'state');
            $query = filter_input_array(INPUT_POST)['q']['term'];

            $cityCtrl = new CityCtrl();
            $cities = $cityCtrl->searchCity($query, $uf);

            $arrayReturn = array();
            if (count($cities) > 0) {
              
                foreach ($cities as $city) {
                             
                    $arrayReturn[] = array('name' => $city->getName(), 'id' => $city->getId());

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
     * Retorna os fornecedores de um ARP
     * obs.: value deve conter "Id" e "from" => institution ou grade 
     */ 
    private function getSupplierByARP(){
        try {
            __loadCMS("SupplierCtrl");
            $itemPriceAgreementId = filter_input(INPUT_POST, 'itemPriceAgreementId');
            $query = filter_input_array(INPUT_POST)['q']['term'];

            $priceAgreementIds = filter_input(INPUT_POST, 'priceAgreementId', FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);

            $supplierCtrl = new SupplierCtrl();
            $suppliers = $supplierCtrl->searchSupplierFromARP($query, $priceAgreementIds, $itemPriceAgreementId);

            $arrayReturn = array();
            if (count($suppliers) > 0) {
              
                foreach ($suppliers as $supplier) {
                             
                    $arrayReturn[] = array('name' => $supplier->getName(), 'id' => $supplier->getId());

                }
                $return = array(
                    "status" => true,
                    "itens" => $arrayReturn
                );
            } else {
                $return = array(
                    "status" => false,
                    "message" => "Sem dados"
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
     * Retorna os fornecedores de um ARP
     * obs.: value deve conter "Id" e "from" => institution ou grade 
     */ 
    private function getARP(){
        try {
            __loadCMS("PriceAgreementCtrl");
           
            $query = filter_input_array(INPUT_POST)['q']['term'];

            $priceAgreementCtrl = new PriceAgreementCtrl();
            $priceAgreements = $priceAgreementCtrl->getPricesAgreementsBySearch($query);

            $arrayReturn = array();
            if (count($priceAgreements) > 0) {
              
                foreach ($priceAgreements as $priceAgreement) {
                    if($this->session->level == Entity\User::LEVEL_CONSORTIUM){
                        if($priceAgreement->getConsortium()->getId() == $this->session->representedAgentId){
                            $arrayReturn[] = array('name' => $priceAgreement->getName(), 'id' => $priceAgreement->getId());
                        }
                    }else{
                        $arrayReturn[] = array('name' => $priceAgreement->getName(), 'id' => $priceAgreement->getId());
                    }
                }
                $return = array(
                    "status" => true,
                    "itens" => $arrayReturn
                );
            } else {
                $return = array(
                    "status" => false,
                    "message" => "Sem dados"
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

    private function getPublicAgenciesByName() {
        try {
            __loadCMS("PublicAgencyCtrl");
            $publicAgencyName = filter_input_array(INPUT_POST)['q']['term'];

            $publicAgencyCtrl = new PublicAgencyCtrl();
            $publicsAgency = $publicAgencyCtrl->getPubicAgencyByName($publicAgencyName);

            $arrayReturn = array();
            if(count($publicsAgency) < 0) {
                return array(
                    "status" => false,
                    "message" => "Sem dados"
                ); 
            }

            foreach ($publicsAgency as $publicAgency) {
                $arrayReturn[] = array('name' => $publicAgency->getName(), 'id' => $publicAgency->getId());
            }

            return array(
                "status" => true,
                "itens" => $arrayReturn
            );

        } catch (Exception $ex) {
            $return = array(
                "status" => false,
                "message" => $ex->getMessage()
            );
        }
        return $return;
    }

    /** 
     * Retorna os órgãos públicos que realizaram alguma 
     * solicitação de uma ata de registro de preço 
     */ 
    private function getPublicAgencyByRequest(){
        try {
            __loadCMS("PublicAgencyCtrl");
            $priceAgreementId = filter_input(INPUT_POST, 'priceAgreementId');
            $query = filter_input_array(INPUT_POST)['q']['term'];

            $publicAgencyCtrl = new PublicAgencyCtrl();
            $publicsAgency = $publicAgencyCtrl->searchPublicAgencyByARP($query, $priceAgreementId);

            $arrayReturn = array();
            if (count($publicsAgency) > 0) {
              
                foreach ($publicsAgency as $publicAgency) {
                             
                    $arrayReturn[] = array('name' => $publicAgency->getName(), 'id' => $publicAgency->getId());

                }
                $return = array(
                    "status" => true,
                    "itens" => $arrayReturn
                );
            } else {
                $return = array(
                    "status" => false,
                    "message" => "Sem dados"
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
     * Retorna os órgãos públicos que realizaram alguma 
     * manifestação em um intento de registro de preço
     */ 
    private function getPublicAgencyByIntention(){
        try {
            __loadCMS("PublicAgencyCtrl");
            $intentionRegisterPriceId = filter_input(INPUT_POST, 'intentionRegisterPriceId');
            $term = filter_input_array(INPUT_POST)['q']['term'];

            $publicAgencyCtrl = new PublicAgencyCtrl();
            $publicsAgency = $publicAgencyCtrl->searchPublicAgencyByIRP($term, $intentionRegisterPriceId);

            $arrayReturn = array();
            if (count($publicsAgency) > 0) {
              
                foreach ($publicsAgency as $publicAgency) {
                             
                    $arrayReturn[] = array('name' => $publicAgency->getName(), 'id' => $publicAgency->getId());

                }
                $return = array(
                    "status" => true,
                    "itens" => $arrayReturn
                );
            } else {
                $return = array(
                    "status" => false,
                    "message" => "Sem dados"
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
     * Retorna uma lista de usuários de acordo com o nome
     * 
     */
    private function getUsers() {
        try {
        
            __loadCMS("UserCtrl");
            __loadCMS("GenericCtrl");
            $query = filter_input_array(INPUT_POST)['q']['term'];

           

            $userCtrl = new UserCtrl();
            $users = $userCtrl->searchUser($query);

            $arrayReturn = array();
            if (!is_null($users)) {
              
                foreach ($users as $user) {
                    $representedAgentCtrl = new GenericCtrl($user->getUserRepresentedAgent()->getType());
                    $representedAgent =  $representedAgentCtrl->getObject($user->getUserRepresentedAgent()->getRepresentedAgentId());
                             
                    $arrayReturn[] = array(
                        'name' => $user->getPerson()->getName(), 
                        'representedAgent' => $representedAgent->getName(),
                        'id' =>  $user->getId()
                    );

                }
                $return = array(
                    "status" => true,
                    "itens" => $arrayReturn
                );
            } else {
                $return = array(
                    "status" => false,
                    "message" => "Sem dados"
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
    
}