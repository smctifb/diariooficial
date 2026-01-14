<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="doc_types")
 * @author Cledson Lodi
 */
class DocType implements \Model 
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
     * @Column(type="datetime", name="created_at")
     */
    private $createdAt;

    /**
     * @Column(type="integer", name="position")
     */
    private $order;
    

    public function __toArray() {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'order' => $this->order,
            'createdAt' => $this->createdAt->format('Y-m-d H:i:s'),
        ];
    }

    public function __toArrayRemoteSelect(): array {
        return [
            'id' => $this->id,
            'field01' => $this->name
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

    

    public function getCreatedAt(){
        return $this->createdAt;
    }

    public function setCreatedAt($createdAt) {
        $this->createdAt = new \DateTime($createdAt);
    }


    public function getOrder(){
        return $this->order;
    }

    public function setOrder($order) {
        $this->order = $order;
    }

}