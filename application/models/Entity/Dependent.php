<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="dependents")
 */
class Dependent implements \Model {
    /**
     * @Id
     * @GeneratedValue(strategy="AUTO")
     * @Column(type="bigint", name="id")
     * @author  Cledson Lodi
     */
    private $id;

    /**
     * @Column(type="string", length=255, name="name")
     */
    private $name;

    /**
     * @Column(type="string", length=14, name="document")
     */
    private $document;

    /**
     * @Column(type="date", name="birth_date")
     */
    private $birthDate;

    /**
     * @Column(type="string", length=255, name="relationship")
     */
    private $relationship;

    /**
     * @Column(type="string", length=45, name="file")
     */
    private $file;

    /**
     * @Column(type="date", name="created_at")
     */
    private $createdAt;

    /**
     * @Column(type="integer", name="form_data_id")
     */
    private $formDataId;
 
    public function __toArray() {
        return[
            "id" => $this->id,
            "name" => $this->name,
            "birthDate" => !empty($this->birthDate) ? $this->birthDate->format('Y-m-d') : null,
            "document" => $this->document,
            "relationship" => $this->relationship,
            "file" => $this->file,
            "created_at" => $this->createdAt->format('Y-m-d'),
        ];
    }
    
    // Getters and Setters


    public function getId() {
        return $this->id;
    }

    public function setId($id) {
        $this->id = $id;
    }



    public function getName() {
        return $this->name;
    }

    public function setName($name) {
        $this->name = $name;
    }



    public function getBirthDate() {
        return $this->birthDate;
    }

    public function setBirthDate($birthDate) {
        $this->birthDate = new \DateTime($birthDate);;
    }



    public function getDocument() {
        return $this->document;
    }

    public function setDocument($document) {
        $this->document = $document;
    }



    public function getRelationship() {
        return $this->relationship;
    }

    public function setRelationship($relationship) {
        $this->relationship = $relationship;
    }


    
    public function getCreatedAt() {
        return $this->createdAt;
    }

    public function setCreatedAt($createdAt) {
        $this->createdAt = new \DateTime($createdAt);
    }



    public function getFormDataId() {
        return $this->formDataId;
    }

    public function setFormDataId($formDataId) {
        $this->formDataId = $formDataId;
    }



    public function getFile() {
        return $this->file;
    }

    public function setFile($file) {
        $this->file = $file;
    }
}