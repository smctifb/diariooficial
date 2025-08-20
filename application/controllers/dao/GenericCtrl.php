<?php

require_once APPPATH . "controllers/dao/PermissionCtrl.php";
require_once APPPATH . "libraries/Doctrine.php";


/**
 * Classe Generica de Controle
 * @author Cledson Lodi <cledson@imaxis.com.br>
 */
class GenericCtrl {

    var $model = "";
    var $manager;
    var $session;
    var $tripleDES;
    var $applyFilter = true;
    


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
        $this->model = str_replace("Entity\\", "", $model);
        $this->tripleDES = new TripleDES();
        $this->applyFilter = $permissionFilter;
    }



    /**
     * Seta a sessão
     *
     * @param Object $session
     */
    public function setSession($session) {
        $this->session = $session;
    }
    
    

    /**
     * Seta o filtro de permissões
     * 
     * @param boolean $active
     */
    public function setFilter($active){
        $this->applyFilter = $active;
    }
    
    

    /**
     * Retorna o filtro de permissões 
     * 
     * @return boolean 
     */    
    public function getFilter(){
        return $this->applyFilter;
    }



    /**
     * Seta a conexão para o modelo especificado
     * 
     * @param String $model
     *
     * @return void
     */
    public function setConnection($model = "") {
        $doctrine = new Doctrine();
        $this->connection = $doctrine->em;
        $this->model = $model;
    }



    /**
     * Retorna o objeto através do identificador
     * 
     * @param Integer  $objectId
     * @return Object
     */
    public function getObject($objectId) {
        return $this->manager->find("Entity\\" . $this->model, $objectId);
    }



    /**
     * Retorna o objeto através do identificador para a area de detalhes
     * Implementado para corrigir possíves permissões no acesso de objetos
     * 
     * @param Integer  $objectId
     * @return Object
     */
    public function getObjectFromCMS($objectId) {
        $permissionCtrl = new PermissionCtrl();
        $qb = $this->manager->createQueryBuilder();
        $qb->select('x')->from("Entity\\" . $this->model, 'x');
        $qb->where("x.id = " . $objectId);
        if($this->getFilter()){
            $qb = $permissionCtrl->getHQLPermissionFilter($qb, $this->model);
        }
        $qb->setMaxResults(1);
        $qr = $qb->getQuery();
        $result = $qr->getResult();
        return (count($result) > 0) ? $result[0] : null;
    }



    /**
     * Salva o objeto na base de dados
     *
     * @param Object $object
     * @param boolean $persist
     */
    public function save($object, $persist = false) {
        if ($persist) {
            $object = $this->manager->persist($object);
        } else {
            $object = $this->manager->merge($object);
        }
        $this->manager->flush();
        return $object;
    }



    /**
     * Remove o objeto na base de dados
     * 
     * @param Object $object
     */
    public function delete($object) {
        $this->manager->remove($object);
        $this->manager->flush();
    }



    /**
     * Retorna o valor do último identificador gravado
     *
     * @return Integer
     */
    public function getLastId() {
        $qr = $this->manager->createQuery("SELECT x FROM Entity\\" . $this->model . " x ORDER BY x.id DESC")->setMaxResults(1);
        $result = $qr->getResult();
        return (count($result) > 0) ? $result[0]->getId() : 0;
    }



    /**
     * Retorna o último objeto gravado
     *
     * @return Object
     */
    public function getLastObject() {
        $qr = $this->manager->createQuery("SELECT x FROM Entity\\" . $this->model . " x ORDER BY x.id DESC")->setMaxResults(1);
        $result = $qr->getResult();
        return (count($result) > 0) ? $result[0] : null;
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
                } else if ($field['type'] == "subselect" || $field['type'] == "remoteselect") {
                    if (isset($post[$label]) && $post[$label] != null) {
                        $qb->innerJoin("x." . $label, $label);
                        $qb->andWhere($label . "." . $field['relationField'] . " = " . $post[$label]);
                    }
                } else {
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
     * Retorna o(s) objeto(s) através do campo informado
     * 
     * @param String   $field       Nome do campo a ser pesquisado
     * @param Object   $value       Valor a ser comparado
     * @param Boolean  $paged       Se o resultado deve ser paginado
     * @param Integer  $limit       Limite de registros a ser retornado, funciona com $paged = true
     * @param Integer  $offset      Início da listagem, funciona com $paged = true
     * @param String   $order       Ordenação do resultado
     * @return Object|Array
     */
    public function getObjectByField($field, $value, $paged = false, $limit = 0, $offset = 0, $order = 0, $count = false) {
        if (strpos($field, '.')) {
            $field = explode(".", $field);
            $qb = $this->manager->createQueryBuilder();
            if ($count) {
                $qb->select('COUNT(x)')->from("Entity\\" . $this->model, 'x');
            } else {
                $qb->select('x')->from("Entity\\" . $this->model, 'x');
            }
            $qb->innerJoin("x." . $field[0], $field[0]);
            $qb->where($field[0] . "." . $field[1] . " = " . $value);
        } else {
            $qb = $this->manager->createQueryBuilder();
            if ($count) {
                $qb->select('COUNT(x)')->from("Entity\\" . $this->model, 'x');
            } else {
                $qb->select('x')->from("Entity\\" . $this->model, 'x');
            }
            $qb->where("x.$field = '$value'");
        }
        if($this->getFilter()){
            $permissionCtrl = new PermissionCtrl();
            $qb = $permissionCtrl->getHQLPermissionFilter($qb, $this->model);
        }
        if ($paged) {
            if ($limit)
                $qb->limit($limit);
            if ($offset)
                $qb->offset($offset);
        }
        if ($order) {
            $qb->orderBy($order);
        }

        $query = $qb->getQuery();
        if ($count) {
            return $query->getSingleScalarResult();
        } else {
            return $query->getResult();
        }
    }



    /**
     * Retorna todos os objetos
     * 
     * @param Boolean  $paged       Se o resultado deve ser paginado
     * @param Integer  $limit       Limite de registros a ser retornado, funciona com $paged = true
     * @param Integer  $offset      Início da listagem, funciona com $paged = true
     * @param String   $order       Ordenação do resultado
     * @param Boolean  $count       Se deve retornar a quantidade de registros
     * 
     * @return Object|Array
     */
    public function getAllObjectsCMS($paged = false, $limit = 0, $offset = 0, $order = "x.id DESC", $count = false) {
        $qb = $this->manager->createQueryBuilder();
        if ($count) {
            $qb->select('COUNT(x)')
                    ->from("Entity\\" . $this->model, 'x');
        } else {
            $qb->select('x')
                    ->from("Entity\\" . $this->model, 'x');
        }
        if($this->getFilter()){
            $permissionCtrl = new PermissionCtrl();
            $qb = $permissionCtrl->getHQLPermissionFilter($qb, $this->model);
        }
        if ($paged) {
            if ($limit)
                $qb->setMaxResults($limit);
            if ($offset)
                $qb->setFirstResult($offset);
        }
        if ($order) {
            $qb->add('orderBy', (strpos($order, "x.") !== false ? $order : "x.".$order));
        }
        $query = $qb->getQuery();
        if ($count) {
            return $query->getSingleScalarResult();
        } else {
            return $query->getResult();
        }
    }

    /**
     * Retorna todos os objetos
     * 
     * @param Boolean  $paged       Se o resultado deve ser paginado
     * @param Integer  $limit       Limite de registros a ser retornado, funciona com $paged = true
     * @param Integer  $offset      Início da listagem, funciona com $paged = true
     * @param String   $order       Ordenação do resultado
     * @return Object|Array
     */
    public function getAllObjects($paged = false, $limit = 0, $offset = 0, $order = "x.id DESC", $count = false) {
        $qb = $this->manager->createQueryBuilder();
        if ($count) {
            $qb->select('COUNT(x)')
                    ->from("Entity\\" . $this->model, 'x');
        } else {
            $qb->select('x')
                    ->from("Entity\\" . $this->model, 'x');
        }
     
        if ($paged) {
            if ($limit)
                $qb->setMaxResults($limit);
            if ($offset)
                $qb->setFirstResult($offset);
        }
        if ($order) {
            $qb->add('orderBy', (strpos($order, "x.") !== false ? $order : "x.".$order));
        }
        $query = $qb->getQuery();
        if ($count) {
            return $query->getSingleScalarResult();
        } else {
            return $query->getResult();
        }
    }



    /**
     * Metodo para retorno dos resultados do campo remoteselect
     * 
     * @param Object $fields
     * @param Object $value
     * @return Array
     */
    public function handleRelationData($fields, $value) {
        $permissionCtrl = new PermissionCtrl();
        $qb = $this->manager->createQueryBuilder();
        $qb->select('x')
                ->from("Entity\\" . $this->model, 'x');
        if($this->getFilter()){
            $qb = $permissionCtrl->getHQLPermissionFilter($qb, $this->model);
        }

        $like = '';
        $i = 1;
        foreach ($fields as $field) {
            if (trim($field) != null && trim($field) != '') {
                $like .= 'UPPER(x.' . trim($field) . ') LIKE :field ';
                if ($i < count($fields)) {
                    $like .= ' OR ';
                }
                $i++;
            }
        }
        $qb->andWhere($like);
        $qb->setParameter('field', '%' . strtoupper(trim($value)) . '%');
        $query = $qb->getQuery();
        return $query->getResult();
    }



    /**
     * Retorna a referência do objeto já gravado na base de dados
     * 
     * @param Integer  $objectId
     * @return Object
     */
    public function getReference($objectId) {
        return $this->manager->getReference("Entity\\" . $this->model, $objectId);
    }



    /**
     * Função para exibir a imagem do registro indicado de acordo com o prefixo fornecido
     *
     * @param Object $object	 Objeto a ser verificado
     * @param string $prefix     Prefixo usado na imagem
     * @return String
     */
    public function showImage($object, $prefix) {
        __loadCMS("CMSApp");
        $CMSApp = new CMSApp($this->model);

        $url = "uploads/" . $CMSApp->getUploadFolder();
        $image = $url . "/" . $object->getId() . "/" . $object->getImagem();

        if ($prefix != null && $prefix != "") {
            if (file_exists($url . "/" . $object->getId() . "/" . $prefix . '.jpg')) {
                $time = filemtime($url . "/" . $object->getId() . "/" . $prefix . '.jpg');
                $image = $url . "/" . $object->getId() . "/" . $prefix . '.jpg';
            }
            if (file_exists($url . "/" . $object->getId() . "/" . $prefix . '.jpeg')) {
                if (filemtime($url . "/" . $object->getId() . "/" . $prefix . '.jpeg') > $time) {
                    $image = $url . "/" . $object->getId() . "/" . $prefix . '.jpeg';
                }
            }
            if (file_exists($url . "/" . $object->getId() . "/" . $prefix . '.png')) {
                if (filemtime($url . "/" . $object->getId() . "/" . $prefix . '.png') > $time) {
                    $image = $url . "/" . $object->getId() . "/" . $prefix . '.png';
                }
            }
            $image = base_url($image);
        } else {
            $image = base_url($image);
        }
        return $image;
    }
    


    /**
     * Função para verificar se a imagem do registro existe conforme o prefixo fornecido
     * 
     * @param Object $object
     * @param string $prefix
     * @return boolean
     */
    public function existsImage($object, $prefix) {
        __loadCMS("CMSApp");
        $CMSApp = new CMSApp($this->model);
        $url = "uploads/" . $CMSApp->getUploadFolder(); 
        if (file_exists($url . "/" . $object->getId() . "/" . $prefix . '.jpg')) {
            return true;
        }
        if (file_exists($url . "/" . $object->getId() . "/" . $prefix . '.jpeg')) {
            return true;
        }
        if (file_exists($url . "/" . $object->getId() . "/" . $prefix . '.png')) {
            return true;
        }
        return false;
    }
}
?>