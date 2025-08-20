<?php

namespace Entity;

/**
 * @Entity
 * @Table(name="security_log")
 * @author  Cledson Lodi
 */
class SecurityLog {

    /**
     * @Id
     * @Column(type="integer", nullable=false, name="slg_id")
     * @GeneratedValue
     */
    private $id;

    /**
     * @Column(type="string", length=25, name="slg_ip")
     */
    private $ip;

    /**
     * @Column(type="date", name="slg_date")
     */
    private $date;

    /**
     * @Column(type="time", name="slg_time")
     */
    private $time;

    /**
     * @Column(type="string", length=50, name="slg_area")
     */
    private $area;

    /**
     * @Column(type="string", length=25, name="slg_action")
     */
    private $action;

    /**
     * @Column(type="string", name="slg_post")
     */
    private $post;

    /**
     * @Column(type="string", name="slg_get")
     */
    private $get;

    public function getId() {
        return $this->id;
    }

    public function getIp() {
        return $this->ip;
    }

    public function getPost() {
        return $this->post;
    }

    public function getGet() {
        return $this->get;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function setIp($ip) {
        $this->ip = $ip;
    }

    public function setPost($post) {
        $this->post = $post;
    }

    public function setGet($get) {
        $this->get = $get;
    }

    public function getAction() {
        return $this->action;
    }

    public function setAction($action) {
        $this->action = $action;
    }

    public function getArea() {
        return $this->area;
    }

    public function setArea($area) {
        $this->area = $area;
    }

    public function getDate(){
        return $this->date;
    }

    public function setDate($date){
        $this->date = new \DateTime($date);
    }

    public function getTime() {
        return $this->time;
    }
 
    public function setTime($time){
        $this->time = new \DateTime($time);
    }
}
