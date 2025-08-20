<?php

use Entity\ItemIntention;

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
        'getPublicAgenciesPerPriceAgreement',
        'delRelPriceAgreementPublicAgency',
        'delItemIRP',
        'delItemPriceAgreement',
        'delGuestPublicHearing',
        'getItemsRequestARP',
        'getItemsIntentionIRP',
        'actionRequest',
        'actionItemRequest',
        'getInfoDashboardSupplier',
        'setQuantitativeARP',
        'setItensARP',
        'uploadDocumentARP',
        'delDocumentARP',
        'getDocuments',
        'getOfficialLetter',
        'toSign',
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

                                case 'getPublicAgenciesPerPriceAgreement':
                                    $return = $this->getPublicAgenciesPerPriceAgreement();
                                break;   

                                case 'delRelPriceAgreementPublicAgency':
                                    $return = $this->delRelPriceAgreementPublicAgency();
                                break;

                                case 'delItemIRP':
                                    $return = $this->delItemIRP();
                                break;

                                case 'delItemPriceAgreement':
                                    $return = $this->delItemPriceAgreement();
                                break;

                                case 'delGuestPublicHearing':
                                    $return = $this->delGuestPublicHearing();
                                break;
                                
                                case 'getItemsRequestARP':
                                    $return = $this->getItemsRequestARP();
                                break;

                                case 'getItemsIntentionIRP':
                                    $return = $this->getItemsIntentionIRP();
                                break;    

                                case 'actionRequest':
                                    $return = $this->actionRequest();
                                break; 

                                case 'actionItemRequest':
                                    $return = $this->actionItemRequest();
                                break;    

                                case 'getInfoDashboardSupplier':
                                    $return = $this->getInfoDashboardSupplier();
                                break;

                                case 'setQuantitativeARP':
                                    $return = $this->setQuantitativeARP();
                                break;

                                case 'setItensARP':
                                    $return = $this->setItensARP();
                                break;

                                case 'uploadDocumentARP':
                                    $return = $this->uploadDocumentARP();
                                break;
                                
                                case 'delDocumentARP':
                                    $return = $this->delDocumentARP();
                                break;    
                                
                                case 'getDocuments':
                                    $return = $this->getDocuments();
                                break;    

                                case 'getOfficialLetter':
                                    $return = $this->getOfficialLetter();
                                break;    

                                case 'toSign':
                                    $return = $this->toSign();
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
    private function getPublicAgenciesPerPriceAgreement() {
        $return = array();
        try {
            __loadCMS("PriceAgreementCtrl");
            $priceAgreementCtrl = new PriceAgreementCtrl();
            $priceAgreement = $priceAgreementCtrl->getObject(filter_input(INPUT_POST, 'pagId'));
            $arrayReturn = [];
            
            foreach($priceAgreement->getPublicAgencies() as $pa){ 
                $arrayReturn[] = array("id" => $pa->getId(), 
                                        "name" => $pa->getName(),
                                        "cnpj" => formatCpfCnpj($pa->getCnpj()));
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
     * Deleta um vinculo entre um órgão público e uma Ata
     *
     * @return Array
     */
    private function delRelPriceAgreementPublicAgency() {
        $return = array();
        $priceAgreementId = filter_input(INPUT_POST, 'priceAgreementId');
        $publicAgencyId = filter_input(INPUT_POST, 'publicAgencyId');
        try {
            __loadCMS("PriceAgreementCtrl");
            $priceAgreementCtrl = new PriceAgreementCtrl();
            $relPriceAgreementPublicAgency = $priceAgreementCtrl->getPublicAgencyPerARP($priceAgreementId, $publicAgencyId);
            if(!is_null($relPriceAgreementPublicAgency)){
                try{
                    $priceAgreementCtrl->delete($relPriceAgreementPublicAgency);
                    $return = array(
                        "status" => true
                    );
                } catch (Exception $ex) {
                    $return = array(
                        "status" => false,
                        "error" => $ex->getMessage()
                    );
                }
            }else{
                $return = array(
                    "status" => false,
                    "error" => "Vinculo não encontrado."
                );
            }            
            $return = array(
                "status" => true,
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
     * Deleta um vinculo entre um órgão público e uma Ata
     *
     * @return Array
     */
    private function delItemIRP() {
        $return = array();
        $intentionRegisterPriceId = filter_input(INPUT_POST, 'intentionRegisterPriceId');
        $itemId = filter_input(INPUT_POST, 'itemId');
        try {
            __loadCMS("IntentionRegisterPriceCtrl");
            $intentionRegisterPriceCtrl = new IntentionRegisterPriceCtrl(); 
            $itemIntentionRegisterPrice =  $intentionRegisterPriceCtrl->getItemByIntention($intentionRegisterPriceId, $itemId);
            if(!is_null($itemIntentionRegisterPrice)){
                try{
                    $intentionRegisterPriceCtrl->delete($itemIntentionRegisterPrice);
                    $return = array(
                        "status" => true
                    );
                } catch (Exception $ex) {
                    $return = array(
                        "status" => false,
                        "error" => $ex->getMessage()
                    );
                }
            }else{
                $return = array(
                    "status" => false,
                    "error" => "Vinculo não encontrado."
                );
            }            
            $return = array(
                "status" => true,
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
     * Deleta deleta o item de uma Ata de Registro de Preço
     *
     * @return Array
     */
    private function delItemPriceAgreement() {
        $return = array();
        $itemPriceAgreementId = filter_input(INPUT_POST, 'itemPriceAgreementId');
        try {
            __loadCMS("RequestCtrl");
            __loadCMS("ItemPriceAgreementCtrl");
            $itemPriceAgreementCtrl = new ItemPriceAgreementCtrl();
            $requestCtrl = new RequestCtrl(); 
            
            $exists = $requestCtrl->existsRequestWithItemPriceAgreement($itemPriceAgreementId);
            if(!$exists){
                try{
                    $itemPriceAgreement = $itemPriceAgreementCtrl->getObject($itemPriceAgreementId);
                    $itemPriceAgreementCtrl->delete($itemPriceAgreement);
                    $return = array(
                        "status" => true
                    );
                } catch (Exception $ex) {
                    $return = array(
                        "status" => false,
                        "message" => "Não foi possível excluir o item.",
                        "error" => $ex->getMessage()
                       
                    );
                }
            }else{
                $return = array(
                    "status" => false,
                    "message" => "Existem solicitações vinculadas a este item.",
                );
            }       
        } catch (Exception $ex) {
            $return = array(
                "status" => false,
                "error" => $ex->getMessage()
            );
        }
        return $return;
    }

     /**
     * Delete um convidado
     *
     * @return Array
     */
    private function delGuestPublicHearing() {
        $return = array();
        $publicHearingId = filter_input(INPUT_POST, 'publicHearingId');
        $guestId = filter_input(INPUT_POST, 'guestId');
        try {
            __loadCMS("GenericCtrl");
            $publicHearingCtrl = new GenericCtrl("GuestPublicHearing"); 
            $publicHearing =  $publicHearingCtrl->getObject($guestId);
            if(!is_null($publicHearing)){
                try{
                    $publicHearingCtrl->delete($publicHearing);
                    $return = array(
                        "status" => true
                    );
                } catch (Exception $ex) {
                    $return = array(
                        "status" => false,
                        "error" => $ex->getMessage()
                    );
                }
            }else{
                $return = array(
                    "status" => false,
                    "error" => "Convidado não encontrado."
                );
            }            
            $return = array(
                "status" => true,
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
     * Retorna os itens de um solicitação de ARP 
     * Por padrão é retornado todos os itens vinculado a ARP e seus respectivos fornecedores e limitadores 
     * 
     * @return Array
     **/
    private function getItemsRequestARP() {
        $return = array();
        try {
            __loadCMS("RequestCtrl");
            __loadCMS("PriceAgreementCtrl");
            __loadCMS("IntentionCtrl");
            $requestCtrl = new RequestCtrl();
            $priceAgreementCtrl = new PriceAgreementCtrl();

            $requestId = filter_input(INPUT_POST, 'requestId');
            if($requestId != '0' && $requestId != null ){
                $request = $requestCtrl->getObject($requestId);
                $typeRequest = $request->getType();
                $priceAgreement = $request->getPriceAgreement();
                $publicAgencyId = $request->getPublicAgency()->getId();
                $isEdition = true;
            }else{
                $this->load->library('session');
                if($this->session->level == Entity\User::LEVEL_PUBLIC_AGENCY){
                    $publicAgencyId = $this->session->representedAgentId;
                }else{
                    $publicAgencyId = filter_input(INPUT_POST, 'publicAgencyId');
                }
                $priceAgreement = $priceAgreementCtrl->getObject(filter_input(INPUT_POST, 'priceAgreementId'));
                $typeRequest = $requestCtrl->checkTypeRequest($priceAgreement->getId(), $publicAgencyId);
                $isEdition = false;
            }   


            //Validações de uma nova solicitação
            if(!$isEdition){
                if( $priceAgreement->getStatus() == Entity\PriceAgreement::STATUS_INACTIVE){
                    $return = array(
                        "status" => false,
                        "message" => "Lamento, mas a Ata de Registro de Preço está inativa."
                    );
                    return $return;
                }else if($priceAgreement->getStatus() == Entity\PriceAgreement::STATUS_RESTRICT){
                    $return = array(
                        "status" => false,
                        "message" => "Lamento, mas a Ata de Registro de Preço está restrita."
                    );
                    return $return;
                }else if(  !$priceAgreement->isValid() ){
                    $return = array(
                        "status" => false,
                        "message" => "Lamento, mas a Ata de Registro de Preço não esta no período de vigência valido."
                    );
                    return $return;
                }
            }

            if($priceAgreement->getPreviousProcessType() == Entity\PriceAgreement::PROCESS_TYPE_IRP){
                $intentionCtrl = new IntentionCtrl();
                $intentionRegisterPrice = $priceAgreement->getIntentionRegisterPrice();
                
                $arrayIntentionRegisterPrice = [
                    'id' => $intentionRegisterPrice->getId(),
                    'number' => $intentionRegisterPrice->getNumber(),
                    'name' => $intentionRegisterPrice->getName(),
                ];
                
            }else{
                $arrayIntentionRegisterPrice = [];
            }


            $arrayReturn = [
                'priceAgreement' =>[
                    'id' => $priceAgreement->getId(),
                    'status' => $priceAgreement->getStatus(),
                    'dateInit' => $priceAgreement->getDateInit()->format('d/m/Y'),
                    'dateLimit' => $priceAgreement->getDateEnd()->format('d/m/Y'),
                    'isValid' => $priceAgreement->isValid(),
                    'previousProcessType' => $priceAgreement->getPreviousProcessType(),
                    'intentionRegisterPrice' => $arrayIntentionRegisterPrice,
                ],
                'request' =>[
                    'type' => $typeRequest,
                    'status' => ($isEdition) ? $request->getStatus() : null,
                    'percentageLimiterIndividual' => ($typeRequest == Entity\Request::TYPE_ACCESSION)?100:$priceAgreement->getRatioRideIndividual(),
                    'totalAmountRequest' => ($isEdition) ? $request->getAmount() : 0,
                    'deadline' =>  ($isEdition) ? $request->getCreatedAt()->format('d/m/Y'):convertDateSQLtoDateBR(add90DaysToDate(Date("Y-m-d"))),
                ],
                'items' => []
            ];
            
            foreach($priceAgreement->getItems() as $itemPriceAgreement){
                $isEditionItem = false;
                $limitMin = 0;
                $quantIntention = 0;

                if($isEdition){
                    $itemRequest = $requestCtrl->getItemFromRequest($requestId, $itemPriceAgreement->getId());
                    if(!is_null($itemRequest)){
                        $isEditionItem = true;
                        $limitMin = 1;
                    }

                }

                if($typeRequest == Entity\Request::TYPE_ACCESSION){
                    if($priceAgreement->getPreviousProcessType() == Entity\PriceAgreement::PROCESS_TYPE_MANUAL){

                        $limitMax = $itemPriceAgreement->getInitialQuantity() - $itemPriceAgreement->getCurrentQuantityAccession();
                        $limitMax = ($limitMax < 0) ? 0 : $limitMax;
                        $available = $limitMax;

                        if($isEditionItem){ 
                            $limitMax = $limitMax + $itemRequest->getQuantity();
                        }

                        //$debug = ' $limitMax -> '.$limitMax.' | $available -> '.$available.' | '; 

                    }else{
                        $quantIntention = $intentionCtrl->getItemQuantityByPublicAgency($intentionRegisterPrice->getId(), $itemPriceAgreement->getItem()->getId(), $publicAgencyId);
                        $limitMax = $quantIntention;
                        $available = $limitMax;

                    }
                }else{
                    $limitMaxQuant = ($itemPriceAgreement->getInitialQuantity() * ($priceAgreement->getRatioRide() / 100))-$itemPriceAgreement->getCurrentQuantityRide();
                    $limitIndividual = ($itemPriceAgreement->getInitialQuantity() * ($priceAgreement->getRatioRideIndividual() / 100));
                    
                   
                    if($isEditionItem){
                        $limitMaxQuant = $limitMaxQuant + $itemRequest->getQuantity();
                        $limitMax = ($limitMaxQuant >= $limitIndividual) ? $limitIndividual : $limitMaxQuant;
                        $limitMax = ($limitMax < 0) ? 0 : $limitMax;
                        $available = $limitMax;
                        if($itemRequest->getQuantity() == $limitIndividual || ( $available - $itemRequest->getQuantity() < 0)){
                            $available = 0;
                        }else{
                            $available = $available - $itemRequest->getQuantity();
                        }
                    }else{
                        $limitMax = ($limitMaxQuant >= $limitIndividual) ? $limitIndividual : $limitMaxQuant;
                        $limitMax = ($limitMax < 0) ? 0 : $limitMax;
                        $available = $limitMax;
                    }

                   
                }

                if($isEditionItem){
                    if($limitMax<$itemRequest->getQuantity()){
                        $limitMax = $itemRequest->getQuantity();
                    }

                    if(($itemRequest->getStatus() != Entity\ItemRequest::STATUS_CONFIRMED && $itemRequest->getStatus() != Entity\ItemRequest::STATUS_CANCELED)){ 
                        $arrayReturn['request']['enableAllCommitted'] = false;
                    }

                    if($itemRequest->getStatus() == Entity\ItemRequest::STATUS_COMMITTED){
                        $fileCommitted = base_url('uploads/committed/'.$itemRequest->getRequest()->getId().'/'.$itemRequest->getId().'/'.$itemRequest->getCommittedFile());

                    }else{
                        $fileCommitted = null;
                    }
                }else{
                    $fileCommitted = null;
                }
              
                $arrayReturn['items'][] = array(
                    "id" => $itemPriceAgreement->getId(), 
                    "isEditionItem" => $isEditionItem,
                    "request" => [
                        "id" => ($isEditionItem) ? $itemRequest->getId() : 0,
                        "quantity" => ($isEditionItem) ? $itemRequest->getQuantity() : 0,
                        "status" => ($isEditionItem) ? $itemRequest->getStatus() : null,
                        "fileCommitted" =>  $fileCommitted,
                    ],
                    "item"=>[
                        "id" => $itemPriceAgreement->getItem()->getId(),
                        "name" => $itemPriceAgreement->getItem()->getName(),
                        "image" => ($itemPriceAgreement->getItem()->getImage()!= null) ? mountImageUploadUrl($itemPriceAgreement->getItem()->getImage(), "items", $itemPriceAgreement->getItem()->getId()):null,
                        "brand" => $itemPriceAgreement->getItem()->getBrand()->getName(),
                    ],
                    "supplier"=>[
                        "id" => $itemPriceAgreement->getSupplier()->getId(),
                        "name" => $itemPriceAgreement->getSupplier()->getName(),
                        "cnpj" => formatCpfCnpj($itemPriceAgreement->getSupplier()->getCnpj()),
                    ],
                    "quantity" => [
                        "initial" => $itemPriceAgreement->getInitialQuantity(),
                        "available" => $available,
                        "intention" => $quantIntention,
                    ],
                    "priceCurrent" => $itemPriceAgreement->getCurrentAmount(),
                    "priceTotalRequest" => ($isEditionItem) ? 'R$ '.formatMoney($itemRequest->getQuantity() * $itemPriceAgreement->getCurrentAmount()) : 'R$ 0,00',
                    "limit" =>[
                        "min" => $limitMin,
                        "max" => $limitMax,
                    ]
                ); 
                
            }
            
            $return = array(
                "status" => true,
                "items" => $arrayReturn['items'],
                "request" => $arrayReturn['request'],
                "priceAgreement" => $arrayReturn['priceAgreement']
            );
        } catch (Exception $ex) {
            $return = array(
                "status" => false,
                "message" => "Erro ao buscar os itens da solicitação.",
                "error" => $ex->getMessage()
            );
        }
        return $return;
    }

    /**
     * Retorna os itens de um intenção de IRP 
     * Por padrão é retornado todos os itens vinculado a uma IRP 
     * 
     * @return Array
     **/
    private function getItemsIntentionIRP(){
        $return = array();

        __loadCMS("IntentionRegisterPriceCtrl");
        __loadCMS("IntentionCtrl");
        __loadCMS("GeneticCtrl");

        $intentionId = filter_input(INPUT_POST, 'intentionId');
        $intentionRegisterPriceId = filter_input(INPUT_POST, 'intentionRegisterPriceId');
        $publicAgencyId =  filter_input(INPUT_POST, 'publicAgencyId');

        try {
            $intentionCtrl = new IntentionCtrl();
            $intentionRegisterPriceCtrl = new IntentionRegisterPriceCtrl();


            if($intentionId != 0){
                $intention = $intentionCtrl->getObject($intentionId);
                $intentionRegisterPrice = $intention->getIntentionRegisterPrice();
                $isEdition = true;
            } else {
                $intentionRegisterPrice = $intentionRegisterPriceCtrl->getObject($intentionRegisterPriceId);
                $isEdition = false;
            }   

            $arrayReturn = [
                'intention' =>[
                    'id' => $intentionRegisterPrice->getId(),
                    'number' => $intentionRegisterPrice->getNumber(),
                    'name' => $intentionRegisterPrice->getName(),
                    'isValid' => $intentionRegisterPrice->isValid(),
                    'status' => $intentionRegisterPrice->getStatus(),
                    'dateInit' => $intentionRegisterPrice->getDateInit()->format('d/m/Y'),
                    'dateLimit' => $intentionRegisterPrice->getDateEnd()->format('d/m/Y'),
                ],
                'items' => []
            ];
    
            foreach($intentionRegisterPrice->getItems() as $itemIRP){
                $item = $itemIRP->getItem();
                
                if($isEdition){
                    $itemIntention = $intentionRegisterPriceCtrl->getItemByIntention($itemIRP->getId(), $intention->getId());
                }else{
                    $itemIntention = null;
                }
                
            
                $arrayReturn['items'][] = array(
                    "id" => $itemIRP->getId(), 
                    "itemIntention" => [
                        "id" => (!is_null($itemIntention))? $itemIntention->getId() : 0,
                        "quantity" => (!is_null($itemIntention)) ? $itemIntention->getQuantity() : 0,
                        "status" => (!is_null($itemIntention)) ? $itemIntention->getQuantity() : null,

                    ],
                    "item"=>[
                        "id" => $item->getId(),
                        "name" => $item->getName(),
                        "description" => summarizeText($item->getDescription(), 120),
                    ],
                );
            }

            $return = array(
                "status" => true,
                "items" => $arrayReturn['items'],
                "intention" => $arrayReturn['intention']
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
     * Ação referentes a uma solicitação de ARP
     *
     * @return Array
     */
    private function actionRequest() {
        $return = array();
        try {
            __loadCMS("RequestCtrl");
            __loadCMS("OfficialLetterCtrl");
            __loadCMS("ItemRequestCtrl");
            __loadCMS("GenericCtrl");
            $itemPriceAgreementCtrl = new GenericCtrl("ItemPriceAgreement");
            $officialLetterCtrl = new OfficialLetterCtrl();
            $requestCtrl = new RequestCtrl();
            $itemRequestCtrl = new GenericCtrl("ItemRequest");
            $requestId = filter_input(INPUT_POST, 'requestId');
            $action  = filter_input(INPUT_POST, 'requestAction');
           
            $request = $requestCtrl->getObject($requestId);
            if($action == Entity\Request::STATUS_CANCELED){
                if(($request->getStatus() == Entity\Request::STATUS_PENDING) || ($request->getStatus() == Entity\Request::STATUS_CONFIRMED)){
                    
                    $request->setStatus(Entity\Request::STATUS_CANCELED);
                    $request->setJustification(filter_input(INPUT_POST, 'justification'));
                    $request->setUpdatedAt(new DateTime());
                    $requestCtrl->save($request);

                    $officialLetter = $officialLetterCtrl->createOfficialLetter($request, null, $this->session->level,  Entity\OfficialLetter::TYPE_REQUEST_CANCELLED);

                    foreach($request->getItemsRequest() as $itemRequest){
                        $itemPriceAgreement = $itemPriceAgreementCtrl->getObject($itemRequest->getItemPriceAgreement()->getId());

                        if($request->getType() == Entity\Request::TYPE_ACCESSION){
                            $itemPriceAgreement->setCurrentQuantityAccession($itemPriceAgreement->getCurrentQuantityAccession() - $itemRequest->getQuantity());
                        }else{
                            $itemPriceAgreement->setCurrentQuantityRide($itemPriceAgreement->getCurrentQuantityRide() - $itemRequest->getQuantity());
                        }
                        $itemPriceAgreementCtrl->save($itemPriceAgreement);

                        if($itemRequest->getStatus() !== Entity\Request::STATUS_PENDING && $itemRequest->getStatus() !== Entity\Request::STATUS_CANCELED){
                            $officialLetterCtrl->createOfficialLetter($request, $itemRequest, $this->session->level, Entity\OfficialLetter::TYPE_ITEM_REQUEST_CANCELLED, true, $officialLetter->getId());
                        }

                        $itemRequest->setStatus(Entity\Request::STATUS_CANCELED);
                        $itemRequest->setCancelledIn(new DateTime());
                        $itemRequest->setCancelledBy($this->session->level);
                        $itemRequest->setJustification(filter_input(INPUT_POST, 'justification'));
                        $itemRequestCtrl->save($itemRequest);
                        
                        
                    }

                    $return = array(
                        "status" => true,
                        "redirect" => base_url('admin/Request/List'),
                        "message" => "Solicitação cancelada com sucesso."
                    );
                }else{
                    $return = array(
                        "status" => false,
                        "message" => "Solicitação não pode ser cancelada."
                    );
                } 
            }else if($action == Entity\Request::STATUS_COMMITTED ){
                __loadCMS("FileUpload");
                $fileUpload = new FileUpload();
                if (!empty($_FILES['committedFile']['name'])) {
                    $file = $_FILES['committedFile'];
                    $fileUpload->upload($file['tmp_name'], 'committed', $request->getId(), nameForWeb($file['name']));

                    $request->setStatus(Entity\Request::STATUS_COMMITTED);
                    $request->setCommittedDate(new DateTime());
                    $request->setCommittedFile(nameForWeb($file['name']));
                    $request->setUpdatedAt(new DateTime());
                    $requestCtrl->save($request);

                    $officialLetter = $officialLetterCtrl->createOfficialLetter($request, null, $this->session->level, Entity\OfficialLetter::TYPE_REQUEST_COMMITTED);

                    foreach($request->getItemsRequest() as $itemRequest){
                        $itemRequest->setStatus(Entity\Request::STATUS_COMMITTED);
                        $itemRequest->setCommittedIn(new DateTime());
                        $itemRequest->setCommittedFile(nameForWeb($file['name']));
                        $itemRequestCtrl->save($itemRequest);

                        $officialLetterCtrl->createOfficialLetter($request, $itemRequest, $this->session->level, Entity\OfficialLetter::TYPE_ITEM_REQUEST_COMMITTED, true, $officialLetter->getId());
                    }

                    $return = array(
                        "status" => true,
                        "redirect" => base_url('admin/Request/List'),
                        "message" => "Solicitação cancelada com sucesso."
                    );

                }else{
                    $return = array(
                        "status" => false,
                        "message" => "O envio do arquivo falhou."
                    );
                }
            }else if($action == Entity\Request::STATUS_CONFIRMED){
                $request->setStatus(Entity\Request::STATUS_CONFIRMED);
                $request->setUpdatedAt(new DateTime());
                $requestCtrl->save($request);

                $officialLetterCtrl = new OfficialLetterCtrl();
                $officialLetter = $officialLetterCtrl->createOfficialLetter($request, null, $this->session->level, Entity\OfficialLetter::TYPE_REQUEST_CONFIRMED);

                foreach($request->getItemsRequest() as $itemRequest){
                    $officialLetterCtrl->createOfficialLetter($request, $itemRequest, $this->session->level, Entity\OfficialLetter::TYPE_ITEM_REQUEST_CONFIRMED_CONSORTIUM, true, $officialLetter->getId());
                }

                $return = array(
                    "status" => true,
                    "redirect" => base_url('admin/Request/List'),
                    "message" => "Solicitação aprovada com sucesso."
                );
            }

           
        } catch (Exception $ex) {
            $return = array(
                "status" => false,
                "message" => "Erro ao realizar ação.",
                "error" => $ex->getMessage()
            );
        }
        return $return;
    }

    /**
     * Ação referentes a uma solicitação de um item em uma ARP
     *
     * @return Array
     */
    private function actionItemRequest() {
        $return = array();
        __loadCMS("GenericCtrl");
        __loadCMS("RequestCtrl");
        __loadCMS("OfficialLetterCtrl");
        $officialLetterCtrl = new OfficialLetterCtrl();
        $requestCtrl = new RequestCtrl();
        $itemRequestCtrl = new GenericCtrl("ItemRequest");
        $itemRequestId = filter_input(INPUT_POST, 'itemRequestId');
        
        try {
            $action  = filter_input(INPUT_POST, 'requestAction');
            $itemRequest = $itemRequestCtrl->getObject($itemRequestId);

            if($action == Entity\Request::STATUS_CANCELED){
                if(($itemRequest->getStatus() == Entity\Request::STATUS_PENDING) || ($itemRequest->getStatus() == Entity\Request::STATUS_CONFIRMED)){

                    $request = $requestCtrl->getObject($itemRequest->getRequest()->getId());
                    $itemPriceAgreementCtrl = new GenericCtrl("ItemPriceAgreement");
                    $itemRequest->setStatus(Entity\Request::STATUS_CANCELED);
                    $itemRequest->setJustification(filter_input(INPUT_POST, 'justification'));
                    $itemRequest->setCancelledIn(new DateTime());
                    $itemRequest->setCancelledBy($this->session->level);
                    $itemRequest = $itemRequestCtrl->save($itemRequest);
                  
                    $itemPriceAgreement = $itemPriceAgreementCtrl->getObject($itemRequest->getItemPriceAgreement()->getId());

                    $totalAmountItem = $itemPriceAgreement->getCurrentAmount() * $itemRequest->getQuantity();
                    $request->setAmount($request->getAmount() - $totalAmountItem);
                    $request->setUpdatedAt(new DateTime());
                    $requestCtrl->save($request);
                   
                    if($itemRequest->getRequest()->getType() == Entity\Request::TYPE_ACCESSION){
                        $itemPriceAgreement->setCurrentQuantityAccession($itemPriceAgreement->getCurrentQuantityAccession() - $itemRequest->getQuantity());
                    }else{
                        $itemPriceAgreement->setCurrentQuantityRide($itemPriceAgreement->getCurrentQuantityRide() - $itemRequest->getQuantity());
                    }
                    $itemPriceAgreementCtrl->save($itemPriceAgreement); 

                    $officialLetterCtrl->createOfficialLetter($itemRequest->getRequest(), $itemRequest, $this->session->level, Entity\OfficialLetter::TYPE_ITEM_REQUEST_CANCELLED);

                    $return = array(
                        "status" => true,
                        "redirect" => ($this->session->level == Entity\User::LEVEL_SUPPLIER) ? base_url('admin/ItemRequest/List') : base_url('admin/Request/List'),
                        "message" => "Solicitação cancelada com sucesso."
                    );
                }else{
                    $return = array(
                        "status" => false,
                        "message" => "Solicitação não pode ser cancelada."
                    );
                } 
            }else if($action == Entity\Request::STATUS_COMMITTED ){
                __loadCMS("FileUpload");
                $fileUpload = new FileUpload();
                if (!empty($_FILES['committedFile']['name'])) {
                    $file = $_FILES['committedFile'];
                    $fileUpload->upload($file['tmp_name'], 'committed/'.$itemRequest->getRequest()->getId(), $itemRequest->getId(), nameForWeb($file['name']));

                    $itemRequest->setStatus(Entity\Request::STATUS_COMMITTED);
                    $itemRequest->setCommittedIn(new DateTime());
                    $itemRequest->setCommittedFile(nameForWeb($file['name']));
                    
                    $itemRequestCtrl->save($itemRequest);

                    $officialLetterCtrl->createOfficialLetter($itemRequest->getRequest(), $itemRequest, $this->session->level, Entity\OfficialLetter::TYPE_ITEM_REQUEST_COMMITTED);

                    $return = array(
                        "status" => true,
                        "redirect" => ($this->session->level == Entity\User::LEVEL_SUPPLIER) ? base_url('admin/ItemRequest/List') : base_url('admin/Request/List'),
                        "message" => "Solicitação cancelada com sucesso."
                    );

                }else{
                    $return = array(
                        "status" => false,
                        "message" => "O envio do arquivo falhou."
                    );
                }
            }else if($action == Entity\Request::STATUS_CONFIRMED){
                $itemRequest->setStatus(Entity\ItemRequest::STATUS_CONFIRMED);
                $itemRequest->setConfirmedIn(new DateTime());
                $itemRequestCtrl->save($itemRequest);

                $officialLetterCtrl = new OfficialLetterCtrl();
                $officialLetterCtrl->createOfficialLetter($itemRequest->getRequest(), $itemRequest, $this->session->level, Entity\OfficialLetter::TYPE_ITEM_REQUEST_CONFIRMED);

                $return = array(
                    "status" => true,
                    "redirect" => ($this->session->level == Entity\User::LEVEL_SUPPLIER) ? base_url('admin/ItemRequest/List') : base_url('admin/Request/List'),
                    "message" => "Solicitação aprovada com sucesso."
                );
            }else{
                $return = array(
                    "status" => false,
                    "message" => "Status inválido.",
                );
            }

           
        } catch (Exception $ex) {
            $return = array(
                "status" => false,
                "message" => "Erro ao realizar ação.",
                "error" => $ex->getMessage()
            );
        }
        return $return;
    }

    
    /**
     * Retorna informações para o dashboard do fornecedor
     *
     * @return Array
     */
    private function getInfoDashboardSupplier(){
        $return = array();
        try {
            __loadCMS("RequestCtrl");
            __loadCMS("OfficialLetterCtrl");
            __loadCMS("ItemPriceAgreementCtrl");
            $requestCtrl = new RequestCtrl();
            $itemPriceAgreementCtrl = new ItemPriceAgreementCtrl();
            $itemPriceAgreementId = filter_input(INPUT_POST, 'itemPriceAgreementId');

            $itemPriceAgreement = $itemPriceAgreementCtrl->getObject($itemPriceAgreementId);
            $itemStatistics = $requestCtrl->getQuantitiesByStatusAndItems($itemPriceAgreement->getId());
            
            $quantityLimitAccession = $itemPriceAgreement->getInitialQuantity();
            $quantityLimitRide = $itemPriceAgreement->getInitialQuantity()*($itemPriceAgreement->getPriceAgreement()->getRatioRide()/100);
            $quantityLimitTotal = $quantityLimitAccession + $quantityLimitRide;

            $dashStatistics = [
                'period' => $itemPriceAgreement->getPriceAgreement()->getDateInit()->format('d/m/Y') . ' a ' . $itemPriceAgreement->getPriceAgreement()->getDateEnd()->format('d/m/Y'),
                'quantityLimitAccession' => $quantityLimitAccession,
                'quantityLimitRide' => $quantityLimitRide,
                'percentageTotal' =>($itemStatistics['totalQuantity'] > 0) ? round(($itemStatistics['totalQuantity']/$quantityLimitTotal)*100,1) : 0,
                'percentageCommitted' => ($itemStatistics['committedQuantity'] > 0) ? round(($itemStatistics['committedQuantity']/$quantityLimitTotal)*100,1) : 0,
                'percentagePending' => ($itemStatistics['pendingQuantity'] > 0) ? round(($itemStatistics['pendingQuantity']/$quantityLimitTotal)*100,1) : 0,
                'totalQuantity' => $itemStatistics['totalQuantity'],
                'committedQuantity' => $itemStatistics['committedQuantity'],
                'pendingQuantity' => $itemStatistics['pendingQuantity'],
            ];

            $return = array(
                "status" => true,
                "dashStatistics" => $dashStatistics,
                "message" => "Solicitação cancelada com sucesso."
            );

           
        } catch (Exception $ex) {
            $return = array(
                "status" => false,
                "message" => "Erro ao realizar ação.",
                "error" => $ex->getMessage()
            );
        }
        return $return;
    }

    /**
     * Cria o vinculo entre os itens os fornecedores seus respectivos quantitativos em uma ARP
     *
     * @return Array
     */
    private function setQuantitativeARP(){
        
        __loadCMS("PriceAgreementCtrl");
        __loadCMS("ItemPriceAgreementCtrl");
        __loadCMS("SupplierCtrl");
        __loadCMS("ItemCtrl");
        $priceAgreementId = filter_input(INPUT_POST, 'priceAgreementId');
        $itemPriceAgreementCtrl = new ItemPriceAgreementCtrl();
        $priceAgreementCtrl = new PriceAgreementCtrl();
        $priceAgreement = $priceAgreementCtrl->getObject($priceAgreementId);
        $itemCtrl = new ItemCtrl();
        $supplierCtrl = new SupplierCtrl();

    

        if (isset($_POST['items']) && is_array($_POST['items'])) {
            $itemsId        = $_POST['itemsId'];
            $itemsQuant     = $_POST['items']['quant'];
            $itemsSupplier  = $_POST['items']['supplier'];
            $itemsAmount    = $_POST['items']['amount'];
        }

        $returnMessage = "Os itens foram vinculados com sucesso.";

        if($priceAgreement->getStatus() != Entity\PriceAgreement::STATUS_INACTIVE){  
            foreach ($itemsId as $itemId) {

                $item = $itemCtrl->getObject($itemId);
                $supplier = $supplierCtrl->getObject($itemsSupplier[$item->getId()]);
                $isLinked = $itemPriceAgreementCtrl->checkSupplierAndItemPerARP($priceAgreement->getId(), $supplier->getId(), $item->getId());
      
                if(!$isLinked){
                    $itemPriceAgreement = new Entity\ItemPriceAgreement();
                    $itemPriceAgreement->setPriceAgreement($priceAgreementCtrl->getObject($priceAgreementId));
                    $itemPriceAgreement->setStatus(Entity\ItemPriceAgreement::STATUS_ACTIVE);
                    $itemPriceAgreement->setItem($item);
                    $itemPriceAgreement->setSupplier($supplier);
                    $itemPriceAgreement->setInitialQuantity($itemsQuant[$item->getId()]);
                    $itemPriceAgreement->setCurrentQuantityAccession(0);
                    $itemPriceAgreement->setCurrentQuantityRide(0);
                    $itemPriceAgreement->setCurrentAmount(formatFloat($itemsAmount[$item->getId()]));
                    
                    $priceAgreementCtrl->save($itemPriceAgreement);
                }else{
                    $returnMessage = "Alguns itens não foram vinculados pois já existia um vinculo anterior.";
                }
            }

            $return = array(
                "status" => true,
                "redirect" => base_url('admin/PriceAgreement/Detail/'.$priceAgreementId), 
                "message" =>  $returnMessage
            );
          
        }else{
            $return = array(
                "status" => false,
                "redirect" => base_url('admin/Importation/List'), 
                "message" => "A Ata esta inativa."
            );
        }

        
        return $return;

    }

    /**
     * Cria o vinculo entre os itens os fornecedores seus respectivos quantitativos em uma ARP
     *
     * @return Array
     */
    private function setItensARP(){
        
        __loadCMS("PriceAgreementCtrl");
        __loadCMS("ItemPriceAgreementCtrl");
        __loadCMS("SupplierCtrl");
        __loadCMS("ItemCtrl");
        __loadCMS("GenericCtrl");
        $priceAgreementId = filter_input(INPUT_POST, 'priceAgreementId');
        $itemPriceAgreementCtrl = new ItemPriceAgreementCtrl();
        $brandCtrl = new GenericCtrl("Brand");
        $priceAgreementCtrl = new PriceAgreementCtrl();
        $priceAgreement = $priceAgreementCtrl->getObject($priceAgreementId);
        $itemCtrl = new ItemCtrl();
        $supplierCtrl = new SupplierCtrl();

        if (isset($_POST['items']) && is_array($_POST['items'])) {
            $itemsKey         = $_POST['itemsKey'];
            $itemsItemId      = $_POST['items']['itemId'];
            $itemsQuant       = $_POST['items']['quant'];
            $itemsSupplier    = $_POST['items']['supplier'];
            $itemsAmount      = $_POST['items']['amount'];
            $itemsBrand       = $_POST['items']['brand'];
            $itemsIsNew       = $_POST['items']['isNew'];
            $itemsItemPriceAgreementId = $_POST['items']['itemPriceAgreementId'];
        }

        $returnMessage = "Os itens foram vinculados com sucesso.";

        //print_r($itemsId);

        if($priceAgreement->getStatus() != Entity\PriceAgreement::STATUS_INACTIVE){  
            foreach ($itemsKey as $itemKey) { 

                $item = $itemCtrl->getObject($itemsItemId[$itemKey]);
                $supplier = $supplierCtrl->getObject($itemsSupplier[$itemKey]);
                $brand = $brandCtrl->getObject($itemsBrand[$itemKey]);

                if($itemsItemPriceAgreementId[$itemKey] != 0 && $itemsItemPriceAgreementId[$itemKey] != '0'){
                    $itemPriceAgreement = $itemPriceAgreementCtrl->getObject($itemsItemPriceAgreementId[$itemKey]);
                    $itemPriceAgreement->setSupplier($supplier);
                    $itemPriceAgreement->setBrand($brandCtrl->getObject($itemsBrand[$itemKey]));
                    $itemPriceAgreement->setInitialQuantity($itemsQuant[$itemKey]);
                    $itemPriceAgreement->setCurrentAmount(formatFloat($itemsAmount[$itemKey]));
                    $priceAgreementCtrl->save($itemPriceAgreement);
                }else{
                    $isUnique = $itemPriceAgreementCtrl->checkUniqueItemSupplierAndBrandForArp($priceAgreement->getId(), $brand->getId(), $supplier->getId(), $item->getId());
              
                    if($isUnique){
                        $itemPriceAgreement = new Entity\ItemPriceAgreement();
                        $itemPriceAgreement->setPriceAgreement($priceAgreementCtrl->getObject($priceAgreementId));
                        $itemPriceAgreement->setStatus(Entity\ItemPriceAgreement::STATUS_ACTIVE);
                        $itemPriceAgreement->setItem($item);
                        $itemPriceAgreement->setSupplier($supplier);
                        $itemPriceAgreement->setBrand($brandCtrl->getObject($itemsBrand[$itemKey]));
                        $itemPriceAgreement->setInitialQuantity($itemsQuant[$itemKey]);
                        $itemPriceAgreement->setCurrentQuantityAccession(0);
                        $itemPriceAgreement->setCurrentQuantityRide(0);
                        $itemPriceAgreement->setCurrentAmount(formatFloat($itemsAmount[$itemKey]));
                        
                        $priceAgreementCtrl->save($itemPriceAgreement);
                    }else{
                        $returnMessage = "Alguns itens não foram vinculados pois já existia um vinculo anterior.";
                    }
                }
            }

            $return = array(
                "status" => true,
                "redirect" => base_url('admin/PriceAgreement/Detail/'.$priceAgreementId), 
                "message" =>  $returnMessage
            );
          
        }else{
            $return = array(
                "status" => false,
                "redirect" => base_url('admin/PriceAgreement/Detail/'.$priceAgreementId), 
                "message" => "A Ata esta inativa, por isso não pode ser alterada."
            );
        }

        
        return $return;

    }

    /**
     * Realiza o upload de documentos de um ARP
     *
     * @return Array
     */
    private function uploadDocumentARP(){
        __loadCMS("FileUpload");
        __loadCMS("PriceAgreementCtrl");
        __loadCMS("GenericCtrl");
        $priceAgreementId = filter_input(INPUT_POST, 'priceAgreementId');

        $fileUpload = new FileUpload();
        $priceAgreementCtrl = new PriceAgreementCtrl();
        $priceAgreement = $priceAgreementCtrl->getObject($priceAgreementId); 

        $documentPriceAgreementCtrl = new GenericCtrl("DocumentPriceAgreement");
        $file = $_FILES['file'];
        if($fileUpload->upload($file['tmp_name'], 'documents_arps', $priceAgreementId, $file['name'])){

            $documentPriceAgreement = new Entity\DocumentPriceAgreement();
            $documentPriceAgreement->setName(getFileNameWithoutExtension($file['name']));
            $documentPriceAgreement->setFile($file['name']);
            $documentPriceAgreement->setUploadAt(date('Y-m-d'));
            $documentPriceAgreement->setPriceAgreement($priceAgreement);
            $documentPriceAgreementCtrl->save($documentPriceAgreement);

            $return = [
                "status" => "success",
                "document" => [
                    'id' => $documentPriceAgreement->getId(),
                    'name' => $documentPriceAgreement->getName(),
                    'icon' => 'fad '.getIconByExtension($documentPriceAgreement->getFile()),
                    'file' => $documentPriceAgreement->getFile(),
                    'uploadAt' => $documentPriceAgreement->getUploadAt()->format('d/m/Y'),
                    'filePath' => base_url('uploads/documents_arps/' . $priceAgreementId.'/'.$documentPriceAgreement->getFile()),
                ],
                "message" => "Documento enviado com sucesso."
            ];
        }else{
            $return = [
                "status" => "error",
                "message" => "Erro no upload do arquivo. Verifique o arquivo e tente novamente."
            ];
        }        

       

        return $return;
    }

    /**
     * Retorna os documentos de um ARP
     *
     * @return Array
     */
    private function getDocuments(){
        $return = array();
        try {
            __loadCMS("PriceAgreementCtrl");
            $priceAgreementCtrl = new PriceAgreementCtrl();
            $priceAgreement = $priceAgreementCtrl->getObject(filter_input(INPUT_POST, 'priceAgreementId'));

            $documents = [];

            if(count($priceAgreement->getDocuments())> 0){
                foreach($priceAgreement->getDocuments() as $document){
                    $documents[] = [
                        'id' => $document->getId(),
                        'name' => $document->getName(),
                        'icon' => 'fad '.getIconByExtension($document->getFile()),
                        'file' => $document->getFile(),
                        'uploadAt' => $document->getUploadAt()->format('d/m/Y'),
                        'filePath' => base_url('uploads/documents_arps/' . $priceAgreement->getId().'/'.$document->getFile()),
                    ];
                }
            }

            $return = array(
                "status" => true,
                "documents" => $documents,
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
     * Exclui um documento de um ARP
     *
     * @return Array
     */
    private function delDocumentARP(){
        $return = array();
        try {
            __loadCMS("GenericCtrl");
            __loadCMS("FileUpload");
            $fileUpload = new FileUpload();

            $documentPriceAgreementCtrl = new GenericCtrl("DocumentPriceAgreement");
            $documentPriceAgreement =  $documentPriceAgreementCtrl->getObject(filter_input(INPUT_POST, 'documentId'));

   
            $fileUpload->deleteFile('documents_arps',  $documentPriceAgreement->getPriceAgreement()->getId(), $documentPriceAgreement->getFile());

            $documentPriceAgreementCtrl->delete($documentPriceAgreement);
           
            $return = array(
                "status" => true,
                
            );
        } catch (Exception $ex) {
            $return = array(
                "status" => false,
                "message" => "Erro ao realizar a exclusão do documento.",
                "error" => $ex->getMessage()
            );
        }
        return $return;
    }


    /**
     * Retorna informações de um oficio
     *
     * @return Array
     */
    private function getOfficialLetter(){
        $return = array();
        try {
            __loadCMS("OfficialLetterCtrl");
            __loadCMS("GenericCtrl");
            $officialLetterCtrl = new OfficialLetterCtrl();
            $officialLetter = $officialLetterCtrl->getObject(filter_input(INPUT_POST, 'officialLetterId'));

            if($officialLetter->getIsDerivative()){
                $derivativeOfficialLetter = $officialLetterCtrl->getObject($officialLetter->getId());
                $dOfficialLetter = [
                    "id" => $derivativeOfficialLetter->getId(),
                    "number" => $derivativeOfficialLetter->getNumber(),
                    "name" => $derivativeOfficialLetter->getName(),
                    "description" => $derivativeOfficialLetter->getDescription(),
                    "type" => getOfficialLetterType($derivativeOfficialLetter->getType()),
                    "actor" => $derivativeOfficialLetter->getActor(),
                    "internalLink" => base_url('officialletter/generate/internal/?number='.$derivativeOfficialLetter->getNumber().'&'),
                    "signedHash" => $derivativeOfficialLetter->getSignedHash(),
                    "createdAt" => $derivativeOfficialLetter->getCreatedAt() ? $derivativeOfficialLetter->getCreatedAt()->format('d/m/Y H:i:s'): null,
                    "signedAt" =>  $derivativeOfficialLetter->getSignedAt() ? $derivativeOfficialLetter->getSignedAt()->format('d/m/Y H:i:s'): null,
                    "signedBy" => ($derivativeOfficialLetter->getSignedObject() != null) ? $derivativeOfficialLetter->getSignedObject():null,
                ];
            }else{
                $dOfficialLetter = [];
            }
            
            $return = array(
                "status" => true,
                "isDerivative" => $officialLetter->getIsDerivative(),
                "derivativeOfficialLetter" => $dOfficialLetter,
                "officialLetter" => [
                    "id" => $officialLetter->getId(),
                    "number" => $officialLetter->getNumber(),
                    "name" => $officialLetter->getName(),
                    "description" => $officialLetter->getDescription(),
                    "type" => getOfficialLetterType($officialLetter->getType()),
                    "actor" => $officialLetter->getActor(),
                    "internalLink" => base_url('officialletter/generate/internal/?number='.$officialLetter->getNumber().'&'),
                    "signedHash" => $officialLetter->getSignedHash(),
                    "createdAt" => $officialLetter->getCreatedAt() ? $officialLetter->getCreatedAt()->format('d/m/Y H:i:s'): null,
                    "signedAt" =>  $officialLetter->getSignedAt() ? $officialLetter->getSignedAt()->format('d/m/Y H:i:s'): null,
                    "signedBy" => ($officialLetter->getSignedObject() != null) ? $officialLetter->getSignedObject():null,
                ],
                "user" => [
                    "id" => $this->session->id,
                    "name" => $this->session->name,
                    "representedAgent" => [
                        "id" => $this->session->person->representedAgent->id,
                        "name" => $this->session->person->representedAgent->name,
                    ],

                ]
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
     * Realiza a assinatura de um oficio
     *
     * @return Array
     */
    private function toSign(){
        $return = array();
        try {
            __loadCMS("OfficialLetterCtrl");
            __loadCMS("GenericCtrl");
            __loadCMS("ClientInfo");

            $hashIds = new Hashids\Hashids(HASHID_KEY, 6);
            $clientInfo = new ClientInfo();

            $userCtrl = new GenericCtrl("User");
            $user = $userCtrl->getObject($this->session->userId);

            $officialLetterCtrl = new OfficialLetterCtrl();
            $officialLetter = $officialLetterCtrl->getObject(filter_input(INPUT_POST, 'officialLetterId'));

            $representedAgentCtrl = new GenericCtrl($user->getUserRepresentedAgent()->getType());
            $representedAgent =  $representedAgentCtrl->getObject($user->getUserRepresentedAgent()->getRepresentedAgentId());

            $signedObject = [
                'name' => $user->getPerson()->getName(),
                'cpf' => formatCpfCnpj($user->getPerson()->getCpf()),
                'representedAgent' => [
                    'name' => $representedAgent->getName(),
                    'cnpj' => formatCpfCnpj($representedAgent->getCnpj()),
                ],
                'trackingData' => $clientInfo->getClientInfo()
            ];
            $officialLetter->setSignedObject($signedObject);
            $officialLetter->setSignedAt();
            $officialLetter->setSignedHash($hashIds->encode( $officialLetter->getId()));
            $officialLetter->setUserId($this->session->userId);
            $officialLetter = $officialLetterCtrl->save($officialLetter);

            $officialLettersDerivatives = $officialLetterCtrl->getDerivativesOfficialLetter($officialLetter->getId());
            
            if(!is_null($officialLettersDerivatives)){
                foreach($officialLettersDerivatives as $officialLetterDerivative){
                    $officialLetterCtrl->scheduleNotification($officialLetterDerivative->getId());

                    $officialLetterDerivative->setSignedObject($signedObject);
                    $officialLetterDerivative->setSignedAt();
                    $officialLetterDerivative->setSignedHash($hashIds->encode( $officialLetterDerivative->getId()));
                    $officialLetterDerivative->setUserId($this->session->userId);
                    $officialLetterDerivative = $officialLetterCtrl->save($officialLetterDerivative);
                }    
            }

            $officialLetterCtrl->scheduleNotification($officialLetter->getId());

            $return = array(
                "status" => true,
                "location" => base_url('admin/OfficialLetter/List'),
                "message" => "Oficio assinado com sucesso."
            );
        } catch (Exception $ex) {
            $return = array(
                "status" => false,
                "message" => "Erro ao realizar ação.",
                "error" => $ex->getMessage()
            );
        }
        return $return;
    }
    
}