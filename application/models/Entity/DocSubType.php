<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="doc_subtypes")
 * @author Cledson Lodi
 */
class DocSubType implements \Model 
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
     * @Column(type="integer", name="start_counter")
     */
    private $startCounter = 0;

    /**
     * @Column(type="boolean", name="annually_reset", options={"default" : false})
     */
    private $annuallyReset = false;

    /**
     * @OneToOne(targetEntity="DocType", cascade={"persist", "merge"})
     * @JoinColumn(name="type_id", referencedColumnName="id")
     */
    private $type;

    /**
     * @Column(type="integer", name="position")
     */
    private $order;


    public function __toArray() {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'annuallyReset' => $this->annuallyReset,
            'startCounter' => $this->startCounter,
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
 


    /**
     * Get the value of startCounter
     * 
     * @param integer
     */ 
    public function getStartCounter(){
        return $this->startCounter;
    }

    /**
     * Set the value of startCounter
     *
     * @return integer
     */ 
    public function setStartCounter($startCounter) {
        $this->startCounter = $startCounter;
    }



    /**
     * Get the value of annuallyReset
     * 
     * @return boolean
     */ 
    public function getAnnuallyReset(){
        return $this->annuallyReset;
    }

    /**
     * Set the value of annuallyReset
     *
     * @param boolean
     */ 
    public function setAnnuallyReset($annuallyReset) {
        $this->annuallyReset = $annuallyReset;
    }



    /**
     * Retorna o valor de type
     *
     * @return mixed
     */
    public function getType() {
        return $this->type;
    }

    /**
     * Seta o valor de type
     *
     * @param mixed \$type 
     */
    public function setType( $type) {
        $this->type =  $type;
    }


    public function getOrder(){
        return $this->order;
    }

    public function setOrder($order) {
        $this->order = $order;
    }

}