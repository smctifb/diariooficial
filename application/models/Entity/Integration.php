<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="integration")
 * @author Cledson Lodi
 */
class Integration implements \Model 
{

    /**
     * @Id
     * @Column(type="integer", nullable=false, name="id")
     * @GeneratedValue
     */
    private $id;

    /**
     * @Column(type="string", length=500, name="refresh_token")
     */
    private $refreshToken;

    /**
     * @Column(type="string", length=500, name="access_token")
     */
    private $accessToken;

    /**
     * @Column(type="datetime", name="updated_at")
     */
    private $updatedAt;

    

    public function __toArray() {
        return [
            'id' => $this->id,
            'refreshToken' => $this->refreshToken,
            'accessToken' => $this->accessToken,
            'updatedAt' => $this->updatedAt->format('Y-m-d H:i:s'),
        ];
    }

    public function __toArrayRemoteSelect(): array {
        return [
            'id' => $this->id,
            'field01' => $this->refreshToken
        ];
    }



    function getId() {
        return $this->id;
    }

    function setId($id) {
        $this->id = $id;
    }


    
    function getRefreshToken() {
        return $this->refreshToken;
    }

    function setRefreshToken($refreshToken) {
        $this->refreshToken = $refreshToken;
    }


    
    function getAccessToken() {
        return $this->accessToken;
    }

    function setAccessToken($accessToken) {
        $this->accessToken = $accessToken;
    }



    function getUpdatedAt() {
        return $this->updatedAt;
    }

    function setUpdatedAt($updatedAt) {
        $this->updatedAt = new \DateTime($updatedAt);
    }
}