<?php

namespace Entity;

/**
 * @Entity
 * @Table(name="access_log")
 * @author Cledson Lodi
 */
class AccessLog {

    /**
     * @Id
     * @Column(type="integer", nullable=false, name="id")
     * @GeneratedValue
     */
    private $id;

    /**
     * @OneToOne(targetEntity="User", cascade={"persist", "merge"})
     * @JoinColumn(name="users_id", referencedColumnName="id")
     */
    private $user;

    /**
     * @Column(type="date", name="date")
     */
    private $date;

    /**
     * @Column(type="time", name="time")
     */
    private $time;

    /**
     * @Column(type="string", length=25, name="ip")
     */
    private $ip;

    /**
     * @Column(type="string", length=25, name="host")
     */
    private $host;

    /**
     * @Column(type="boolean", name="mobile", options={"default" : false})
     */
    private $mobile = false;


    function getId() {
        return $this->id;
    }

    function getDate() {
        return $this->date;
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

    function setDate($date = null) {
        $this->date = new \DateTime($date);
    }

    function setIp($ip) {
        $this->ip = $ip;
    }

    function setHost($host) {
        $this->host = $host;
    }

    function getMobile() {
        return $this->mobile;
    }

    function setMobile($mobile) {
        $this->mobile = $mobile;
    }

    public function getUser() {
        return $this->user;
    }

    public function setUser($user) {
        $this->user = $user;
    }

    public function getTime(){
        return $this->time;
    }

    public function setTime($time){
        $this->time = new \DateTime($time);
    }
}
