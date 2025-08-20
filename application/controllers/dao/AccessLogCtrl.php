<?php



require_once APPPATH . "controllers/dao/GenericCtrl.php";
require_once APPPATH . "controllers/util/TripleDES.php";

/**
 * Classe para controle dos acessos ao Sistema
 * 
 * @author Cledson Lodi <cledson@imaxis.com.br>
 */
class AccessLogCtrl extends GenericCtrl {

    var $model = "AccessLog";

    /**
     * Construtor principal
     * Inicia a classe principal de controle informando o Modelo Atual
     */
    public function __construct() {
        parent::__construct($this->model);
        parent::setConnection($this->model);
    }



    /**
     * Método para gravação do acesso ao sistema
     * 
     * @param Entity\User $user
     * @param boolean $isMobile
     */
    public function saveAccess(Entity\User $user, $isMobile) {       
        $logAccess = new Entity\AccessLog();
        $logAccess->setDate(date("Y-m-d"));
        $logAccess->setTime(date("H:i:s"));
        $logAccess->setHost($_SERVER['REMOTE_ADDR']);
        $logAccess->setIp(__getRealIP());
        $logAccess->setUser($user);
        $logAccess->setMobile($isMobile);
        $this->save($logAccess);
    }
    

    

    /**
     * Método para retornar o último acesso de um usario
     * 
     * @param Entity\User $user
     * @return Object
     */
    public function getLastAccess(Entity\User $user) {
        $qb = $this->manager->createQueryBuilder();
        $qb->select('a')->from("Entity\\" . $this->model, 'a');
        $qb->innerJoin("a.user", "user");
        $qb->andWhere("user.id = " . $user->getId());
        $qb->add("orderBy", "a.id DESC");
        $qb->setMaxResults(1);
        $qr = $qb->getQuery();
        return $qr->getSingleResult();
    }
    


    /**
     * Método para gravação do acesso ao sistema através do SITE
     * 
     * @param boolean $mobile
     */
    public function saveAcessSite($mobile = false) {
        $logAccess = new Entity\AccessLog();
        $logAccess->setDate(date("Y-m-d"));
        $logAccess->setTime(date("H:i:s"));
        $logAccess->setHost('SITE');
        $logAccess->setIp(__getRealIP());
        $logAccess->setMobile($mobile);
        $this->save($logAccess);
    }
    


    /**
     * Retorna os últimos acessos ao sistema
     *
     * @param integer $limit
     * @return Array
     */
    public function getUsersAccess( $limit = 10) {
        $qb = $this->manager->createQueryBuilder();
        $qb->select('a')->from("Entity\\" . $this->model, 'a');
        $qb->where("a.user is not null");
        $qb->add('orderBy', "a.date DESC, a.time DESC");
        $qb->setMaxResults($limit);
        $query = $qb->getQuery();
        return $query->getResult();        
    }


    /**
     * Retorna os últimos acessos ao sistema
     *
     * @param integer $limit
     * @return Array
     */
    public function getConsortiumLevel($consortiumId, $limit = 10) {
        $qb = $this->manager->createQueryBuilder();
        $qb->select('a')->from("Entity\\" . $this->model, 'a');
        $qb->innerJoin("a.user", "u");
        $qb->innerJoin("u.userRepresentedAgent", "ura");
        $qb->andWhere("u.level = :level")->setParameter('level', Entity\User::LEVEL_CONSORTIUM);
        $qb->andWhere("ura.representedAgentId = :representedAgentId")->setParameter('representedAgentId', $consortiumId);
        $qb->add('orderBy', "a.date DESC, a.time DESC");
        $qb->setMaxResults($limit);
        $query = $qb->getQuery();
        return $query->getResult();        
    }



    /**
     * Retorna os últimos acessos de determinada entidade
     *
     * @param integer $entityId
     * @param integer $limit
     * @return Array
     */
    public function getEntityAccess($entityId, $limit = 10) {
        $qb = $this->manager->createQueryBuilder();
        $qb->select('a')->from("Entity\\" . $this->model, 'a');
        $qb->innerJoin("a.user", "u");
        $qb->leftJoin("p.entity", "e");
        $qb->where("u.id = ".$entityId);
        $qb->orWhere("e.id = ".$entityId);
        $qb->add('orderBy', "a.date DESC, a.time DESC");
        $qb->setMaxResults($limit);
        $query = $qb->getQuery();
        return $query->getResult();        
    }



    /**
     * Retorna os últimos acessos de determinada instituição
     *
     * @param integer $institutionId
     * @param integer $limit
     * @return Array
     */
    public function getInstitutionAccess($institutionId, $limit = 10) {
        $qb = $this->manager->createQueryBuilder();
        $qb->select('a')->from("Entity\\" . $this->model, 'a');
        $qb->innerJoin("a.user", "u");
        $qb->where("u.id = ".$institutionId);
        $qb->add('orderBy', "a.date DESC, a.time DESC");
        $qb->setMaxResults($limit);
        $query = $qb->getQuery();
        return $query->getResult();        
    }


     /**
     * Retorna os últimos acessos ao sistema
     *
     * @param integer $userId
     * @return Array
     */
    public function getAccessByUser($userId, $dtInit='', $dtEnd='') {
        $qb = $this->manager->createQueryBuilder();
        $qb->select('a')->from("Entity\\" . $this->model, 'a');
        $qb->innerJoin("a.user", "u");
        $qb->where("u.id = ".$userId);
        $qb->andWhere("u.id = :userId")->setParameter('userId', $userId);
        if(!empty($dtInit)){
            $qb->andWhere("a.date >= :dtInit")->setParameter('dtInit', $dtInit);
        }
        if(!empty($dtEnd)){
            $qb->andWhere("a.date <= :dtEnd")->setParameter('dtEnd', $dtEnd);
        }
        $qb->add('orderBy', "a.date DESC, a.time DESC");
       
        $query = $qb->getQuery();
        return $query->getResult();        
    }

}