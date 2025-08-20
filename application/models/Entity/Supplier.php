<?php

namespace Entity;

__loadCMS("Model");

/**
 * @Entity
 * @Table(name="supplier")
 * @author  Rauany Esperandim
 */
class Supplier implements \Model {

 
    /**
     * @Id
     * @GeneratedValue(strategy="AUTO")
     * @Column(type="bigint", name="sup_id")
     */
    private $id;

    /**
     * @Column(type="string", length=255, name="sup_name")
     */
    private $name;

    /**
     * @Column(type="string", length=150, name="sup_fantasy")
     */
    private $fantasy;

   
    /**
     * @Column(type="string", length=255, name="sup_email")
     */
    private $email;

    /**
     * @Column(type="string", length=255, name="sup_cnpj")
     */
    private $cnpj;


    /**
     * @Column(type="string", length=3, name="sup_receivment_type")
     */
    private $receivmentType;

    /**
     * @Column(type="string", length=30, name="sup_pix_key_type")
     */
    private $pixKeyType;

    /**
     * @Column(type="string", length=500, name="sup_pix_key")
     */
    private $pixKey;

    /**
     * @Column(type="string", length=10, name="sup_agency")
     */
    private $agency;

    /**
     * @Column(type="string", length=1, name="sup_agency_digit")
     */
    private $agencyDigit;

    /**
     * @Column(type="string", length=30, name="sup_account")
     */
    private $account;

    /**
     * @Column(type="string", length=1, name="sup_account_digit")
     */
    private $accountDigit;

    /**
     * @Column(type="string", length=30, name="sup_account_type")
     */
    private $accountType;

    /**
     * @Column(type="string", length=1, name="sup_status")
     */
    private $status;

    /**
     * @Column(type="date", name="sup_created_at")
     */
    private $createdAt;

    /**
     * @Column(type="date", name="sup_updated_at")
     */
    private $updatedAt;

    /**
     * @Column(type="string", length=255, name="sup_street")
     */
    private $street;

    /**
     * @Column(type="string", length=255, name="sup_number")
     */
    private $number;

    /**
     * @Column(type="string", length=45, name="sup_neighborhood")
     */
    private $neighborhood;

    /**
     * @Column(type="string", length=8, name="sup_postal_code")
     */
    private $postalCode;

    /**
     * @Column(type="string", length=255, name="sup_complement")
     */
    private $complement;

    /**
     * @Column(type="string", length=20, name="sup_phone")
     */
    private $phone;

    /**
     * @OneToOne(targetEntity="City", cascade={"persist", "merge"})
     * @JoinColumn(name="city_cit_id", referencedColumnName="cit_id")
     */
    private $city;

    /**
     * @OneToOne(targetEntity="Bank", cascade={"persist", "merge"})
     * @JoinColumn(name="banks_bnk_id", referencedColumnName="bnk_id")
     */
    private $bank;

    /**
     * @OneToOne(targetEntity="Person")
     * @JoinColumn(name="persons_pes_id", referencedColumnName="pes_id")
     */
    private $person;


    /**
     * @OneToOne(targetEntity="SupplierCategory")
     * @JoinColumn(name="suppliers_categories_sct_id", referencedColumnName="sct_id")
     */
    private $category;

    /**
     * @OneToOne(targetEntity="Importation", cascade={"persist", "merge"})
     * @JoinColumn(name="importation_imp_id", referencedColumnName="imp_id")
     */
    private $importation;

    /**
     * @OneToMany(targetEntity="ItemPriceAgreement", mappedBy="supplier")
     */
    private $itemsPriceAgreement;
    

    /**
    * @Transient
    */
    private $state;

    public const STATUS_ACTIVE = "A";
    public const STATUS_INACTIVE = "I";
    public const STATUS_RESTRICT = "R";
    public const STATUS_WAITING = "W";

    public function __toArray() {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'fantasy' => $this->fantasy,
            'email' => $this->email,
            'cnpj' => $this->cnpj,
            'receivmentType' => $this->receivmentType,
            'pixKeyType' => $this->pixKeyType,
            'pixKey' => $this->pixKey,
            'agency' => $this->agency,
            'agencyDigit' => $this->agencyDigit,
            'account' => $this->account,
            'accountDigit' => $this->accountDigit,
            'accountType' => $this->accountType,
            'status' => $this->status,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
            'street' => $this->street,
            'number' => $this->number,
            'neighborhood' => $this->neighborhood,
            'postalCode' => $this->postalCode,
            'category' => $this->getCategory() ? $this->getCategory()->__toArray() : [],
            'phone' => $this->phone,
            'person' => [
                'id' => $this->getPerson()->getId(),
                'name' => $this->getPerson()->getName(),
                'cpf' => $this->getPerson()->getCpf(),
            ],
            'bank' => $this->getBank() ? $this->getBank()->__toArray() : [],
            'city' => $this->getCity() ? $this->getCity()->__toArray() : []
        ];
    }

    public function __toArrayRemoteSelect(): array {
        return [
            'id' => $this->id,
            'field01' => $this->name,
            'field02' => formatCpfCnpj($this->cnpj),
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

    public function getFantasy() {
        return $this->fantasy;
    }

    public function setFantasy($fantasy) {
        $this->fantasy = $fantasy;
    }

    public function getEmail() {
        return $this->email;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function getCnpj() {
        return $this->cnpj;
    }

    public function setCnpj($cnpj) {
        $this->cnpj = $cnpj;
    }

    public function getReceivmentType() {
        return $this->receivmentType;
    }

    public function setReceivmentType($receivmentType) {
        $this->receivmentType = $receivmentType;
    }

    public function getPixKeyType() {
        return $this->pixKeyType;
    }

    public function setPixKeyType($pixKeyType) {
        $this->pixKeyType = $pixKeyType;
    }

    public function getPixKey() {
        return $this->pixKey;
    }

    public function setPixKey($pixKey) {
        $this->pixKey = $pixKey;
    }

    public function getAgency() {
        return $this->agency;
    }

    public function setAgency($agency) {
        $this->agency = $agency;
    }

    public function getAgencyDigit() {
        return $this->agencyDigit;
    }

    public function setAgencyDigit($agencyDigit) {
        $this->agencyDigit = $agencyDigit;
    }

    public function getAccount() {
        return $this->account;
    }

    public function setAccount($account) {
        $this->account = $account;
    }

    public function getAccountDigit() {
        return $this->accountDigit;
    }

    public function setAccountDigit($accountDigit) {
        $this->accountDigit = $accountDigit;
    }

    public function getAccountType() {
        return $this->accountType;
    }

    public function setAccountType($accountType) {
        $this->accountType = $accountType;
    }

    public function getStatus() {
        return $this->status;
    }

    public function setStatus($status) {
        $this->status = $status;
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

    public function getPhone() {
        return $this->phone;
    }

    public function setPhone($phone) {
        $this->phone = $phone;
    }

    public function getCity() {
        return $this->city;
    }

    public function setCity($city) {
        $this->city = $city;
    }

    public function getState(){
        return $this->city->getState();
    }

    public function getPerson() {
        return $this->person;
    }

    public function setPerson($person) {
        $this->person = $person;
    }

    public function getCategory() {
        return $this->category;
    }

    public function setCategory($category) {
        $this->category = $category;
    }

    public function getComplement() {
        return $this->complement;
    }

    public function setComplement($complement) {
        $this->complement = $complement;
    }

    public function getBank() {
        return $this->bank;
    }

    public function setBank($bank) {
        $this->bank = $bank;
    }

    public function getImportation(){
        return $this->importation;
    }

    public function setImportation($importation){
        $this->importation = $importation;
    }

    
}
