<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="correction_index")
 * @author  Cledson Lodi
 */
class CorrectionIndex {

    /**
     * @Id
     * @Column(type="integer", nullable=false, name="id")
     * @GeneratedValue
     */
    private $id;

    /**
     * @Column(type="string", length="25", name="month")
     */
    private $month;

    /**
     * @Column(type="integer", name="year")
     */
    private $year;

    /**
     * @Column(type="date", name="created_at")
     */
    protected $createdAt;

    /**
     * @Column(type="float", name="value")
     */
    protected $value;



    public function __toArray() {
        return [
            'id' => $this->id,
            'month' => $this->month,
            'year' => $this->year,
            'value' => $this->value,
            'createdAt' => $this->createdAt ? $this->createdAt->format('Y-m-d') : null
        ];
    }


    public function getId() {
        return $this->id;
    }

    public function setId($id) {
        $this->id = $id;
    }



    public function getMonth() {
        return $this->month;
    }

    public function setMonth($month) {
        $this->month = $month;
    }



    public function getYear() {
        return $this->year;
    }

    public function setYear($year) {
        $this->year = $year;
    }



    function getValue() {
        return $this->value;
    }

    function setValue($value) {
        $this->value = $value;
    }



    function getCreatedAt() {
        return $this->createdAt;
    }

    function setCreatedAt($createdAt= null) {
        $this->createdAt = new \DateTime($createdAt);
    }
}