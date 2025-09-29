<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="document_status")
 * @author Cledson Lodi
 */
class DocumentStatus implements \Model 
{

    /**
     * @Id
     * @Column(type="integer", nullable=false, name="id")
     * @GeneratedValue
     */
    private $id;

    /**
     * @Column(type="datetime", name="created_at")
     */
    private $createdAt;

    /**
     * @Column(type="string", length=2, name="status")
     */
    private $status;

    /**
     * @OneToOne(targetEntity="User", cascade={"persist", "merge"})
     * @JoinColumn(name="user_id", referencedColumnName="id")
     */
    private $user;

    /**
     * 
     * @Column(type="integer", name="user_id") 
     * 
    **/
    private $userId;

        /**
     * @OneToOne(targetEntity="Document", cascade={"persist", "merge"})
     * @JoinColumn(name="document_id", referencedColumnName="id")
     */
    private $document;

    /**
     * 
     * @Column(type="integer", name="document_id") 
     * 
    **/
    private $documentId;

    /**
     * 
     * @Column(type="string", name="comment") 
     * 
    **/
    private $comment;


    public function __toArray() {
        return [
            'id' => $this->id,
            'createdAt' => $this->createdAt->format('Y-m-d H:i:s'),
            'status' => $this->status,
            'comment' => $this->comment,
            'user' => !is_null($this->user) ? $this->user->__toArray() : "",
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
     * Retorna o valor de user
    *
    * @return mixed
    */
    public function getUser() {
        return $this->user;
    }

    /**
     * Seta o valor de user
    *
    * @param mixed \$user 
    */
    public function setUser( $user) {
        $this->user =  $user;
    }



    /**
     * Retorna o valor de document
    *
    * @return mixed
    */
    public function getDocument() {
        return $this->document;
    }

    /**
     * Seta o valor de document
    *
    * @param mixed \$document 
    */
    public function setDocument( $document) {
        $this->document =  $document;
    }



    /**
     * Retorna o valor de userId
    *
    * @return mixed
    */
    public function getUserId() {
        return $this->userId;
    }

    /**
     * Seta o valor de userId
    *
    * @param mixed $userId 
    */
    public function setUserId( $userId) {
        $this->userId =  $userId;
    }



    /**
     * Retorna o valor de documentId
    *
    * @return mixed
    */
    public function getDocumentId() {
        return $this->documentId;
    }

    /**
     * Seta o valor de documentId
    *
    * @param mixed $documentId 
    */
    public function setDocumentId( $documentId) {
        $this->documentId =  $documentId;
    }



    /**
     * Retorna o valor de comment
    *
    * @return mixed
    */
    public function getComment() {
        return $this->comment;
    }

    /**
     * Seta o valor de comment
    *
    * @param mixed $comment 
    */
    public function setComment( $comment) {
        $this->comment =  $comment;
    }


}