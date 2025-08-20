<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="courts")
 * @author Cledson Lodi
 */
class Court {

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


  
    public function __toArray() {
        return [
            'id' => $this->id,
            'name' => $this->name,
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
}