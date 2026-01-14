<?php

use Entity\DocumentStatus;
use Entity\EditionDocument;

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
                        $model->setLevel(str_replace("Entity\\", "", $profile->getLevel()));
                        $model->setProfile($profile);
                        $model->setPerson($person);
                        $model->setEnablePassEmail($isEnablePassEmail);
                        $model->setFirstAccess(true);
                        $model->setCheckEmail(false);
                        $model->setSuper(false);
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


                    if ($_local == 'Edition') {
                        __loadCMS("GenericCtrl");
                        __loadCMS("EditionCtrl");
                        $userCtrl = new GenericCtrl("User");
                        $documentCtrl = new GenericCtrl("Document");
                        $editionDocumentCtrl = new GenericCtrl("EditionDocument");
                        $documentStatusCtrl = new GenericCtrl("DocumentStatus");
                        $editionCtrl = new EditionCtrl();
                        $user = $userCtrl->getObject($this->session->userId);
                        $infoNextEdition = $editionCtrl->getInfoNextEdition();
                        $documentsWaiting = $editionCtrl->getDocumentsByStatus(\Entity\Document::STATUS_WAITING_APPROVAL);
                        $relDocuments = ($_id == 0) ? [] : $editionCtrl->getDocumentsByEdition($_id);
                        $arrayNewDocuments = [];
                        $arrayRemovedDocuments = [];
                        foreach($documentsWaiting as $dw){
                            foreach ($_POST['document'] as $d) {
                                if($d == $dw->getId()){
                                    $arrayNewDocuments[] = $dw;
                                }
                            }
                        }
                        foreach($relDocuments as $rd){
                            if(!in_array($rd->getId(), $_POST['document'])){
                                $arrayRemovedDocuments[] = $rd;
                            }
                        }
                        foreach ($arrayNewDocuments as $document) {
                            $document->setStatus(\Entity\Document::STATUS_WAITING_PUBLICATION);
                            $documentCtrl->save($document);

                            $documentStatus = new DocumentStatus();
                            $documentStatus->setUser($user);
                            $documentStatus->setDocument($document);
                            $documentStatus->setCreatedAt(date("Y-m-d H:i:s"));
                            $documentStatus->setStatus(\Entity\Document::STATUS_WAITING_PUBLICATION);
                            $documentStatusCtrl->save($documentStatus);

                            $editionDocument = new EditionDocument();
                            $editionDocument->setDocument($document);
                            $editionDocument->setEditionId($model->getId());
                            $editionDocumentCtrl->save($editionDocument);
                        }

                        foreach ($arrayRemovedDocuments as $document) {
                            $document->setStatus(\Entity\Document::STATUS_WAITING_APPROVAL);
                            $documentCtrl->save($document);

                            $documentStatus = new DocumentStatus();
                            $documentStatus->setUser($user);
                            $documentStatus->setDocument($document);
                            $documentStatus->setCreatedAt(date("Y-m-d H:i:s"));
                            $documentStatus->setStatus(\Entity\Document::STATUS_WAITING_APPROVAL);
                            $documentStatusCtrl->save($documentStatus);

                            $editionCtrl->removeDocumentFromEdition($model->getId(), $document->getId());
                        }
                        if($_id == 0){
                            $model->setNumber($infoNextEdition->number);
                            $model->setSequence($infoNextEdition->sequence);
                            $model->setYear($infoNextEdition->year);
                            $model->setHash($editionCtrl->createHashEdition($model));
                            $model->setTitle("Edição nº " . $infoNextEdition->number . sequenceLetter($infoNextEdition->sequence) . " - Ano: " . numberToRoman($infoNextEdition->year));
                            $model->setCreatedBy($user);
                            $model->setStatus(\Entity\Edition::STATUS_WAITING_PUBLICATION);
                        }
                        if(empty($model->getCode())){
                            $model->setCode(generateRandomCode("E", $model->getId())); 
                        }
                        $model = $dao->save($model);
                    }


                    if ($_local == 'Document') {
                         __loadCMS("EditionCtrl");
                        $editionCtrl = new EditionCtrl();
                        $statusCtrl = new GenericCtrl("DocumentStatus");
                        $userCtrl = new GenericCtrl("User");
                        $newStatus = filter_input(INPUT_POST, 'status_new');
                        $content = str_replace('\\chr_34\\', '"', filter_input(INPUT_POST, 'content_new'));
                        $user = $userCtrl->getObject($this->session->userId);
                        if(($model->getStatus() != $newStatus && filter_input(INPUT_POST, 'status_old') != \Entity\Document::STATUS_WAITING_PUBLICATION) || $_id == '0'){
                            $documentStatus = new DocumentStatus();
                            $documentStatus->setUser($user);
                            $documentStatus->setDocument($model);
                            $documentStatus->setCreatedAt(date("Y-m-d H:i:s"));
                            $documentStatus->setStatus($newStatus);
                            $statusCtrl->save($documentStatus);
                        }
                        if(filter_input(INPUT_POST, 'status_old') == \Entity\Document::STATUS_WAITING_PUBLICATION){
                            $model->setStatus(\Entity\Document::STATUS_WAITING_PUBLICATION);
                        } else {
                            $model->setStatus($newStatus);
                        }
                        $model->setContent($content);     
                         
                        if($_id == '0'){
                            $model->setCreatedBy($user);
                        } 
                        if(empty($model->getHash())){
                            $model->setHash($editionCtrl->createHashDocument($model));
                        }
                        if(empty($model->getCode())){
                            $model->setCode(generateRandomCode("D", $model->getId())); 
                        }
                        $model = $dao->save($model);
                        /*if($_id != '0' && ){
                            $lastUnpublishedEdition = $editionCtrl->getLastUnpublishedEdition();
                            if($lastUnpublishedEdition instanceof \Entity\Edition){
                                $editionCtrl->removeDocumentFromEdition($lastUnpublishedEdition->getId(), $_id);
                            }
                        }*/
                    }

                    if ($_local == 'User') {
                        __loadCMS("PermissionCtrl");
                        __loadCMS("GenericCtrl");
                        __loadCMS("UserCtrl");
                        $departmentCtrl = new GenericCtrl("Department");
                        $userDepartmentCtrl = new GenericCtrl("UserDepartment");
                        $daoPermission = new PermissionCtrl();
                        $daoUser = new UserCtrl();
                        $user = $dao->getObject($model->getId());
                        if ($_id != '0') {
                            $daoPermission->deleteAllPermissionsFromUser($model->getId());
                            $daoUser->deleteAllDepartmentsFromUser($model->getId());
                        } else {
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
                      //  var_dump($_POST['department']);
                        foreach($_POST['department'] as $ud){
                            $userDepartment = new Entity\UserDepartment();
                            $userDepartment->setDepartment($departmentCtrl->getObject($ud));
                            $userDepartment->setUserId($model->getId());
                            $userDepartmentCtrl->save($userDepartment);
                        }
                                                    


                        if($_id == 0){
                           /* __loadCMS("Mail");
                            __loadCMS("MailMessages");
                            $emailCtrl = new Mail();
                            $emailMsgCtrl = new MailMessages();
                            try {
                                $emailCtrl->setSubject("Bem-vindo ao DOM-FB!");
                                $emailCtrl->setMessage($emailMsgCtrl->getMessageSetPasswordMail($user));
                                $emailCtrl->addAddress($user->getEmail());
                                $emailCtrl->send();
                            } catch (Exception $e) {
                                $return['message'] = 'Dados salvos, mas não foi possível enviar o e-mail de boas vindas!';
                            }
                            */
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

                    if (isset($_redirect) && $_redirect != null && $_redirect != "false") {
                        $this->session->_redirect = $model->getId();
                        //redirect(base_url() . 'admin/' . $_redirect . "/Form", 'location');
                        $return['status'] = true;
                        $return['message'] = 'Dados salvos com sucesso !';
                        $return['redirect'] = base_url('admin/' . $_redirect . '/Form');
                    } elseif (filter_input(INPUT_POST, '_no_redirect') == "true"){
                        $return['status'] = true;
                        $return['message'] = 'Dados salvos com sucesso !';
                        $return['redirect'] = null;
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
                                $return['id'] = $model->getId();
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
