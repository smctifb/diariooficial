<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="profiles")
 * @author  Cledson Lodi
 */
class Profile implements \Model {

    /**
     * @Id
     * @Column(type="integer", nullable=false, name="id")
     * @GeneratedValue
     */
    private $id;

    /**
     * @Column(type="string", length=100, name="name")
     */
    private $name;

    /**
     * @Column(type="string", length=1, name="status")
     */
    private $status;

    /**
     * @Column(type="date", name="created_at")
     */
    protected $createdAt;

    /**
     * @Column(type="date", name="updated_at")
     */
    protected $updatedAt;

    /**
     * @OneToMany(targetEntity="Permission", mappedBy="profile", cascade={"persist", "remove", "merge"})
     */
    private $permissions;

    /**
     * @Column(type="string", length=100, name="level")
     */
    private $level;


    public function __construct() {
        $this->permissions = new \Doctrine\Common\Collections\ArrayCollection();
    }

    public function __toArray() {
        $permissionsArray = array();
        foreach ($this->permissions as $permission) {
            $p = array(
                'id' => $permission->getId(),
                'area' => $permission->getArea(),
                'action' => $permission->getAction(),
            );
            array_push($permissionsArray, $p);
        }

        return [
            'id' => $this->id,
            'nome' => $this->name,
            'status' => $this->status,
            'permissions' => $permissionsArray,
            'createdAt' => $this->createdAt ? $this->createdAt->format('Y-m-d') : null,
            'updatedAt' => $this->updatedAt != null ? $this->updatedAt->format('Y-m-d') : '',
        ];
    }


    public function __toArrayPermissions() {
        $permissionsArray = [];
        foreach ($this->permissions as $permission) {
            $permissionsArray[] = [
                'id' => $permission->getId(),
                'area' => $permission->getArea(),
                'action' => $permission->getAction(),
            ];
        }

        return $permissionsArray;
    }

    
    public function addPermission(Permission $p) {
        if (!$this->permissions->contains($p)) {
            $this->permissions->add($p);
        }
        return $this;
    }

    function getId() {
        return $this->id;
    }

    function getStatus() {
        return $this->status;
    }

    function setId($id) {
        $this->id = $id;
    }

    function setStatus($status) {
        $this->status = $status;
    }

    /**
     * Get the value of name
     */ 
    public function getName(){
        return $this->name;
    }

    /**
     * Set the value of name
     *
     * @return  self
     */ 
    public function setName($name) {
        $this->name = $name;
    }

    /**
     * Get the value of level
     */ 
    public function getLevel(){
        return $this->level;
    }

    /**
     * Set the value of level
     *
     * @return  self
     */ 
    public function setLevel($level){
        $this->level = $level;
    }

    /**
     * Get the value of permissions
     */ 
    public function getPermissions(){
        return $this->permissions;
    }

    
    /**
     * Set the value of permissions
     *
     * @return  self
     */ 
    public function setPermissions($permissions){
        $this->permissions = $permissions;
    }
}