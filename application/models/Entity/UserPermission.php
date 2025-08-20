<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="users_permissions")
 * @author Rauany Esperandim
 */

class UserPermission {

    /**
     * @Id 
     * @Column(type="integer", name="id") 
     * @GeneratedValue
     */
    private $id;

    /**
     * @Column(type="string", length=40, name="area")
     */
    private $area;

     /**
     * @Column(type="string", length=40, name="action")
     */
    private $action;

    /**
     * 
     * @Column(type="integer", name="users_id") 
     * 
    **/
    private $userId;

    /**
     * @OneToOne(targetEntity="User",  inversedBy="userPermissions")
     * @JoinColumn(name="users_id", referencedColumnName="id")
     */
    private $user;

    
    public function setId($id){
        $this->id = $id;
    }

    public function getId() {
        return $this->id;
    }

    public function setArea($area){
        $this->area = $area;
    }

    public function getArea() {
        return $this->area;
    }

    public function setAction($action){
        $this->action = $action;
    }

    public function getAction() {
        return $this->action;
    }

    public function setUser($user){
        $this->user = $user;
    }

    public function getUser() {
        return $this->user;
    }

    public function setUserId($userId){
        $this->userId = $userId;
    }

    public function getUserId() {
        return $this->userId;
    }


}
