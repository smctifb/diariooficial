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
                                case 'updateCertificate':
                                    $return = $this->updateCertificate();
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
     * Atualiza o certificado digital
     *
     * @return array
     */
    private function updateCertificate() {
        try {
            __loadCMS("UserCtrl");
            $userCtrl = new UserCtrl();
            $return = $userCtrl->updateCertificate($_FILES, $_SESSION['userId']);
        } catch (Exception $ex) {
            $return = ["status" => false, "message" => 'Erro: ' . $ex->getMessage()];
        }
        return $return;
    }



}