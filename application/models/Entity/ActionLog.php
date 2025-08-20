<?php

namespace Entity;

/**
 * @Entity
 * @Table(name="actions_log")
 * @author  Cledson Lodi
 */
class ActionLog {

    /**
     * @Id
     * @Column(type="integer", nullable=false, name="id")
     * @GeneratedValue
     */
    private $id;

    /**
     * @Column(type="string", length=50, name="model")
     */
    private $model;

    /**
     * @Column(type="string", length=25, name="action")
     */
    private $action;

    /**
     * @Column(type="string", name="description")
     */
    private $description;

    /**
     * @Column(type="date", name="date")
     */
    private $date;

    /**
     * @OneToOne(targetEntity="User", cascade={"persist", "merge"})
     * @JoinColumn(name="users_id", referencedColumnName="id")
     */
    private $user;

    /**
     * @Column(type="string", name="object")
     */
    private $object;

    /**
     * @Column(type="string", length=25, name="ip")
     */
    private $ip;

    /**
     * @Column(type="string", length=25, name="host")
     */
    private $host;

    /**
     * @Column(type="time", name="time")
     */
    private $time;

    /**
     * @Column(type="integer", name="model_id")
     */
    private $modelId;

    /**
     * Declaraçaõ de constantes públicas
     */
    public const ACTION_INCLUDE = "Include";
    public const ACTION_UPDATE = "Update";
    public const ACTION_DELETE = "Delete";
    public const ACTION_DETAIL = "Detail";

    
    function getId() {
        return $this->id;
    }

    function getModel() {
        return $this->model;
    }

    function getAction() {
        return $this->action;
    }

    function getDescription() {
        return $this->description;
    }

    function getDate() {
        return $this->date;
    }

    function getUser() {
        return $this->user;
    }

    function getObject() {
        return $this->object;
    }

    function getIp() {
        return $this->ip;
    }

    function getHost() {
        return $this->host;
    }

    function setId($id) {
        $this->id = $id;
    }

    function setModel($model) {
        $this->model = $model;
    }

    function setAction($action) {
        $this->action = $action;
    }

    function setDescription($description) {
        $this->description = $description;
    }

    function setDate($date = null) {
        $this->date = new \DateTime($date);
        return $this;
    }

    function setUser($user) {
        $this->user = $user;
    }

    function setObject($object) {
        $this->object = $object;
    }

    function setIp($ip) {
        $this->ip = $ip;
    }

    function setHost($host) {
        $this->host = $host;
    }

    function getTime() {
        return $this->time;
    }

    public function setTime($time) {
        $this->time = new \DateTime($time);
    }

    function getModelId() {
        return $this->modelId;
    }

    function setModelId($modelId) {
        $this->modelId = $modelId;
    }
}