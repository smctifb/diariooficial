<?php

use Entity\Booking;
defined('BASEPATH') OR exit('No direct script access allowed');
header("Content-type: application/json; charset=utf-8");

class Api extends CI_Controller {


    /*
     * Variável de controle de código de resposta da requisição
     * @var integer
     */
    public $responseCode = null;


    /**
     * Construtor padrão
     */
    public function __construct() {
        parent::__construct();
    }

    public function index(){
    }

    /**
     * Função para tratamento das requisições de login
     * 
     * @return void
     */
    public function login() {
        $request = json_decode(file_get_contents("php://input"));
        __loadCMS("ValidationAPI");
        $validation = new ValidationAPI();
        $return = $validation->validateLogin($request);
        if ($return['status']) {
            __loadCMS("PersonCtrl");
            $personCtrl = new PersonCtrl();
            $return = $personCtrl->validateLoginAPI($request);
            $this->responseCode = $return['status'] ? 200 : 401;
        }
        $this->output($return);
    }


    /**
     * Função para tratamento das requisições de login
     * 
     * @return void
     */
    public function recoverPassword() {
        $request = json_decode(file_get_contents("php://input"));
        __loadCMS("ValidationAPI");
        $validation = new ValidationAPI();
        $response = $validation->validateRecover($request);
        if ($response['status']) {
            if($request->userType == "establishment"){
                __loadCMS("EstablishmentCtrl");
                $personCtrl = new EstablishmentCtrl();
            }else {
                __loadCMS("ResponsibleCtrl");
                $personCtrl = new ResponsibleCtrl() ;
            }

            $person = $personCtrl->getObjectByField("doc",  removeSeparators($request->document));
            $person = $person[0];
            if(is_object($person)){
                $response = ['status' => true, "data" =>[], "message" => "Sua senha foi enviada para ".$person->getEmail()."."];
            }else{
                $response = ['status' => false, "data" =>[], "message" => "Lamento, não há usuários cadastrado com o documento informado!"];
            }
           
        }
        $this->output($response);
    }
    
    
    /**
     * Função para tratamento das requisições de exibição de dashboard do responsável
     * 
     * @return void
     */
    public function dashboardResponsible() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_RESPONSIBLE){
            __loadCMS("ResponsibleCtrl");
            __loadCMS("TripleDES");
            $responsibleCtrl = new ResponsibleCtrl();
            $tripleDES = new TripleDES();
            $arrayStudents = [];
            $students = $responsibleCtrl->getStudents($validate->data->person);
            foreach($students as $s){
               $currentStudent =  $s->__toArray();
               $currentStudent['qrCode'] = $tripleDES->encrypt($s->getId());
               $arrayStudents[] = $currentStudent;
            }
            $info = [];
            $info+= ["responsible" => $validate->data->person->__toArray()];
            $info+= ['numStudents' => count($students)];
            $info+= ["disableStudentRegistration" => true];
            $info+= ["disableLinkStudent" => false];
            $info+= ["forceLinkStudent" => true];
            $info+= ['students' => $arrayStudents];
            $this->responseCode = 200;
            $response = ['status' => true, "data" => $info, "message" => "Dashboard retornado com sucesso."];
        } else {
            $this->responseCode = 401;
            $response = ['status' => false, "data" => [], "message" => "Acesso não permitido"];
        }
        $this->output($response);
    }


    /**
     * Função para tratamento das requisições de listagem dos kits
     * 
     * @return void
     */
    public function getKits() {
        $request = json_decode(file_get_contents("php://input"));
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_RESPONSIBLE){
          
            __loadCMS("StudentCtrl");
            __loadCMS("KitCtrl");
            $studentCtrl = new StudentCtrl();
            $educationLevel = $studentCtrl->getCurrentEducationLevel($request->studentId);

            if(!empty($educationLevel)){
                $kitsCtrl = new KitCtrl();
                $returnKits = $kitsCtrl->getKitAvailableForBooking($request->studentId, $educationLevel);
    
                $this->responseCode = 200;
                $this->output(["status" => true, "data" => array('kits' => $returnKits), "message" => "Kits Listados com Sucesso. "]);
            }else{
                $this->responseCode = 200;
                $this->output(["status" => false, "data" => [], "message" => "O Aluno não esta vinculado a uma instituição de ensino, ou seu vinculo ainda não foi aprovado."]);
            }

           
        } else {
            $this->responseCode = 401;
            echo json_encode(["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."]);
        }
    }

    
    /**
     * Função para tratamento das requisições de listagem de entidades
     * 
     * @return void
     */
    public function getEntities() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_RESPONSIBLE){
            __loadCMS("PersonCtrl");
            $personCtrl = new PersonCtrl();
            $entities = [];
            foreach($personCtrl->getActivePersons(Entity::class) as $e){
                $entities[] = $e->__toArray();
            }
            $this->responseCode = 200;
            $this->output(["status" => true, "data" => $entities, "message" => "Entidades retornadas com sucesso."]);
        } else {
            $this->responseCode = 401;
            echo json_encode(["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."]);
        }
    }

    /**
     * Função para tratamento das requisições de listagem de entidades
     * 
     * @return void
     */
    public function getAllEntities() {
        __loadCMS("GenericCtrl");
        $entityCtrl = new GenericCtrl("Entity");
        $entities =  $entityCtrl -> getAllObjectsCMS(false, 0, 0, "name ASC");
        $arrayEntities = [];

        foreach($entities as $e){
            $arrayEntities[] = $e->__toArray();
        }
        $this->responseCode = 200;
        $this->output(["status" => true, "data" => $arrayEntities, "message" => "Entidades retornadas com sucesso."]);
        
    }



    /**
     * Função para tratamento das requisições de listagem de instituições de ensino
     * 
     * @return void
     */
    public function getInstitutions() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_RESPONSIBLE){
            $request = json_decode(file_get_contents("php://input"));
            __loadCMS("InstitutionCtrl");
            $institutionCtrl = new InstitutionCtrl();
            $institutions = [];
            foreach($institutionCtrl->getActiveInstitutionsFromEntity($request->entityId) as $i){
                $institutions[] = $i->__toArray();
            }
            $this->responseCode = 200;
            $this->output(["status" => true, "data" => $institutions, "message" => "Instituições retornadas com sucesso."]);
        } else {
            $this->responseCode = 401;
            echo json_encode(["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."]);
        }
    }

    /**
     * Função para tratamento das requisições de listagem de instituições de ensino
     * 
     * @return void
     */
    public function getCities() {
        $request = json_decode(file_get_contents("php://input"));
        __loadCMS("CityCtrl");
        $cityCtrl = new CityCtrl();
        $cities = $cityCtrl->getCitiesByUF($request->uf);
        $arrayCities = [];
        foreach($cities as $c){
            $arrayCities[] = $c->__toArray();
        }
        $this->responseCode = 200;
        $this->output(["status" => true, "data" => $arrayCities, "message" => "Cidades retornadas com sucesso."]);
    }


    /**
     * Função para tratamento das requisições de listagem de ramnos de atividades
     * 
     * @return void
     */
    public function getActivities() {
        __loadCMS("EstablishmentCtrl");
        $establishmentCtrl = new EstablishmentCtrl();
        $activities = [];
        foreach($establishmentCtrl->getActivities() as $a){
            $activities[] = $a->__toArray();
        }
        $this->responseCode = 200;
        $this->output(["status" => true, "data" => $activities, "message" => "Atividades retornadas com sucesso."]);
    }


    /**
     * Função para tratamento das requisições de listagem de bancos
     * 
     * @return void
     */
    public function getBanks() {
        __loadCMS("GenericCtrl");
        $bankCtrl = new GenericCtrl("Bank");
        $bankCtrl->setFilter(false);
        $banks = [];
        $bankCtrl->getAllObjectsCMS(false, false, false, "name");
        foreach($bankCtrl->getAllObjectsCMS(false, false, false, "name") as $b){
            $banks[] = $b->__toArray();
        }
        $this->responseCode = 200;
        $this->output(["status" => true, "data" => $banks, "message" => "Bancos retornados com sucesso."]);
    }

    
    /**
     * Função para tratamento da requisição para cadastro de um responsável
     * 
     * @return void
     */
    public function saveResponsible() {
        $request = json_decode(file_get_contents("php://input"));
        __loadCMS("ValidationAPI");
        __loadCMS("ResponsibleCtrl");
        __loadCMS("PersonCtrl");
        __loadCMS("DeviceCtrl");
        __loadCMS("NotificationCtrl");
        $validation = new ValidationAPI();
        $return = $validation->validateRegister($request, Entity\Person::LEVEL_RESPONSIBLE);
        $responsibleCtrl = new ResponsibleCtrl();
        $personCtrl = new PersonCtrl();
        $deviceCtrl = new DeviceCtrl();
        $responsibleCtrl->setFilter(false);
        $responsible = $responsibleCtrl->getObjectByField("doc", removeSeparators($request->documents->cpf));
        if(count($responsible) > 0){
            $this->responseCode = 200;
            $return = array( "status" => false, "data" => array(), "message" => "CPF já cadastrado.");
        } else if ($return['status']) {
            $responsible = $responsibleCtrl->saveResponsible($request, true);
            //$deviceCtrl->saveDevice($responsible, $request->device);

            $notificationCtrl = new NotificationCtrl();
            $notificationCtrl->createNotification(
                'Novo Responsável', 
                'Responsible', 
                $responsible->getId(), 
                $responsible,
                $responsible->getEntity(),
            );

            $return = array("status" => true, 
                             "data" => array("responsible" => $responsible->__toArray(), "accessToken" => $personCtrl->generateToken($responsible, $request->device->tokenUuid)), 
                             "message" => "Cadastro realizado com sucesso.");
            $this->responseCode = 200;
        }
        $this->output($return);
    }


    /**
     * Função para tratamento da requisição para edição de um estudante
     * 
     * @return void
     */
    public function editResponsible() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_RESPONSIBLE){
            __loadCMS("ValidationAPI");
            __loadCMS("ResponsibleCtrl");
            __loadCMS("StudentCtrl");
            $request = json_decode(file_get_contents("php://input"));
            $validation = new ValidationAPI();
            $return = $validation->partialValidateResponsible($request);
           
            if($return['status']){
                try{
                    $responsibleCtrl = new ResponsibleCtrl();
                    $responsibleCtrl->editResponsible($request->responsible);    

                    $return = array( "status" => true, "data" => array(), "message" => "Dados atualizados com sucesso.");
                    $this->responseCode = 200;
    
                } catch (Exception $e) {
                    $return = array(
                        "status" => false, 
                        "data" => ["error" => $e->getMessage()], 
                        "message" => "Algo não saiu como esperado."
                    );
                        
                     $this->responseCode = 422;
                }
            
            }
         
        } else {
            $this->responseCode = 401;
            $return = ["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."];
        }
        $this->output($return);
    }


    /**
     * Função para tratamento da requisição para edição de um estudante
     * 
     * @return void
     */
    public function changePassword() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_RESPONSIBLE){
            __loadCMS("ValidationAPI");
            __loadCMS("ResponsibleCtrl");
            $request = json_decode(file_get_contents("php://input"));
            $validation = new ValidationAPI();
            $return = $validation->validateChangePassword($request);
           
            if($return['status']){
                try{
                    $responsibleCtrl = new ResponsibleCtrl();
                    if($responsibleCtrl->editPassword($validate->data->person, $request)){
                        $return = array( 
                            "status" => true, 
                            "data" => array(), 
                            "message" => "Senha atualizada com sucesso."
                        );
                        $this->responseCode = 200;
                    }else{
                        $return = array(
                            "status" => false, 
                            "data" => [], 
                            "message" => "Senha atual incorreta."
                        );
                        
                        $this->responseCode = 422;
                    }    
                } catch (Exception $e) {
                    $return = array(
                        "status" => false, 
                        "data" => ["error" => $e->getMessage()], 
                        "message" => "Algo não saiu como esperado."
                    );
                    
                    $this->responseCode = 422;
            }
            
            }
         
        } else {
            $this->responseCode = 401;
            $return = ["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."];
        }
        $this->output($return);
    }


    /**
     * Função para tratamento da requisição para troca do vinculo com a instituição de ensino
     * 
     * @return void
     */
    public function changeInstitution() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_RESPONSIBLE){
            __loadCMS("ValidationAPI");
            __loadCMS("StudentCtrl");
            $request = json_decode(file_get_contents("php://input"));
            $validation = new ValidationAPI();
            $studentCtrl = new StudentCtrl();
            $return = $validation->validateChangeInstitution($request);
           
            if($return['status']){
                if(!$studentCtrl->checkInstitutionAndGrade($request->studentId, $request->institutionId, $request->gradeId)){
                    try{
                        $studentCtrl->changeInstitution($request);
                        $return = array(
                            "status" => true, 
                            "data" => array(), 
                            "message" => "Troca de Instituição/Turma processada com sucesso, aguarde a aprovação da instituição."
                        );
                        $this->responseCode = 200;
                    
                    } catch (Exception $e) {
                        $return = array(
                            "status" => false, 
                            "data" => ["error" => $e->getMessage()], 
                            "message" => "Algo não saiu como esperado."
                        );
                        $this->responseCode = 422;
                    }
                }else{
                    $return = array(
                        "status" => false, 
                        "data" => array(), 
                        "message" => "Já existe um vinculo com esta Instituição/Turma"
                    );

                    $this->responseCode = 200;
                }
            }
         
        } else {
            $this->responseCode = 401;
            $return = ["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."];
        }
        $this->output($return);
    }


    /**
     * Função para tratamento da requisição para cadastro de um estudante
     * 
     * @return void
     */
    public function saveStudent() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_RESPONSIBLE){
            __loadCMS("ValidationAPI");
            __loadCMS("ResponsibleCtrl");
            __loadCMS("NotificationCtrl");
            $request = json_decode(file_get_contents("php://input"));
            $validation = new ValidationAPI();
            $return = $validation->validateStudent($request);
            $responsibleCtrl = new ResponsibleCtrl();
            if(!empty($request->documents->cpf) && $responsibleCtrl->isStudentRegistered(removeSeparators($request->documents->cpf))){
                $this->responseCode = 200;
                $return = array( "status" => false, "data" => array(), "message" => "Aluno já cadastrado.");
            } else if ($return['status']) {
                $student = $responsibleCtrl->saveStudent($request, $validate->data->person);
                
                $notificationCtrl = new NotificationCtrl();
                $notificationCtrl->createNotification(
                    'Novo Aluno Cadastrado', 
                    'Student', 
                    $student->getId(), 
                    $student,
                    $student->getCurrentInstitutionTemp(),
                );

                $return = ["status" => true, "data" => ["student" => $student->__toArray()], "message" => "Cadastro realizado com sucesso."];
                $this->responseCode = 200;
            }
        } else {
            $this->responseCode = 401;
            $return = ["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."];
        }
        $this->output($return);
    }


    /**
     * Função para tratamento da requisição para edição de um estudante
     * 
     * @return void
     */
    public function editStudent() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_RESPONSIBLE){
            __loadCMS("ValidationAPI");
            __loadCMS("ResponsibleCtrl");
            __loadCMS("StudentCtrl");
            $request = json_decode(file_get_contents("php://input"));
            $validation = new ValidationAPI();
            $return = $validation->partialValidateStudent($request);
           
            if($return['status']){
                $responsibleCtrl = new ResponsibleCtrl();
                if($responsibleCtrl->checkLinkWithStudent($validate->data->person, $request->student->id)){
                    try{
                        $studentCtrl = new StudentCtrl();
                        $studentCtrl->editStudent($request->student);    
    
                        $return = array( "status" => true, "data" => array(), "message" => "Dados atualizados com sucesso.");
                        $this->responseCode = 200;
        
                    } catch (Exception $e) {
                        $return = array(
                            "status" => false, 
                            "data" => ["error" => $e->getMessage()], 
                            "message" => "Algo não saiu como esperado."
                        );
                        
                        $this->responseCode = 422;
                    }
                }else{
                    $return = array( "status" => false, "data" => array(), "message" => "Não é possível realizar a atualização.");
                }
            }
         
        } else {
            $this->responseCode = 401;
            $return = ["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."];
        }
        $this->output($return);
    }


    /**
     * Função para tratamento da requisição para cadastro de um estabelecimento
     * 
     * @return void
     */
    public function saveEstablishment() {
        $request = json_decode(file_get_contents("php://input"));
        __loadCMS("ValidationAPI");
        __loadCMS("EstablishmentCtrl");
        __loadCMS("PersonCtrl");
        __loadCMS("DeviceCtrl");
        __loadCMS("NotificationCtrl");
        $validation = new ValidationAPI();
        $return = $validation->validateRegister($request, Entity\Person::LEVEL_ESTABLISHMENT);
        $establishmentCtrl = new EstablishmentCtrl();
        $personCtrl = new PersonCtrl();
        $deviceCtrl = new DeviceCtrl();
        $establishmentCtrl->setFilter(false);
        $establishment = $establishmentCtrl->getObjectByField("doc", removeSeparators($request->documents->cnpj));
        if(count($establishment) > 0){
            $this->responseCode = 200;
            $return = array( "status" => false, "data" => array(), "message" => "CNPJ já cadastrado.");
        } else if ($return['status']) {
            $establishment = $establishmentCtrl->saveEstablishment($request);
            //$deviceCtrl->saveDevice($establishment, $request->device);

            $notificationCtrl = new NotificationCtrl();
            $notificationCtrl->createNotification(
                'Novo Estabelecimento', 
                'Establishment', 
                $establishment->getId(), 
                $establishment,
                $establishment->getEntity(),
            );

            $return = array("status" => true, 
                             "data" => array("establishment" => $establishment->__toArray(), "accessToken" => $personCtrl->generateToken($establishment, $request->device->tokenUuid)), 
                             "message" => "Cadastro realizado com sucesso.");
            $this->responseCode = 200;
        }
        $this->output($return);
    }


    /**
     * Função para tratamento da requisição para cadastro de um estabelecimento
     * 
     * @return void
     */
    public function editEstablishment() {
   
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_ESTABLISHMENT){
            __loadCMS("ValidationAPI");
            __loadCMS("EstablishmentCtrl");
            $request = json_decode(file_get_contents("php://input"));
            $validation = new ValidationAPI();
            $return = $validation->partialValidateEstablishment($request);
           
            if($return['status']){
                try{
                    $establishmentCtrl = new EstablishmentCtrl();
                    $establishmentCtrl->editEstablishment($validate->data->person->getId(), $request->establishment);    

                    $return = array( "status" => true, "data" => array(), "message" => "Dados atualizados com sucesso.");
                    $this->responseCode = 200;
    
                } catch (Exception $e) {
                    $return = array(
                        "status" => false, 
                        "data" => ["error" => $e->getMessage()], 
                        "message" => "Algo não saiu como esperado."
                    );
                        
                     $this->responseCode = 422;
                }
            
            }
         
        } else {
            $this->responseCode = 401;
            $return = ["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."];
        }
        $this->output($return);
    }


    /**
     * Função para tratamento da requisição para reserva de um kit
     * 
     * @return void
     */
    public function setBooking() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_RESPONSIBLE){
            __loadCMS("ValidationAPI");
            __loadCMS("BookingCtrl");
            $request = json_decode(file_get_contents("php://input"));
            $validation = new ValidationAPI();
            $return = $validation->validateCreateBooking($request);
            $bookingCtrl = new BookingCtrl();
            if($validate->data->person->getEntity()->getId() == '252'){
                $return = [
                    "status" => false, 
                    "data" => [], 
                    "message" => "O prazo para um responsável realizar a reserva de um kit já expirou. Por favor, entre em contato com a instituição de ensino."
                ];   
                $this->responseCode = 200;    
            }else{
                if($bookingCtrl->checkOpenBooking($request->studentId, $request->kitId)){
                
                    $return = [
                        "status" => false, 
                        "data" => [], 
                        "message" => "Já existe uma reserva deste kit para este aluno"
                    ];   
                    $this->responseCode = 200;    
                }else{
                    try{
                        
                        $booking = $bookingCtrl->saveBooking(
                                    $request->kitId, 
                                    $request->studentId, 
                                    $request->establishmentId, 
                                    Entity\Booking::STATUS_PENDING,
                                    $request->items);
    
                        if($booking) {
                            $return = array(
                                "status" => true, 
                                "data" => [], 
                                "message" => "Reserva do Kit efetuada com sucesso, após o prazo de 24 horas sua reserva será confirmada."
                            );
                        }else{
                            $return = array(
                                "status" => false, 
                                "data" => [], 
                                "message" => "A solicitação de reserva não foi bem-sucedida, pois um ou mais itens não tiveram opções selecionadas."
                            );
                        }
                           
    
                        $this->responseCode = 200;
        
                    } catch (Exception $e) {
                        
                        $return = array(
                            "status" => false, 
                            "data" => ["error" => $e->getMessage()], 
                            "message" => "Algo não saiu como esperado."
                        );
                        
                        $this->responseCode = 422;
                    }
                }
            }
          
            
        } else {
            $this->responseCode = 401;
            $return = ["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."];
        }
        $this->output($return);
    }    
    

    /**
     * Função para cancelamento de reserva de um kit através dos dados do kit e do estudante 
     * 
     * @return void
     */
    public function cancelBookingPerKit() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_RESPONSIBLE){
            __loadCMS("ValidationAPI");
            __loadCMS("BookingCtrl");
            $request = json_decode(file_get_contents("php://input"));
            $validation = new ValidationAPI();
            $return = $validation->validateCreateBooking($request);
            $bookingCtrl = new BookingCtrl();
           
            if($bookingCtrl->checkOpenBooking($request->studentId, $request->kitId)){
                try{
                    $booking = $bookingCtrl->getBookingInOpen($request->studentId, $request->kitId);
                    $booking = $booking[0];
                    $booking->setStatus(Booking::STATUS_CANCELED);
                    $booking->setUpdatedAt(date("Y-m-d"));
                    $booking->setCanceledBy(Entity\Person::LEVEL_RESPONSIBLE);
                    $bookingCtrl->save($booking);
                    $return = array(
                        "status" => true, 
                        "data" => [], 
                        "message" => "Reserva cancelada com sucesso."
                    );
                    $this->responseCode = 200;
    
                } catch (Exception $e) {
                    
                    $return = array(
                        "status" => false, 
                        "data" => ["error" => $e->getMessage()], 
                        "message" => "Algo não saiu como esperado."
                    );
                    
                    $this->responseCode = 422;
                }
            }else{
                $return = [
                    "status" => false, 
                    "data" => [], 
                    "message" => "Não há reserva em aberto para este Kit."
                ];   
                $this->responseCode = 200;   
            }
            
        } else {
            $this->responseCode = 401;
            $return = ["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."];
        }
        $this->output($return);
    }


    /**
     * Função para cancelamento de reserva de um kit
     * 
     * @return void
     */
    public function cancelBooking() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_RESPONSIBLE){
            __loadCMS("ValidationAPI");
            __loadCMS("BookingCtrl");
            $request = json_decode(file_get_contents("php://input"));
            $validation = new ValidationAPI();
            $return = $validation->validateBooking($request);
            if($return['status']){
                $bookingCtrl = new BookingCtrl();
                $booking = $bookingCtrl->getObject($request->bookingId);
    
                if(is_object($booking)){
                    $booking->setStatus(Booking::STATUS_CANCELED);
                    $booking->setUpdatedAt(date("Y-m-d"));
                    $booking->setCanceledBy(Entity\Person::LEVEL_RESPONSIBLE);
                    $bookingCtrl->save($booking);
    
                    $return = array(
                        "status" => true, 
                        "data" => [], 
                        "message" => "Reserva cancelada com sucesso!"
                    );
                    
                    $this->responseCode = 200;
                }else{
                    $return = array(
                        "status" => false, 
                        "data" => [], 
                        "message" => "Reserva não encontrada."
                    );
                    
                    $this->responseCode = 200;
                }
            }
        } else {
            $this->responseCode = 401;
            $return = ["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."];
        }
        $this->output($return);
    }



    /**
     * Função para retorna uma reserva especifica
     * 
     * @return void
     */
    public function getBooking() { 
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_RESPONSIBLE){
            __loadCMS("ValidationAPI");
            __loadCMS("BookingCtrl");
            $request = json_decode(file_get_contents("php://input"));
            $validation = new ValidationAPI();
            $return = $validation->validateBooking($request);
          
            if($return['status']){
                $bookingCtrl = new BookingCtrl();
                $booking     = $bookingCtrl->getObject($request->bookingId);
                

                if (is_object($booking)) {

                    $return = array(
                        "status" => true, 
                        "data" => ['booking' => $booking->__toArray($validate->data->level)], 
                        "message" => "Dados da reserva obtidos com sucesso."
                    );
                    $this->responseCode = 200;
                   
                } else {
                    $return = array(
                        "status" => false, 
                        "data" => [], 
                        "message" => "Reserva não encontrada."
                    );
                    $this->responseCode = 422;
                }
               
            }

        } else {
            $this->responseCode = 401;
            $return = ["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."];
        }
        $this->output($return);
    }


    /**
     * Função para retornar as reservas
     * 
     * @return void
     */
    public function getBookings() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_RESPONSIBLE){
            __loadCMS("BookingCtrl");
            __loadCMS("ResponsibleCtrl");
            $bookingCtrl = new BookingCtrl();

            $responsibleCtrl = new ResponsibleCtrl();
            $students = $responsibleCtrl->getStudents($validate->data->person);
            $arrayBookings = [];

            foreach($students as $s){
               $bookings = $bookingCtrl->getBookingsByStudent($s->getId());
                foreach($bookings as $b){
                    $arrayBookings[] = $b->__toArray($validate->data->level);
                }
            }

            $this->responseCode = 200;
            $return = [
                "status" => true, 
                "data" => [
                    "bookings" => $arrayBookings, 
                ], 
                "message" => "Listagem de reservas obtidas com sucesso."
            ];
        } else {
            $this->responseCode = 401;
            $return = ["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."];
        }
        $this->output($return);
    }


    /**
     * Função para retornar a listagem de entregas
     * 
     * @return void
     */
    public function getDeliveries() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_RESPONSIBLE){
            __loadCMS("DeliveryCtrl");
            __loadCMS("ResponsibleCtrl");
            $deliveryCtrl = new DeliveryCtrl();

            $responsibleCtrl = new ResponsibleCtrl();
            $students = $responsibleCtrl->getStudents($validate->data->person);
            $arrayDeliveries = [];

            foreach($students as $s){
               $deliveries = $deliveryCtrl->getDeliveriesByStudent($s->getId());
                foreach($deliveries as $d){
                    $arrayDeliveries[] = $d->__toArray();
                }
            }

            $this->responseCode = 200;
            $return = [
                "status" => true, 
                "data" => [
                    "deliveries" => $arrayDeliveries, 
                ], 
                "message" => "Listagem de entregas obtidos com sucesso."
            ];
        } else {
            $this->responseCode = 401;
            $return = ["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."];
        }
        $this->output($return);
    }


    /**
     * Busca um aluno de acordo com o termo pesquisado (cpf, cartão Sigarp e cartão sus)
     * 
     * @return void
     */
    public function searchStudentForLink(){
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_RESPONSIBLE) { 
            $request = json_decode(file_get_contents("php://input"));
            __loadCMS("ValidationAPI");
            $validation = new ValidationAPI();
            $response  = $validation->validateSearchStudentForLink($request);
            if($response['status']){
               
                __loadCMS("StudentCtrl");
                $studentCtrl = new StudentCtrl();
       
                if($request->searchType == 'doc'){
                    $student = $studentCtrl->getStudentByDoc($request->searchTerm);
                    $typeToMessage = 'CPF';
                }else if($request->searchType == 'card'){
                    $student = $studentCtrl->getStudentByCard($request->searchTerm);
                    $typeToMessage = 'Cartão';
                }else if($request->searchType == 'card_sus'){
                    $student = $studentCtrl->getStudentByCardSUS($request->searchTerm);
                    $typeToMessage = 'Cartão SUS';
                }    

                if(!is_null($student)){
                    $response = [
                        "status" => true,
                        "data" =>["student" => $student->__toArray()] ,
                        "message" => 'Listagem realizadas de alunos realizado com sucesso.'
                    ];
                }else{
                    $response = [
                        "status" => false,
                        "data" => ["student" =>[]] ,
                        "message" => 'Não encontramos um aluno com o '.$typeToMessage.' informado.'
                    ];
                }
            }
           
        } else {
            $this->responseCode = 401;
            $response = ["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."];
        }
        $this->output($response);
    }


    /**
     * Realiza o vinculo de um estudante com o responsável 
     * 
     * @return void
     */
    public function linkStudent(){
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_RESPONSIBLE) { 
            $request = json_decode(file_get_contents("php://input"));
            __loadCMS("ValidationAPI");
            $validation = new ValidationAPI();
            $response  = $validation->validateStudentId($request);
            if($response['status']){
               
                __loadCMS("StudentCtrl");
                $studentCtrl = new StudentCtrl();
                $student = $studentCtrl->getObject($request->studentId);
               
                if(!is_object($student)){
                    $response = [
                        "status" => false,
                        "data" => [],
                        "message" => 'Aluno não localizado.'
                    ];
                } else{
                    $enabledLink = true;

                    if(is_object($student->getResponsible())){
                        if($student->getResponsible()->getId() == 304){
                            $enabledLink = true;
                        }else{
                            $enabledLink = false;
                        }
                    }

                    if($enabledLink){
                  
                        $student->setResponsible($validate->data->person);
                        $studentCtrl->save($student);
    
                        $response = [
                            "status" => true,
                            "data" => [],
                            "message" => 'Vinculo realizado com sucesso!'
                        ];
                    }else{
                       
                        $response = [
                            "status" => false,
                            "data" => [],
                            "message" => 'Esta alunos já esta vinculado a um outro responsável: '.$student->getResponsible()->getName().'.'
                        ];
                    }
                }
            }
           
        } else {
            $this->responseCode = 401;
            $response = ["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."];
        }
        $this->output($response);
    }


    /**
     * Função para tratamento das requisições de exibição de dashboard do estabelecimento
     * 
     * @return void
     */
    public function dashboardEstablishment() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_ESTABLISHMENT){
            __loadCMS("EstablishmentCtrl");
            __loadCMS("BookingCtrl");
            __loadCMS("InstitutionCtrl");
            $establishmentCtrl = new EstablishmentCtrl();
            $institutionCtrl = new InstitutionCtrl();
            $arrayBookingsPending = [];
            $arrayInstitutions = [];
            $arrayKits = []; 

            $institutions = $institutionCtrl->getActiveInstitutionsFromEntity($validate->data->person->getEntity()->getId());
            $kits = $establishmentCtrl->getKits($validate->data->person);
            
            foreach($institutions as $institution){
                $arrayInstitutions[] = array(
                                            'id' => $institution->getId(), 
                                            'name' => $institution->getName(), 
                                        );
            }
           
            foreach($kits as $k){
               $arrayKits[] = $k->getKit()->__toArray();
            }
            $info = [];
            $info+= ["establishment" => $validate->data->person->__toArray()];
            $info+= ['kits' => $arrayKits];
            $info+= ['bookingsPending' => $arrayBookingsPending];
            $info+= ['institutions' => $arrayInstitutions];
            $this->responseCode = 200;
            $response = ['status' => true, "data" => $info, "message" => "Dashboard retornado com sucesso."];
        } else {
            $this->responseCode = 401;
            $response = ['status' => false, "data" => [], "message" => "Acesso não permitido"];
        }
        $this->output($response);
    }


    /**
     * Função para tratamento das requisições de listagem das reservas para o estabelecimento
     * 
     * @param Array $response 
     */
    public function getBookingsEstablishment() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_ESTABLISHMENT){
            __loadCMS("BookingCtrl");
            $bookingCtrl = new BookingCtrl();
            $bookings = $bookingCtrl->getBookingsByEstablishment($validate->data->person);
            $arrayBookings = [];
            foreach($bookings as $b){
                $arrayBookings[] = $b->__toArray(Entity\Person::LEVEL_ESTABLISHMENT);
            }
       
            $this->responseCode = 200;
            $this->output(["status" => true, "data" => array('bookings' => $arrayBookings), "message" => "Listagem bem sucedida."]);
        } else {
            $this->responseCode = 401;
            echo json_encode(["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."]);
        }
    }

    /**
     * Função para listar as reservas 
     * 
     * @param Array $response 
     */
    public function listingBookingsEstablishment() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_ESTABLISHMENT){
            __loadCMS("BookingCtrl");
            $bookingCtrl = new BookingCtrl();
            $request = json_decode(file_get_contents("php://input"));
            $limit = 20;
            $offset = $limit * ($request->page - 1);
            $searchFields = [];
            if(count($request->searchFields)>0){
                foreach($request->searchFields as $field){
                    if(!empty($field->value) && ($field->value !== 0)){
                        if($field->label == 'studentName') $field->label = 's.name';
                        if($field->label == 'institutionId')  $field->label = 'i.id';
                        if($field->label == 'status')  $field->label = 'b.status';
                        if($field->label == 'kitId')  $field->label = 'k.id';
    
                        if($field->label == 'studentCard') {
                            $field->label = 's.cardNumber';
                            $field->value = removeSeparators($field->value, true);
                        }
    
                        if($field->label == 'studentDoc'){
                            $field->label = 's.doc';
                            $field->value = removeSeparators($field->value, true);
                        }
    
                        $searchFields[] = $field;
                    }
                }
            }

            $bookings = $bookingCtrl-> genericListingBookings($validate->data->person, $searchFields, true,  20,  $offset, "b.id DESC", false );
            $arrayBookings = [];
            foreach($bookings as $b){
                $arrayBookings[] = $b->__toArray(Entity\Person::LEVEL_ESTABLISHMENT);
            }
       
            $this->responseCode = 200;
            $this->output(["status" => true, "data" => array('bookings' => $arrayBookings), "message" => "Kits Listados com Sucesso. "]);
        } else {
            $this->responseCode = 401;
            echo json_encode(["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."]);
        }
    }


    /**
     * Função para listar as entregas
     * 
     * @param Array $response 
     */
    public function listingDeliveriesEstablishment() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_ESTABLISHMENT){
            __loadCMS("DeliveryCtrl");
            $deliveryCtrl = new DeliveryCtrl();
            $request = json_decode(file_get_contents("php://input"));
            $limit = 20;
            $offset = $limit * ($request->page - 1);
            $searchFields = [];
            if(count($request->searchFields)>0){
                foreach($request->searchFields as $field){
                    if(!empty($field->value) && ($field->value !== 0)){
                        if($field->label == 'studentName') $field->label = 's.name';
                        if($field->label == 'institutionId')  $field->label = 'i.id';
                        if($field->label == 'status')  $field->label = 'd.status';
                        if($field->label == 'kitId')  $field->label = 'k.id';
    
                        if($field->label == 'studentCard') {
                            $field->label = 's.cardNumber';
                            $field->value = removeSeparators($field->value, true);
                        }
    
                        if($field->label == 'studentDoc'){
                            $field->label = 's.doc';
                            $field->value = removeSeparators($field->value, true);
                        }
    
                        $searchFields[] = $field;
                    }
                }
            }

            $deliveries = $deliveryCtrl->genericListingDeliveries($validate->data->person, $searchFields, true,  20,  $offset, "b.id DESC", false );
            $arrayDeliveries = [];
            foreach($deliveries as $d){
                $arrayDeliveries[] = $d->__toArray(Entity\Person::LEVEL_ESTABLISHMENT);
            }
       
            $this->responseCode = 200;
            $this->output(["status" => true, "data" => array('deliveries' => $arrayDeliveries), "message" => "Entregas Listados com Sucesso. "]);
        } else {
            $this->responseCode = 401;
            echo json_encode(["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."]);
        }
    }

    /**
     * Função para retornar a listagem de entregas
     * 
     * @return void
     */
    public function getDeliveriesEstablishment() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_ESTABLISHMENT){
            __loadCMS("DeliveryCtrl");
            $deliveryCtrl = new DeliveryCtrl();
            $deliveries = $deliveryCtrl->getDeliveriesByEstablishment($validate->data->person->getId());

            $arrayDeliveries = [];            
            foreach($deliveries as $d){
                $arrayDeliveries[] = $d->__toArray();
            }
    
            $this->responseCode = 200;
            $return = [
                "status" => true, 
                "data" => [
                    "deliveries" => $arrayDeliveries, 
                ], 
                "message" => "Listagem de entregas obtidos com sucesso."
            ];
        } else {
            $this->responseCode = 401;
            $return = ["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."];
        }
        $this->output($return);
    }


    /**
     * Função para retornar informações dis kits
     * 
     * @return void
     */
    public function getStatisticsByKit() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_ESTABLISHMENT){
            __loadCMS("DeliveryCtrl");
            __loadCMS("ValidationAPI");
            $request = json_decode(file_get_contents("php://input"));
            $deliveryCtrl = new DeliveryCtrl();

            $deliveries = $deliveryCtrl->getDeliveriesByEstablishment($validate->data->person->getId());
            $validation = new ValidationAPI();

            $response  = $validation->validateKit($request);
            if($response['status']){
                $this->responseCode = 200;
                $item = ["id" => 1,
                "name" => "Camiseta Prefeitura de Francisco Beltrão",
                "options" => [
                    "Tamanho PP" => 2,
                    "Tamanho P" => 3,
                    "Tamanho M" => 5,
                    "Tamanho G" => 205,
                    "Tamanho GG" => 1,
                ]];

                $return = [
                    "status" => true, 
                    "data" => [
                        "statistics" => [
                            "totalDeliveries"=>20,
                            "items"=> array($item, $item),
                        ]   
                            
                    ],
                        
                    "message" => "Listagem de estatísticas obtidos com sucesso."
                ];
            }
            
    
           
        } else {
            $this->responseCode = 401;
            $return = ["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."];
        }
        $this->output($return);
    }


    /**
     * Função para tratamento de requisições de mudança
     * de status de reservas para o estabelecimento
     * 
     * @param Array $response 
     */
    public function setResponseBookingEstablishment() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_ESTABLISHMENT){
            $request = json_decode(file_get_contents("php://input"));
            __loadCMS("ValidationAPI");
            $validation = new ValidationAPI();
            $response  = $validation->validateResponseBooking($request);
            if($response['status']){
                __loadCMS("BookingCtrl");
                __loadCMS("DeliveryCtrl");
                __loadCMS("NotificationCtrl");
                $notificationCtrl = new NotificationCtrl();
                $bookingCtrl = new BookingCtrl();
                $booking = $bookingCtrl->getObject($request->bookingId);
                $requestStatus = $request->status;

                if($booking->getEstablishment()->getId() == $validate->data->person->getId()){
                    
                    if($request->status == Entity\Booking::STATUS_CONFIRMED){
                        $deliveryCtrl = new DeliveryCtrl();
                        $isExistDeliveries = $deliveryCtrl->isExistDeliveriesByStudentAndKit($booking->getStudent()->getId(), $booking->getKit()->getId());
        
        
                        if(!$isExistDeliveries){
                           
                            $delivery = $deliveryCtrl->createDelivery($booking);
                            $notificationCtrl->setInternalNotification('Delivery',Entity\Person::LEVEL_ESTABLISHMENT, 'Create', $delivery->getId());
                          
                        }else{
                            $requestStatus = Entity\Booking::STATUS_CANCELED;
                            $this->responseCode = 200;
                            $response = ["status" => false, "data" => [], "message" => "Já existe uma entrega para este kit."];
                            $notificationCtrl->setInternalNotification('Booking', Entity\Person::LEVEL_ESTABLISHMENT, 'Update', $booking->getId());
                        }
                        
                    }else if($request->status == Entity\Booking::STATUS_CANCELED){
                        $booking->setCanceledBy($validate->data->level);
                    }
                    $booking->setStatus($requestStatus);
                    $bookingCtrl->save($booking);

                   
                   
                    $this->responseCode = 200;
                    $response = ["status" => true, "data" =>[], "message" => "Status da reserva alterado com sucesso."];
                    
                }else{
                    $this->responseCode = 401;
                    $response = ["status" => false, "data" => [], "message" => "Acesso não permitido."];
                }  
            }
           
        } else {
            $this->responseCode = 401;
            $response = ["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."];
        }
        $this->output($response);
    }


    /**
     * Função para o estabelecimento buscar alunos
     * 
     * @param Array $response 
     */
    public function searchStudent() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_ESTABLISHMENT){
            $request = json_decode(file_get_contents("php://input"));
            __loadCMS("ValidationAPI");
            $validation = new ValidationAPI();
            $response  = $validation->validateSearchStudent($request);
            if($response['status']){
                __loadCMS("KitCtrl");
                __loadCMS("StudentCtrl");
                __loadCMS("TripleDES");
                $tripleDES = new TripleDES(); 
                $kitCtrl = new KitCtrl();
                $studentCtrl = new StudentCtrl();
                $request->searchType = strtolower($request->searchType);

                if($request->searchType == "doc"){
                    $request->searchTerm = removeSeparators($request->searchTerm);
                }else if($request->searchType == "qrcode"){
                    $request->searchType = 'id';
                    $request->searchTerm =  $tripleDES->decrypt($request->searchTerm);
                }
                $students =  $studentCtrl->searchStudent($request->searchTerm, $request->searchType);

                $arrayStudents = [];

                foreach($students as $s){
                    $leveStudent = $studentCtrl->getCurrentEducationLevel($s->getId());
                    if(!empty($leveStudent)){
                        $checkEnabledKit = $kitCtrl->checkKitAndEducationLevel($request->kitId, $leveStudent);
                    }else{
                        $checkEnabledKit = false;
                    }

                   $arrayStudents[] = ["enabledKit" => $checkEnabledKit , "student" => $s->__toArray()] ;
                }

                $response = ["status" => true, "data" => ["searchStudents" => $arrayStudents], "message" => "Estudantes listados com sucesso."];
            }
           
        } else {
            $this->responseCode = 401;
            $response = ["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."];
        }
        $this->output($response);
    }


    /**
     * Função para o realizar uma reserva
     * 
     * @param Array $response 
     */
    public function setBookingEstablishment() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_ESTABLISHMENT){
            $request = json_decode(file_get_contents("php://input"));
            __loadCMS("ValidationAPI");
            $validation = new ValidationAPI();
            $response = $validation->validateCreateBookingEstablishment($request);
            if($response['status']){
                __loadCMS("BookingCtrl");
                __loadCMS("DeliveryCtrl");
                $bookingCtrl = new BookingCtrl();
                $deliveryCtrl = new DeliveryCtrl();
                if($bookingCtrl->checkOpenBooking($request->studentId, $request->kitId)){
                    
                    $response = [
                        "status" => false, 
                        "data" => [], 
                        "message" => "Este Kit Já esta reservado para este estudante."
                    ];   
                    $this->responseCode = 200;    
                }else{
                    try{
                        $booking = $bookingCtrl->saveBooking($request->kitId, 
                                                            $request->studentId, 
                                                            $validate->data->person->getId(), 
                                                            Entity\Booking::STATUS_CONFIRMED,
                                                            $request->items);                                    
                                                            
                        $deliveryCtrl->createDelivery($booking);


                        $response = array(
                            "status" => true, 
                            "data" => [], 
                            "message" => "Reserva do Kit efetuada com sucesso."
                        );
                        $this->responseCode = 200;
        
                    } catch (Exception $e) {
                        
                        $response = array(
                            "status" => false, 
                            "data" => ["error" => $e->getMessage()], 
                            "message" => "Algo não saiu como esperado."
                        );
                        
                        $this->responseCode = 422;
                    }
                }
            }
        } else {
            $this->responseCode = 401;
            $response = ["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."];
        }
        $this->output($response);
    }


    /**
     * Função para tratamento da requisição para edição do password do estabelecimento
     * 
     * @return void
     */
    public function changePasswordEstablishment() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_ESTABLISHMENT){
            __loadCMS("ValidationAPI");
            $request = json_decode(file_get_contents("php://input"));
            $validation = new ValidationAPI();
            $response = $validation->validateChangePassword($request);
           
            if($response['status']){
                __loadCMS("EstablishmentCtrl");
                try{
                    $establishmentCtrl = new EstablishmentCtrl();
                    if($establishmentCtrl->editPassword($validate->data->person, $request)){
                        $response = array( 
                            "status" => true, 
                            "data" => array(), 
                            "message" => "Senha atualizada com sucesso."
                        );
                        $this->responseCode = 200;
                    }else{
                        $response = array(
                            "status" => false, 
                            "data" => [], 
                            "message" => "Senha atual incorreta."
                        );
                        
                        $this->responseCode = 422;
                    }    
                } catch (Exception $e) {
                    $response = array(
                        "status" => false, 
                        "data" => ["error" => $e->getMessage()], 
                        "message" => "Algo não saiu como esperado."
                    );
                    
                    $this->responseCode = 422;
                }
            }
        } else {
            $this->responseCode = 401;
            $response = ["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."];
        }
        $this->output($response);
    }


    /**
     * Função para tratamento da requisição para edição dos dados bancários
     * 
     * @return void
     */
    public function editBank() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_ESTABLISHMENT){
            __loadCMS("ValidationAPI");
            $request = json_decode(file_get_contents("php://input"));
            $validation = new ValidationAPI();
            $response = $validation->validateChangeBank($request);
           
            if($response['status']){
                __loadCMS("EstablishmentCtrl");
                __loadCMS("TripleDES");
                $tripleDES = new TripleDES();
                if($tripleDES->decrypt($validate->data->person->getPassword()) == $request->password){
            
                    try{
                        $establishmentCtrl = new EstablishmentCtrl();
                        $establishmentCtrl->editBank($validate->data->person, $request);
                        $response = array( 
                            "status" => true, 
                            "data" => array(), 
                            "message" => "Dados bancários atualizados com sucesso."
                        );
                        $this->responseCode = 200;
                           
                    } catch (Exception $e) {
                        $response = array(
                            "status" => false, 
                            "data" => ["error" => $e->getMessage()], 
                            "message" => "Algo não saiu como esperado."
                        );
                        
                        $this->responseCode = 422;
                    }
                  
                }else{
                    $response = array( 
                        "status" => false, 
                        "data" => array(), 
                        "message" => "Senha incorreta."
                    );
                    $this->responseCode = 200;
                }
                
            }
        } else {
            $this->responseCode = 401;
            $response = ["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."];
        }
        $this->output($response);
    }

    
    /**
     * Função para tratamento da atualização de uma entrega
     * 
     * @return void
     */
    public function setStatusDeliveryEstablishment() {
        $validate = $this->validateAuthentication();
        if($validate->status && $validate->data->level == Entity\Person::LEVEL_ESTABLISHMENT){
            __loadCMS("ValidationAPI");
          
            $request = json_decode(file_get_contents("php://input"));
            $validation = new ValidationAPI();
            $response = $validation->validateUpdateDeliveryStatus($request);
           

            if($response['status']){
                __loadCMS("DeliveryCtrl");
                $deliveryCtrl = new DeliveryCtrl();
                $delivery   = $deliveryCtrl->getObject($request->deliveryId);
                if(is_object($delivery)){

                    if($delivery->getBooking()->getEstablishment()->getId() == $validate->data->person->getId()){
                        $delivery->setStatus($request->status);
                        
                        switch($request->status) {
                            case 'preparing': $delivery->setPreparationIn(date("Y-m-d H:i:s"));break;
                            case 'finished':  $delivery->setReadyIn(date("Y-m-d H:i:s"));break;
                            case 'delivered': $delivery->setDeliveredTo(date("Y-m-d H:i:s"));break;
                            case 'canceled':  $delivery->setCanceledIn(date("Y-m-d H:i:s"));break;
                        }
                        
                        $delivery->setScheduledTo(convertDateTimeBRtoSQL($request->scheduledTo)); 
                    
                        $deliveryCtrl->save($delivery);
                        $response = array(
                            "status" => true, 
                            "data" => [], 
                            "message" => "Status da entrega alterado com sucesso."
                        );
                        $this->responseCode = 200;
                    }else{
                        $deliveryCtrl->save($delivery);
                        $response = array(
                            "status" => false, 
                            "data" => [], 
                            "message" => "A reserva não pertence a este estabelecimento."
                        );
                        $this->responseCode = 200;
                    }
                    
                }else{
                    $response = array(
                        "status" => false, 
                        "data" => [], 
                        "message" => "Entrega não encontrada."
                    );
                    $this->responseCode = 422;
                }    
            }
            
        } else {
            $this->responseCode = 401;
            $response = ["status" => false, "data" => [], "message" => "Token inválido / acesso não permitido."];
        }
        $this->output($response);
    }


    
    /**
     * Valida o header de autorização<br>
     * Extrai o token bearer do header da requisição e valida as informações criptografadas
     * 
     * @return Object
     */
    private function validateAuthentication(){
        $headers = apache_request_headers();
    
        $authorization = $headers['Authorization'] ?? $headers['authorization'] ?? $headers['Sigarp-Key'] ?? $headers['Sigarp-key'] ?? null;                    

        if(!empty($authorization)){
            __loadCMS("PersonCtrl");
            $personCtrl = new PersonCtrl();
            $token = str_replace("Bearer ", "", $authorization);
            //echo '>>> '.$token;
            return $personCtrl->extractInfoToken($token);   
        } else {
            return (object) ["status" => false, "data" => [], "message" => "Dados de autorização inválidos"];
        }
    }


    /**
     * Gera a saída em JSON e seta o código de resposta
     * 
     * @param Array $response 
     */
    public function output($response){
        http_response_code($this->responseCode);
        echo json_encode($response);
    }


    /**
     * Direciona para o output de acesso negado
     *
     */
    public function accessDenied() {
        $this->responseCode = 401;
        $this->output(['status' => false, "data" => [], "message" => "Acesso não permitido"]);
    }


    /**
     * Direciona para o output de requisição inválida
     *
     */
    public function badRequest() {
        $this->responseCode = 400;
        $this->output(['status' => false, "data" => [], "message" => "Requisição inválida"]);
    }
}
