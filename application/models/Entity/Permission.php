<?php

use Doctrine\Common\Collections\Collection,
    Doctrine\Common\Collections\ArrayCollection;

namespace Entity;

/**
 * @Entity 
 * @Table(name="permissions")
 */
class Permission {

    /** @Id 
     * @Column(type="integer", name="id") 
     * @GeneratedValue
     */
    private $id;

    /** @Column(type="string", name="area") */
    private $area;

    /** @Column(type="string", name="action") */
    private $action;

    /** @Column(type="integer", name="profile_id") */
    private $profileId;

    /**
     * @ManyToOne(targetEntity="Profile", inversedBy="permissions")
     * @JoinColumn(name="profile_id", referencedColumnName="id")
     */
    private $profile;


    public const PERMISSION_UPDATE   = "Update";
    public const PERMISSION_INSERT   = "Insert";
    public const PERMISSION_DELETE   = "Delete";
    public const PERMISSION_CONSULT  = "Consult";
    public const PERMISSION_GENERATE = "Generate";
    public const PERMISSION_CANCEL   = "Cancel";
    public const PERMISSION_PUBLISH  = "Publish";

    

    function getId() {
        return $this->id;
    }

    function getProfile() {
        return $this->profile;
    }

    function setId($id) {
        $this->id = $id;
    }

    function setProfile(Profile $profile) {
        $this->profile = $profile;
    }

    public function getArea() {
        return $this->area;
    }

    public function setArea($area){
        $this->area = $area;
    }

    public function getAction(){
        return $this->action;
    }

    public function setAction($action){
        $this->action = $action;
    }

    public function getProfileId() {
        return $this->profileId;
    }

    public function setProfileId($profileId) {
        $this->profileId = $profileId;
    }
}
