<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="forms")
 * @author Cledson Lodi
 */
class Form implements \Model 
{

    /**
     * @Id
     * @Column(type="integer", nullable=false, name="id")
     * @GeneratedValue
     */
    private $id;

    /**
     * @Column(type="string", length=200, name="title")
     */
    private $title;

    /**
     * @Column(type="string", name="description")
     */
    private $description;

    /**
     * @Column(type="string", length=200, name="link")
     */
    private $link;

    /**
     * @Column(type="date", name="created_at")
     */
    private $createdAt;

    /**
     * @Column(type="date", name="updated_at")
     */
    private $updatedAt;

    /**
     * @OneToOne(targetEntity="Department", cascade={"persist", "merge"})
     * @JoinColumn(name="department_id", referencedColumnName="id")
     */
    private $department;
    

    public function __toArray() {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'link' => $this->link,
            'createdAt' => $this->createdAt->format('Y-m-d'),
            'updatedAt' => $this->updatedAt != null ? $this->updatedAt->format('Y-m-d') : '',
            'department' => ['id' => $this->department->getId(), 'name' => $this->department->getName()]
        ];
    }

    public function __toArrayRemoteSelect(): array {
        return [
            'id' => $this->id,
            'field01' => $this->name,
            'field02' => summarizeText($this->description, 50)
        ];
    }



    function getId() {
        return $this->id;
    }

    function getTitle() {
        return $this->title;
    }



    function setId($id) {
        $this->id = $id;
    }

    function setTitle($title) {
        $this->title = $title;
    }



    public function getDescription() {
        return $this->description;
    }

    public function setDescription($description) {
        $this->description = $description;
    }



    public function getLink(){
        return $this->link;
    }

    public function setLink($link) {
        $this->link = $link;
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



    public function getDepartment(){
        return $this->department;
    }

    public function setDepartment($department) {
        $this->department = $department;
    }
}