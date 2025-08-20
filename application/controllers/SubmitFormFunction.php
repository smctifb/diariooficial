<?php

use Entity\Entidade;

defined('BASEPATH') or exit('No direct script access allowed');
require_once APPPATH . "controllers/dao/GenericCtrl.php";

/**
 *  
 * @property Auth $auth
 * @property CI_Session $session 
 */

class SubmitFormFunction extends CI_Controller {



    /**
     * Lista de métodos permitidos
     * 
     *
     * @var array
     */
    private $actions_array = array(
        'form'
    );



    /**
     * Método padrão para a submissão de formulários
     *
     */
    public function index() {
        
        $this->load->helper('functions');
        // se a requisição não for por AJAX não é respondida
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            //se a requisição vir de fora do sistema não é respondida
            if (isset($_SERVER['HTTP_REFERER']) && strpos(strtolower($_SERVER['HTTP_REFERER']), strtolower(base_url())) === false) {
              
                $return = array(
                    "status" => false,
                    "message" => "Requisição Não Permitida - BASE",
                    "redirect" => "admin/Init",
                    "isRedirect" => true,
                    "error" => array(
                        "message" => "Requisição Não Permitida - BASE",
                        "parameter_name" => "not_allowed",
                        "type" => "access"
                    )
                );
            } else {
                if (filter_input(INPUT_POST, '_action') != null) {
                    if (in_array(filter_input(INPUT_POST, '_action'), $this->actions_array)) {
                        if ($this->auth->validSession()) {
                            switch (filter_input(INPUT_POST, '_lc')) {
                                case 'personData':
                                    $return = $this->handlePersonData();
                                    break;
                                case 'representedAgentData':
                                    $return = $this->handleRepresentedAgentData();
                                    break;
                                case 'changePassword':
                                    $return = $this->handleChangePassword();
                                    break;
                                case 'BlockEntity':
                                    $return = $this->handleBlockEntity();
                                    break;
                                case 'UnblockEntity':
                                    $return = $this->handleUnblockEntity();
                                    break;
                                case 'ResendMailPasswordCreation':
                                    $return = $this->handleResendMailPasswordCreation();
                                    break;
                                case 'InfoKits':
                                    $return = $this->handleInfoKits();
                                    break;
                                default:
                                    $return = array(
                                        "status" => false,
                                        "message" => "Ação não encontrada",
                                        "redirect" => "admin/Init",
                                        "isRedirect" => true,
                                    );
                                    break;
                            }
                        } else {
                            $return = array(
                                "status" => false,
                                "message" => "Sessão Expirada",
                                "redirect" => "admin/Init",
                                "isRedirect" => true,
                            );
                        }
                    } else {
                        $return = array(
                            "status" => false,
                            "message" => "Ação invalida",
                            "redirect" => "admin/Init",
                            "isRedirect" => true,
                        );
                    }
                } else {
                    $return = array(
                        "status" => false,
                        "message" => "Ação inexistente",
                        "redirect" => "admin/Init",
                        "isRedirect" => true,
                    );
                }
            }
        } else {
            $return = array(
                "status" => false,
                "message" => "Ação inexistente",
                "redirect" => "admin/Init",
                "isRedirect" => true,
                "error" => array(
                    "message" => "Requisição Não Permitida",
                    "parameter_name" => "not_allowed",
                    "type" => "access"
                )
            );
        }
        echo json_encode($return);
    }



    /**
     * Tratamento da alteração de senha
     *
     * @return Array
     */
    private function handleChangePassword() {
        try {
            __loadCMS("UserCtrl");
            __loadCMS("TripleDES");
            __loadCMS("ActionLogCtrl");
            if (filter_input(INPUT_POST, 'newPassword') == filter_input(INPUT_POST, 'confirmPassword')) {
                if (filter_input(INPUT_POST, 'currentPassword') != filter_input(INPUT_POST, 'newPassword')) {
                    $userCtrl = new UserCtrl();
                    $tripleDES = new TripleDES();
                    $user = $userCtrl->getObject($this->session->person->user->id);
                    if ($tripleDES->decrypt($user->getPassword()) == filter_input(INPUT_POST, 'currentPassword')) {
                        $actionLogCtrl = new ActionLogCtrl();
                        $actionLogCtrl->saveChangePassword($user);
                        $user->setPassword($tripleDES->encrypt(filter_input(INPUT_POST, 'newPassword')));
                        $user->setUpdatedAt(date('Y-m-d'));
                        $userCtrl->save($user);
                        $return = array(
                            "status" => true,
                            "message" => "Senha alterada com sucesso!",
                            "redirect" => "admin/Profile/Profile",
                            "isRedirect" => true,
                        );
                    } else {
                        $return = array(
                            "status" => false,
                            "message" => "A Senha atual não confere",
                            "redirect" => "admin/Profile/Profile",
                            "isRedirect" => true,
                        );
                    }
                } else {
                    $return = array(
                        "status" => false,
                        "message" => "Nova Senha deve ser diferente da Senha Anterior",
                        "redirect" => "",
                        "isRedirect" => false,
                        "error" => array(
                            "message" => "Nova Senha deve ser diferente da Senha Anterior",
                            "parameter_name" => "senha",
                            "type" => "invalid"
                        )
                    );
                }
            } else {
                $return = array(
                    "status" => false,
                    "message" => "Nova Senha Divergente",
                    "redirect" => "",
                    "isRedirect" => false,
                    "error" => array(
                        "message" => "Nova Senha Divergente",
                        "parameter_name" => "senha",
                        "type" => "invalid"
                    )
                );
            }
        } catch (Exception $ex) {
            $return = array(
                "status" => false,
                "message" => "Algo não saiu como esperando",
                "redirect" => "admin/Init",
                "isRedirect" => true,
                "error" => array(
                    "message" => $ex->getMessage(),
                    "parameter_name" => "undefined",
                    "type" => "Exception"
                )
            );
        }
        return $return;
    }



    /**
     * Tratamento da alteração de dados pessoais 
     *
     * @return Array
     */
    private function handlePersonData() {
        try {
            __loadCMS("PersonCtrl");
            __loadCMS("ActionLogCtrl");
            __loadCMS("GenericCtrl");
            $personCtrl = new PersonCtrl();
            $person = $personCtrl->getObject($this->session->person->id);

        
            $cityCtrl = new GenericCtrl("City");
            $city  = $cityCtrl->getObject(filter_input(INPUT_POST, 'city'));

            if ($person instanceof Entity\Person) {
                $actionLogCtrl = new ActionLogCtrl();
                $actionLogCtrl->saveEdit('Person', $person, "Perfil - Alteração dos Dados Pessoais");
                $person->setName(filter_input(INPUT_POST, 'name'));
                $person->setCellphone(removeSeparators(filter_input(INPUT_POST, 'cellphone')));
                $person->setEmail(filter_input(INPUT_POST, 'email'));
                $person->setCity($city);
                $person->setStreet(filter_input(INPUT_POST, 'street'));
                $person->setNumber(filter_input(INPUT_POST, 'number'));
                $person->setComplement(filter_input(INPUT_POST, 'complement'));
                $person->setNeighborhood(filter_input(INPUT_POST, 'neighborhood'));
                $person->setPostalCode(removeSeparators(filter_input(INPUT_POST, 'postalCode')));
                $person->setUpdatedAt(date('Y-m-d'));
                $personCtrl->save($person);
                $return = array(
                    "status" => true,
                    "message" => "Dados alterados com sucesso!",
                    "redirect" => "admin/Profile/Profile",
                    "isRedirect" => true,
                );
            }
        } catch (Exception $ex) {
            $return = array(
                "status" => false,
                "message" => "Algo não saiu como esperando",
                "redirect" => "",
                "isRedirect" => false,
                "error" => array(
                    "message" => $ex->getMessage(),
                    "parameter_name" => "undefined",
                    "type" => "Exception"
                )
            );
        }
        return $return;
    }


    /**
     * Tratamento da alteração de dados da instituição representada
     *
     * @return Array
     */

    private function handleRepresentedAgentData() {
        try {
            __loadCMS("PersonCtrl");
            __loadCMS("ActionLogCtrl");
            __loadCMS("GenericCtrl");
           

            $cityCtrl = new GenericCtrl("City");
            $city  = $cityCtrl->getObject(filter_input(INPUT_POST, 'city'));

            $representedAgentCtrl = new GenericCtrl($this->session->person->representedAgent->type);
            $representedAgent =  $representedAgentCtrl->getObject($this->session->person->representedAgent->id);

            $entityName =  'Entity\\'.$this->session->person->representedAgent->type;


            if ($representedAgent instanceof $entityName) {
                $actionLogCtrl = new ActionLogCtrl();
                $actionLogCtrl->saveEdit($this->session->level, $representedAgent, "Perfil - Alteração dos Dados em  ".$representedAgent->getName());
                $representedAgent->setName(filter_input(INPUT_POST, 'name'));
                $representedAgent->setFantasy(filter_input(INPUT_POST, 'fantasy'));
                $representedAgent->setPhone(removeSeparators(filter_input(INPUT_POST, 'phone')));
                $representedAgent->setEmail(filter_input(INPUT_POST, 'email'));
                $representedAgent->setCity($city);
                $representedAgent->setStreet(filter_input(INPUT_POST, 'street'));
                $representedAgent->setNumber(filter_input(INPUT_POST, 'number'));
                $representedAgent->setComplement(filter_input(INPUT_POST, 'complement'));
                $representedAgent->setNeighborhood(filter_input(INPUT_POST, 'neighborhood'));
                $representedAgent->setPostalCode(removeSeparators(filter_input(INPUT_POST, 'postalCode')));
                $representedAgent->setUpdatedAt(date('Y-m-d'));
                $representedAgentCtrl->save($representedAgent);
                $return = array(
                    "status" => true,
                    "message" => "Dados alterados com sucesso!",
                    "redirect" => "admin/Profile/Profile",
                    "isRedirect" => true,
                );
            }
        } catch (Exception $ex) {
            $return = array(
                "status" => false,
                "message" => "Algo não saiu como esperado",
                "redirect" => "admin/Init",
                "isRedirect" => false,
                "error" => array(
                    "message" => $ex->getMessage(),
                    "parameter_name" => "undefined",
                    "type" => "Exception"
                )
            );
        }
        return $return;
    }




    /**
     * Tratamento da bloqueio de entidade
     *
     * @return Array
     */
    private function handleBlockEntity() {
        __loadCMS("ActionLogCtrl");
        try {
            $entityCtrl = new GenericCtrl("Entity");
            $entity = $entityCtrl->getObject(filter_input(INPUT_POST, 'entity'));
            $entity->setUpdatedAt(date('Y-m-d'));
            $entity->setStatus('I');
            $entityCtrl->save($entity); 
            $actionLogCtrl = new ActionLogCtrl();
            $actionLogCtrl->saveInclude("Entity", $entity, "Bloqueio de Entidade");
            $return = array(
                "status" => true,
            );
        } catch (Exception $ex) {
            $return = array(
                "status" => false,
                "error" => array(
                    "message" => $ex->getMessage(),
                    "parameter_name" => "undefined",
                    "type" => "Exception"
                )
            );
        }
        return $return;
    }



    /**
     * Tratamento da desbloqueio de entidade
     *
     * @return Array
     */
    private function handleUnblockEntity() {
        try {
            __loadCMS("ActionLogCtrl");
            $entityCtrl = new GenericCtrl("Entity");
            $entity = $entityCtrl->getObject(filter_input(INPUT_POST, 'entity'));
            $entity->setDtAlteracao(date('Y-m-d'));
            $entity->setStatus('A');
            $entityCtrl->save($entity);
            $actionLogCtrl = new ActionLogCtrl();
            $actionLogCtrl->saveInclude("Entity", $entity, "Desbloqueio de Entidade");
            $return = array(
                "status" => true,
            );
        } catch (Exception $ex) {
            $return = array(
                "status" => false,
                "error" => array(
                    "message" => $ex->getMessage(),
                    "parameter_name" => "undefined",
                    "type" => "Exception"
                )
            );
        }
        return $return;
    }



    /**
     * Reenvio do email de senha de acesso
     *
     * @return Array
     */
    private function handleResendMailPasswordCreation() {
        try {
            if (isset($_POST['id'])) {
                __loadCMS("PersonCtrl");
                __loadCMS("Mail");
                __loadCMS("MailMessages");
                $personCtrl = new PersonCtrl();
                $person = $personCtrl->getObject($_POST['id']);
                if (   $person instanceof Entity\Establishment) {
                    $emailCtrl = new Mail();
                    $emailMsgCtrl = new MailMessages();
                    $emailCtrl->addAddress($person->getEmail());
                    $emailCtrl->setSubject("Criação de Acesso");
                   // $emailCtrl->setMessage($emailMsgCtrl->getMessageCreatePassword($person));
                    if ($emailCtrl->send()) {
                        $return = array(
                            "status" => true
                        );
                    } else {
                        $return = array(
                            "status" => false,
                            "error" => array(
                                "message" => "Erro no envio do e-mail",
                                "parameter_name" => "undefined",
                                "type" => "File"
                            )
                        );
                    }
                } else {
                    $return = array(
                        "status" => false,
                        "error" => array(
                            "message" => "Medico não encontrado",
                            "parameter_name" => "undefined",
                            "type" => "File"
                        )
                    );
                }
            } else {
                $return = array(
                    "status" => false,
                    "error" => array(
                        "message" => "Medico não encontrado",
                        "parameter_name" => "undefined",
                        "type" => "File"
                    )
                );
            }
        } catch (Exception $ex) {
            $return = array(
                "status" => false,
                "error" => array(
                    "message" => $ex->getMessage(),
                    "parameter_name" => "undefined",
                    "type" => "Exception"
                )
            );
        }
        return $return;
    }



    /**
     * Pesquisa de status de entregas / reservas
     *
     * @return Array
     */
    private function handleInfoKits() {
        try {
            __loadCMS("KitCtrl");
            $kitCtrl = new KitCtrl();
            $array = [];
            $return = [];
            $totalStudents = 0;
            $totalBookings = 0;
            $totalDeliveries = 0;
            $totalBalance = 0;
            $results = $kitCtrl->searchInfoKits($_SESSION['entityId'], 
                                               filter_input(INPUT_POST, 'institutionId'), 
                                               filter_input(INPUT_POST, 'kitId'),
                                               filter_input(INPUT_POST, 'gradeId'),
                                               null);
            foreach($results as $r){
                $totalStudents+= $r['numStudents'];
                $totalBookings+= $r['numBookings'];
                $totalDeliveries+= $r['numDeliveries'];
                $totalBalance+= $r['numBookings'] + $r['numDeliveries'];
                $bookingPercent = $r['numStudents'] > 0 ? ((100 * $r['numBookings']) / $r['numStudents']) : 0; 
                $deliveryPercent = $r['numStudents'] > 0 ? ((100 * $r['numDeliveries']) / $r['numStudents']) : 0;
                $balancePercent = $r['numStudents'] > 0 ? (100 * ($r['numStudents'] - $r['numBookings'] - $r['numDeliveries']) / $r['numStudents']) : 100; 
                $array[] = [
                                "kit" => ["name" => $r['kitName'], "id" => $r['kitId'], "category" => $r['kitCategory']],
                                "institution" => ["name" => $r['institutionName'], "id" => $r['institutionId']],
                                "grade" => ["name" => $r['gradeName'], "id" => $r['gradeId']],
                                "info" => ["booking" => $r['numBookings'], "delivery" => $r['numDeliveries'], "balance" =>  ($r['numStudents'] - $r['numBookings'] - $r['numDeliveries']), 
                                           "students" => $r['numStudents'], "bookingPercent" => $bookingPercent, "deliveryPercent" => $deliveryPercent, "balancePercent" => $balancePercent]
                           ]; 
            }
            $return = [
                "status" => true, 
                "objects" => $array, 
                "totalBookings" => $totalBookings, 
                "totalStudents" => $totalStudents, 
                "totalDeliveries" => $totalDeliveries, 
                "totalBalance" => $totalBalance
            ];
        } catch (Exception $ex) {
            $return = [
                    "status" => false,
                    "message" => 'Algo não saiu como esperado',
                    "error" => array(
                        "message" => $ex->getMessage(),
                        "parameter_name" => "undefined",
                        "type" => "Exception"
                    )
                ];
        }
        return $return;
    }



}