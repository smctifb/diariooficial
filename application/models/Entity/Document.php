<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="documents")
 * @author Cledson Lodi
 */
class Document implements \Model 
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
     * @Column(type="string", length=50, name="code")
     */
    private $code;

    /**
     * @Column(type="string", name="content")
     */
    private $content;

    /**
     * @Column(type="datetime", name="created_at")
     */
    private $createdAt;

    /**
     * @Column(type="datetime", name="signed_at")
     */
    private $signedAt;

    /**
     * @Column(type="datetime", name="publication_date")
     */
    private $publicationDate;

    /**
     * @Column(type="string", name="file")
     */
    private $file;

    /**
     * @Column(type="integer", name="views")
     */
    private $views = 0;

    /**
     * @Column(type="string", length=2, name="status")
     */
    private $status = "RN";

    /**
     * @OneToOne(targetEntity="User", cascade={"persist", "merge"})
     * @JoinColumn(name="signed_by", referencedColumnName="id")
     */
    private $signedBy;

    /**
     * @OneToOne(targetEntity="User", cascade={"persist", "merge"})
     * @JoinColumn(name="created_by", referencedColumnName="id")
     */
    private $createdBy;

    /**
     * @OneToOne(targetEntity="DocType", cascade={"persist", "merge"})
     * @JoinColumn(name="type_id", referencedColumnName="id")
     */
    private $type;

    /**
     * @OneToOne(targetEntity="DocSubType", cascade={"persist", "merge"})
     * @JoinColumn(name="subtype_id", referencedColumnName="id")
     */
    private $subType;

    /**
     * @OneToOne(targetEntity="Department", cascade={"persist", "merge"})
     * @JoinColumn(name="department_id", referencedColumnName="id")
     */
    private $department;


    /**
     * @Column(type="string", length=255, name="hash")
     */
    private $hash;

    /**
     * @Column(type="string", name="content_type")
     */
    private $contentType;
    

    public const STATUS_DRAFT               = "RN"; 
    public const STATUS_WAITING_APPROVAL    = "AH";
    public const STATUS_CANCELED            = "CN";
    public const STATUS_REJECTED            = "RJ";
    public const STATUS_WAITING_PUBLICATION = "AP";
    public const STATUS_PUBLISHED           = "PB";

    public const CONTENT_TYPE_FILE          = "FILE";  
    public const CONTENT_TYPE_HTML          = "HTML"; 


    public function __toArray() {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'code' => $this->code,
            'content' => $this->content,
            'createdAt' => $this->createdAt->format('Y-m-d H:i:s'),
            'signedAt' => !is_null($this->signedAt) ? $this->signedAt->format('Y-m-d H:i:s') : "",
            'publicationDate' => !is_null($this->publicationDate) ? $this->publicationDate->format('Y-m-d H:i:s') : "",
            'file' => $this->file,
            'views' => $this->views,
            'contentType' => $this->contentType,
            'signedBy' => !is_null($this->signedBy) ? $this->signedBy->__toArray() : "",
            'createdBy' => !is_null($this->createdBy) ? $this->createdBy->__toArray() : "",
            'type' => !is_null($this->type) ? $this->type->__toArray() : "",
            'subType' => !is_null($this->subType) ? $this->subType->__toArray() : "",
            'department' => !is_null($this->department) ? $this->department->__toArray() : "",
        ];
    }

    public function __toArrayRemoteSelect(): array {
        return [
            'id' => $this->id,
            'field01' => $this->title,
            'field02' => summarizeText($this->code, 50)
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
 

    public function getCreatedAt(){
        return $this->createdAt;
    }

    public function setCreatedAt($createdAt) {
        $this->createdAt = new \DateTime($createdAt);
    }
 


    public function getSignedAt(){
        return $this->signedAt;
    }

    public function setSignedAt($signedAt) {
        $this->signedAt = new \DateTime($signedAt);
    }



    public function getPublicationDate(){
        return $this->publicationDate;
    }

    public function setPublicationDate($publicationDate) {
        $this->publicationDate = new \DateTime($publicationDate);
    }



    /**
     * Retorna o valor de code
     *
     * @return string
     */
    public function getCode() {
        return $this->code;
    }
    
    /**
     * Seta o valor de code
     *
     * @param mixed $code 
     */
    public function setCode($code) {
        $this->code = $code;
    }



    /**
     * Retorna o valor de content
     *
     * @return mixed
     */
    public function getContent() {
        return $this->content;
    }
    
    /**
     * Seta o valor de content
     *
     * @param mixed $content 
     */
    public function setContent($content) {
        $this->content = $content;
    }


    /**
     * Retorna o valor de contentType
     *
     * @return mixed
     */
    public function getContentType() {
        return $this->contentType;
    }
    
    /**
     * Seta o valor de contentType
     *
     * @param mixed $contentType 
     */
    public function setContentType($contentType) {
        $this->contentType = $contentType;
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
    public function getSignedBy() {
        return $this->signedBy;
    }
        
    /**
     * Seta o valor de Set the value of signedBy
     *
     * @param mixed $signedBy 
     */
    public function setSignedBy($signedBy) {
        $this->signedBy = $signedBy;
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
     * Retorna o valor de status
    *
    * @return mixed
    */
    public function getStatus() {
        return $this->status;
    }

    /**
     * Seta o valor de status
    *
    * @param mixed \$status 
    */
    public function setStatus( $status) {
        $this->status =  $status;
    }



    /**
     * Retorna o valor de subType
    *
    * @return mixed
    */
    public function getSubType() {
        return $this->subType;
    }

    /**
     * Seta o valor de subType
    *
    * @param mixed \$subType 
    */
    public function setSubType( $subType) {
        $this->subType =  $subType;
    }


    /**
     * Retorna o valor de department
    *
    * @return mixed
    */
    public function getDepartment() {
        return $this->department;
    }

    /**
     * Seta o valor de department
    *
    * @param mixed \$department 
    */
    public function setDepartment( $department) {
        $this->department =  $department;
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
    * Retorna o valor de file
    *
    * @return mixed
    */
    public function getFile() {
        return $this->file;
    }

    /**
    * Seta o valor de file
    *
    * @param mixed $file 
    */
    public function setFile( $file) {
        $this->file =  $file;
    }


    
    public function addView(){
        $this->views++;
    }
}