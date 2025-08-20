<?php

require_once APPPATH . "controllers/dao/GenericCtrl.php";
require_once APPPATH . "controllers/util/TripleDES.php";

/**
 * Classe de controle de "Pessoas" e acesso
 * 
 * @author Cledson Lodi <cledson@imaxis.com.br>
 */
class PersonCtrl extends GenericCtrl {

    var $model = "Person";


    /**
     * Construtor padrão
     * 
     */
    public function __construct() {
        parent::__construct($this->model);
        parent::setConnection($this->model);
    }

   
   

    /**
     * Metodo para verificar se o e-mail existe na base de dados para 
     * possível recuperação de senha
     * 
     * @param type $email
     * @return array
     */
    public function getResendPasswordForEmail($email) {
        $qb = $this->manager->createQuery("SELECT person FROM Entity\Person person WHERE person.email = '" . $email . "' AND person NOT INSTANCE OF Entity\Paciente")->setMaxResults(1);
        $person = $qb->getResult();
        if (count($person) > 0) {
            $person = $person[0];
            if ($person instanceof Entity\Person) {
                $return = array(
                    "status" => true,
                    "person" => $person,
                );
            } else {
                $return = array(
                    "status" => false,
                    "error" => array(
                        "message" => "E-mail Inválido ou Inexistente em nossa Base de dados",
                        "parameter_name" => "email",
                        "type" => "invalid"
                    )
                );
            }
        } else {
            $return = array(
                "status" => false,
                "error" => array(
                    "message" => "E-mail Inválido ou Inexistente em nossa Base de dados",
                    "parameter_name" => "email",
                    "type" => "invalid"
                )
            );
        }
        return $return;
    }



    /**
     * Função que retorna uma pessoa de acordo com o cpf informado
     * 
     * 
     * @param string $cpf
     * @return Entity\person
     */
    public function getPersonFromCpf($cpf) {
        $qb = $this->manager->createQuery("SELECT p FROM Entity\Person p WHERE p.cpf = '" . $cpf . "'")->setMaxResults(1);
        $person = $qb->getResult();
        return count($person) > 0 ? $person[0]: null;
    }
    


    /**
     * Gera o token de Authentication (bearer) para acesso via api<br>
     * Token será criptografado em 3DES e conterá, respectivamente:
     * Id da pessoa | token do dispositivo | stamp da geração 
     *
     * @param \Entity\Person $person
     * @param string $deviceToken
     * @return string
     */
    public function generateToken(\Entity\Person $person, $deviceToken){
        __loadCMS("TripleDES");
        $tripleDES = new TripleDES();
        $str = $person->getId()."|".(!empty($deviceToken) ? $deviceToken : "")."|".time();
        $token = $tripleDES->encrypt($str);
        return $token;
    }


    
    /**
     * Extrai as informações do token<br>
     * Se válido, o token conterá, respectivamente:
     * Id da pessoa | token do dispositivo | stamp da geração 
     *
     * @param string $token
     * @return Array
     */
    public function extractInfoToken($token){
        try {
            __loadCMS("TripleDES");
            $tripleDES = new TripleDES();
            $info = explode("|", $tripleDES->decrypt($token));
            if(isset($info[0]) && is_numeric($info[0])){
                $person = $this->getObject($info[0]);
                if($person){        
                    return (object) ["status" => true, 
                            "data" => (object) [
                                        "person" => $person, 
                                        "level" => str_replace("Entity\\", "", $person->getProfile()->getLevel()),
                                        "device" => isset($info[1]) ? $info[1] : null, 
                                        "stamp" => isset($info[2]) ? $info[2] : null
                                    ],
                            "message" => "Token descriptografado com sucesso"];
                } else {
                    return (object) ["status" => false, "data" => [], "message" => "Token de acesso inválido."];
                }
            } else {
                return (object) ["status" => false, "data" => [], "message" => "Token de acesso inválido."];
            }
        } catch (Exception $e){
            return (object) ["status" => false, "data" => [], "message" => $e->getMessage()];
        }
        
    }

    

    /**
     * Retorna uma lista de Pessoas de acordo com o tipo de modelo informado
     * 
     * @param String $entity
     * @return Array
     */
    public function getActivePersons($entity) {
        $qb = $this->manager->createQuery("SELECT e FROM Entity\\".$entity." e " .
                                          "WHERE e.status = 'A' AND e.blocked = FALSE " . 
                                          "ORDER BY e.name ASC");                          
        return $qb->getResult();
    }


    /**
     * Retorna a lista de permissões do usuário 
     *
     * @param int $pesId
     * @return Array
     */
    public function getUserPermissions($pesId) {
        $qb = $this->manager->createQuery("SELECT usp FROM Entity\\UserPermission usp " .
                                          "WHERE usp.userId = ".$pesId." ");                          
        return $qb->getResult();
    }


    /**
    * Método resumido 
    * 
    * @param string $name
    * @param string $cpf
    * @param string $email
    * @param string $phone
    * @param string $city
    * 
    * @return Entity\Person
    */

    public function saveSimplePerson($name, $cpf, $email, $phone, $city) {
        $person = new Entity\Person();
        $person->setName($name);
        $person->setCpf($cpf);
        $person->setEmail($email);
        $person->setPhone($phone);
        $person->setCity($city);
        return $person;
    }


    public function savePerson($request){
        __loadCMS("GenericCtrl");
        $cityCtrl = new GenericCtrl("City");
        $city  = $cityCtrl->getObject($request->address->city->id);

        $person = new Entity\Person();
        $person->setCpf(removeSeparators($request->responsible->cpf));
        $person->setName(mb_strtoupper($request->responsible->name));
        $person->setEmail($request->contact->email);
        $person->setPhone(removeSeparators($request->contact->phone));
        $person->setCreatedAt(date("Y-m-d"));
        $person->setCity($city);
        $person->setStreet(mb_strtoupper($request->address->street));
        $person->setNeighborhood(mb_strtoupper($request->address->neighborhood));
        $person->setNumber($request->address->number);
        $person->setPostalCode(removeSeparators($request->address->postalCode));
        return $this->save($person);
    }
}