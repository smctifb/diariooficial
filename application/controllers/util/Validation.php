<?php

class Validation {


    /**
     * Valida as informações de login via website
     * 
     */
    public function validateLogin() {
        $status = true;
        $return = array(
            "status" => false
        );


        if(filter_input(INPUT_POST, 'type') == 'user'){
            if(isValidCPF(filter_input(INPUT_POST, 'login'))){
                $status = false;
                $return = array(
                    "status" => false,
                    "error" => array(
                        "message" => "CNPJ inválido",
                        "parameter_name" => "cpf",
                        "type" => "invalid_parameter"
                    )
                );
            }
        }else{
            if(filter_input(INPUT_POST, 'email') == null || filter_input(INPUT_POST, 'email') == ""){
                $status = false;
                $return = array(
                    "status" => false,
                    "error" => array(
                        "message" => "E-mail inválido",
                        "parameter_name" => "email",
                        "type" => "invalid_parameter"
                    )
                );
            }
        }

        
        if (filter_input(INPUT_POST, 'password') != null) {
            if (strlen(filter_input(INPUT_POST, 'password')) < 6) {
                $status = false;
                $return = array(
                    "status" => false,
                    "error" => array(
                        "message" => "Senha deve conter no minímo 6 caracteres",
                        "parameter_name" => "senha",
                        "type" => "invalid_parameter"
                    )
                );
            }
        } else {
            $status = false;
            $return = array(
                "status" => false,
                "error" => array(
                    "message" => "Senha não informada",
                    "parameter_name" => "senha",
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
     * Valida as informações de alteração de senha
     */
    public function validateRecover() {
        $status = true;
        $return = array(
            "status" => false
        );
        if (filter_input(INPUT_POST, 'password') != null) {
            if (strlen(filter_input(INPUT_POST, 'password')) < 6) {
                $status = false;
                $return = array(
                    "status" => false,
                    "error" => array(
                        "message" => "Senha deve conter no minímo 6 caracteres",
                        "parameter_name" => "senha",
                        "type" => "invalid_parameter"
                    )
                );
            }
        } else {
            $status = false;
            $return = array(
                "status" => false,
                "error" => array(
                    "message" => "Senha não encontrado",
                    "parameter_name" => "senha",
                    "type" => "not_found"
                )
            );
        }
        
        if (filter_input(INPUT_POST, 'conf_password') != null) {
            if (strlen(filter_input(INPUT_POST, 'conf_password')) < 6) {
                $status = false;
                $return = array(
                    "status" => false,
                    "error" => array(
                        "message" => "Confirmação de Senha deve conter no minímo 6 caracteres",
                        "parameter_name" => "conf_senha",
                        "type" => "invalid_parameter"
                    )
                );
            }
        } else {
            $status = false;
            $return = array(
                "status" => false,
                "error" => array(
                    "message" => "Confirmação de Senha não encontrado",
                    "parameter_name" => "conf_senha",
                    "type" => "not_found"
                )
            );
        }
        
        if (filter_input(INPUT_POST, 'password') != filter_input(INPUT_POST, 'conf_password')) {
            $status = false;
                $return = array(
                    "status" => false,
                    "error" => array(
                        "message" => "As senhas não coincidem",
                        "parameter_name" => "senha",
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
}