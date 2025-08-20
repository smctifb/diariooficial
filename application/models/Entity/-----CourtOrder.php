<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="court_orders")
 * @author Cledson Lodi
 */
class CourtOrder implements \Model 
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
     * @Column(type="string", length=200, name="process_number")
     */
    private $processNumber;

    /**
     * @Column(type="string", length=1, name="nature")
     */
    private $nature;

    /**
     * @Column(type="string", length=1, name="preferential_payment")
     */
    private $preferentialPayment;

    /**
     * @Column(type="float", name="amount")
     */
    private $amount;

    /**
     * @Column(type="float", name="corrected_amount")
     */
    private $correctedAmount;

    /**
     * @Column(type="string", length=20, name="status")
     */
    private $status;

    /**
     * @Column(type="date", name="protocol_date")
     */
    private $protocolDate;

    /**
     * @Column(type="datetime", name="chronological_date")
     */
    private $chronologicalDate;

    /**
     * @Column(type="date", name="correction_date")
     */
    private $correctionDate;

    /**
     * @Column(type="integer", name="filing_year")
     */
    private $filingYear;


    /**
     * @Column(type="date", name="created_at")
     */
    private $createdAt;

    /**
     * @Column(type="date", name="updated_at")
     */
    private $updatedAt;

    /**
     * @OneToOne(targetEntity="Court", cascade={"persist", "merge"})
     * @JoinColumn(name="court_id", referencedColumnName="id")
     */
    private $court;
    

    public function __toArray() {
        return [
            'id' => $this->id,
            'name' => $this->name,
           // 'object' => $this->object,
            'processNumber' => $this->processNumber,
            'nature' => $this->nature,
            'preferentialPayment' => $this->preferentialPayment,
            'amount' => $this->amount,
            'amount' => $this->amount,
            'correctedAmount' => $this->correctedAmount,
            'correctionDate' => $this->correctionDate->format('Y-m-d'),
            'status' => $this->status,
            'protocolDate' => $this->protocolDate->format('Y-m-d'),
            'chronologicalDate' => $this->chronologicalDate != null ? $this->chronologicalDate->format('Y-m-d H:i:s') : '',
            'filingYear' => $this->filingYear, 
           // 'order' => $this->order, 
            'createdAt' => $this->createdAt->format('Y-m-d'),
            'updatedAt' => $this->updatedAt != null ? $this->updatedAt->format('Y-m-d') : '',
            'court' => ['id' => $this->court->getId(), 'name' => $this->court->getName()]
        ];
    }

    public function __toArrayRemoteSelect(): array {
        return [
            'id' => $this->id,
            'field01' => $this->name,
            'field02' => summarizeText($this->processNumber, 50)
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


    public function getProtocolDate(){
        return $this->protocolDate;
    }

    public function setProtocolDate($protocolDate){
        $this->protocolDate = new \DateTime($protocolDate);
    }


    public function getChronologicalDate(){
        return $this->chronologicalDate;
    }

    public function setChronologicalDate($chronologicalDate){
        $this->chronologicalDate = new \DateTime($chronologicalDate);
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



    public function getCourt(){
        return $this->court;
    }

    public function setCourt($court) {
        $this->court = $court;
    }



    /**
     * Get the value of processNumber
     * 
     * @return string
     */ 
    public function getProcessNumber(){
        return $this->processNumber;
    }

    /**
     * Set the value of processNumber
     *
     * @param $processNumber
     */ 
    public function setProcessNumber($processNumber){
        $this->processNumber = $processNumber;
    }



    /**
     * Get the value of nature
     * 
     * @return string
     */ 
    public function getNature(){
        return $this->nature;
    }

    /**
     * Set the value of nature
     *
     * @param $nature
     */ 
    public function setNature($nature){
        $this->nature = $nature;
    }



    /**
     * Get the value of preferentialPayment
     * 
     * @return string
     */ 
    public function getPreferentialPayment(){
        return $this->preferentialPayment;
    }

    /**
     * Set the value of preferentialPayment
     *
     * @param $preferentialPayment
     */ 
    public function setPreferentialPayment($preferentialPayment){
        $this->preferentialPayment = $preferentialPayment;
    }

    /**
     * Get the value of amount
     * 
     * @return @double
     */ 
    public function getAmount(){
        return $this->amount;
    }

    /**
     * Set the value of amount
     *
     * @param $amount
     */ 
    public function setAmount($amount){
        $this->amount = $amount;
    }



    /**
     * Get the value of correctedAmount
     * 
     * @return double
     */ 
    public function getCorrectedAmount(){
        return $this->correctedAmount;
    }

    /**
     * Set the value of correctedAmount
     *
     * @param $correctedAmount
     */ 
    public function setCorrectedAmount($correctedAmount) {
        $this->correctedAmount = $correctedAmount;
    }



    /**
     * Get the value of status
     * 
     * @return string
     */ 
    public function getStatus(){
        return $this->status;
    }

    /**
     * Set the value of status
     *
     * @param $status
     */ 
    public function setStatus($status) {
        $this->status = $status;
    }



    /**
     * Get the value of filingYear
     */ 
    public function getFilingYear(){
        return $this->filingYear;
    }

    /**
     * Set the value of filingYear
     *
     * @return  self
     */ 
    public function setFilingYear($filingYear){
        $this->filingYear = $filingYear;
    }



    /**
     * Get the value of correctionDate
     * 
     * @return Date
     */ 
    public function getCorrectionDate() {
        return $this->correctionDate;
    }

    /**
     * Set the value of correctionDate
     *
     * @return $correctiondate
     */ 
    public function setCorrectionDate($correctionDate){
        $this->correctionDate = new \DateTime($correctionDate);
    }
}