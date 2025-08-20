<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="notification_schedule")
 */
class NotificationSchedule implements \Model
{
    /**
     * @Id
     * @GeneratedValue(strategy="AUTO")
     * @Column(type="bigint", name="id")
     */
    private $id;

    /**
     * @Column(type="integer", name="is_sent")
     */
    private $isSent;

    /**
     * @Column(type="string", length=255, name="email")
     */
    private $email;

    /**
     * @Column(type="string", length=45, name="type")
     */
    private $type;

    /**
     * @Column(type="bigint", name="entity_id")
     */
    private $entityId;  

    /**
     * @Column(type="string", length=45, name="entity")
     */
    private $entity;

    /**
     * @Column(type="datetime", name="created_at")
     */
    private $createdAt;

    /**
     * @Column(type="datetime", name="send_in")
     */
    private $sendIn;

    /**
     * @Column(type="datetime", name="sent_in")
     */
    private $sentIn;

    public const ENTITY_NOTIFICATION  = "Notification";
    public const ENTITY_OFFICIAL_LETTER = "OfficialLetter";

    public const TYPE_GUEST  = "guest";
    public const TYPE_TIME_COMMITTED = "time_committed";

    public function __toArray()
    {
        return [
            'id' => $this->id,
            'isSent' => $this->isSent,
            'email' => $this->email,
            'type' => $this->type,
            'entityId' => $this->entityId,
            'entity' => $this->entity,
            'createdAt' => $this->createdAt,
            'sendIn' => $this->sendIn,
        ];
    }

    // Getters and setters

    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function getIsSent()
    {
        return $this->isSent;
    }

    public function setIsSent($isSent)
    {
        $this->isSent = $isSent;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }

    public function getType()
    {
        return $this->type;
    }

    public function setType($type)
    {
        $this->type = $type;
    }

    public function getEntityId()
    {
        return $this->entityId;
    }

    public function setEntityId($entityId)
    {
        $this->entityId = $entityId;
    }

    public function getEntity()
    {
        return $this->entity;
    }

    public function setEntity($entity)
    {   
        $this->entity = $entity;
    }

    public function getCreatedAt()
    {
        return $this->createdAt;
    }

    public function setCreatedAt($createdAt)
    {   
        $this->createdAt = new \DateTime($createdAt);
    }

    public function getSendIn()
    {
        return $this->sendIn;
    }

    public function setSendIn($sendIn)
    {
        $this->sendIn = new \DateTime($sendIn);
    }

    public function getSentIn()
    {
        return $this->sentIn;
    }

    public function setSentIn($sentIn)
    {
        $this->sentIn = new \DateTime($sentIn);
    }

   
}
?>
