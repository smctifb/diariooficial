<?php
namespace Entity;

__loadCMS("Model");
/**
 * @Entity
 * @Table(name="notifications")
 * @author  Rauany Esperandim
 */
class Notification implements \Model {

    /**
     * @Id
     * @Column(type="integer", nullable=false, name="id")
     * @GeneratedValue
     */
    private $id;

    /**
     * @Column(type="string", length=255, name="title")
     */
    private $title;

    /**
     * @Column(type="string", length=255, name="message")
     */
    private $message;

    /**
     * @Column(type="datetime", name="created_at")
     */
    private $createdAt;

    /**
     * @Column(type="datetime", name="viewed_date")
     */
    private $viewedDt;

    /**
    * @Column(type="boolean", name="viewed", options={"default" : false})
    */
    private $viewed;

    /**
    * @Column(type="string", length=255, name="type")
    */
    private $type;

    /**
    * @Column(type="string", length=255, name="agent_type")
    */
    private $agentType;

    /**
    * @Column(type="integer", nullable=false, name="agent_id")
    */
    private $agentId;

    /**
    * @Column(type="integer", nullable=false, name="object_id")
    */
    private $objectId;
    

    public const TYPE_GUEST  = "guest";
    public const TYPE_ALERT_DEADLINE = "alert_deadline";
    public const TYPE_TIME_COMMITTED = "time_committed";
    public const TYPE_NEW_OFFICIAL_LETTER = "new_official_letter"; 
    public const TYPE_REQUEST_CONFIRMED = "request_confirmed";
    public const TYPE_REQUEST_CONFIRMED_ITEM = "request_confirmed_item";
    public const TYPE_REQUEST_COMMITTED = "request_committed";
    public const TYPE_REQUEST_COMMITTED_ITEM = "request_committed_item";
    public const TYPE_REQUEST_CANCELED  = "request_canceled";
    public const TYPE_REQUEST_CANCELED_ITEM = "request_canceled_item";
    public const TYPE_REQUEST_FINISHED  = "request_finished";



    public function __toArray()
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type,
            'createdAt' => $this->createdAt,
            'viewedDt' => $this->viewedDt,
            'viewed' => $this->viewed,
            'agentType' => $this->agentType,
            'agentId' => $this->agentId,
            
        ];
    }

    function getId() {
        return $this->id;
    }

    function setId($id) {
        $this->id = $id;
    }

    function getTitle() {
        return $this->title;
    }

    function setTitle($title) {
        $this->title = $title;
    }

    function getMessage() {
        return $this->message;
    }

    function setMessage($message) {
        $this->message = $message;
    }

    public function getCreatedAt(){
        return $this->createdAt;
    }

    public function setCreatedAt($createdAt){
        $this->createdAt = new \DateTime($createdAt);
    }

    public function getViewedDt(){
        return $this->viewedDt;
    }

    public function setViewedDt($viewedDt){
        $this->viewedDt = new \DateTime($viewedDt);
    }

    public function getViewed(){
        return $this->viewed;
    }

    public function setViewed($viewed) {
        $this->viewed = $viewed;
    }

    public function getType(){
        return $this->type;
    }

    public function setType($type) {
        $this->type = $type;
    }

    function getAgentType() {
        return $this->agentType;
    }

    function setAgentType($model) {
        $this->agentType = $model;
    }

    function getAgentId() {
        return $this->agentId;
    }

    function setAgentId($agentId) {
        $this->agentId = $agentId;
    }

    function getObjectId() {
        return $this->objectId;
    }

    function setObjectId($objectId) {
        $this->objectId = $objectId;
    }
}