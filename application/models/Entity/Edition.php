<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="editions")
 * @author Cledson Lodi
 */
class Edition implements \Model 
{

    /**
     * @Id
     * @Column(type="integer", nullable=false, name="id")
     * @GeneratedValue
     */
    private $id;

    /**
     * @Column(type="string", name="code")
     */
    private $code;

    /**
     * @Column(type="string", name="title")
     */
    private $title;

    /**
     * @Column(type="integer", name="number")
     */
    private $number;

    /**
     * @Column(type="string", length=3, name="year")
     */
    private $year;

    /**
     * @Column(type="string", length=2, name="status")
     */
    private $status;

    /**
     * @Column(type="integer", name="pages")
     */
    private $pages;

    /**
     * @Column(type="datetime", name="created_at")
     */
    private $createdAt;

    /**
     * @Column(type="datetime", name="publication_date")
     */
    private $publicationDate;

    /**
     * @Column(type="integer", name="views")
     */
    private $views = 0;

    /**
     * @OneToOne(targetEntity="User", cascade={"persist", "merge"})
     * @JoinColumn(name="published_by", referencedColumnName="id")
     */
    private $publishedBy;

    /**
     * @OneToOne(targetEntity="User", cascade={"persist", "merge"})
     * @JoinColumn(name="created_by", referencedColumnName="id")
     */
    private $createdBy;

    /**
     * @Column(type="string", length=1, name="type")
     */
    private $type;

    /**
     * @Column(type="string", length=255, name="hash")
     */
    private $hash;

    /**
     * @Column(type="string", length=300, name="file_hash")
     */
    private $fileHash;

    /**
     * @Column(type="integer", name="sequence")
     */
    private $sequence;

        /**
     * @Column(type="string", name="timestamp")
     */
    private $timestamp;


    public const TYPE_ORDINARY      = "O"; 
    public const TYPE_EXTRAORDINARY = "E";
    public const STATUS_WAITING_PUBLICATION = "AP";
    public const STATUS_PUBLISHED           = "PB";

   
    public function __toArray() {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'number' => $this->number,
            'year' => $this->year,
            'status' => $this->status,
            'createdAt' => $this->createdAt->format('Y-m-d H:i:s'),
            'publicationDate' => !is_null($this->publicationDate) ? $this->publicationDate->format('Y-m-d H:i:s') : "",
            'pages' => $this->pages,
            'views' => $this->views,
            'publishedBy' => !is_null($this->publishedBy) ? $this->publishedBy->__toArray() : "",
            'createdBy' => !is_null($this->createdBy) ? $this->createdBy->__toArray() : "",
            'type' => $this->type
        ];
    }

    public function __toArrayRemoteSelect(): array {
        return [
            'id' => $this->id,
            'field01' => $this->number,
            'field02' => $this->year
        ];
    }



    function getId() {
        return $this->id;
    }

    function setId($id) {
        $this->id = $id;
    }



    public function getCreatedAt(){
        return $this->createdAt;
    }

    public function setCreatedAt($createdAt) {
        $this->createdAt = new \DateTime($createdAt);
    }
 


    public function getPublicationDate(){
        return $this->publicationDate;
    }

    public function setPublicationDate($publicationDate) {
        $this->publicationDate = new \DateTime($publicationDate);
    }


    /**
     * Retorna o valor de Get the value of createdBy
     *
     * @return mixed
     */
    public function getCreatedBy() {
        return $this->createdBy;
    }
    
    /**
     * Seta o valor de Set the value of createdBy
     *
     * @param mixed $createdBy 
     */
    public function setCreatedBy($createdBy) {
        $this->createdBy = $createdBy;
    }



    /**
     * Retorna o valor de Get the value of signedBy
     *
     * @return mixed
     */
    public function getPublishedBy() {
        return $this->publishedBy;
    }
        
    /**
     * Seta o valor de Set the value of signedBy
     *
     * @param mixed $publisheddBy 
     */
    public function setPublishedBy($publishedBy) {
        $this->publishedBy = $publishedBy;
    }



    /**
     * Retorna o valor de Get the value of type
     *
     * @return mixed
     */
    public function getType() {
        return $this->type;
    }
        
    /**
     * Seta o valor de Set the value of type
     *
     * @param mixed $type 
     */
    public function setType($type) {
        $this->type = $type;
    }



    /**
     * Retorna o valor de Get the value of number
     *
     * @return mixed
     */
    public function getNumber() {
        return $this->number;
    }
    
    /**
     * Seta o valor de Set the value of number
     *
     * @param mixed $number 
     */
    public function setNumber($number) {
        $this->number = $number;
    }


    /**
     * Retorna o valor de Get the value of year
     *
     * @return mixed
     */
    public function getYear() {
        return $this->year;
    }
    
    /**
     * Seta o valor de Set the value of year
     *
     * @param mixed \$year 
     */
    public function setYear($year) {
        $this->year = $year;
    }



    /**
     * Retorna o valor de Get the value of status
     *
     * @return mixed
     */
    public function getStatus() {
        return $this->status;
    }
    
    /**
     * Seta o valor de Set the value of status
     *
     * @param mixed \$status 
     */
    public function setStatus($status) {
        $this->status = $status;
    }



    /**
     * Retorna o valor de Get the value of pages
     *
     * @return mixed
     */
    public function getPages() {
        return $this->pages;
    }
    
    /**
     * Seta o valor de Set the value of pages
     *
     * @param mixed $pages 
     */
    public function setPages($pages) {
        $this->pages = $pages;
    }



    /**
     * Retorna o valor de Get the value of views
     *
     * @return mixed
     */
    public function getViews() {
        return $this->views;
    }
    
    /**
     * Seta o valor de Set the value of views
     *
     * @param mixed $views 
     */
    public function setViews($views) {
        $this->views = $views;
    }



    /**
     * Retorna o valor de title
    *
    * @return mixed
    */
    public function getTitle() {
        return $this->title;
    }

    /**
     * Seta o valor de title
    *
    * @param mixed \$title 
    */
    public function setTitle( $title) {
        $this->title =  $title;
    }


    /**
    * Retorna o valor de hash
    *
    * @return mixed
    */
    public function getHash() {
        return $this->hash;
    }

    /**
    * Seta o valor de hash
    *
    * @param mixed $hash 
    */
    public function setHash( $hash) {
        $this->hash =  $hash;
    }



    /**
     * Retorna o valor de sequence
    *
    * @return integer
    */
    public function getSequence() {
        return $this->sequence;
    }

    /**
     * Seta o valor de sequence
    *
    * @param integer $sequence 
    */
    public function setSequence($sequence) {
        $this->sequence =  $sequence;
    }

    

    /**
     * Retorna o valor de code
    *
    * @return mixed
    */
    public function getCode() {
        return $this->code;
    }

    /**
     * Seta o valor de code
    *
    * @param mixed $code 
    */
    public function setCode( $code) {
        $this->code =  $code;
    }



    /**
    * Retorna o valor de fileHash
    *
    * @return mixed
    */
    public function getFileHash() {
        return $this->fileHash;
    }

    /**
    * Seta o valor de fileHash
    *
    * @param mixed $fileHash 
    */
    public function setFileHash( $fileHash) {
        $this->fileHash =  $fileHash;
    }



    /**
     * Retorna o valor de timestamp
    *
    * @return mixed
    */
    public function getTimestamp() {
        return $this->timestamp;
    }

    /**
     * Seta o valor de timestamp
    *
    * @param mixed $timestamp 
    */
    public function setTimestamp( $timestamp) {
        $this->timestamp =  $timestamp;
    }


    
    public function addView(){
        $this->views++;
    }
}