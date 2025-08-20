<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="persons")
 * @author Cledson Lodi
 */
class Person implements \Model {

    public function __construct() {
        // Constructor code if needed
    }

    /**
     * @Id
     * @GeneratedValue(strategy="AUTO")
     * @Column(type="bigint", name="id")
     */
    private $id;

    /**
     * @Column(type="string", length=255, name="name")
     */
    private $name;

    /**
     * @Column(type="string", length=255, name="email")
     */
    private $email;

    /**
     * @Column(type="string", length=30, name="level")
     */
    private $level;

    /**
     * @Column(type="string", length=11, name="cpf")
     */
    private $cpf;

    /**
     * @Column(type="date", name="created_at")
     */
    private $createdAt;

    /**
     * @Column(type="date", name="updated_at")
     */
    private $updatedAt;

    /**
     * @Column(type="string", length=120, name="street")
     */
    private $street;

    /**
     * @Column(type="string", length=100, name="number")
     */
    private $number;

    /**
     * @Column(type="string", length=100, name="complement")
     */
    private $complement;

    /**
     * @Column(type="string", length=50, name="neighborhood")
     */
    private $neighborhood;

    /**
     * @Column(type="string", length=8, name="postal_code")
     */
    private $postalCode;

    /**
     * @Column(type="string", length=20, name="cellphone")
     */
    private $cellphone;

    /**
     * @Column(type="string", length=20, name="phone")
     */
    private $phone;

    /**
     * @Column(type="text", name="observations")
     */
    private $observations;

    /**
     * @OneToOne(targetEntity="City", cascade={"persist", "merge"})
     * @JoinColumn(name="city_id", referencedColumnName="id")
     */
    private $city;

    /**
     * @OneToMany(targetEntity="User", mappedBy="person", cascade={"persist", "remove", "merge"})
     */
    private $users;

    /**
    * @Transient
    */
    private $state;


    public function __toArray() {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'level' => $this->level,
            'cpf' => $this->cpf,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
            'street' => $this->street,
            'number' => $this->number,
            'complement' => $this->complement,
            'neighborhood' => $this->neighborhood,
            'postalCode' => $this->postalCode,
            'cellphone' => $this->cellphone,
            'phone' => $this->phone,
            'observations' => $this->observations,
            'city' => $this->city->__toArray()
        ];
    }


    public function __toArrayRemoteSelect(): array {
        return [
            'id' => $this->id,
            'field01' => $this->name,
            'field02' => formatCpfCnpj($this->cpf),
        ];
    }

    // Getters and Setters

    public function getId() {
        return $this->id;
    }

    public function getName() {
        return $this->name;
    }

    public function setName($name) {
        $this->name = $name;
    }

    public function getEmail() {
        return $this->email;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function getLevel() {
        return $this->level;
    }

    public function setLevel($level) {
        $this->level = $level;
    }

    public function getCpf() {
        return $this->cpf;
    }

    public function setCpf($cpf) {
        $this->cpf = $cpf;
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

    public function getStreet() {
        return $this->street;
    }

    public function setStreet($street) {
        $this->street = $street;
    }

    public function getNumber() {
        return $this->number;
    }

    public function setNumber($number) {
        $this->number = $number;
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

    public function getCellphone() {
        return $this->cellphone;
    }

    public function setCellphone($cellphone) {
        $this->cellphone = $cellphone;
    }

    public function getPhone() {
        return $this->phone;
    }

    public function setPhone($phone) {
        $this->phone = $phone;
    }

    public function getObservations() {
        return $this->observations;
    }

    public function setObservations($observations) {
        $this->observations = $observations;
    }

    public function getCity() {
        return $this->city;
    }

    public function setCity($city) {
        $this->city = $city;
    }

    public function getUsers() {
        return $this->users;
    }

    public function setUsers($users) {
        $this->users = $users;
    }

   
}