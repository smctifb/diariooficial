<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="user_departments")
 * @author Cledson Lodi
 */

class UserDepartment {

    /**
     * @Id 
     * @Column(type="integer", name="id") 
     * @GeneratedValue
     */
    private $id;


    /*
    *
     * @OneToOne(targetEntity="User")
     * @JoinColumn(name="user_id", referencedColumnName="id")
     
    private $user;
*/
    /**
     * 
     * @Column(type="integer", name="user_id") 
     * 
    **/
    private $userId;


    /**
     * @OneToOne(targetEntity="Department")
     * @JoinColumn(name="department_id", referencedColumnName="id")
     */
    private $department;


    
    public function setId($id){
        $this->id = $id;
    }

    public function getId() {
        return $this->id;
    }


/*
    public function setUser($user){
        $this->user = $user;
    }

    public function getUser() {
        return $this->user;
    }
*/
 
    

    /**
     * Retorna o valor de department
    *
    * @return mixed
    */
    public function getDepartment() {
        return $this->department;
    }

    /**
     * Seta o valor de department
    *
    * @param mixed \$department 
    */
    public function setDepartment( $department) {
        $this->department =  $department;
    }


    /**
     * Retorna o valor de userId
    *
    * @return mixed
    */
    public function getUserId() {
        return $this->userId;
    }

    /**
     * Seta o valor de userId
    *
    * @param mixed \$userId 
    */
    public function setUserId( $userId) {
        $this->userId =  $userId;
    }


}