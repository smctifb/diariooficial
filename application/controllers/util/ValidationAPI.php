<?php

class ValidationAPI {

    /**
     * Valida os dados de acesso / login via api
     * 
     * @param Object $request
     * @return Array
     */
    public function validateLogin($request) {
        try {
            $return = ["status" => true,  "data" => [], "message" => "Sucesso."];
            if (isset($request->user)) {
                if (isset($request->user->login)) {
                    if (!isValidEmail($request->user->login) && !isValidCpf($request->user->login) && !isValidCNPJ($request->user->login)) {
                        $return = ["status" => false, "data" => [], "message" => "E-mail ou documento inválido"];
                    }
                } else {
                    $return = $return = ["status" => false, "data" => [], "message" => "Login não informado"];
                }
                if (isset($request->user->password)) {
                    if (strlen($request->user->password) < 6) {
                        $return = $return = ["status" => false, "data" => [], "message" => "A senha deve ser superior a 6 (seis) caracteres"];
                    }
                } else {
                    $return = $return = ["status" => false, "data" => [], "message" => "A senha deve ser informada"];
                }
            } else {
                $return = $return = ["status" => false, "data" => [], "message" => "Dados do usuário não informados"];
            }

            if (isset($request->device)) {
                if (!isset($request->device->tokenUuid)) {
                    $return = $return = ["status" => false, "data" => [], "message" => "Token do Dispositivo não encontrado"];
                }

                if (!isset($request->device->tokenPush)) {
                    $return = $return = ["status" => false, "data" => [], "message" => "Token de Notificação não encontrado"];
                }

                if (!isset($request->device->os)) {
                    $return = $return = ["status" => false, "data" => [], "message" => "Sistema operacional do Dispositivo não encontrado"];
                }
            }else {
                $return = $return = ["status" => false, "data" => [], "message" => "Dados do dispositivo não informados"];
            }
        } catch (Exception $ex) {
            $return = $return = ["status" => false, "data" => [], "message" => "Erro: " . $ex->getMessage()];
        }
        return $return;
    }



    /**
     * Valida os dados do dispositivo
     * 
     * @param Object $request
     * @return Array
     */
    public function validateDevice($request) {
        $status = true;
        $return = array(
            "status" => false
        );
        __loadCMS("TripleDES");
        $tripleDES = new TripleDES();
        if (isset($request->device->id) && $request->device->id != null) {
            if (!is_numeric($tripleDES->decrypt($request->device->id))) {
                $status = false;
                $return = array(
                    "status" => false,
                    "error" => array(
                        "message" => "ID do Dispositivo Inválido",
                        "parameter_name" => "device_id",
                        "type" => "invalid_parameter"
                    )
                );
            }
        } else {
            $status = false;
            $return = array(
                "status" => false,
                "error" => array(
                    "message" => "ID do Dispositivo não encontrado",
                    "parameter_name" => "device_id",
                    "type" => "not_found"
                )
            );
        }

        if (!isset($request->device->token_uuid) || $request->device->token_uuid == null) {
            $status = false;
            $return = array(
                "status" => false,
                "error" => array(
                    "message" => "Token do Dispositivo não encontrado",
                    "parameter_name" => "token_uuid",
                    "type" => "not_found"
                )
            );
        }

        if (!isset($request->device->token_push) || $request->device->token_push == null) {
            $status = false;
            $return = array(
                "status" => false,
                "error" => array(
                    "message" => "Token de Notificação não encontrado",
                    "parameter_name" => "token_push",
                    "type" => "not_found"
                )
            );
        }

        if (!isset($request->device->version) || $request->device->version == null) {
            $status = false;
            $return = array(
                "status" => false,
                "error" => array(
                    "message" => "Versão do APP não encontrada",
                    "parameter_name" => "version",
                    "type" => "not_found"
                )
            );
        }

        if ($status) {
            $return = array(
                "status" => true
            );
        }
        return $return;
    }



    /**
     * Valida os dados principais de cadastro de responsável ou estabelecimento comercial
     *
     * @param Object $request
     * @param string $level
     * @return Array
     */
    public function validateRegister($request, $level) {
        $return = array("status" => true,  "data" => array(), "message" => "Sucesso.");
        if (!isValidEmail($request->contact->email)) {
            $return = array("status" => false, "data" => array(), "message" => "E-mail inválido");
        } 
        if($level == Entity\Person::LEVEL_RESPONSIBLE){
            if (!isValidCPF($request->documents->cpf)) {
                $return = array("status" => false, "data" => array(), "message" => "CPF inválido");
            } 
        }
        if($level == Entity\Person::LEVEL_ESTABLISHMENT){
            if (!isValidCNPJ($request->documents->cnpj)) {
                $return = array("status" => false, "data" => array(), "message" => "CNPJ inválido");
            } 
        }
        if (empty($request->password) || strlen($request->password) < 6) {
            $return = array( "status" => false, "data" => array(), "message" => "A senha deve ser superior a 6 (seis) caracteres");
        } 
        if ($request->device->tokenUuid == null) {
            $return = array( "status" => false, "data" => array(), "message" => "Token do Dispositivo não encontrado");
        }
        if ($request->device->tokenPush == null) {
            $return = array( "status" => false, "data" => array(), "message" => "Token de Notificação não encontrado");
        }
        if ($request->device->os == null) {
            $return = array( "status" => false, "data" => array(), "message" => "Sistema operacional do Dispositivo não encontrados");
        }
        return $return;
    }



    /**
     * Valida os dados principais do estudante
     *
     * @param Object $request
     * @return Array
     */
    public function validateStudent($request) {
        $return = array("status" => true,  "data" => array(), "message" => "Sucesso.");
        if (!isset($request->institution->id)) {
            $return = array( "status" => false, "data" => array(), "message" => "Instituição não encontrada.");
        }
        if (!isset($request->institution->gradeId)) {
            $return = array( "status" => false, "data" => array(), "message" => "Turma / Classe não encontrada");
        }
        return $return;
    }

    /**
     * Valida os dado parciais do estudante
     *
     * @param Object $request
     * @return Array
     */
    public function partialValidateStudent($request) {
        $return = array("status" => true,  "data" => array(), "message" => "Sucesso.");
        if (!isset($request->student->id)) {
            $return = array( "status" => false, "data" => array(), "message" => "Estudante não informado.");
        }
        return $return;
    }

    /**
     * Valida os dados de troca da instituição de ensino
     *
     * @param Object $request
     * @return Array
     */
    public function validateChangeInstitution($request) {
        $return = array("status" => true,  "data" => array(), "message" => "Sucesso.");
        if (!isset($request->studentId)) {
            $return = array( "status" => false, "data" => array(), "message" => "Estudante não informado.");
        }
        if (!isset($request->institutionId)) {
            $return = array( "status" => false, "data" => array(), "message" => "Instituição não informada.");
        }
        if (!isset($request->gradeId)) {
            $return = array( "status" => false, "data" => array(), "message" => "Grade não informada.");
        }
        return $return;
    }


    /**
     * Valida os dado parciais do estudante
     *
     * @param Object $request
     * @return Array
     */
    public function validateRecover($request) {
        $return = array("status" => true,  "data" => array(), "message" => "Sucesso.");
        if (!isset($request->document)) { 
            $return = array( "status" => false, "data" => array(), "message" => "Documento não informado.");
        }
        if (!isset($request->userType)) { 
            $return = array( "status" => false, "data" => array(), "message" => "@Tipo de usuário não informado.");
        }
        return $return;
    }


    /**
     * Valida os dado parciais do estudante
     *
     * @param Object $request
     * @return Array
     */
    public function partialValidateResponsible($request) {
        $return = array("status" => true,  "data" => array(), "message" => "Sucesso.");
        if (!isset($request->responsible->name)) {
            
            $return = array( "status" => false, "data" => array(), "message" => "Dados do responsável não localizado.");
        }
        return $return;
    }


     /**
     * Valida os dado parciais do estabelecimento
     *
     * @param Object $request
     * @return Array
     */
    public function partialValidateEstablishment($request) {
        $return = array("status" => true,  "data" => array(), "message" => "Sucesso.");
        if (!isset($request->establishment->fantasy)) {
            
            $return = array( "status" => false, "data" => array(), "message" => "Dados do estabelecimento não localizado.");
        }
        return $return;
    }

    /**
     * Valida os dado parciais do estudante
     *
     * @param Object $request
     * @return Array
     */
    public function validateChangePassword($request) {
        $return = array("status" => true,  "data" => array(), "message" => "Sucesso.");
        if (!isset($request->password)) {
            $return = array( "status" => false, "data" => array(), "message" => "Senha atual não informada.");
        }
        if (!isset($request->newPassword)) {
            $return = array( "status" => false, "data" => array(), "message" => "Nova senha não informada.");
        }
        return $return;
    }


    /**
     * Valida os dado parciais para edição de dados bancários
     *
     * @param Object $request
     * @return Array
     */
    public function validateChangeBank($request) {
        $return = array("status" => true,  "data" => array(), "message" => "Sucesso.");
        if (!isset($request->password)) {
            $return = array( "status" => false, "data" => array(), "message" => "Senha não informada.");
        }
        if (!isset($request->receivmentInfo->receivmentType)) {
            $return = array( "status" => false, "data" => array(), "message" => "Tipo do recebimento não informado.");
        }

        if (!isset($request->receivmentInfo->bank)) {
            $return = array( "status" => false, "data" => array(), "message" => "Banco não informado.");
        }
        return $return;
    }
    
    /**
     * Valida os dados principais de uma reserva de kit
     *
     * @param Object $request
     * @return Array
     */
    public function validateCreateBooking($request) {
        $return = array("status" => true,  "data" => array(), "message" => "Sucesso.");
        if (!isset($request->kitId)) {
            $return = array( "status" => false, "data" => array(), "message" => "Kit não informado.");
        }
        if (!isset($request->studentId)) {
            $return = array( "status" => false, "data" => array(), "message" => "Estudante não informado.");
        }
        if (!isset($request->establishmentId)) {
            $return = array( "status" => false, "data" => array(), "message" => "Estabelecimento não informado.");
        }
        return $return;
    }

    /**
     * Valida os dados de troca de status de uma reserva
     *
     * @param Object $request
     * @return Array
     */
    public function validateUpdateDeliveryStatus($request) {
        $return = array("status" => true,  "data" => array(), "message" => "Sucesso.");
        if (!isset($request->deliveryId)) {
            $return = array( "status" => false, "data" => array(), "message" => "Entrega não informada.");
        }
        return $return;
    }

     /**
     * Valida os dados principais de uma reserva de kit feitas pelo estabelecimento
     *
     * @param Object $request
     * @return Array
     */
    public function validateCreateBookingEstablishment($request) {
        $return = array("status" => true,  "data" => array(), "message" => "Sucesso.");
        if (!isset($request->kitId)) {
            $return = array( "status" => false, "data" => array(), "message" => "Kit não informado.");
        }
        if (!isset($request->studentId)) {
            $return = array( "status" => false, "data" => array(), "message" => "Estudante não informado.");
        }
        return $return;
    }

    /**
     * Valida os dados principais para obtenção de uma reserva em especifico
     *
     * @param Object $request
     * @return Array
     */
    public function validateBooking($request) {
        $return = array("status" => true,  "data" => array(), "message" => "Sucesso.");
        if (!isset($request->bookingId)) {
            $return = array( "status" => false, "data" => array(), "message" => "Reserva não informada.");
        }
        return $return;
    }

      /**
     * Valida os dados principais para obtenção de uma reserva em especifico
     *
     * @param Object $request
     * @return Array
     */
    public function validateKit($request) {
        $return = array("status" => true,  "data" => array(), "message" => "Sucesso.");
        if (!isset($request->kitId)) {
            $return = array( "status" => false, "data" => array(), "message" => "Kit não informado.");
        }
        return $return;
    }

    /**
     * Valida os dados principais de uma reserva de kit
     *
     * @param Object $request
     * @return Array
     */
    public function validateCancelBooking($request) {
        $return = array("status" => true,  "data" => array(), "message" => "Sucesso.");
        if (!isset($request->kitId)) {
            $return = array( "status" => false, "data" => array(), "message" => "Kit não informado.");
        }
        if (!isset($request->studentId)) {
            $return = array( "status" => false, "data" => array(), "message" => "Estudante não informado.");
        }
        return $return;
    }

     /**
     * Valida os dados principais para alteração do status de uma reserva
     *
     * @param Object $request
     * @return Array
     */
    public function validateResponseBooking($request) {
        $return = array("status" => true,  "data" => array(), "message" => "Sucesso.");
        if (!isset($request->bookingId)) {
            $return = array( "status" => false, "data" => array(), "message" => "Reserva não informada.");
        }
        if (!isset($request->status)) {
            $return = array( "status" => false, "data" => array(), "message" => "Status da reserva não informado.");
        }
        return $return;
    }


    /**
     * Valida os dados principais para realizar a busca de alunos
     *
     * @param Object $request
     * @return Array
     */
    public function validateSearchStudent($request) {
        $return = array("status" => true,  "data" => array(), "message" => "Sucesso.");
        if (!isset($request->kitId)) {
            $return = array( "status" => false, "data" => array(), "message" => "Kit não informado.");
        }
        if (!isset($request->searchType)) { 
            $return = array( "status" => false, "data" => array(), "message" => "Termo da busca não informado.");
        }else{
            if($request->searchType != 'name' && $request->searchType != 'doc' && $request->searchType != 'qrcode'){
                $return = array( "status" => false, "data" => array(), "message" => ">Tipo do termo de busca incorreto.");
            }
        }
        if (!isset($request->searchTerm)) {
            $return = array( "status" => false, "data" => array(), "message" => "Tipo da busca não informado.");
        }
        return $return;
    }

    /**
     * valida a existência de um studentId
     *
     * @param Object $request
     * @return Array
     */
    public function validateStudentId($request) {
        $return = array("status" => true,  "data" => array(), "message" => "Sucesso.");
      
        if (!isset($request->studentId)) {
            $return = array( "status" => false, "data" => array(), "message" => "Estudante não informado.");
        }
        return $return;
    }


     /**
     * valida os atributos para realizar uma busca por um aluno especifico
     *
     * @param Object $request
     * @return Array
     */
    public function validateSearchStudentForLink($request){
        $return = array("status" => true,  "data" => array(), "message" => "Sucesso.");
        
        if (!isset($request->searchType)) { 
            $return = array( "status" => false, "data" => array(), "message" => "Termo da busca não informado.");
        }else{
            if($request->searchType != 'doc' && $request->searchType != 'card' && $request->searchType != 'card_sus'){
                $return = array( "status" => false, "data" => array(), "message" => "Tipo do termo de busca incorreto.");
            }
        }
        if (!isset($request->searchTerm)) {
            $return = array( "status" => false, "data" => array(), "message" => "Tipo da busca não informado.");
        }

        return $return;
    }

    

}
