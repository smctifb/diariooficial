<?php

namespace Entity;

/**
 * @Entity
 * @Table(name="error_log")
 * @author  Cledson Lodi
 */
class ErrorLog {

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
     * @Column(type="string", length=255, name="message")
     */
    private $message;

    /**
     * @Column(type="string", length=50, name="parameter")
     */
    private $parameter;

    /**
     * @Column(type="string", length=50, name="error_type")
     */
    private $type;

    /**
     * @Column(type="string", length=50, name="area")
     */
    private $area;

    /**
     * @Column(type="string", length=25, name="action")
     */
    private $action;

    /**
     * @Column(type="string", name="post")
     */
    private $post;

    function getId() {
        return $this->id;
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

    function setIp($ip) {
        $this->ip = $ip;
    }

    function setHost($host) {
        $this->host = $host;
    }

    function getPost() {
        return $this->post;
    }

    function setPost($post) {
        $this->post = $post;
    }

    public function getDate(){
        return $this->date;
    }

    public function setDate($date) {
        $this->date = new \DateTime($date);
    }

    public function getTime() {
        return $this->time;
    }

    public function setTime($time){
        $this->time = new \DateTime($time);
    }

    public function getMessage(){
        return $this->message;
    }

    public function setMessage($message){
        $this->message = $message;
    }

    public function getParameter(){
        return $this->parameter;
    }

    public function setParameter($parameter) {
        $this->parameter = $parameter;
    }

    public function getType(){
        return $this->type;
    }

    public function setType($type) {
        $this->type = $type;
    }

    public function getArea(){
        return $this->area;
    }

    public function setArea($area){
        $this->area = $area;
    }

    public function getAction(){
        return $this->action;
    }

    public function setAction($action){
        $this->action = $action;
    }
}
