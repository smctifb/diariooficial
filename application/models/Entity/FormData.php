<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="form_data")
 */
class FormData implements \Model {
    /**
     * @Id
     * @GeneratedValue(strategy="AUTO")
     * @Column(type="bigint", name="id")
     * @author  Cledson Lodi
     */
    private $id;

    /**
     * @Column(type="string", length=255, name="name")
     */
    private $name;

    /**
     * @Column(type="string", length=255, name="marital_status")
     */
    private $maritalStatus;

    /**
     * @Column(type="string", length=14, name="document")
     */
    private $document;

    /**
     * @Column(type="string", length=30, name="ctps")
     */
    private $ctps;

    /**
     * @Column(type="date", name="ctps_date")
     */
    private $ctpsDate;

    /**
     * @Column(type="string", length=30, name="rg")
     */
    private $rg;

    /**
     * @Column(type="date", name="rg_date")
     */
    private $rgDate;

    /**
     * @Column(type="string", length=100, name="race")
     */
    private $race;

    /**
     * @Column(type="date", name="birth_date")
     */
    private $birthDate;

    /**
     * @Column(type="string", length=255, name="file")
     */
    private $file;

    /**
     * @Column(type="string", length=255, name="email")
     */
    private $email;

    /**
     * @Column(type="string", length=45, name="phone")
     */
    private $phone;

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
     * @Column(type="string", length=10, name="postal_code")
     */
    private $postalCode;

    /**
     * @Column(type="date", name="created_at")
     */
    private $createdAt;

    /**
     * @Column(type="string", length=255, name="consort_name")
     */
    private $consortName;

    /**
     * @Column(type="string", length=255, name="consort_document")
     */
    private $consortDocument;

    /**
     * @Column(type="date", name="consort_birthay")
     */
    private $consortBirthDate;


    /**
     * @Column(type="string", length=255, name="consort_file")
     */
    private $consortFile;

    /**
     * @Column(type="string", length=255, name="role")
     */
    private $role;

    
    /**
     * @Column(type="string", length=255, name="workplace")
     */
    private $workplace;

    /**
     * @Column(type="string", length=255, name="city")
     */
    private $city;

    /**
     * @Column(type="string", length=255, name="state")
     */
    private $state;

    /**
     * @Column(type="integer", name="form_id")
     */
    private $formId;

    /**
     * @Column(type="integer", name="num_dependents")
     */
    private $numDependents;

    /**
     * @Column(type="string", length=255, name="status")
     */
    private $status;

 
    public function __toArray() {
        return[
            "id" => $this->id,
            "name" => $this->name,
            "birthDate" => !empty($this->birthDate) ? $this->birthDate->format('Y-m-d') : null,
            "document" => $this->document,
            "ctps" => $this->ctps,
            "ctpsDate" => !empty($this->ctpsDate) ? $this->ctpsDate->format('Y-m-d') : null,
            "rg" => $this->rg,
            "rgDate" => !empty($this->rgDate) ? $this->rgDate->format('Y-m-d') : null,
            "maritalStatus" => $this->maritalStatus,
            "race" => $this->race,
            "email" => $this->email,
            "phone" => $this->phone,
            "city" => $this->city,
            "street" => $this->street,
            "role" => $this->role,
            "consortName" => $this->consortName,
            "consortDocument" => $this->consortDocument,
            "consortFile" => $this->consortFile,
            "consortBirthDate" => !empty($this->consortBirthDate) ? $this->consortBirthDate->format('Y-m-d') : null,
            "state" => $this->state,
            "number" => $this->number,
            "street" => $this->street,
            "complement" => $this->complement,
            "neighborhood" => $this->neighborhood,
            "postal_code" => $this->postalCode,
            "status" => $this->status,
            "created_at" => $this->createdAt->format('Y-m-d'),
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



    public function getBirthDate() {
        return $this->birthDate;
    }

    public function setBirthDate($birthDate) {
        $this->birthDate = new \DateTime($birthDate);;
    }


    public function getFile() {
        return $this->file;
    }

    public function setFile($file) {
        $this->file = $file;
    }



    public function getDocument() {
        return $this->document;
    }

    public function setDocument($document) {
        $this->document = $document;
    }


    public function getCtps() {
        return $this->ctps;
    }

    public function setCtps($ctps) {
        $this->ctps = $ctps;
    }


    public function getCtpsDate() {
        return $this->ctpsDate;
    }

    public function setCtpsDate($ctpsDate) {
        $this->ctpsDate = new \DateTime($ctpsDate);;
    }


    public function getRg() {
        return $this->rg;
    }

    public function setRg($rg) {
        $this->rg = $rg;
    }


    public function getRgDate() {
        return $this->rgDate;
    }

    public function setRgDate($rgDate) {
        $this->rgDate = new \DateTime($rgDate);;
    }


    public function getRace() {
        return $this->race;
    }

    public function setRace($race) {
        $this->race = $race;
    }
    

    public function getMaritalStatus() {
        return $this->maritalStatus;
    }

    public function setMaritalStatus($maritalStatus) {
        $this->maritalStatus = $maritalStatus;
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


    public function getConsortName() {
        return $this->consortName;
    }

    public function setConsortName($consortName) {
        $this->consortName = $consortName;
    }


    public function getConsortDocument() {
        return $this->consortDocument;
    }

    public function setConsortDocument($consortDocument) {
        $this->consortDocument = $consortDocument;
    }



    public function getConsortFile() {
        return $this->consortFile;
    }

    public function setConsortFile($consortFile) {
        $this->consortFile = $consortFile;
    }



    public function getConsortBirthDate() {
        return $this->consortBirthDate;
    }

    public function setConsortBirthDate($consortBirthDate) {
        $this->consortBirthDate = new \DateTime($consortBirthDate);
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



    public function getCity() {
        return $this->city;
    }

    public function setCity($city) {
        $this->city = $city;
    }


    public function getState() {
        return $this->state;
    }

    public function setState($state) {
        $this->state = $state;
    }



    public function getRole() {
        return $this->role;
    }

    public function setRole($role) {
        $this->role = $role;
    }



    public function getWorkplace() {
        return $this->workplace;
    }

    public function setWorkplace($workplace) {
        $this->workplace = $workplace;
    }

    

    public function getStatus() {
        return $this->status;
    }

    public function setStatus($status) {
        $this->status = $status;
    }


    public function getFormId() {
        return $this->formId;
    }

    public function setFormId($formId) {
        $this->formId = $formId;
    }



    public function getNumDependents() {
        return $this->numDependents;
    }

    public function setNumDependents($numDependents) {
        $this->numDependents = $numDependents;
    }
}