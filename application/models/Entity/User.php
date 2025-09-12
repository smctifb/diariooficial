<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="users")
 * @author  Rauany Esperandim
 */
class User implements \Model {

    /**
     * @Id
     * @GeneratedValue(strategy="AUTO")
     * @Column(type="bigint", name="id")
     */
    private $id;

    /**
     * @Column(type="string", length=255, name="email")
     */
    private $email;

    /**
     * @Column(type="string", length=45, name="password")
     */
    private $password;

    /**
     * @Column(type="string", length=30, name="level")
     */
    private $level;

    /**
     * @Column(type="integer", length=1, name="blocked")
     */
    private $blocked;

    /**
     * @Column(type="date", name="created_at")
     */
    private $createdAt;

    /**
     * @Column(type="date", name="updated_at")
     */
    private $updatedAt;

    /**
     * @Column(type="string", length=20, name="cellphone")
     */
    private $cellphone;

    /**
     * @Column(type="text", name="observations")
     */
    private $observations;

    /**
     * @Column(type="boolean", name="first_access")
     */
    private $firstAccess;

    /**
     * @Column(type="boolean", name="check_email")
     */
    private $checkEmail;
   
    /**
     * @Column(type="boolean", name="enable_pass_email")
     */
    private $enablePassEmail;

    /**
     * @OneToOne(targetEntity="Person")
     * @JoinColumn(name="persons_id", referencedColumnName="id")
     */
    private $person;

    /**
     * @OneToOne(targetEntity="Profile")
     * @JoinColumn(name="profiles_id", referencedColumnName="id")
     */
    private $profile;

 
    /**
     * @OneToMany(targetEntity="UserPermission", mappedBy="user", cascade={"persist", "remove", "merge"})
     */
    private $userPermissions;

    /**
     * @Column(type="boolean", name="super")
     */
    private $super = false;


    /**
     * @Column(type="string", name="certificate")
     */
    private $certificate;

    /**
     * @Column(type="date", name="certificate_expiration")
     */
    private $certificateExpiration;

    /**
     * @OneToMany(targetEntity="UserDepartment", mappedBy="user", cascade={"persist", "remove", "merge"})
     */
    private $userDepartments;


    public const LEVEL_ADMINISTRATOR = "Administrator"; 
    public const LEVEL_EDITOR        = "Editor";

    
    public function __toArray() {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'password' => $this->password,
            'level' => $this->level,
            'blocked' => $this->blocked,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
            'cellphone' => $this->cellphone,
            'observations' => $this->observations,
            'firstAccess' => $this->firstAccess,
            'checkEmail' => $this->checkEmail,
            'person' => [
                'id' => $this->person->getId(),
                'name' => $this->person->getName(),
                'cpf' => $this->person->getCpf(),
            ],
            'profile' =>[ 
                'id' => $this->profile->getId(),
                'name' => $this->profile->getName(),
                'status' => $this->profile->getStatus(),
                'level' => $this->profile->getLevel(),
            ]
        ];
    }

    // Getters and Setters
    public function getId() {
        return $this->id;
    }

    public function getEmail() {
        return $this->email;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function getPassword() {
        return $this->password;
    }

    public function setPassword($password) {
        $this->password = $password;
    }

    public function getLevel() {
        return $this->level;
    }

    public function setLevel($level) {
        $this->level = $level;
    }

    public function getBlocked() {
        return $this->blocked;
    }

    public function setBlocked($blocked) {
        $this->blocked = $blocked;
    }

    public function getCreatedAt() {
        return $this->createdAt;
    }

    public function setCreatedAt($createdAt) {
        $this->createdAt = new \DateTime($createdAt);
    }

    public function getUpdatedAt() {
        return $this->updatedAt;
    }

    public function setUpdatedAt($updatedAt) {
        $this->updatedAt = new \DateTime($updatedAt);
    }

    public function getCellphone() {
        return $this->cellphone;
    }

    public function setCellphone($cellphone) {
        $this->cellphone = $cellphone;
    }

    public function getObservations() {
        return $this->observations;
    }

    public function setObservations($observations) {
        $this->observations = $observations;
    }

    public function getFirstAccess() {
        return $this->firstAccess;
    }

    public function setFirstAccess($firstAccess) {
        $this->firstAccess = $firstAccess;
    }

    public function getCheckEmail() {
        return $this->checkEmail;
    }

    public function setCheckEmail($checkEmail) {
        $this->checkEmail = $checkEmail;
    }

    public function getEnablePassEmail(){
        return $this->enablePassEmail;
    }

    public function setEnablePassEmail($enablePassEmail){
        $this->enablePassEmail = $enablePassEmail;
    }

    public function getPerson() {
        return $this->person;
    }

    public function setPerson($person) {
        $this->person = $person;
    }

    public function getProfile() {
        
        return $this->profile;
    }

    public function setProfile($profile) {
        $this->profile = $profile;
    }


    public function getUserPermissions() {   
        return $this->userPermissions;
    }

    public function getPermissions() {
        return $this->userPermissions;
    }

    public function getPermissionsToArray(){
        $permissionsArray = array();
        foreach ($this->userPermissions as $permission) {
            $p = array(
                'id' => $permission->getId(),
                'area' => $permission->getArea(),
                'action' => $permission->getAction(),
            );
            array_push($permissionsArray, $p);
        }
        return $permissionsArray;
    }


    public function getSuper() {   
        return $this->super;
    }

    public function setSuper($super) {
        return $this->super = $super;
    }



    /**
     * Retorna o valor de userDepartments
    *
    * @return mixed
    */
    public function getUserDepartments() {
        return $this->userDepartments;
    }

    /**
    * Seta o valor de userDepartments
    *
    * @param mixed $userDepartments 
    */
    public function setUserDepartments( $userDepartments) {
        $this->userDepartments =  $userDepartments;
    }



    /**
     * Retorna o valor de certificate
    *
    * @return mixed
    */
    public function getCertificate() {
        return $this->certificate;
    }

    /**
     * Seta o valor de certificate
    *
    * @param mixed $certificate 
    */
    public function setCertificate( $certificate) {
        $this->certificate =  $certificate;
    }



    /**
     * Retorna o valor de certificateExpiration
    *
    * @return mixed
    */
    public function getCertificateExpiration() {
        return $this->certificateExpiration;
    }

    /**
     * Seta o valor de certificateExpiration
    *
    * @param mixed $certificateExpiration 
    */
    public function setCertificateExpiration($certificateExpiration) {
        $this->certificateExpiration =  new \DateTime($certificateExpiration);
    }


}