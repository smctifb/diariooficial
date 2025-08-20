<?php

use Doctrine\ORM\Mapping\Entity;

require_once APPPATH . "controllers/dao/GenericCtrl.php";

/**
 * Classe de controle genérica de listagem
 * 
 * @author Rauany Esperandim <rauany@imaxis.com.br>
 */
class ListingCtrl extends GenericCtrl {

    var $model = "";

    /**
     * Construtor principal da camada de controle
     * Inicia a conexao com a base dados, retornando a tabela (modelo) atual
     * 
     * @param String $model
     * @param boolean $permissionFilter
     */
    public function __construct($model = "", $permissionFilter=true) {
        $doctrine = new Doctrine();
        $this->manager = $doctrine->em;
        $this->model = $model;
        $this->tripleDES = new TripleDES();
        $this->applyFilter = $permissionFilter;
    }


   

    /**
     * Retorna todos os objeto para montagem do GRID de Listagem
     * 
     * @param Array    $fields      Array com os nomes dos campos a serem pesquisados
     * @param Array    $value       Array com os valores a serem comparados
     * @param Boolean  $paged       Se o resultado deve ser paginado
     * @param Integer  $limit       Limite de registros a ser retornado, funciona com $paged = true
     * @param Integer  $offset      Início da listagem, funciona com $paged = true
     * @param String   $order       Ordenação do resultado
     * @return Object
     */
    public function getObjectsForSearchToGrid($fields, $paged = false, $limit = 0, $offset = 0, $order = "x.id DESC", $count = false) {
        $permissionCtrl = new PermissionCtrl();
        __loadCMS("CMSFunctions");
        $functions = new CMSFunctions();
        $qb = $this->manager->createQueryBuilder();
        if ($count) {
            $qb->select('COUNT(x)')->from("Entity\\" . $this->model, 'x');
        } else {
            $qb->select('x')->from("Entity\\" . $this->model, 'x');
        }
        $post = json_decode($_POST['query'], true);
        foreach ($fields as $label => $field) {
            if (isset($field['search']) && $field['search']) {
                if ($field['type'] == "date") {
                    if (isset($post[$label . "_INI"]) && $post[$label . "_INI"] != null) {
                        $qb->andWhere("x." . $label . " >= '" . convertDateBRtoDateSQL($post[$label . "_INI"]) . "'");
                    }
                    if (isset($post[$label . "_END"]) && $post[$label . "_END"] != null) {
                        $qb->andWhere("x." . $label . " <= '" . convertDateBRtoDateSQL($post[$label . "_END"]) . "'");
                    }
                } else if ($field['type'] == "checkbox") {
                    if (isset($post[$label]) && $post[$label] != null) {
                        if ($post[$label] == 'S' || is_true($post[$label])) {
                            $qb->andWhere("x." . $label . " = true");
                        } else if ($post[$label] == 'N' || !is_true($post[$label])) {
                            $qb->andWhere("x." . $label . " = false");
                        }
                    }
                } else if (strtolower($field['type']) == "subselect" || strtolower($field['type']) == "remoteselect") { 
                    if (isset($post[$label]) && $post[$label] != null) { 
                    
                        $qb->innerJoin("x." . $label, $label);
                        $qb->andWhere($label . "." . $field['relationField'] . " = " . $post[$label]);
                    }
                } else if (strtolower($field['type']) == "select") {
                    if (isset($post[$label]) && $post[$label] != null) {  
                    
                        $qb->andWhere("x." . $label . " = '" .$post[$label]."'");
                    }
                    
                }else{
                    if (isset($post[$label]) && $post[$label] != null) {  

                        if(@$field['saveFunction']){
                            $function = $field['saveFunction'];
                            $value = $functions->$function($post[$label]);
                        }else{
                            $value = $post[$label];
                        }

                        $qb->andWhere("UPPER(x." . $label . ") LIKE '%" . strtoupper($value) . "%'");
                    }
                }
            }
        }
        if($this->getFilter()){
            $qb = $permissionCtrl->getHQLPermissionFilter($qb, $this->model);
        }
        if ($paged) {
            if ($limit)
                $qb->setMaxResults($limit);
            if ($offset)
                $qb->setFirstResult($offset);
        }
        if (!$count && $order) {
            $qb->add('orderBy', $order);
        }
        $query = $qb->getQuery();
        if ($count) {
            return $query->getSingleScalarResult();
        } else {
            return $query->getResult();
        }
    }


    /**
     * Retorna os para montagem do GRID de Listagem
     * 
     * @param Array    $fields      Array com os nomes dos campos a serem pesquisados
     * @param Array    $value       Array com os valores a serem comparados
     * @param Boolean  $paged       Se o resultado deve ser paginado
     * @param Integer  $limit       Limite de registros a ser retornado, funciona com $paged = true
     * @param Integer  $offset      Início da listagem, funciona com $paged = true
     * @param String   $order       Ordenação do resultado
     * @return Object
     */
    public function getOfficialLetterForSearchToGrid($fields, $paged = false, $limit = 0, $offset = 0, $order = "x.id DESC", $count = false) { 
        $ci = &get_instance();
        $ci->load->library('session');
        $permissionCtrl = new PermissionCtrl();
        __loadCMS("CMSFunctions");
        $functions = new CMSFunctions();
        $qb = $this->manager->createQueryBuilder();
        if ($count) {
            $qb->select('COUNT(x)')->from("Entity\\" . $this->model, 'x');
        } else {
            $qb->select('x')->from("Entity\\" . $this->model, 'x');
        }

        $qb->innerJoin("x.request", "r");
        $qb->innerJoin("r.priceAgreement", "pa");
        $qb->innerJoin("r.publicAgency", "pu");

        $post = json_decode($_POST['query'], true);

        if($post['type'] != null &&  $post['type'] != "") { 
            if($post['type'] == 'committeds') {
                $qb->andWhere("x.type = '".\Entity\OfficialLetter::TYPE_ITEM_REQUEST_COMMITTED."' OR x.type= '".\Entity\OfficialLetter::TYPE_REQUEST_COMMITTED."'");
            } else {
                $qb->andWhere("x.type = :type")->setParameter('type', $post['type']);
            }
        }

        if($post['priceAgreement'] != null &&  $post['priceAgreement'] != "") { 
            $qb->andWhere("pa.id = :priceAgreementId")->setParameter('priceAgreementId', $post['priceAgreement']);
        }

        if($post['publicAgency'] != null &&  $post['publicAgency'] != "") {
            $qb->andWhere("pu.id = :publicAgencyId")->setParameter('publicAgencyId', $post['publicAgency']);
        }

        if (isset($post['name']) && !empty($post['name'])) {
            $searchTerm = '%' . $post['name'] . '%';
            
            $qb->andWhere(
                $qb->expr()->orX(
                    $qb->expr()->like('x.name', ':searchTerm'),
                    $qb->expr()->like('x.number', ':searchTerm')
                )
            )->setParameter('searchTerm', $searchTerm);
        
            $order = 'x.name ASC';
        }
        if($this->getFilter()){
            $qb = $permissionCtrl->getHQLPermissionFilter($qb, $this->model);
        }
        if ($paged) {
            if ($limit)
                $qb->setMaxResults($limit);
            if ($offset)
                $qb->setFirstResult($offset);
        }
        if (!$count && $order) {
            $qb->add('orderBy', $order);
        }
        $query = $qb->getQuery();
        if ($count) {
            return $query->getSingleScalarResult();
        } else {
            return $query->getResult();
        }
    }


     /**
     * Retorna os para montagem do GRID de Listagem
     * 
     * @param Array    $fields      Array com os nomes dos campos a serem pesquisados
     * @param Array    $value       Array com os valores a serem comparados
     * @param Boolean  $paged       Se o resultado deve ser paginado
     * @param Integer  $limit       Limite de registros a ser retornado, funciona com $paged = true
     * @param Integer  $offset      Início da listagem, funciona com $paged = true
     * @param String   $order       Ordenação do resultado
     * @return Object
     */
    public function getUserForSearchToGrid($fields, $paged = false, $limit = 0, $offset = 0, $order = "x.id DESC", $count = false) {
        $permissionCtrl = new PermissionCtrl();
        __loadCMS("CMSFunctions");
        $functions = new CMSFunctions();
        $ci = &get_instance();
        $ci->load->library('session');
        $qb = $this->manager->createQueryBuilder();
    
        // Se for contagem de resultados
        if ($count) {
            $qb->select('COUNT(x)')->from("Entity\\" . $this->model, 'x');
        } else {
            $qb->select('x')->from("Entity\\" . $this->model, 'x');
        }
    
        // Decodifica o POST
        $post = json_decode($_POST['query'], true);
    
        // Filtro de status
        if($post['person'] != null &&  $post['person'] != "") { 
            $qb->innerJoin("x.person", "p");
            $qb->andWhere("p.name LIKE :person")->setParameter('person', '%'.$post['person'].'%');
        }

        if($post['email'] != null &&  $post['email'] != "") {
            $qb->andWhere("x.email LIKE :email")->setParameter('email', '%'.$post['email'].'%');
        }
        $qb = $permissionCtrl->getHQLPermissionFilter($qb, $this->model);

    
        if ($paged) {
            if ($limit) {
                $qb->setMaxResults($limit);
            }
            if ($offset) {
                $qb->setFirstResult($offset);
            }
        }
    
        if (!$count && $order) {
            $qb->add('orderBy', $order);
        }
    
        $query = $qb->getQuery();
    
        if ($count) {
            return $query->getSingleScalarResult();
        } else {
            return $query->getResult();
        }
    }


    /**
     * Retorna os para montagem do GRID de Listagem
     * 
     * @param Array    $fields      Array com os nomes dos campos a serem pesquisados
     * @param Array    $value       Array com os valores a serem comparados
     * @param Boolean  $paged       Se o resultado deve ser paginado
     * @param Integer  $limit       Limite de registros a ser retornado, funciona com $paged = true
     * @param Integer  $offset      Início da listagem, funciona com $paged = true
     * @param String   $order       Ordenação do resultado
     * @return Object
     */
    public function getItemRequestForSearchToGrid($fields, $paged = false, $limit = 0, $offset = 0, $order = "x.id DESC", $count = false) {
        $ci = &get_instance();
        $ci->load->library('session');
        $permissionCtrl = new PermissionCtrl();
        __loadCMS("CMSFunctions");
        $functions = new CMSFunctions();
        $qb = $this->manager->createQueryBuilder();
        if ($count) {
            $qb->select('COUNT(x)')->from("Entity\\" . $this->model, 'x');
        } else {
            $qb->select('x')->from("Entity\\" . $this->model, 'x');
        }

        $qb->innerJoin("x.request", "r");
        $qb->innerJoin("x.itemPriceAgreement", "ip");
        $qb->innerJoin("ip.item", "i");
        $qb->innerJoin("r.publicAgency", "pu");
 
        $post = json_decode($_POST['query'], true);
        
        if($post['statusToList'] != null &&  $post['statusToList'] != "") { 
            $qb->andWhere("x.status = :status")->setParameter('status', $post['statusToList']);
            $order = 'x.committedIn ASC';
        }

        if($post['item'] != null &&  $post['item'] != "") { 
            $qb->andWhere($qb->expr()->like('i.name', ':itemName'))->setParameter('itemName', '%'.$post['item'].'%');
        }

        if($post['item'] != null &&  $post['item'] != "") { 
            $qb->andWhere($qb->expr()->like('i.name', ':itemName'))->setParameter('itemName', '%'.$post['item'].'%');
        }
       
    
       if (isset($post['publicAgency']) && !empty($post['publicAgency']) != is_null($post['publicAgency'])) {
            $publicAgency = '%' . $post['publicAgency'] . '%';
            
            $qb->andWhere(
                $qb->expr()->orX(
                    $qb->expr()->like('pu.name', ':publicAgency'),
                    $qb->expr()->like('pu.fantasy', ':publicAgency')
                )
            )->setParameter('publicAgency', $publicAgency);
        
          
        }
        if($this->getFilter()){
            $qb = $permissionCtrl->getHQLPermissionFilter($qb, $this->model);
        }
        if ($paged) {
            if ($limit)
                $qb->setMaxResults($limit);
            if ($offset)
                $qb->setFirstResult($offset);
        }
        if (!$count && $order) {
            $qb->add('orderBy', $order);
        }
        $query = $qb->getQuery();
        if ($count) {
            return $query->getSingleScalarResult();
        } else {
            return $query->getResult();
        }
    }


}
?>