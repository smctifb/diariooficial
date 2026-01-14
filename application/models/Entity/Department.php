<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="departments")
 * @author Cledson Lodi
 */
class Department implements \Model 
{

    /**
     * @Id
     * @Column(type="integer", nullable=false, name="id")
     * @GeneratedValue
     */
    private $id;

    /**
     * @Column(type="string", length=200, name="name")
     */
    private $name;

    /**
     * @Column(type="string", name="description")
     */
    private $description;

    /**
     * @Column(type="date", name="created_at")
     */
    private $createdAt;

    /**
     * @Column(type="date", name="updated_at")
     */
    private $updatedAt;

    /**
     * @Column(type="string", name="power")
     */
    private $power;


    public function __toArray() {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'power' => $this->power,
            'createdAt' => $this->createdAt->format('Y-m-d'),
            'updatedAt' => $this->updatedAt != null ? $this->updatedAt->format('Y-m-d') : '',
        ];
    }



    public function __toArrayRemoteSelect(): array {
        return [
            'id' => $this->id,
            'field01' => $this->name . " (".($this->power == "E" ? "Poder Executivo" : "Poder Legislativo").")",
            'field02' => summarizeText($this->description, 50)
        ];
    }

    function getId() {
        return $this->id;
    }

    function getName() {
        return $this->name;
    }

    function setId($id) {
        $this->id = $id;
    }

    function setName($name) {
        $this->name = $name;
    }

    public function getDescription() {
        return $this->description;
    }

    public function setDescription($description) {
        $this->description = $description;
    }

    public function getCreatedAt(){
        return $this->createdAt;
    }

    public function setCreatedAt($createdAt) {
        $this->createdAt = new \DateTime($createdAt);
    }
 
    public function getUpdatedAt(){
        return $this->updatedAt;
    }

    public function setUpdatedAt($updatedAt){
        $this->updatedAt = new \DateTime($updatedAt);
    }

    public function getPower(){
        return $this->power;
    }

    public function setPower($power){
        $this->power = $power;
    }

}
