<?php

require_once APPPATH . "controllers/dao/GenericCtrl.php";

/**
 * Classe para controle das permissões de acesso
 *  
 * @property Doctrine\DBAL\Connection $connection 
 * 
 * @author Cledson Lodi <cledson@imaxis.com.br>
 * 
 */
class PermissionCtrl extends GenericCtrl {

    var $permissions;
    var $model = 'Permission';


    /**
     * Construtor principal - padrão
     *
     * @param array $arrayPermissions
     * @param boolean $form
     */
    public function __construct($arrayPermissions = array(), $form = false) {
        parent::__construct($this->model);
        parent::setConnection($this->model);
        if ($form) {
            $this->permissions = $arrayPermissions;
        } else {
            $this->permissions = isset($_SESSION['permissions']) ? unserialize($_SESSION['permissions']) : [];
        }
    }



    /**
     * Verifica se existe alguma permissão para os setores de determinada área
     * 
     * @param Object $areas
     * @return boolean
     */
    public function getPermissionAreas($areas, $report = false) {
        foreach ($this->permissions as $fieldName => $permission) {
            foreach ($areas as $subMenu => $value) {           
                if ($permission->getArea() == $subMenu && ($value['mode'] == 'Report' && $report == true)) {
                    return true;
                } else if ($permission->getArea() == $subMenu && ($value['mode'] != 'Report' && $report == false)) {
                    return true;
                }
            }
        }
        return false;
    }



    /**
     * Verifica se existe a permissão para determinado local e ação
     * 
     * @param type $area
     * @param type $action
     * @return boolean
     */
    public function getPermissionArea($area, $action) {
        $status = false;
        if ($this->permissions != null) {
            foreach ($this->permissions as $permission) {
                if ($permission->getArea() == $area) {
                    if ($permission->getAction() == $action) {
                        $status = true;
                    }
                }
            }
        }
        return $status;
    }

    /**
     * Verifica se existe a permissão para determinado local e ação
     * 
     * @param array $permissions
     * @param String $action
     * @return boolean
     */
    function hasPermissionForArea($permissions, $area) {
        $hasPermission = false;
        foreach ($permissions as $permission) { 
            if ($permission['area'] === $area) {
                $hasPermission = true;
            }
        }
        return $hasPermission;
    }


    /**
     * Verifica se existe ao menos uma 'area' e 'action' correspondente no array de permissões.
     *
     * @param array $permissions 
     * @param String $area 
     * @param String $action 
     * 
     * @return bool true se a área e a ação existirem, False caso contrário.
     */
    function hasPermissionForAreaAndAction($permissions, $area, $action) {
        $hasPermission = false;
        foreach ($permissions as $permission) {
            if ($permission['area'] === $area && $permission['action'] === $action) {
                $hasPermission = true;
            }
        }
        return  $hasPermission;
    }


    /**
     * Retorna as permissões de acordo com o perfil
     *
     * @param int $profileId
     * 
     * @return ArrayCollection|Permission[]
     */
    public function getPermissionsFromProfile($profileId) {
        $qb = $this->manager->createQueryBuilder(); //Permission
        $qb->select('p')
            ->from("Entity\\" . $this->model, 'p') 
            ->where("p.profileId = :profileId")->setParameter('profileId', $profileId);

        $query = $qb->getQuery();
        $result = $query->getResult();
        return $result;    

    }



    /**
     * Remove todas as permissões vinculadas a um perfil (profile)
     * 
     * @param Integer $profileId
     */
    public function deleteAllPermissionsFromProfile($profileId) {
        $query = $this->connection->createQuery('DELETE Entity\\Permission p WHERE p.profileId = :prfId')->setParameter("prfId", $profileId);
        $query->execute();
    }


     /**
     * Remove todas as permissões vinculadas a um usuário 
     * 
     * @param Integer $userId
     */
    public function deleteAllPermissionsFromUser($userId) {
        $query = $this->connection->createQuery('DELETE Entity\\UserPermission up WHERE up.userId = :userId')->setParameter("userId", $userId);
        $query->execute();
    }



    /**
     * Método que implementa os filtros automáticos (restrição de acesso) para a área informada<br>
     * Permissões aplicadas de acordo com as configurações do arquivo ".yaml"
     * 
     * @param QueryBuilder $queryBuilder
     * @param String $local
     * @return QueryBuilder
     */
    public function getHQLPermissionFilter($queryBuilder, $area) {
        __loadCMS("CMSApp");
        $this->model = $area;
        parent::setConnection($this->model);
        $this->permissions = isset($_SESSION['permissions']) ? unserialize($_SESSION['permissions']) : [];
        $CMSApp = new CMSApp($area);
        $alias = array("a", "b", "c", "d", "e", "f");
        $i = 0;
        if ($CMSApp->getOptionValue("permissions") != null) {
            foreach ($CMSApp->getOptionValue("permissions") as $permission) {
                if ($permission['localField'] != null) {
                    if ($_SESSION['level'] != null && $permission['level'] == $_SESSION['level']) {
                        if (strpos(strtoupper($permission['localField']), strtoupper("."))) {
                            if (substr_count($permission['localField'], '.') == 1) {
                                $localField = explode(".", $permission['localField']);
                                $queryBuilder->innerJoin('x.' . $localField[0], $alias[$i]);
                                $queryBuilder->andWhere($alias[$i] . "." . $localField[1] . " = " . $_SESSION[$permission['sessionVar']]);
                            } else if (substr_count($permission['localField'], '.') > 1) {
                                $relations = explode(".", $permission['localField']);
                                for ($j = 0; $j < (count($relations) - 1); $j++) {
                                    if ($j == 0) {
                                        $queryBuilder->innerJoin('x.' . $relations[$j], $alias[$j]);
                                    } else {
                                        $queryBuilder->innerJoin($alias[$j - 1] . '.' . $relations[$j], $alias[$j]);
                                    }
                                }
                                $queryBuilder->andWhere($alias[$j - 1] . "." . $relations[count($relations) - 1] . " = " . $_SESSION[$permission['sessionVar']]);
                            } else {
                                $queryBuilder->andWhere("x." . $permission['localField'] . " = " . $_SESSION[$permission['sessionVar']]);
                            }
                        }
                    }
                }
                $i++;
            }
        }
        return $queryBuilder;
    }
}