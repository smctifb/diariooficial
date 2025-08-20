<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Classe de Tratamento dos Formulários
 * @author Cledson Lodi <cledson@imaxis.com.br>
 * 
 * @property Auth $auth
 * @property CI_Session $session
 */
class Form extends CI_Controller
{

    /**
     * Construtor padrão
     * 
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->library('auth');
    }



    /**
     * Método para tratamento dos fomulários do sistema
     * 
     */
    public function index()
    {
        if ($this->auth->validSession()) {
            $_action = filter_input(INPUT_POST, '_action');
            $_id = filter_input(INPUT_POST, '_id');
            $_local = filter_input(INPUT_POST, '_lc');
            $_redirect = filter_input(INPUT_POST, '_redirect');
            $_persist = false;
           
            $return = [
                'status' => false, 
                'message' =>'Não foi possível salvar os dados', 
                'redirect' => base_url() . 'admin/' . $_local . '/List'
            ];

            if ($_action == 'form' && $_local != null) {
                if ($this->auth->validArea($_local)) {
                    __loadCMS("CMSApp");
                    __loadCMS("ActionLogCtrl");
                    __loadCMS("CMSFunctions");
                    __loadCMS($_local);
                    $crop = false;
                    $CMSApp = new CMSApp($_local);
                    $actionLogCtrl = new ActionLogCtrl();
                    if ($CMSApp->getOptionValue('controlClass') != null) {
                        __loadCMS($CMSApp->getOptionValue("controlClass"));
                        $classCtrl = $CMSApp->getOptionValue("controlClass");
                        $dao = new $classCtrl($_local);
                    } else {
                        __loadCMS("GenericCtrl");
                        $dao = new GenericCtrl($_local);
                    }
                    if ($_id != '0') {
                        $model = $dao->getObject($_id);
                        $actionLogCtrl->saveEdit($_local, $model);
                    } else {
                        $class = "Entity\\" . $_local;
                        $model = new $class();
                    }

                    $functions = new CMSFunctions();
                    $reflectionClass = new ReflectionClass("Entity\\" . $_local);
                    foreach ($CMSApp->getFields() as $label => $field) {
                        $typeProperty = $reflectionClass->getProperty($label);
                        $typeProperty->setAccessible(true);
                        $ignoreOnSave = @$field['ignoreOnSave'] ?? false;
                        $ignoreOnUpdate = @$field['ignoreOnUpdate'] ?? false;

                        if (@$field['accessLevel']) {
                            if ((substr_count($field['accessLevel'], $this->session->person->level) == 0) && (empty(@$field['sessionVar']))) {
                                $ignoreOnUpdate = true;
                            }
                        }

                        if ($ignoreOnUpdate == false || ($ignoreOnUpdate == true && $_id == '0')) {
                            if (!$ignoreOnSave) {
                                if (@$field['form']) {
                                    $value = "";
                                    if (@$field['accessLevel'] == null || substr_count($field['accessLevel'], $_SESSION['level']) > 0) {
                                        $value = filter_input(INPUT_POST, $label);
                                    } else {
                                        if (@$field['sessionVar']) {
                                            $value = @$field['sessionVar'] != null ? @$_SESSION[$field['sessionVar']] : "";
                                        }
                                    }
                                    if (@$field['saveFunction'] && $_id == '0') {
                                        $function = $field['saveFunction'];
                                        @$typeProperty->setValue($model, $functions->$function($value));
                                    } else if (@$field['updateFunction'] && $_id != '0') {
                                        $function = $field['updateFunction'];
                                        @$typeProperty->setValue($model, $functions->$function($value));
                                    } else if (@strtolower($field['type']) == 'subselect' || @strtolower($field['type']) == 'selectlinkentity') {
                                        if (@$field['relation']) {
                                            if (is_int(intval($value))) {
                                                $typeProperty = $reflectionClass->getProperty($label);
                                                $typeProperty->setAccessible(true);
                                                $value = $dao->manager->getRepository("Entity\\" . $field['relation'])->findOneById(intval($value));
                                                @$typeProperty->setValue($model, $value);
                                            }
                                        } else if (@$field['options']) {
                                            @$typeProperty->setValue($model, trim($value));
                                        }
                                    } else if (@strtolower($field['type']) == 'remoteselect') {
                                        if (is_int(intval($value))) {
                                            $typeProperty = $reflectionClass->getProperty(lcfirst($field['relation']));
                                            $typeProperty->setAccessible(true);
                                            $value = $dao->manager->getRepository("Entity\\" . $field['relation'])->findOneById(intval($value));
                                            @$typeProperty->setValue($model, $value);
                                        }
                                    } else if (@strtolower($field['type']) == 'multiselect') {
                                        $value = $_POST[$label];
                                        if (@$field['options']) {
                                            $multipleValue = '';
                                            $i = 0;
                                            foreach ($value as $v) {
                                                if ($i == 0) {
                                                    $multipleValue .= $v;
                                                } else {
                                                    $multipleValue .= ';' . $v;
                                                }
                                                $i++;
                                            }
                                            @$typeProperty->setValue($model, trim($multipleValue));
                                        } else if (@$field['relation']) {
                                            $ctrl = new GenericCtrl($field['relation']);
                                            if ($_id != 0) {
                                                $array = $typeProperty->getValue($model);
                                                for ($i = 0; $i < count($array); $i++) {
                                                    $isOnValue = false;
                                                    foreach ($value as $v) {
                                                        if (intval($v) == $array[$i]->getId()) {
                                                            $isOnValue = true;
                                                        }
                                                    }
                                                    if (!$isOnValue) {
                                                        unset($array[$i]);
                                                    }
                                                }
                                                foreach ($value as $v) {
                                                    if (is_int(intval($v))) {
                                                        $isOnArray = false;
                                                        foreach ($array as $a) {
                                                            if (intval($v) == $a->getId()) {
                                                                $isOnArray = true;
                                                            }
                                                        }
                                                        if (!$isOnArray) {
                                                            $relation = $dao->manager->getRepository("Entity\\" . $field['relation'])->findOneById(intval($v));
                                                            $function = "add" . $field['relation'];
                                                            $model->$function($relation);
                                                        }
                                                    }
                                                }
                                                $_persist = true;
                                            } else {
                                                $array = new Doctrine\Common\Collections\ArrayCollection();
                                                foreach ($value as $v) {
                                                    if (is_int(intval($v))) {
                                                        $relation = $dao->manager->getRepository("Entity\\" . $field['relation'])->findOneById(intval($v));
                                                        $function = "add" . $field['relation'];
                                                        $model->$function($relation);
                                                    }
                                                }
                                                $_persist = true;
                                            }
                                        }
                                    } else if (@$field['type'] == 'checkbox') {
                                        if ($value != null) {
                                            if (strtoupper($value) == 'ON') {
                                                @$typeProperty->setValue($model, true);
                                            } else {
                                                @$typeProperty->setValue($model, false);
                                            }
                                        } else {
                                            @$typeProperty->setValue($model, false);
                                        }
                                    } else if (@strtolower($field['type']) == 'checkboxes') {
                                        $value = $_POST[$label];
                                        $multipleValue = '';
                                        $i = 0;
                                        foreach ($value as $v) {
                                            if ($i == 0) {
                                                $multipleValue .= $v;
                                            } else {
                                                $multipleValue .= ';' . $v;
                                            }
                                            $i++;
                                        }
                                        @$typeProperty->setValue($model, trim($multipleValue));
                                    } else if (@$field['type'] == 'image' || @$field['type'] == 'file') {
                                        if (!empty($_FILES[$label]['name'])) {
                                            @$typeProperty->setValue($model, nameForWeb($_FILES[$label]['name']));
                                            //  $crop = true;
                                        }
                                    } else {
                                        @$typeProperty->setValue($model, trim($value));
                                    }
                                } else if (@$field['auto']) {
                                    if (@$field['saveFunction'] && $_id == '0') {
                                        $function = $field['saveFunction'];
                                        @$typeProperty->setValue($model, $functions->$function());
                                    } else if (@$field['updateFunction'] && $_id != '0') {
                                        $function = $field['updateFunction'];
                                        @$typeProperty->setValue($model, $functions->$function());
                                    } else if (@$field['defaultValue']) {
                                        @$typeProperty->setValue($model, trim($field['defaultValue']));
                                    }
                                }
                            }
                        }
                    }
                  
                    //Cria um vincula especifico entre um usuário e um perfil de acesso e a pessoa que o representa 
                    if (($_local == 'User') && ($_id == 0)) {
                        __loadCMS("ProfileCtrl");
                        __loadCMS("PersonCtrl");

                        $personCtrl = new PersonCtrl();
                        $person = $personCtrl->getObject(filter_input(INPUT_POST, 'personAgent'));

                        $isEnablePassEmail = is_null(filter_input(INPUT_POST, 'enablePassEmail')) ? false : true;

                        $profileCtrl = new ProfileCtrl();
                        $profile = $profileCtrl->getProfileFromLevel(filter_input(INPUT_POST, 'userLevel'));
                        $model->setLevel(str_replace("Entity\\", "",$profile->getLevel()));
                        $model->setProfile($profile);
                        $model->setPerson($person);
                        $model->setEnablePassEmail($isEnablePassEmail);
                        $model->setFirstAccess(true);
                        $model->setCheckEmail(false);
                        $model->setSuper(false);
                    }

                    if($_local == 'Request' && $this->session->level == Entity\User::LEVEL_PUBLIC_AGENCY){
                       
                        $publicAgencyCtrl = new GenericCtrl("PublicAgency");
                        $model->setPublicAgency($publicAgencyCtrl->getObject($this->session->representedAgentId));
                    }

                    if($_local == 'Intention' && $this->session->level == Entity\User::LEVEL_PUBLIC_AGENCY){
                        $publicAgencyCtrl = new GenericCtrl("PublicAgency");
                        $model->setPublicAgency($publicAgencyCtrl->getObject($this->session->representedAgentId));
                    }

                    if($_local == 'PriceAgreement' && filter_input(INPUT_POST, "consortium") == "") {
                        __loadCMS("GenericCtrl");

                        if(filter_input(INPUT_POST, "intentionRegisterPrice") != "") {
                            $irpCtrl = new GenericCtrl("IntentionRegisterPrice");
                            $irp = $irpCtrl->getObject(filter_input(INPUT_POST, "intentionRegisterPrice"));

                            $consortium = $irp->getConsortium();
                        } else {
                            $consortiumCtrl = new GenericCtrl("Consortium");
                            $consortium = $consortiumCtrl->getObject($this->session->person->representedAgent->id);                            
                        }

                        $model->setConsortium($consortium);
                        
                        if($this->session->level == "Consortium") {
                            $model->setCommissionRateAccess(0);
                            $model->setCommissionRateRide(0);
                            $model->setTaxRate(0);
                            $model->setSplit(0);
                        }
                        
                        if(filter_input(INPUT_POST, "person") == "" && $_id == "0") {
                            $personCtrl = new GenericCtrl("Person");
                            $person = $personCtrl->getObject($this->session->person->id);
                            $model->setPerson($person);
                        }
                    }

                    $model = $dao->save($model, $_persist);

                    /**
                     * Faz a varredura dos campos para identificar um possível upload
                     */
                    __loadCMS("FileUpload");
                    $fileUpload = new FileUpload();
                    foreach ($CMSApp->getFields() as $label => $field) {
                        if (@$field['form']) {
                            if (@$field['type'] == 'image' || @$field['type'] == 'file') {
                                if (!empty($_FILES[$label]['name'])) {
                                    $file = $_FILES[$label];
                                    $fileUpload->upload($file['tmp_name'], $CMSApp->getUploadFolder(), $model->getId(), nameForWeb($file['name']));
                                }
                            }
                        }
                    }

                
                    if ($_local == 'Profile') {
                        __loadCMS("PermissionCtrl");
                        $daoPermission = new PermissionCtrl();
                        if ($_id != '0') {
                            $daoPermission->deleteAllPermissionsFromProfile($model->getId());
                            $profile = $dao->getObject($model->getId());
                        } else {
                            $profile = $dao->getLastObject();
                            $daoPermission->deleteAllPermissionsFromProfile($profile->getId());
                        }
                        __loadCMS("Permission");
                        if (isset($_POST['Areas'])) {
                            foreach ($_POST['Areas'] as $area => $vals) {
                                foreach ($vals as $action) {
                                    $p = new Entity\Permission();
                                    $p->setArea($area);
                                    $p->setAction($action);
                                    $p->setProfile($profile);
                                    $daoPermission = new PermissionCtrl();
                                    $daoPermission->save($p);
                                }
                            }
                        }
                    }

                    if ($_local == 'User') {
                        __loadCMS("PermissionCtrl");
                        __loadCMS("GenericCtrl");
                        $daoPermission = new PermissionCtrl();
                        $user = $dao->getObject($model->getId());
                        if ($_id != '0') {
                            $daoPermission->deleteAllPermissionsFromUser($model->getId());
                        } else {
                            $representedAgentCtrl = new GenericCtrl(filter_input(INPUT_POST, 'userLevel'));
                            $representedAgent =  $representedAgentCtrl->getObject(filter_input(INPUT_POST, 'representedAgent'));

                            $userRepresentedAgentCtrl = new GenericCtrl("UserRepresentedAgent");
                            $userRepresentedAgent = new Entity\UserRepresentedAgent();
                            $userRepresentedAgent->setType(filter_input(INPUT_POST, 'userLevel'));
                            $userRepresentedAgent->setRepresentedAgentId($representedAgent->getId());
                            $userRepresentedAgent->setUser($model);
                            $userRepresentedAgent = $userRepresentedAgentCtrl->save($userRepresentedAgent);

                            $profilePermissions = $daoPermission->getPermissionsFromProfile($user->getProfile()->getId());

                            //Pega todas as permissões padrão de acordo com o perfil do usuário  
                            foreach($profilePermissions as  $permission){
                                $userPermission = new Entity\UserPermission();
                                $userPermission->setArea($permission->getArea());
                                $userPermission->setAction($permission->getAction());
                                $userPermission->setUser($model);
                                $daoPermission->save($userPermission);
                            }
                         
                        }
                        __loadCMS("UserPermission");
                        if (isset($_POST['Areas'])) {
                            foreach ($_POST['Areas'] as $area => $vals) {
                                foreach ($vals as $action) {
                                    $userPermission = new Entity\UserPermission();
                                    $userPermission->setArea($area);
                                    $userPermission->setAction($action);
                                    $userPermission->setUser($user);
                                    $daoPermission = new PermissionCtrl();
                                    $daoPermission->save($userPermission);
                                }
                            }
                        }

                        if(!is_null(filter_input(INPUT_POST, 'enablePassEmail')) && ($_id == 0)){
                            __loadCMS("Mail");
                            __loadCMS("MailMessages");

                            $emailCtrl = new Mail();
                            $emailMsgCtrl = new MailMessages();
                            try {
                                $emailCtrl->setSubject("Bem-vindo ao SIGARP!");
                                $emailCtrl->setMessage($emailMsgCtrl->getMessageSetPasswordMail($user));
                                $emailCtrl->addAddress($user->getEmail());
                                $emailCtrl->send();
                            } catch (Exception $e) {
                                $return['message'] = 'Dados salvos, mas não foi possível enviar o e-mail de boas vindas!';
                            }
                            
                        }
                    }

                    if ($_local == 'PriceAgreement') {
                        __loadCMS("PriceAgreementCtrl");
                        __loadCMS("GenericCtrl");

                        $priceAgreementCtrl = new PriceAgreementCtrl();
                        $publicAgencyCtrl = new GenericCtrl("PublicAgency");

                        if (isset($_POST['publicAgencies']) && is_array($_POST['publicAgencies'])) {

                            $publicAgencies = $_POST['publicAgencies'];
                            for ($i = 0; $i < count($publicAgencies); $i++) {
                                $publicAgency = $publicAgencyCtrl->getObject($publicAgencies[$i]);
                                $createRelation = false;
                                if(!is_null($publicAgency)){
                                    if ($_id != '0') {
                                        $relPriceAgreementPublicAgency = $priceAgreementCtrl->getPublicAgencyPerARP($model->getId(), $publicAgencies[$i]);
                                        if (is_null($relPriceAgreementPublicAgency)) {
                                            $createRelation = true;
                                        }
                                    } else {
                                        $createRelation = true;
                                    }
                                }

                                if($createRelation){
                                    $relPriceAgreementPublicAgency = new Entity\RelPriceAgreementPublicAgency();
                                    $relPriceAgreementPublicAgency->setPriceAgreement($model);
                                    $relPriceAgreementPublicAgency->setPublicAgency($publicAgency);
                                    $priceAgreementCtrl->save($relPriceAgreementPublicAgency);
                                }
                            }
                        }

                        if($_id == "0") {
                            $_redirectAll = 'PriceAgreement/Form/'.$model->getId().'?tab=tab_arp_1';
                        } else {
                            $_redirectAll = null;
                        }
                    }

                    if ($_local == 'IntentionRegisterPrice') {
                        __loadCMS("IntentionRegisterPriceCtrl");
                        __loadCMS("GenericCtrl");

                        $intentionRegisterPriceCtrl = new IntentionRegisterPriceCtrl();
                        $itemCtrl = new GenericCtrl("Item");
                        
                        if (isset($_POST['item']) && is_array($_POST['item'])) {

                            $itens = $_POST['item'];
                            for ($i = 0; $i < count($itens); $i++) {
                                $item = $itemCtrl->getObject($itens[$i]);
                                $createRelation = false;
                                if(!is_null($item)){
                                    if ($_id != '0') {
                                        $itemIntentionRegisterPrice = $intentionRegisterPriceCtrl->getItemByIntentionRegisterPrice($model->getId(),  $itens[$i]);
                                        if (is_null($itemIntentionRegisterPrice)) {
                                            $createRelation = true;
                                        }
                                    } else {
                                        $createRelation = true;
                                    }
                                }

                                if($createRelation){
                                    $itemIntentionRegisterPrice = new Entity\ItemIntentionRegisterPrice();
                                    $itemIntentionRegisterPrice->setIntentionRegisterPrice($model);
                                    $itemIntentionRegisterPrice->setItem($item);
                                    $intentionRegisterPriceCtrl->save($itemIntentionRegisterPrice);
                                }
                            }
                        }
                    }

                    if ($_local == 'Request') {
                        __loadCMS("RequestCtrl");
                        __loadCMS("PriceAgreementCtrl");
                        __loadCMS("GenericCtrl");
                        __loadCMS("OfficialLetterCtrl");

                        $setOfficialLetterType = '';

                        $itemPriceAgreementCtrl = new GenericCtrl("ItemPriceAgreement");
                        $itemRequestCtrl = new GenericCtrl("ItemRequest");

                        $requestCtrl = new RequestCtrl();    
                        $priceAgreementCtrl = new PriceAgreementCtrl();

                        $publicAgencyCtrl = new GenericCtrl("PublicAgency");
                       
                        if (isset($_POST['items']) && is_array($_POST['items'])) {

                            $itemsId        = $_POST['items']['id'];
                            $itemsQuant     = $_POST['items']['quant'];
                            $itemsQuantPrev = $_POST['items']['quantPrev'];
                            $itemsRequestId = $_POST['items']['requestId'];
                            $totalAmount = 0;

                            if($this->session->level == Entity\User::LEVEL_PUBLIC_AGENCY){
                                $publicAgency =  $publicAgencyCtrl->getObject($this->session->representedAgentId);
                                $publicAgencyId = $publicAgency->getId();
                            }else{
                                $publicAgencyId = filter_input(INPUT_POST, 'publicAgency');
                            }    

                            if($_id == 0){
                                $typeRequest = $requestCtrl->checkTypeRequest(filter_input(INPUT_POST, 'priceAgreement'), $publicAgencyId);
                            }else{
                                $typeRequest = $model->getType();
                            }

                            for ($i = 0; $i < count($itemsId); $i++) {
                                /**
                                 * Caso o processo de solicitação do item já tenha sido finalizado, 
                                 * seja por cancelamento ou por ter sido empenhado o script não deve fazer nada
                                 * 
                                 */
                                $skipItem = false;

                                if(($itemsRequestId[$i] != 0 ) && ($_id != 0)){ 
                                    $itemRequest = $itemRequestCtrl->getObject($itemsRequestId[$i]);
                                    if(!is_null($itemRequest)){
                                        if(($itemRequest->getStatus() == Entity\ItemRequest::STATUS_CANCELED) ||
                                            ($itemRequest->getStatus() == Entity\ItemRequest::STATUS_FINISHED) ||
                                            ($itemRequest->getStatus() == Entity\ItemRequest::STATUS_COMMITTED)){
                                            $skipItem = true;
                                        }
                                    }
                                }
                                if(!$skipItem){
                                    if($itemsQuantPrev[$i] != '0' && $itemsQuant[$i] == '0'){

                                        $itemPriceAgreement = $itemPriceAgreementCtrl->getObject($itemsId[$i]);
                                        if($typeRequest == Entity\Request::TYPE_ACCESSION ){
                                            $quant = ($itemPriceAgreement->getCurrentQuantityAccession() + $itemsQuantPrev[$i]);
                                            $itemPriceAgreement->setCurrentQuantityAccession($quant);
                                        }else{
                                            $quant = ($itemPriceAgreement->getCurrentQuantityRide() + $itemsQuantPrev[$i]);
                                            $itemPriceAgreement->setCurrentQuantityRide($quant);
                                        }   
                                        $itemPriceAgreementCtrl->save($itemPriceAgreement);
    
                                        $itemRequest = $itemRequestCtrl->getObject($itemsRequestId[$i]);
                                        $itemRequestCtrl->delete($itemRequest);
    
                                    
                                        $setOfficialLetterType = Entity\OfficialLetter::TYPE_ITEM_REMISSION;
                                    }
    
                                    if ($itemsQuant[$i] != '0') {
    
                                        $itemPriceAgreement = $itemPriceAgreementCtrl->getObject($itemsId[$i]);
                                        $totalAmount += $itemPriceAgreement->getCurrentAmount() * $itemsQuant[$i];
    
    
                                        if($itemsRequestId[$i] != '0'){
                                            $itemRequest = $itemRequestCtrl->getObject($itemsRequestId[$i]);
                                            if($itemRequest->getQuantity() != $itemsQuant[$i]){
                                                
                                                if($itemRequest->getQuantity() > $itemsQuant[$i] ){
                                                    
                                                    //Gerar oficio informado uma diminuição do quantitativo
                                                    $variation = $itemRequest->getQuantity() - $itemsQuant[$i];

                                                    if($typeRequest == Entity\Request::TYPE_ACCESSION ){
                                                        $itemPriceAgreement->setCurrentQuantityAccession($itemPriceAgreement->getCurrentQuantityAccession() - $variation);
                                                    }else{
                                                        $itemPriceAgreement->setCurrentQuantityRide($itemPriceAgreement->getCurrentQuantityRide() - $variation);
                                                    }
                                                    $setOfficialLetterType = Entity\OfficialLetter::TYPE_ITEM_REMISSION;
        
                                                }else{
    
                                                    //Gerar oficio informado uma aumento do quantitativo
                                                    $variation = $itemsQuant[$i] - $itemRequest->getQuantity();
                                                    
                                                    if($typeRequest == Entity\Request::TYPE_ACCESSION ){
                                                        $itemPriceAgreement->setCurrentQuantityAccession($itemPriceAgreement->getCurrentQuantityAccession() + $variation);
                                                    }else{
                                                        $itemPriceAgreement->setCurrentQuantityRide($itemPriceAgreement->getCurrentQuantityRide() + $variation);
                                                    }
                                                    $setOfficialLetterType = Entity\OfficialLetter::TYPE_ITEM_ADDITION;
                                                }
                                                
                                                $itemPriceAgreementCtrl->save($itemPriceAgreement);
    
                                                $itemRequest->setQuantity($itemsQuant[$i]);
                                                $itemRequestCtrl->save($itemRequest);
                                               
                                            }
                                          
                                        }else{
                                            $itemRequest = new Entity\ItemRequest();
                                            $itemRequest->setItemPriceAgreement($itemPriceAgreement);
                                            $itemRequest->setRequest($model);
                                            $itemRequest->setStatus(Entity\ItemRequest::STATUS_PENDING);
                                            $itemRequest->setQuantity($itemsQuant[$i]);
                                            $itemRequestCtrl->save($itemRequest);
        
                                            if($typeRequest == Entity\Request::TYPE_ACCESSION ){
                                                $quant = ($itemPriceAgreement->getCurrentQuantityAccession() + $itemsQuant[$i]);
                                                $itemPriceAgreement->setCurrentQuantityAccession($quant);
                                            }else{
                                                $quant = ($itemPriceAgreement->getCurrentQuantityRide() + $itemsQuant[$i]);
                                                $itemPriceAgreement->setCurrentQuantityRide($quant);
                                            }
                                            /*
                                            $quant = ($itemPriceAgreement->getCurrentQuantity() + $itemsQuant[$i]);
                                            $itemPriceAgreement->setCurrentQuantity($quant);*/

                                            $itemPriceAgreementCtrl->save($itemPriceAgreement);
                                        }    
                                    }
    
                                }
                            }
                        }
                        if($_id == 0){
                            $dateDeadline = new DateTime();

                            $model->setStatus(Entity\Request::STATUS_PENDING);
                            $model->setType($typeRequest);
                            $model->setDeadline($dateDeadline->modify('+90 days'));
                            
                            $setOfficialLetterType = Entity\OfficialLetter::TYPE_REQUEST_NEW;

                        }
                        $model->setAmount($totalAmount);
                        $thisRequest = $dao->save($model);

                        if($setOfficialLetterType != ''){
                            $requestCtrl = new GenericCtrl("Request");
                            $request = $requestCtrl->getObject($thisRequest->getId());

                            $officialLetterCtrl = new OfficialLetterCtrl();
                            $officialLetterCtrl->createOfficialLetter($request, null, $this->session->level, $setOfficialLetterType);
                        }
                    }

                    if($_local == 'Intention'){
                        __loadCMS("GenericCtrl");
                        __loadCMS("IntentionCtrl");

                        $itemIntentionCtrl = new GenericCtrl("ItemIntention");
                        $itemIntentionRegisterPriceCtrl = new GenericCtrl("ItemIntentionRegisterPrice");

                        $intentionCtrl = new IntentionCtrl();

                        if (isset($_POST['items']) && is_array($_POST['items'])) {
                            $itemsId        = $_POST['items']['id'];
                            $itemsQuant     = $_POST['items']['quant'];
                            $itemsQuantPrev = $_POST['items']['quantPrev'];
                            $itemIntentionIdId = $_POST['items']['itemIntentionId'];

                            for ($i = 0; $i < count($itemsId); $i++) {
                                if($itemIntentionIdId[$i] != 0){
                                    $itemIntention = $itemIntentionCtrl->getObject($itemIntentionIdId[$i]);
                                    $itemIntention->setCreatedAt(Date('Y-m-d'));
                                }else{
                                    $itemIntention = new Entity\ItemIntention();
                                    $itemIntention->setIntention($model);
                                    $itemIntention->setItemIntentionRegisterPrice($itemIntentionRegisterPriceCtrl->getObject($itemsId[$i]));
                                    $itemIntention->setUpdatedAt(Date('Y-m-d'));
                                }
                               
                                $itemIntention->setQuantity($itemsQuant[$i]);
                                $itemIntentionCtrl->save($itemIntention);
                            }
                        }    

                        if($_id == 0){
                            $model->setStatus(Entity\Intention::STATUS_CONFIRMED);
                            $intentionCtrl->save($model);
                        }
                    }

                    if($_local == 'PublicHearing'){
                        __loadCMS("GenericCtrl");
                        __loadCMS("NotificationCtrl");
                        $notificationCtrl = new NotificationCtrl();
                        $guestCtrl = new GenericCtrl("GuestPublicHearing");
                        $cityCtrl = new GenericCtrl("City");

                        if (isset($_POST['guest']) && is_array($_POST['guest'])) {
                            // Processa os dados dos guests
                            $guestIds         = $_POST['guest']['id'];
                            $guestNames       = $_POST['guest']['name'];
                            $guestTypes       = $_POST['guest']['type'];
                            $guestEmails      = $_POST['guest']['email'];
                            $guestPhones      = $_POST['guest']['phone'];
                            $guestEntityNames = $_POST['guest']['entityName'];
                            $guestCnpjs       = $_POST['guest']['cnpj'];
                            $guestAddresses   = $_POST['guest']['address'];
                            $guestCities      = $_POST['guest']['city'];
                            
                            for ($i = 0; $i < count($guestIds); $i++) {
                                if ($guestIds[$i] != 0) {
                                    $guest = $guestCtrl->getObject($guestIds[$i]); 
                                } else {
                                    $guest = new Entity\GuestPublicHearing();
                                }
                        
                                $guest->setName($guestNames[$i]);
                                $guest->setType($guestTypes[$i]);
                                $guest->setEmail($guestEmails[$i]);
                                $guest->setPhone($guestPhones[$i]);
                                $guest->setEntityName($guestEntityNames[$i]);
                                $guest->setCnpj(removeSeparators($guestCnpjs[$i]));
                                $guest->setAddress($guestAddresses[$i]);
                                $guest->setCity($cityCtrl->getObject($guestCities[$i]));
                                $guest->setPublicHearing($model);

                                
                        
                                $guest =  $guestCtrl->save($guest);

                                $notificationCtrl->composeNotificationMessage(
                                    Entity\Notification::TYPE_GUEST,
                                    'GuestPublicHearing',
                                    $guest->getId(),
                                    $guest,
                                    true,
                                    date('Y-m-d H:i:s'),
                                    $guest->getEmail()
                                );
                            }
                        }   

                    }

                    //Verificação para inclusão de LOG de AÇÃO quando ocorre somente o cadastro de um objeto
                    if ($_id == '0') {
                        $actionLogCtrl->saveInclude($_local, $model);
                    }

                    //Método para gerar notificações 
                    __loadCMS("NotificationCtrl");
                    $notificationCtrl = new NotificationCtrl();
                    $typeNotification = ($_id == '0') ? 'Create' : 'Edit';
                    //$notificationCtrl->setInternalNotification($_local, $this->session->person->level, $typeNotification, $model->getId());

                    if (isset($_redirect) && $_redirect != null) {
                        $this->session->_redirect = $model->getId();
                        //redirect(base_url() . 'admin/' . $_redirect . "/Form", 'location');

                        $return['status'] = true;
                        $return['message'] = 'Dados salvos com sucesso !';
                        $return['redirect'] = base_url('admin/' . $_redirect . '/Form');
                    } else {
                        if(isset($_redirectAll) && $_redirectAll != null) {
                            $return['status'] = true;
                            $return['message'] = 'Dados salvos com sucesso !';
                            $return['redirect'] = base_url('admin/'.$_redirectAll);
                        } else {
                            if ($crop && $_id == 0) {
                                //redirect(base_url() . 'admin/' . $_local . "/Crop/" . $model->getId(), 'location');
                                $return['status'] = true;
                                $return['message'] = 'Dados salvos com sucesso !';
                                $return['redirect'] = base_url('admin/' . $_local . '/Crop/' . $model->getId()) ;
                            } else {
                                //redirect(base_url() . 'admin/' . $_local . "/List", 'location');
                                $return['status'] = true;
                                $return['message'] = 'Dados salvos com sucesso !';
                                $return['redirect'] = base_url('admin/' . $_local . '/List') ;
    
                            }
                        } 
                    }
                } else {
                    //redirect(base_url() . 'admin/Inicio', 'location');
                    $return['status'] = false;
                    $return['message'] = 'Esta area não esta disponível';
                    $return['redirect'] = base_url('admin/Inicio') ;
                    
                }
            } else {
                //redirect(base_url() . 'admin/Inicio', 'location');

                $return['status'] = false;
                $return['message'] = '>Acesso inválido !';
                $return['redirect'] = base_url('admin/Inicio') ;
               
            }
        } else {
            $this->load->helper('url');
            $this->session->sess_destroy();

           // redirect(base_url(), 'location');

            $return['status'] = false;
            $return['message'] = 'Lamento sua sessão expirou, por favor faça login novamente !';
            $return['redirect'] = base_url('login') ;
        }

        echo json_encode($return);
    }
}
