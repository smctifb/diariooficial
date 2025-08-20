<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="suppliers_categories")
 * @author  Cledson Lodi
 */
class SupplierCategory {

    /**
     * @Id
     * @Column(type="integer", nullable=false, name="sct_id")
     * @GeneratedValue
     */
    private $id;

    /**
     * @Column(type="string", length=200, name="sct_name")
     */
    private $name;

    /**
     * @Column(type="string", length=200, name="sct_description")
     */
    private $description;

    /**
     * @Column(type="date", name="sct_created_at")
     */
    protected $createdAt;

    /**
     * @Column(type="date", name="sct_updated_at")
     */
    protected $updatedAt;



    public function __toArray() {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'createdAt' => $this->createdAt ? $this->createdAt->format('Y-m-d') : null,
            'updatedAt' => $this->updatedAt != null ? $this->updatedAt->format('Y-m-d') : '',
        ];
    }

    public function getId() {
        return $this->id;
    }

    public function getName() {
        return $this->name;
    }


    public function setId($id) {
        $this->id = $id;
    }

    public function setName($name) {
        $this->name = $name;
    }

    function getCreatedAt() {
        return $this->createdAt;
    }

    function getUpdatedAt() {
        return $this->updatedAt;
    }

    function setCreatedAt($createdAt= null) {
        $this->createdAt = new \DateTime($createdAt);
    }

    function setUpdatedAt($updatedAt = null) {
        $this->updatedAt = new \DateTime($updatedAt);
    }

    public function getDescription(){
        return $this->description;
    }

    public function setDescription($description) {
        $this->description = $description;
    }
}