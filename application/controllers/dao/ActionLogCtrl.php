<?php

require_once APPPATH . "controllers/dao/GenericCtrl.php";
require_once APPPATH . "controllers/dao/PersonCtrl.php";


/**
 * Classe para controle das ações nos Sistema
 * 
 * Ao realizar qualquer ação no sistema, seja ela: "Inclusão", "Edição", "Consulta" e "Exclusão"
 * Deve ser gravado o log da respectiva ação, através dos métodos especifícios criados
 * 
 * @author Rauany Esperandim <rauany@imaxis.com.br>
 * 
 * @property Auth $auth
 * @property CI_Session $session 
 * @property CI_Loader $load
 */
class ActionLogCtrl extends GenericCtrl {

    var $model = "ActionLog";
    var $CMSAPP;
    var $CI;


    
    /**
     * Construtor principal
     * Inicia a classe principal de controle informando o Modelo Atual
     */
    public function __construct() {
        parent::__construct($this->model);
        parent::setConnection($this->model);
        
        // Obter a instância do CodeIgniter
        $this->CI =& get_instance();

    }



    /**
     * Função para retornar as últimas ações realizadas por um usuário
     * 
     * @param Entity\User $user
     * @param type $limit
     * @return Array
     */
    public function getLastActions(Entity\User $user, $limit = 15) {
        $qb = $this->manager->createQueryBuilder();
        $qb->select('a')->from("Entity\\" . $this->model, 'a');
        $qb->innerJoin("a.user", "user");
        $qb->where("user.id = " . $user->getId());
        $qb->add('orderBy', "a.id DESC");
        $qb->setMaxResults($limit);
        $query = $qb->getQuery();
        return $query->getResult();
    }



    /**
     * Método para geração do log de ação de recuperação de senha de acesso ao sistema
     * 
     * @param Entity\User $user
     */
    public function saveRecoverPassword(Entity\User $user) {
        $logAcao = new \Entity\ActionLog();
        $logAcao->setAction('Recuperação');
        $logAcao->setDescription('Recuperação de Senha');
        $logAcao->setDate(date("Y-m-d"));
        $logAcao->setHost($_SERVER['REMOTE_ADDR']);
        $logAcao->setIp(__getRealIP());
        $logAcao->setModel("User");
        $logAcao->setObject(json_encode($user->__toArray()));
        $logAcao->setUser($user);
        $logAcao->setTime(date("H:i:s"));
        $this->save($logAcao);
    }

    

    /**
     * Método para geração do log de ação de definição de senha
     * 
     * @param Entity\User $user
     */
    public function saveSetPasswordEmail(Entity\User $user) {
        $logAcao = new \Entity\ActionLog();
        $logAcao->setAction('Definição de senha');
        $logAcao->setDescription('Definição de senha via link e-mail');
        $logAcao->setDate(date("Y-m-d"));
        $logAcao->setHost($_SERVER['REMOTE_ADDR']);
        $logAcao->setIp(__getRealIP());
        $logAcao->setModel("User");
        $logAcao->setObject(json_encode($user->__toArray()));
        $logAcao->setUser($user);
        $logAcao->setTime(date("H:i:s"));
        $this->save($logAcao);
    }



    /**
     * Método para geração do log de ação de alteração de senha de acesso ao sistema
     * 
     * @param Entity\User $user
     */
    public function saveChangePassword(Entity\User $user) {
        $logAcao = new \Entity\ActionLog();
        $logAcao->setAction('Alteração');
        $logAcao->setDescription('Alteração de Senha');
        $logAcao->setDate(date("Y-m-d"));
        $logAcao->setHost($_SERVER['REMOTE_ADDR']);
        $logAcao->setIp(__getRealIP());
        $logAcao->setModel("User");
        $logAcao->setObject(json_encode($user->__toArray()));
        $logAcao->setUser($user);
        $logAcao->setTime(date("H:i:s"));
        $this->save($logAcao);
    }



    /**
     * Metodo para salvar o log de inclusão de um regitro
     * 
     * @param string $area
     * @param Object $model
     * @param string $description
     */
    public function saveInclude($area, $model, $description = null) {
        __loadCMS("CMSApp");
        __loadCMS("CMSListHtmlRendering");
        __loadCMS("UserCtrl");
        if ($description == null) {
            $description = 'Inclusão de Registro';
            $CMSApp = new CMSApp($area);
            if ($CMSApp->getOptionValue('descriptionLogSave')) {
                $class = "Entity\\" . $area;
                $instance = new $class();
                $reflectionClass = new \ReflectionClass($instance);
                $render = new CMSListHtmlRendering();
                $description = $render->getHtmlRendering($reflectionClass, $model, $CMSApp->getOptionValue('descriptionLogSave'));
            }
        }
        if (isset($this->CI->session->person->user->id)) {
            $userCtrl = new UserCtrl();
            $user = $userCtrl->getObject($this->CI->session->person->user->id);
        } else {
            $user = null;
        }
        $actionLog = new \Entity\ActionLog();
        $actionLog->setAction(Entity\ActionLog::ACTION_INCLUDE);
        $actionLog->setDescription($description);
        $actionLog->setDate(date("Y-m-d"));
        $actionLog->setHost($_SERVER['REMOTE_ADDR']);
        $actionLog->setIp(__getRealIP());
        $actionLog->setModel($area);
        $actionLog->setObject(json_encode($model->__toArray()));
        $actionLog->setUser($user);
        $actionLog->setTime(date("H:i:s"));
        $actionLog->setModelId($model->getId());
        $this->save($actionLog);
    }
    


    /**
     * Metodo para salvar o LOG de inclusão de um registro via API
     * 
     * @param string $area
     * @param Object $model
     * @param Entity\Device $device
     * @param string $description
     */
    public function saveIncludeAPP($area, $model, \Entity\Device $device, $description) {
        $logAcao = new \Entity\ActionLog();
        $logAcao->setAction(Entity\ActionLog::ACTION_INCLUDE);
        $logAcao->setDescription($description);
        $logAcao->setDate(date("Y-m-d"));
        $logAcao->setModelId($model->getId());
        $logAcao->setModel($area);
        $logAcao->setHost("APP");
        $logAcao->setObject(json_encode($model->__toArray()));
        $logAcao->setTime(date("H:i:s"));
        $logAcao->setUser($device->getPerson());
        $logAcao->setTime(date("H:i:s"));
        $logAcao->setModelId($model->getId());
        $this->save($logAcao);
    }



    /**
     * Método para salvar o LOG de edição de um registro
     * Salva o objeto antes dele ser modificado pelo formulário
     * 
     * @param type $area
     * @param type $model
     * @param string $description
     */
    public function saveEdit($area, $model, $description = null) {
        __loadCMS("UserCtrl");
        __loadCMS("CMSApp");
        __loadCMS("CMSFunctions");
        __loadCMS("CMSListHtmlRendering");
        if ($description == null) {
            $description = 'Edição do Registro';
            $CMSApp = new CMSApp($area);
            if ($CMSApp->getOptionValue('descriptionLogEdit')) {
                $class = "Entity\\" . $area;
                $instance = new $class();
                $reflectionClass = new \ReflectionClass($instance);
                $render = new CMSListHtmlRendering();
                $description = $render->getHtmlRendering($reflectionClass, $model, $CMSApp->getOptionValue('descriptionLogEdit'));
            }
        }
        $userCtrl = new UserCtrl();
        $logAcao = new \Entity\ActionLog();
        $logAcao->setAction(Entity\ActionLog::ACTION_UPDATE);
        $logAcao->setDescription($description);
        $logAcao->setDate(date("Y-m-d"));
        $logAcao->setHost($_SERVER['REMOTE_ADDR']);
        $logAcao->setIp(__getRealIP());
        $logAcao->setModel($area);
        $logAcao->setObject(json_encode($model->__toArray()));
        $logAcao->setUser($userCtrl->getObject($this->CI->session->person->user->id));
        $logAcao->setTime(date("H:i:s"));
        $logAcao->setModelId($model->getId());
        $this->save($logAcao);
    }
    


    /**
     * Metodo para salvar o LOG de edição de um regitro<br>
     * Salva o objeto antes dele ser modificado pelo formulário
     * 
     * @param string $area
     * @param Object $model
     * @param Entity\Device $device
     * @param string $description
     */
    public function saveEditAPP($area, $model, \Entity\Device $device, $description) {
        $logAcao = new \Entity\ActionLog();
        $logAcao->setAction(Entity\ActionLog::ACTION_UPDATE);
        $logAcao->setDescription($description);
        $logAcao->setDate(date("Y-m-d"));
        $logAcao->setModelId($model->getId());
        $logAcao->setModel($area);
        $logAcao->setHost("APP");
        $logAcao->setObject(json_encode($model->__toArray()));
        $logAcao->setTime(date("H:i:s"));
        $logAcao->setUser($device->getPerson());
        $logAcao->setTime(date("H:i:s"));
        $logAcao->setModelId($model->getId());        
        $this->save($logAcao);
    }



    /**
     * Metodo para salvar o LOG de exclusão de um regitro
     * Salva o objeto excluído
     * 
     * @param type $area
     * @param type $model
     */
    public function saveDelete($area, $model) {
        __loadCMS("UserCtrl");
        $userCtrl = new UserCtrl();
        $user = $userCtrl->getObject($this->CI->session->person->user->id);
        $logAcao = new \Entity\ActionLog();
        $logAcao->setAction(Entity\ActionLog::ACTION_DELETE);
        $logAcao->setDescription('Exclusão do Registro');
        $logAcao->setDate(date("Y-m-d"));
        $logAcao->setHost($_SERVER['REMOTE_ADDR']);
        $logAcao->setIp(__getRealIP());
        $logAcao->setModel($area);
        $logAcao->setObject(json_encode($model->__toArray()));
        $logAcao->setUser($user);
        $logAcao->setTime(date("H:i:s"));
        $logAcao->setModelId($model->getId());
        $this->save($logAcao);
    }



    /**
     * Metodo para salvar o LOG de exibição de detalhes de um Registro
     * 
     * @param type $area
     * @param type $model
     */
    public function saveDetail($area, $model) {
        __loadCMS("UserCtrl");
        __loadCMS("CMSApp");
        __loadCMS("CMSListHtmlRendering");
        $description = 'Consulta dos detalhes do Registro';
        $CMSApp = new CMSApp($area);
        if ($CMSApp->getOptionValue('descriptionLogDetail')) {
            $class = "Entity\\" . $area;
            $instance = new $class();
            $reflectionClass = new \ReflectionClass($instance);
            $render = new CMSListHtmlRendering();
            $description = $render->getHtmlRendering($reflectionClass, $model, $CMSApp->getOptionValue('descriptionLogDetail'));
        }
        $userCtrl = new UserCtrl();
        $logAcao = new \Entity\ActionLog();
        $logAcao->setAction(Entity\ActionLog::ACTION_DETAIL);
        $logAcao->setDescription($description);
        $logAcao->setDate(date("Y-m-d"));
        $logAcao->setHost($_SERVER['REMOTE_ADDR']);
        $logAcao->setIp(__getRealIP());
        $logAcao->setModel($area);
        $logAcao->setObject(json_encode($model->__toArray()));
        $logAcao->setUser($userCtrl->getObject($this->CI->session->person->user->id));
        $logAcao->setTime(date("H:i:s"));
        $logAcao->setModelId($model->getId());
        $this->save($logAcao);
    }



    /**
     * Metodo para inclusão de Log quando houver edição no registro de dispositivo
     * 
     * @param Entity\Device $device
     * @param boolean $system
     * @param $description
     */
    public function saveEditDevice(Entity\Device $device, $system = false, $description = null) {
        __loadCMS("UserCtrl");
        if ($system) {
            $description = 'Bloqueio de Dispositivo realizado pelo sistema';
        } else {
            if ($description == null) {
                $description = 'Bloqueio ou Desloqueio de Dispositivo realizado pelo sistema';
            }
        }
        $userCtrl = new UserCtrl();
        $logAcao = new \Entity\ActionLog();
        $logAcao->setAction(Entity\ActionLog::ACTION_UPDATE);
        $logAcao->setDescription($description);
        $logAcao->setDate(date("Y-m-d"));
        $logAcao->setHost($_SERVER['REMOTE_ADDR']);
        $logAcao->setIp(__getRealIP());
        $logAcao->setModel('Dispositivo');
        $logAcao->setObject(json_encode($device->__toArray()));
        $logAcao->setUser($userCtrl->getObject($this->CI->session->person->user->id));
        $logAcao->setTime(date("H:i:s"));
        $logAcao->setModelId($device->getId());
        $this->save($logAcao);
    }
    


    /**
     * Metodo para inclusão de Log quando houver a inclusão de um novo dispositivo
     * 
     * @param Entity\Dispositivo $dispositivo
     */
    public function saveIncludeDevice(Entity\Device $device) {
        $logAcao = new \Entity\ActionLog();
        $logAcao->setAction(Entity\ActionLog::ACTION_INCLUDE);
       // $logAcao->setDescription($device->getPerson()->getName().' acaba de realizar login através de um novo Dispositivo ' . strtoupper($device->getOS() == 'AND' ? 'ANDROID' : 'IOS') . ' ( '.$device->getName().' )' );
        $logAcao->setDate(date("Y-m-d"));
        $logAcao->setHost('APP');
        $logAcao->setIp('APP');
        $logAcao->setModel('Device');
        $logAcao->setObject(json_encode($device->__toArray()));
        $logAcao->setUser($device->getPerson());
        $logAcao->setTime(date("H:i:s"));
        $logAcao->setModelId($device->getId());
        $this->save($logAcao);
    }
    


    /**
     * Grava o Log de autorização de dispositivo
     * 
     * @param Entity\Entity\Device
     */
    public function saveAllowDevice(Entity\Device $device) {
        $logAcao = new \Entity\ActionLog();
        $logAcao->setAction('Autorização');
        //$logAcao->setDescription($device->getPerson()->getName().' acaba de autorizar o acesso do Dispositivo ' . strtoupper($device->getOS() == 'AND' ? 'ANDROID' : 'IOS') . ' ( '.$device->getName().' )' );
        $logAcao->setDate(date("Y-m-d"));
        $logAcao->setHost('APP');
        $logAcao->setIp('APP');
        $logAcao->setModel('Dispositivo');
        $logAcao->setObject(json_encode($device->__toArray()));
        $logAcao->setUser($device->getPerson());
        $logAcao->setTime(date("H:i:s"));
        $logAcao->setModelId($device->getId());
        $this->save($logAcao);
    }
    


    /**
     * Metodo para gravar o log de notificacoes excluídas
     * @param type $ids
     */
    public function saveDeleteNotifications($ids) {
        __loadCMS("UserCtrl");
        $userCtrl = new UserCtrl();
        $logAcao = new \Entity\ActionLog();
        $logAcao->setAction(Entity\ActionLog::ACTION_DELETE);
        $logAcao->setDescription("Exclusão de Notificações");
        $logAcao->setDate(date("Y-m-d"));
        $logAcao->setHost($_SERVER['REMOTE_ADDR']);
        $logAcao->setIp(__getRealIP());
        $logAcao->setModel('Notificação');
        $logAcao->setObject(json_encode((array) $ids));
        $logAcao->setUser($userCtrl->getObject($this->CI->session->person->user->id));
        $logAcao->setTime(date("H:i:s"));
        $this->save($logAcao);
    }
}