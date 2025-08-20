<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="city")
 * @author Cledson Lodi
 */
class Position {

    /**
     * @Id
     * @Column(type="integer", nullable=false, name="id")
     * @GeneratedValue
     */
    private $id;

    /**
     * @Column(type="string", length=255, name="name")
     */
    private $name;

    /**
     * @Column(type="date", name="created_at")
     */
    private $createdAt;


  
    public function __toArray() {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'createdAt' => $this->createdAt->format('Y-m-d'),
        ];
    }



    public function getId() {
        return $this->id;
    }

    public function setId($id){
        $this->id = $id;
    }



    public function getName(){
        return $this->name;
    }

    public function setName($name){
        $this->name = $name;
    }



    public function getCreatedAt(){
        return $this->createdAt;
    }

    public function setCreatedAt($createdAt) {
        $this->createdAt = new \DateTime($createdAt);
    }
}