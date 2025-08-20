<?php

require_once APPPATH . "controllers/dao/GenericCtrl.php";

/**
 * Classe de controle de "Perfis"
 * 
 * @author Cledson Lodi <cledson@imaxis.com.br>
 */
class ProfileCtrl extends GenericCtrl {

    var $model = "Profile";


    /**
     * Construtor padrão
     */
    public function __construct() {
        parent::__construct($this->model);
        parent::setConnection($this->model);
    }



    /**
     * Retorna o Perfil de acordo com o nível informado
     *
     * @param string $level
     * @return Entity\Profile
     */
    public function getProfileFromLevel($level) {
        $qb = $this->manager->createQueryBuilder();
        $qb->select('p')
            ->from("Entity\\" . $this->model, 'p')
            ->where("p.level = :level")->setParameter('level', 'Entity\\'.$level)
            ->add('orderBy', "p.id DESC")
            ->setMaxResults(1);
        $query = $qb->getQuery();
        $result = $query->getResult();
        return count($result) > 0 ? $result[0] : null;
    }
}
