<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="admins")
 */
class Administrator implements \Model {
    /**
     * @Id
     * @GeneratedValue(strategy="AUTO")
     * @Column(type="bigint", name="id")
     * @author  Rauany Esperandim
     */
    private $id;

    /**
     * @Column(type="string", length=255, name="name")
     */
    private $name;


    /**
     * @Column(type="string", length=255, name="fantasy")
     */
    private $fantasy;

    /**
     * @Column(type="string", length=14, name="cnpj")
     */
    private $cnpj;

    /**
     * @Column(type="integer", name="super")
     */
    private $super;

    /**
     * @Column(type="string", length=255, name="email")
     */
    private $email;

    /**
     * @Column(type="string", length=45, name="phone")
     */
    private $phone;

    /**
     * @Column(type="string", length=45, name="cellphone")
     */
    private $cellphone;

    /**
     * @Column(type="string", length=255, name="number")
     */
    private $number;

    /**
     * @Column(type="string", length=255, name="street")
     */
    private $street;

    /**
     * @Column(type="string", length=255, name="complement")
     */
    private $complement;

    /**
     * @Column(type="string", length=255, name="neighborhood")
     */
    private $neighborhood;

    /**
     * @Column(type="string", length=255, name="postal_code")
     */
    private $postalCode;

    /**
     * @Column(type="date", name="created_at")
     */
    private $createdAt;

    /**
     * @Column(type="date", name="updated_at")
     */
    private $updatedAt;

    /**
     * @OneToOne(targetEntity="City", cascade={"persist", "merge"})
     * @JoinColumn(name="city_id", referencedColumnName="id")
     */
    private $city;

    public const STATUS_ACTIVE = "A";
    public const STATUS_INACTIVE = "I";
    public const STATUS_RESTRICT = "R";
    public const STATUS_WAITING = "W";
 
    public function __toArray() {
        return[
            "id" => $this->id,
            "name" => $this->name,
            "fantasy" => $this->fantasy,
            "cnpj" => $this->cnpj,
            "super" => $this->super,
            "email" => $this->email,
            "phone" => $this->phone,
            "cellphone" => $this->cellphone,
            "number" => $this->number,
            "street" => $this->street,
            "complement" => $this->complement,
            "neighborhood" => $this->neighborhood,
            "postal_code" => $this->postalCode,
            "created_at" => $this->createdAt,
            "updated_at" => $this->updatedAt,
            "city" => $this->city ? $this->city->__toArray() : null,
        ];
    }
    

     // Getters and Setters

     public function getId() {
        return $this->id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getName() {
        return $this->name;
    }

    public function setName($name) {
        $this->name = $name;
    }

    public function getFantasy() {
        return $this->fantasy;
    }

    public function setFantasy($fantasy) {
        $this->fantasy = $fantasy;
    }

    public function getCnpj() {
        return $this->cnpj;
    }

    public function setCnpj($cnpj) {
        $this->cnpj = $cnpj;
    }

    public function getSuper() {
        return $this->super;
    }

    public function setSuper($super) {
        $this->super = $super;
    }

    public function getEmail() {
        return $this->email;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function getPhone() {
        return $this->phone;
    }

    public function setPhone($phone) {
        $this->phone = $phone;
    }

    public function getCellphone() {
        return $this->cellphone;
    }

    public function setCellphone($cellphone) {
        $this->cellphone = $cellphone;
    }

    public function getNumber() {
        return $this->number;
    }

    public function setNumber($number) {
        $this->number = $number;
    }

    public function getStreet() {
        return $this->street;
    }

    public function setStreet($street) {
        $this->street = $street;
    }

    public function getComplement() {
        return $this->complement;
    }

    public function setComplement($complement) {
        $this->complement = $complement;
    }

    public function getNeighborhood() {
        return $this->neighborhood;
    }

    public function setNeighborhood($neighborhood) {
        $this->neighborhood = $neighborhood;
    }

    public function getPostalCode() {
        return $this->postalCode;
    }

    public function setPostalCode($postalCode) {
        $this->postalCode = $postalCode;
    }

    public function getCreatedAt() {
        return $this->createdAt;
    }

    public function setCreatedAt($createdAt) {
        $this->createdAt = new \DateTime($createdAt);
    }

    public function getUpdatedAt() {
        return $this->updatedAt;
    }

    public function setUpdatedAt($updatedAt) {
        $this->updatedAt = new \DateTime($updatedAt);
    }

    public function getCity() {
        return $this->city;
    }

    public function setCity($city) {
        $this->city = $city;
    }

   
}
