<?php

require_once APPPATH . "controllers/dao/GenericCtrl.php";
require_once APPPATH . "controllers/util/TripleDES.php";

/**
 * Classe de controle de "User" e acesso
 * 
 * @author Rauany Esperandim <rauany@imaxis.com.br>
 */
class UserCtrl extends GenericCtrl {

    var $model = "User";


    /**
     * Construtor padrão
     * 
     */
    public function __construct() {
        parent::__construct($this->model);
        parent::setConnection($this->model);
    }

    
    /**
     * Realiza o login no sistema<br>
     * Se login correto, gera o token de acesso (a ser utilizado nas conexões via API)
     * 
     * @param string $login
     * @param string $password
     * @param string $deviceToken
     * @param boolean $isMobile
     * @return Array
     */
    public function validateLoginUser($email, $password, $deviceToken = null, $isMobile=false) {
        $return = null;
        $qb = $this->manager->createQuery("SELECT user " .
                                          "FROM Entity\User user " .
                                          "WHERE user.email = '".trim($email)."'")
                                          ->setMaxResults(1);
        $user = $qb->getResult();
        if (count($user) > 0) {
            $user = $user[0];
            if (!$user->getBlocked()) {            
                if ($this->tripleDES->decrypt($user->getPassword()) == $password) {
                        __loadCMS("AccessLogCtrl");
                        $accessLogCtrl = new AccessLogCtrl();
                        $accessLogCtrl->saveAccess($user, $isMobile); 
                        $arrayPermissions = [];
                        $person = $user->getPerson();
                        $arrayPermissions = $user->getProfile()->getPermissions()->toArray();
                        $isUserDerived = false;

                        //print_r($this->getPermissions($user)).'  @@ ';
                        //print_r(unserialize(serialize($this->getPermissions($user))));
                        //print_r($this->getPermissions($user, $representedAgent));

                        $return = [
                            "status" => true,
                        
                            "sessionData" => json_encode([
                                "person" => [ 
                                    "id" => $person->getId(),
                                    "name" => $person->getName(),
                                    "level" => str_replace("Entity\\", "", $user->getProfile()->getLevel()),
                                    "user" => [
                                        "id" => $user->getId(),
                                        "email" => $user->getEmail(),
                                        "level" => str_replace("Entity\\", "", $user->getProfile()->getLevel()),
                                    ],
                                    "contact" => [
                                        "cellphone" => $person->getCellphone() != null ? formatCellPhone($person->getCellphone()) : '',
                                        "phone" => $person->getPhone() != null ? formatphone($person->getPhone()) : '',
                                        "email" => $person->getEmail()
                                    ],
                                    "address" => [
                                        "street" => $person->getStreet(),
                                        "number" => $person->getNumber(),
                                        "neighborhood" => $person->getNeighborhood(),
                                        "city" => $person->getCity()->__toArray(),
                                        "complement" => $person->getComplement(),
                                        "postalCode" => $person->getPostalCode() != null ? formatPostalCode($person->getPostalCode()) : '',
                                    ],
                                    "permissions" => $this->getPermissions($user),
                                ]
                            ]),
                        ];
                 
                } else {
                    $return = array(
                        "status" => false,
                        "error" => array(
                            "message" => "Senha inválida",
                            "parameter_name" => "senha",
                            "type" => "invalid"
                        )
                    );
                }
            } else {
                $return = array(
                    "status" => false,
                    "error" => array(
                        "message" => "Acesso Bloqueado",
                        "parameter_name" => "status",
                        "type" => "inactive"
                    )
                );
            }
        } else {
            $return = array(
                "status" => false,
                "error" => array(
                    "message" => "Login inválido ou inexistente em nossa Base de dados",
                    "parameter_name" => "login",
                    "type" => "invalid"
                )
            );
        }
        return $return;
    }

    /**
     * Função para verificar se o e-mail já existe na base de dados do sistema
     *
     * @param string $email
     * 
     * @return Entity\User
     */
    public function getUserFromEmail($email) {

        $qb = $this->manager->createQueryBuilder();
        $qb->select('u')
          ->from("Entity\\User", 'u')
          ->where("u.email = :email")->setParameter('email', $email)
          ->setMaxResults(1);
        $query = $qb->getQuery();
        $result = $query->getResult();
        return (count($result) > 0) ? $result[0] : null;
    }



    /**
     * Função para buscar os usuários com base no nome ou cpf
     *
     * @param string $query
     * 
     * @return Entity\User[]|null
     */
    public function searchUser($query) {
        
      
        $cleanCpf = preg_replace('/[^0-9]/', '', $query);

        $qb = $this->manager->createQueryBuilder();
        $qb->select('u')
        ->from("Entity\\User", 'u')
        ->innerJoin("u.person", "p");

       
        if (is_numeric($cleanCpf) && strlen($cleanCpf) >= 5) {
            $qb->where($qb->expr()->like('p.cpf', ':cpf'))
            ->setParameter('cpf', '%' . $cleanCpf . '%');
        } else {
            $qb->where($qb->expr()->like('p.name', ':name'))
            ->setParameter('name', '%' . $query . '%');
        }
        $query = $qb->getQuery();
        $result = $query->getResult();

        return (count($result) > 0) ? $result : null;
     }

    /**
     *
     *
     * @param Entity\User $user
     * @return String $permissionsSerialized
     */
    public function getPermissions($user) {
        if(($user->getLevel() == Entity\User::LEVEL_ADMINISTRATOR)){
            if($user->getSuper()){
                return serialize($user->getProfile()->getPermissions()->toArray());
            }else{
                return serialize($this->getPermissionsFromProfileAndUser($user));
            }
        }else{
            return serialize($this->getPermissionsFromProfileAndUser($user));
        }
    }


    
    /**
     * Essa função retorna as permissões do usuário com base nas permissões do perfil e nas permissões específicas do usuário
     * de modo que as permissões do perfil mais restritivas prevalecem sobre as permissões específicas do usuário
     *
     * @param  Entity\Usuar $user
     * @return array
     */
    public function getPermissionsFromProfileAndUser($user){
        
        // Obtém permissões do perfil do usuário
        $profilePermissions = $user->getProfile()->getPermissions();
        // Obtém permissões específicas do usuário
        $userPermissions = $user->getUserPermissions();

        // Transforma permissões do perfil em um array associativo para fácil verificação
        $profilePermissionsArray = [];
        foreach ($profilePermissions as $permission) { 
            $profilePermissionsArray[$permission->getArea()][$permission->getAction()]['isSet'] = true;
            $profilePermissionsArray[$permission->getArea()][$permission->getAction()]['profilePermission'] = $permission;

        }

        // Valida permissões do usuário com base nas permissões do perfil
        foreach ($userPermissions as $userPermission) {
            if (isset($profilePermissionsArray[$userPermission->getArea()][$userPermission->getAction()]['isSet'])) {
                /* $arrayPermissions[] = array(
                    'id' => $userPermission->getId(),
                    'area' => $userPermission->getArea(),
                    'action' => $userPermission->getAction(),
                );*/

                $arrayPermissions[] = $profilePermissionsArray[$userPermission->getArea()][$userPermission->getAction()]['profilePermission'];
            }
        }

        return $arrayPermissions;
    }


    
     /**
     * Remove todas as relações com departamentos vinculadas a um usuário 
     * 
     * @param Integer $userId
     */
    public function deleteAllDepartmentsFromUser($userId) {
        $query = $this->connection->createQuery('DELETE Entity\\UserDepartment ud WHERE ud.userId = :userId')->setParameter("userId", $userId);
        $query->execute();
    }


    public function isValidCertificatePassword($user, $password){
        $certificate = __DIR__.'/../../../uploads/certificates/' . $user->getId() . '/' . $user->getCertificate();
        $data = [];
        return openssl_pkcs12_read(file_get_contents($certificate), $data, $password);
    }


    public function updateCertificate($files, $userId, $password){
        $return = [];
        try {
            __loadCMS("FileUpload");
            $user = $this->getObject($userId);
            $fileUpload = new FileUpload();
            $extension = pathinfo($files['certificate']['name'], PATHINFO_EXTENSION);
            $filename = $this->tripleDES->encryptWithoutFaseTwo(str_replace($extension, "", $files['certificate']['name'])) . $extension;
            $status = $fileUpload->upload($_FILES['certificate']['tmp_name'], "certificates", $userId, $filename);
            
            $worked = openssl_pkcs12_read(file_get_contents(__DIR__.'/../../../uploads/certificates/' . $user->getId() . '/' . $filename), $data, $password);
            if ($worked) {
                @file_put_contents(__DIR__.'/../../../uploads/certificates/' . $user->getId() . '/privatekey.pem', $data);
                $publicKey = openssl_pkey_get_public(file_get_contents(__DIR__.'/../../../uploads/certificates/' . $user->getId() . '/privatekey.pem'));
                $keyData = openssl_pkey_get_details($publicKey);
                file_put_contents(__DIR__.'/../../../uploads/certificates/' . $user->getId() . '/publickey.pem', $keyData['key']);
                $certPriv = openssl_x509_parse(openssl_x509_read($data['cert']));
                $expirationDate = date('Y-m-d', $certPriv['validFrom_time_t']);
                if(date('Y-m-d') > $expirationDate) {
                    $return = ["status" => false, "message" => "O certificado informado venceu em ." . convertDateSQLtoDateBR($expirationDate)];    
                } else {
                    $user->setCertificate($filename);
                    $user->setCertificateExpiration($expirationDate);
                    $this->save($user);
                    $return = [
                        "status" => true,
                        "owner" => [
                            "name" => explode(':', $certPriv['subject']['CN'])[0],
                            "document" => explode(':', $certPriv['subject']['CN'])[1],
                            "valid" => $expirationDate,
                            "created" => date('Y-m-d', $certPriv['validFrom_time_t'])
                        ]
                    ];
                }
            } else {
                $return = ["status" => false, "message" => "Senha do certificado inválida"];
            }
        } catch (Exception $e){
            $return = ["status" => false, "message" => "Ocorreu um erro ao atualizar o certificado:<br>" . $e->getMessage()];
        }
        return (object) $return;    
    }
}


