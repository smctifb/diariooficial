<?php
namespace Entity;

/**
 * @Entity
 * @Table(name="reports_log")
 * @author  Cledson Lodi
 */
class ReportLog {

    /**
     * @Id
     * @Column(type="integer", nullable=false, name="id")
     * @GeneratedValue
     */
    private $id;

    /**
     * @Column(type="string", length=25, name="ip")
     */
    private $ip;

    /**
     * @Column(type="string", length=25, name="host")
     */
    private $host;

    /**
     * @Column(type="date", name="date")
     */
    private $date;

    /**
     * @Column(type="time", name="time")
     */
    private $time;

    /**
     * @Column(type="string", length=50, name="model")
     */
    private $model;

    /**
     * @Column(type="string", name="post")
     */
    private $post;

    /**
     * @OneToOne(targetEntity="Person", cascade={"persist", "merge"})
     * @JoinColumn(name="person_id", referencedColumnName="id")
     */
    private $person;

    function getId() {
        return $this->id;
    }

    function getIp() {
        return $this->ip;
    }

    function getHost() {
        return $this->host;
    }

    function getDate() {
        return $this->date;
    }

    function getTime() {
        return $this->time;
    }

    function getModel() {
        return $this->model;
    }

    function getPost() {
        return $this->post;
    }

    function getPerson() {
        return $this->person;
    }

    function setId($id) {
        $this->id = $id;
    }

    function setIp($ip) {
        $this->ip = $ip;
    }

    function setHost($host) {
        $this->host = $host;
    }

    function setDate($date = null) {
        $this->date = new \DateTime($date);
    }

    function setTime($time = null) {
        $this->time = new \DateTime($time);
    }

    function setModel($model) {
        $this->model = $model;
    }

    function setPost($post) {
        $this->post = $post;
    }

    function setPerson($person) {
        $this->person = $person;
    }
}