<?php

defined('BASEPATH') or exit('No direct script access allowed');
require_once APPPATH . "controllers/dao/GenericCtrl.php";


/**
 * Classe para tratamento das requisições de Métodos Adicionais do Sistema
 * 
 * @author Rauany Esperandim
 * @property Auth $auth
 * @property CI_Session $session
 */
class AdditionalMethods extends CI_Controller {

    /**
     * Lista de métodos permitidos
     *
     * @var array
     */
    private $actions_array = array(
        'uniqueCpfCnpj',
        'uniqueCNPJ',
        'uniqueUserEmail',
        'uniqueSupplierAndItemPerARP',
        'uniqueLinkPublicAgencyAndConsortium',
        'checkOpenRequest',
        'checkOpenIntention'
        
    );



    /**
     * Método acionado por AJAX para retornar as validações necessárias ao formulário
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
                                case 'uniqueCpfCnpj':
                                    $return = $this->uniqueCpfCnpj();
                                    break;
                                case 'uniqueCNPJ':
                                    $return = $this->uniqueCNPJ();
                                    break;    
                                case 'uniqueUserEmail':
                                    $return = $this->uniqueUserEmail();
                                    break;   
                                case 'uniqueSupplierAndItemPerARP':
                                    $return = $this->uniqueSupplierAndItemPerARP();
                                    break;
                                case 'uniqueLinkPublicAgencyAndConsortium':
                                    $return = $this->uniqueLinkPublicAgencyAndConsortium();
                                    break;
                                case 'checkOpenRequest':
                                    $return = $this->checkOpenRequest();
                                    break; 
                                case 'checkOpenIntention':
                                    $return = $this->checkOpenIntention();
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


      /**
     * Valida se o cpf/cnpj informado é único no sistema
     *
     * @return Array
     */
    private function uniqueCNPJ() {
        __loadCMS("GenericCtrl");
        $cnpj = removeSeparators(filter_input(INPUT_POST, 'cnpj'));
        $lc   = filter_input(INPUT_POST, 'lc');
        $currentEntity =  "Entity\\".$lc;
        $daoCtrl = new GenericCtrl($lc);
        if(!empty($cnpj) && !is_null($cnpj)){
            if (isValidCNPJ($cnpj)) {
                $abstractEntity = $daoCtrl->getObjectByField('cnpj', $cnpj);
                if(count($abstractEntity) > 0){
                    if ($abstractEntity instanceof $currentEntity) {
                        if ($abstractEntity->getId() == filter_input(INPUT_POST, 'id')) {
                            $return = array(
                                "status" => true,
                                "unique" => true
                            );
                        } else {
                            $return = array(
                                "status" => true,
                                "unique" => false
                            );
                        }
                    } else {
                        $return = array(
                            "status" => true,
                            "unique" => true
                        );
                    }
                }else{
                    $return = array(
                        "status" => true,
                        "unique" => true
                    );
                }

            } else {
                $return = array(
                    "status" => false,
                    "unique" => false
                );
            }
        }else{
            $return = array(
                "status" => true,
                "unique" => true
            );
        }
    
        return $return;
    }



    /**
     * Valida se o cpf/cnpj informado é único no sistema
     *
     * @return Array
     */
    private function uniqueCpfCnpj() {
        __loadCMS("PersonCtrl");
        $doc = removeSeparators(filter_input(INPUT_POST, 'doc'));
        $personCtrl = new PersonCtrl();
        if(!empty($doc) && !is_null($doc)){
            if (isValidCNPJ($doc) || isValidCPF($doc)) {
                $person = $personCtrl->getPersonFromCpf($doc);
                if ($person instanceof Entity\Person) {
                    if ($person->getId() == filter_input(INPUT_POST, 'id')) {
                        $return = array(
                            "status" => true,
                            "unique" => true
                        );
                    } else {
                        $return = array(
                            "status" => true,
                            "unique" => false
                        );
                    }
                } else {
                    $return = array(
                        "status" => true,
                        "unique" => true
                    );
                }
            } else {
                $return = array(
                    "status" => false,
                    "unique" => false
                );
            }
        }else{
            $return = array(
                "status" => true,
                "unique" => true
            );
        }
    
        return $return;
    }


   
    /**
     * Valida se o email informado é único no sistema
     *
     * @return Array
     */
    private function uniqueUserEmail() {
        __loadCMS("UserCtrl");
        $email = filter_input(INPUT_POST, 'email');
        if(!empty($email) && !is_null($email)){
            $userCtrl = new UserCtrl();
            $user = $userCtrl->getUserFromEmail($email);
            if ($user instanceof Entity\User) {
                if ($user->getId() == filter_input(INPUT_POST, 'id')) {
                    $return = array(
                        "status" => true,
                        "unique" => true
                    );
                } else {
                    $return = array(
                        "status" => true,
                        "unique" => false
                    );
                }
            } else {
                $return = array(
                    "status" => true,
                    "unique" => true
                );
            }
        }else{
            $return = array(
                "status" => true,
                "unique" => true
            );
        }
        
        return $return;
    }


    /**
     * Verifica se já existe um item e fornecedor já cadastrados para um ARP
     *
     * @return Array
     */
    private function uniqueSupplierAndItemPerARP() {
        __loadCMS("PriceAgreementCtrl");
        $supplierId = filter_input(INPUT_POST, 'supplierId');
        $itemId = filter_input(INPUT_POST, 'itemId');
        $priceAgreementId = filter_input(INPUT_POST, 'priceAgreementId');
        if(!empty($itemId) && !empty($supplierId) && !empty($priceAgreementId) ){
            $priceAgreementCtrl = new PriceAgreementCtrl();
            $priceAgreement = $priceAgreementCtrl->checkSupplierAndItemPerARP($priceAgreementId, $supplierId, $itemId);
            if (is_null($priceAgreement)) {
                $return = array(
                    "status" => true,
                    "unique" => true
                );
            } else {
                if($priceAgreement instanceof Entity\PriceAgreement){
                    if ($priceAgreement->getId() == filter_input(INPUT_POST, '_id')) {
                        $return = array(
                            "status" => true,
                            "unique" => true
                        );
                    } else {
                        $return = array(
                            "status" => true,
                            "unique" => false
                        );
                    }
                }
            }
        }else{
            $return = array(
                "status" => false,
                "unique" => false
            );
        }
        
        return $return;
    }

    /**
     * Verifica se já existe um vinculo entre um órgão público e um consórcio
     *
     * @return Array
     */
    private function uniqueLinkPublicAgencyAndConsortium() {
        __loadCMS("ConsortiumCtrl");
        $consortiumId = filter_input(INPUT_POST, 'consortiumId');
        $publicAgencyId = filter_input(INPUT_POST, 'publicAgencyId');
        if(!empty($consortiumId) && !empty($publicAgencyId) ){
            $consortiumCtrl = new ConsortiumCtrl();
            $relConsortiumPublicAgency = $consortiumCtrl->getRelationConsortiumAndPublicAgency($consortiumId, $publicAgencyId);
            if (is_null($relConsortiumPublicAgency)) {
                $return = array(
                    "status" => true,
                    "unique" => true
                );
            } else {
                if($relConsortiumPublicAgency instanceof Entity\RelConsortiumPublicAgency){
                    if ($relConsortiumPublicAgency->getId() == filter_input(INPUT_POST, '_id')) {
                        $return = array(
                            "status" => true,
                            "unique" => true
                        );
                    } else {
                        $return = array(
                            "status" => true,
                            "unique" => false
                        );
                    }
                }
            }
        }else{
            $return = array(
                "status" => false,
                "unique" => false
            );
        }
        
        return $return;
    }

    /**
     * Verifica se existe uma solicitação em aberto para um Órgão publico e uma Ata
     *
     * @return Array
     */
    private function checkOpenRequest() {
        __loadCMS("RequestCtrl");
        $this->load->library('session');
        $priceAgreementId = filter_input(INPUT_POST, 'priceAgreementId');
        if($this->session->level == 'PublicAgency'){
            $publicAgencyId = $this->session->representedAgentId;
        }else{    
            $publicAgencyId = filter_input(INPUT_POST, 'publicAgencyId');
        }
        if(!empty($priceAgreementId) && !empty($publicAgencyId) ){
            $requestCtrl = new RequestCtrl();
            $request = $requestCtrl->getRequestAtiveByPublicAgencyAndARPs($priceAgreementId, $publicAgencyId);
            if (is_null($request)) {
                $return = array(
                    "status" => true,
                    "unique" => true
                );
            } else {
                if($request instanceof Entity\Request){
                    if ($request->getId() == filter_input(INPUT_POST, '_id')) {
                        $return = array(
                            "status" => true,
                            "unique" => true
                        );
                    } else {
                        $return = array(
                            "status" => true,
                            "unique" => false
                        );
                    }
                }
            }
        }else{
            $return = array(
                "status" => false,
                "unique" => false
            );
        }
        
        return $return;
    }


    /**
     * Verifica se existe uma intenção já cadastrada para um Órgão publico e em uma IRP
     *
     * @return Array
     */
    private function checkOpenIntention() {
        __loadCMS("IntentionCtrl");
        $this->load->library('session');
        $intentionRegisterPriceId = filter_input(INPUT_POST, 'intentionRegisterPriceId');
        if($this->session->level == 'PublicAgency'){
            $publicAgencyId = $this->session->representedAgentId;
        }else{    
            $publicAgencyId = filter_input(INPUT_POST, 'publicAgencyId');
        }
        if(!empty($intentionRegisterPriceId) && !empty($publicAgencyId) ){
            $intentionCtrl = new IntentionCtrl();
            $intention = $intentionCtrl->getIntentionByPublicAgencyAndIRPs($intentionRegisterPriceId, $publicAgencyId);
            if (is_null($intention)) {
                $return = array(
                    "status" => true,
                    "unique" => true
                );
            } else {
                if($intention instanceof Entity\Intention){
                    if ($intention->getId() == filter_input(INPUT_POST, '_id')) {
                        $return = array(
                            "status" => true,
                            "unique" => true
                        );
                    } else {
                        $return = array(
                            "status" => true,
                            "unique" => false
                        );
                    }
                }
            }
        }else{
            $return = array(
                "status" => false,
                "unique" => false
            );
        }
        
        return $return;
    }


}