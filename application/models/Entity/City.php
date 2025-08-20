<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="city")
 * @author Cledson Lodi
 */
class City {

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
     * @Column(type="string", name="uf")
     */
    private $uf;


  
    public function __toArray() {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'uf' => $this->uf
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

    public function getUf(){
        return $this->uf;
    }

    public function setUf($uf) {
        $this->uf = $uf;
    }
}