<?php

defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Classe de Tratamento da Área Administrativa
 * 
 * @author Cledson Lodi cledson@imaxis.com.br>
 * @property Auth $auth
 * @property CI_Session $session
 */
class Admin extends CI_Controller {

    private $_local;
    private $_md;
    private $_id;
    private $_subMode = '';
    private $_searchParams = array();

    /**
     * Construtor padrão
     * 
     */
    public function __construct() {
        parent::__construct();
        $this->load->library('auth');
    }



    /**
     * Método de gerenciamento de requisição de acesso a áreas internas do painel administrativo<br>
     * Exibe a tela padrão de login caso não esteja logado.<br>
     * Se o usuário estiver logado abre o DASHBOARD ou a tela repassada
     * 
     * @param string $_local
     * @param string $md
     * @param integer $id  
     */
    public function index($_local = null, $md = null, $id = null) { 

        if ($id == 'null') {
            $id = null;
        }
        $_redirect = false;

        
        if ($this->auth->validSession()) {
            $date = new DateTime();
            __loadCMS("PermissionCtrl");
            __loadCMS("GenericCtrl");
            __loadCMS("ActionLogCtrl");
            __loadCMS("AccessLogCtrl");
            $permissionCtrl = new PermissionCtrl();
            $dao = new GenericCtrl('User');
            $actionLogCtrl = new ActionLogCtrl();
            $accessLogCtrl = new AccessLogCtrl();
            $user = $dao->getObject($this->session->person->user->id);
            $lastActions = $actionLogCtrl->getLastActions($user, 20);
            $lastAccess = $accessLogCtrl->getLastAccess($user);
            $devices = null;
            $allowsNotifications = false;
            $numNewNotifications = 0;
            $newNotifications = [];
            $viewedNotifications = [];

            if ($permissionCtrl->getPermissionArea("Notification", \Entity\Permission::PERMISSION_CONSULT)) {
                __loadCMS("NotificationCtrl");
                $allowsNotifications = true;
                $notificationCtrl = new NotificationCtrl();
/*
                $newNotifications = $notificationCtrl->getNotificationsOfAgent($user->getUserRepresentedAgent()->getRepresentedAgentId(), $user->getUserRepresentedAgent()->getType(), false, 20);
                $viewedNotifications = $notificationCtrl->getNotificationsOfAgent($user->getUserRepresentedAgent()->getRepresentedAgentId(), $user->getUserRepresentedAgent()->getType(), true, 20);
                $numNewNotifications = $notificationCtrl->getTotalNotificationsNotDisplayed($user->getUserRepresentedAgent()->getRepresentedAgentId(), $user->getUserRepresentedAgent()->getType());
                if($numNewNotifications > 0){
                    //Verifica se usuário esta visualizando ou editando um registro que originou uma notificação
                    if(($md == 'Detail' || $md == 'Form') && $id != null){
                        
                        $notificationsViewing = $notificationCtrl->setReadNotification(
                            $user->getUserRepresentedAgent()->getRepresentedAgentId(), 
                            $user->getUserRepresentedAgent()->getType(), 
                            $_local,
                            $id);

                        $numNewNotifications  = $numNewNotifications - $notificationsViewing;
                    }
                }
*/
               
               
            }
           
            $info = array(
                "timestamp" => $date->getTimestamp(),
                "user" => $user,
                "lastAccess" => $lastAccess,
                "devices" => $devices,
                "lastActions" => $lastActions,
                "allowsNotifications" => $allowsNotifications,
                "numNewNotifications" => ($numNewNotifications>99)?'99+':$numNewNotifications, 
                "newNotifications" => $newNotifications,
                "viewedNotifications" => $viewedNotifications,
                "_redirect" => $_redirect,
            );
            $this->session->timestamp = $info['timestamp'];
            if ($_local != null && $_local != 'Init' && $_local != 'Support' && $_local != 'Faq' && $_local != 'Quantitative' && $_local != 'RequestGuide') { 
                if ($this->auth->validArea($_local)) {
                    if ($md == 'List') { 
                        if ($permissionCtrl->getPermissionArea($_local, \Entity\Permission::PERMISSION_CONSULT)) {
                            $info += ["_local" => $_local];
                            $info += ["md" => 'List'];
                            $info += ["subMode" => $this->_subMode];
                            $info += ["searchParams" => $this->_searchParams];
                            $this->load->view('admin/index', $info);
                        } else {
                            $this->load->helper('url');
                            redirect(base_url('admin/Init'), 'location');
                        }
                    } else if ($md == 'Form') { 
                        $info += ["_local" => $_local];
                        $info += ["md" => $md];
                        $info += ["id" => $id];
                        if ((is_numeric($id) && $permissionCtrl->getPermissionArea($_local, \Entity\Permission::PERMISSION_UPDATE)) ||
                            ($id == null && $permissionCtrl->getPermissionArea($_local, \Entity\Permission::PERMISSION_INSERT))){
                            $this->load->view('admin/index', $info); 
                        } else {
                            $this->load->helper('url');
                            redirect(base_url('admin/Init'), 'location');
                        }
                    }else if ($md == 'Crop') {
                        $info += ["_local" => $_local];
                        $info += ["md" => $md];
                        $info += ["id" => $id];
                        if ($id != null && is_numeric($id) && ($permissionCtrl->getPermissionArea($_local, "Edit") || $permissionCtrl->getPermissionArea($_local, \Entity\Permission::PERMISSION_INSERT))) {
                            $this->load->view('admin/index', $info);
                        } else {
                            $this->load->helper('url');
                            redirect(base_url('admin/Init'), 'location');
                        }
                    } else if ($md == 'Report') {
                        if ($permissionCtrl->getPermissionArea($_local, \Entity\Permission::PERMISSION_GENERATE)) {
                            $info += ["_local" => $_local];
                            $info += ["md" => 'Report'];
                            $this->load->view('admin/index', $info);
                        } else {
                            $this->load->helper('url');
                            redirect(base_url('admin/Init'), 'location');
                        }
                    } else if ($md == 'Profile') { 
                        $info += ["_local" => $_local];
                        $info += ["md" => 'Profile'];
                        $this->load->view('admin/index', $info);
                    } else if ($md == 'Config') {
                        $info += ["_local" => $_local];
                        $info += ["md" => 'Config'];
                        $info += ["id" => $id];
                        $this->load->view('admin/index', $info);
                    } else if ($md == 'Detail') {
                        if ($id != null && is_numeric($id) && $permissionCtrl->getPermissionArea($_local, \Entity\Permission::PERMISSION_CONSULT)) {
                            $info += ["_local" => $_local];
                            $info += ["md" => 'Detail'];
                            $info += ["id" => $id];
                            $this->load->view('admin/index', $info);
                        } else {
                            $this->load->helper('url');
                            redirect(base_url('admin/Init'), 'location');
                        }
                    } else {
                        $this->load->helper('url');
                        redirect(base_url('admin/Init'), 'location');
                    }
                } else { 
                    show_404();
                }
            } else if ($_local != null && $_local == 'Support') {
                $info += ["_local" => 'Support'];
                $this->load->view('admin/index', $info);
            } else if ($_local != null && $_local == 'Faq') {
                $info += ["_local" => 'Faq'];
                $this->load->view('admin/index', $info);
            } else if ($_local != null && $_local == 'Quantitative'){ 
                $info += ["_local" => 'Quantitative'];
                $info += ["md" => $md];
                $info += ["id" => $id];
                //$info += ["md" => 'List'];
                $this->load->view('admin/index', $info);
            } else if ($_local != null && $_local == 'RequestGuide'){ 
                $info += ["_local" => 'RequestGuide'];
                $info += ["md" => $md];
                $info += ["id" => $id];
                //$info += ["md" => 'List'];
                $this->load->view('admin/index', $info);
            } else{
                $info += ["_local" => 'Init'];
                $this->load->view('admin/index', $info);
            }
        } else {
            $this->session->sess_destroy();
            show_error("Você deve fazer login para acessar essa área!", 403, "Acesso Negado");
        }
    }



    /**
     * Método de gerenciamento de requisição de listagem com uma busca via url 
     * 
     * @param string $_local
     */
    public function search($_local){
        $this->_local = $_local;
        $this->_md = 'List';
        $this->_subMode = 'Search';
        $filters = array_fill_keys(array_keys($_GET), FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $this->_searchParams = filter_input_array(INPUT_GET, $filters);
        $this->index($this->_local, $this->_md);
    }


    
    /**
     * Função para exclusão dos dados no banco de dados
     * 
     * @param string $_local
     * @param integer $id
     */
    public function delete($_local, $id) {
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            if ($this->auth->validSession()) {
                __loadCMS("GenericCtrl");
                __loadCMS("ActionLogCtrl");
                try {
                    $daoCtrl = new GenericCtrl($_local);
                    $model = $daoCtrl->getObject($id);
                    $daoCtrl->delete($model);
                    $actionLogCtrl = new ActionLogCtrl();
                    $actionLogCtrl->saveDelete($_local, $model);
                    $return = array("status" => true);
                } catch (Exception $exc) {

                    if ($exc instanceof \Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException) {

                        $entityName = $this->extractRelatedEntity($exc->getMessage());
                        
                        if ($entityName !== null) {
                            // Informe ao usuário sobre a entidade vinculada
                            $return = array(
                                "status" => false,
                                "error" => array(
                                    "message" => "Não é possível excluir este registro, pois está vinculado a um registro em: {$entityName}.",
                                    "parameter_name" => "delete",
                                    "type" => "system"
                                )
                            );
                        } else {
                            // Se não foi possível identificar a entidade vinculada, gerar uma mensagem padrão
                            $return = array(
                                "status" => false,
                                "error" => array(
                                    "message" => "Não foi possível identificar a entidade vinculada ao registro.",
                                    "parameter_name" => "delete",
                                    "type" => "system"
                                )
                            );
                        }
                    } else {
                        $return = array(
                            "status" => false,
                            "error" => array(
                                "message" => $exc->getMessage(),
                                "parameter_name" => "delete",
                                "type" => "system"
                            )
                        );
                    }
                }
                echo json_encode($return);
            }
        }
    }


        
    /**
     * Função para exclusão dos dados no banco de dados
     * 
     * @param string $_local
     * @param integer $id
     */
    public function cancel($_local, $id) {
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            if ($this->auth->validSession()) {
                __loadCMS("GenericCtrl");
                __loadCMS("ActionLogCtrl");
                try {
                    $daoCtrl = new GenericCtrl($_local);
                    $model = $daoCtrl->getObject($id);
                    if($_local == "Document"){
                        if($model->getStatus() == "RN"){
                            $daoCtrl->delete($model);
                            $return = array("status" => true);
                            $actionLogCtrl = new ActionLogCtrl();
                            $actionLogCtrl->saveDelete($_local, $model);
                            $return = array("status" => true);
                        } else {
                            $statusDesc = "";
                            switch($model->getStatus()){
                                case "AH" : $statusDesc = "está aguardando homologação"; break;
                                case "AP" : $statusDesc = "está aguardando publicação"; break;
                                case "PB" : $statusDesc = "já foi publicado"; break;
                            }
                            $return = array("status" => false, "error" => array("message" => "O documento " . $statusDesc . " e não pode ser cancelado."));
                        } 
                    } else {
                        $daoCtrl->delete($model);
                        $return = array("status" => true);
                        $actionLogCtrl = new ActionLogCtrl();
                        $actionLogCtrl->saveDelete($_local, $model);
                        $return = array("status" => true);
                    }

                } catch (Exception $exc) {

                    if ($exc instanceof \Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException) {

                        $entityName = $this->extractRelatedEntity($exc->getMessage());
                        
                        if ($entityName !== null) {
                            // Informe ao usuário sobre a entidade vinculada
                            $return = array(
                                "status" => false,
                                "error" => array(
                                    "message" => "Não é possível excluir este registro, pois está vinculado a um registro em: {$entityName}.",
                                    "parameter_name" => "delete",
                                    "type" => "system"
                                )
                            );
                        } else {
                            // Se não foi possível identificar a entidade vinculada, gerar uma mensagem padrão
                            $return = array(
                                "status" => false,
                                "error" => array(
                                    "message" => "Não foi possível identificar a entidade vinculada ao registro.",
                                    "parameter_name" => "delete",
                                    "type" => "system"
                                )
                            );
                        }
                    } else {
                        $return = array(
                            "status" => false,
                            "error" => array(
                                "message" => $exc->getMessage(),
                                "parameter_name" => "delete",
                                "type" => "system"
                            )
                        );
                    }
                }
                echo json_encode($return);
            }
        }
    }



    /**
     * Método para tentar extrair da mensagem de exceção a entidade vinculada ques esta causando a restrição 
     * 
     *
     * @return void
     */
    private function extractRelatedEntity($errorMessage) {
        __loadCMS("CMSFunctions");
        $functions = new CMSFunctions();
        // Encontrar o padrão na mensagem de erro para extrair o nome da tabela após o nome do banco de dados
        $pattern = "/\(`\w+`\.`(\w+)`,/";
        preg_match($pattern, $errorMessage, $matches);
        return isset($matches[1]) ? $functions->getFriendlyTableName(trim($matches[1], "'")) : null;
    }
        
        

    /**
     * Exibe a tela padrão de erro 404
     *
     * @return void
     */
    public function error404() {
        show_404();
    }


    /**
     * Função para exclusão dos dados no banco de dados
     * 
     * @param string $_local
     * @param integer $id
     */
    public function exportFormData($_local, $id) {
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            if ($this->auth->validSession()) {
                __loadCMS("GenericCtrl");
                __loadCMS("ActionLogCtrl");
                try {
                    $daoCtrl = new GenericCtrl($_local);
                    $model = $daoCtrl->getObject($id);
                    $daoCtrl->delete($model);
                    $actionLogCtrl = new ActionLogCtrl();
                    $actionLogCtrl->saveDelete($_local, $model);
                    $return = array("status" => true);
                } catch (Exception $exc) {

                    if ($exc instanceof \Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException) {

                        $entityName = $this->extractRelatedEntity($exc->getMessage());
                        
                        if ($entityName !== null) {
                            // Informe ao usuário sobre a entidade vinculada
                            $return = array(
                                "status" => false,
                                "error" => array(
                                    "message" => "Não é possível excluir este registro, pois está vinculado a um registro em: {$entityName}.",
                                    "parameter_name" => "delete",
                                    "type" => "system"
                                )
                            );
                        } else {
                            // Se não foi possível identificar a entidade vinculada, gerar uma mensagem padrão
                            $return = array(
                                "status" => false,
                                "error" => array(
                                    "message" => "Não foi possível identificar a entidade vinculada ao registro.",
                                    "parameter_name" => "delete",
                                    "type" => "system"
                                )
                            );
                        }
                    } else {
                        $return = array(
                            "status" => false,
                            "error" => array(
                                "message" => $exc->getMessage(),
                                "parameter_name" => "delete",
                                "type" => "system"
                            )
                        );
                    }
                }
                echo json_encode($return);
            }
        }
    }
}