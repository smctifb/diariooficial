<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="edition_documents")
 * @author Cledson Lodi
 */

class EditionDocument {

    /**
     * @Id 
     * @Column(type="integer", name="id") 
     * @GeneratedValue
     */
    private $id;


    /**
     * 
     * @Column(type="integer", name="edition_id") 
     * 
    **/
    private $editionId;


    /**
     * @OneToOne(targetEntity="Document")
     * @JoinColumn(name="document_id", referencedColumnName="id")
     */
    private $document;


    
    public function setId($id){
        $this->id = $id;
    }

    public function getId() {
        return $this->id;
    }


    
    /**
     * Retorna o valor de editionId
    *
    * @return mixed
    */
    public function getEditionId() {
        return $this->editionId;
    }

    /**
     * Seta o valor de editionId
    *
    * @param mixed \$editionId 
    */
    public function setEditionId( $editionId) {
        $this->editionId =  $editionId;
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
}