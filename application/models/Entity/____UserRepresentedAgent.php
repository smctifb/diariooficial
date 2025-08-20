<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="user_represented_agent")
 * @author Rauany Esperandim
 */
class ___UserRepresentedAgent {

    /**
     * @Id 
     * @Column(type="bigint", name="id") 
     * @GeneratedValue
     */
    private $id;

    /**
     * @Column(type="string", length=50, name="type")
     */
    private $type;

    /**
     * @Column(type="bigint", name="represented_agent_id")
     */
    private $representedAgentId;
    
   
    /**
     * @OneToOne(targetEntity="User", inversedBy="userRepresentedAgent")
     * @JoinColumn(name="users_id", referencedColumnName="id")
     */
    private $user;


    /**
     * @Column(type="bigint", name="users_id")
     */
    private $userId;

    /**
    * @Transient
    */
    private $typeInPt;

    
    public const TYPE_ADMINISTRATOR = "Administrator"; 
    public const TYPE_CONSORTIUM = "Consortium";
    public const TYPE_PUBLIC_AGENCY = "PublicAgency";
    public const TYPE_SUPPLIER = "Supplier";

 
    
    public const TYPE_USER = "User";

    public function getTypeInPt() {
        switch ($this->type) {

            case self::TYPE_ADMINISTRATOR:
                return "Administrator";

            case self::TYPE_CONSORTIUM:
                return "Consórcio";

            case self::TYPE_PUBLIC_AGENCY:
                return "Órgão Público";

            case self::TYPE_SUPPLIER:
                return "Fornecedor";           

            default:
                return "Tipo desconhecido";
        }
    }

    public function getId() {
        return $this->id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getType() {
        return $this->type;
    }

    public function setType($type) {
        $this->type = $type;
    }

    public function getRepresentedAgentId() {
        return $this->representedAgentId;
    }

    public function setRepresentedAgentId($representedAgentId) {
        $this->representedAgentId = $representedAgentId;
    }

    public function getUser() {
        return $this->user;
    }

    public function setUser($user) {
        $this->user = $user;
    }

}
