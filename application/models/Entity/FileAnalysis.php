<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="file_analysis")
 */
class FileAnalysis implements \Model
{
    /**
     * @Id
     * @GeneratedValue(strategy="AUTO")
     * @Column(type="bigint", name="id")
     */
    private $id;

    /**
     * @Column(type="string", length=300, name="title")
     */
    private $title;

    /**
     * @Column(type="string", length=50, name="type")
     */
    private $type;

    /**
     * @Column(type="date", name="created_at")
     */
    private $createdAt;

    /**
     * @Column(type="text", name="output")
     */
    private $output;

    /**
     * @Column(type="string", length=200, name="file")
     */
    private $file;
 
    public function __toArray()
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type,
            'createdAt' => $this->createdAt,
            'output' => $this->output,
            'file' => $this->file
        ];
    }


    public function getId() {
         return $this->id;
    }

    public function setId($id)  {
         $this->id = $id;
    }

    public function getTitle () {
        return $this->title;
    }

    public function setTitle($title) {
        $this->title = $title;
    }

    public function getType() {
         return $this->type;
    }

    public function setType($type) {
         $this->type = $type;
    }

    public function getCreatedAt() {
        return $this->createdAt;
    }

    public function setCreatedAt($createdAt) {
        $this->createdAt = new \DateTime($createdAt);
    }

    public function getOutput() {
        return $this->output;
    }

    public function setOutput ($output) {
         $this->output = $output;
    }

    public function getFile() {
        return $this->file;
    }

    public function setFile ($file){
        $this->file = $file;
    }

}