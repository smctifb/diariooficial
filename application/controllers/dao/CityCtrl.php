<?php

require_once APPPATH . "controllers/dao/GenericCtrl.php";

/**
 * Classe de controle de "City"
 * 
 * @author Rauany Esperandim <rauany@imaxis.com.br>
 */
class CityCtrl extends GenericCtrl {

    var $model = "City";

    /**
     * Construtor padrão
     * 
     */
    public function __construct() {
        parent::__construct($this->model);
        parent::setConnection($this->model);
    }


   

    /**
     * Busca uma cidade de acordo com o estado se informado 
     * 
     * @param String $name
     * @param String $uf
     *
     * @return Array
     */
    public function searchCity($name, $uf=""){
      $qb = $this->manager->createQueryBuilder();
      $qb->select('c')->from("Entity\\" . $this->model, 'c');
      $qb->where($qb->expr()->like('c.name', ':name'))->setParameter('name', '%'.$name.'%');
      if(!empty($uf)){
        $qb->andWhere("c.uf = :uf")->setParameter('uf', $uf);
      }
      
      $query = $qb->getQuery();
      $result = $query->getResult();
      return $result;
    }  


    /**
     * Busca uma cidade de acordo com a unidade federativa da qual ela pertence 
     * 
     * @param String $uf
     *
     * @return Array
     */
    public function getCitiesByUF($uf=""){
      $qb = $this->manager->createQueryBuilder();
      $qb->select('c')->from("Entity\\" . $this->model, 'c');
      if(!empty($uf)){
        $qb->where("c.uf = :uf")->setParameter('uf', $uf);
      }
      
      $query = $qb->getQuery();
      $result = $query->getResult();
      return $result;
    } 
}