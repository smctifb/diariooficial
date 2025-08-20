<?php

defined('BASEPATH') or exit('No direct script access allowed');
require_once APPPATH . "controllers/dao/GenericCtrl.php";

/**
 * Classe para tratamento das requisições de campos do tipo select com busca remota
 * 
 * @author Rauany Esperandim <rauany@imaxis.com.br>
 */
class SearchRemoteSelect extends CI_Controller {


    /**
     * Método padrão para busca remota de entidades
     *
     */
    public function index() {
        $query = '';
        // se a requisição não for por AJAX não é respondida
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            //se a requisição vir de fora do sistema não é respondida
            if (isset($_SERVER['HTTP_REFERER']) && strpos(strtolower($_SERVER['HTTP_REFERER']), strtolower(base_url())) === false) {
                $return = array(
                    "status" => false,
                    "error" => array(
                        "message" => "Requisição Não Permitida - BASE",
                        "parameter_name" => "not_allowed",
                        "type" => "access"
                    )
                );
            } else {
                if (filter_input(INPUT_POST, 'query') != null) {
                  if ($this->auth->validSession()) {
                    
                      $return = $this->getRelationData();
                        
                          
                  } else {
                    $return = array(
                        "status" => 'false'
                    );
                  }
                } else {
                  $return = array(
                      "status" => false
                  );
                }
            }
        } else {
            $return = array(
                "status" => false,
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
     * Retorna os registros de acordo com os parâmetros de relacionamentos informados
     * 
     */
    private function getRelationData() {
        try {

            __loadCMS("PermissionCtrl");

            $searchFields = str_replace(' ', '',filter_input(INPUT_POST, 'fields'));
            $searchFields = explode(',', $searchFields);

            $daoCtrl = new GenericCtrl(filter_input(INPUT_POST, 'entity'));
            $objects = $daoCtrl->handleRelationData($searchFields, filter_input(INPUT_POST, 'query'));
            if (count($objects) > 0) {
               $arrayReturn = array();
                foreach ($objects as $object) {
                    array_push($arrayReturn, $object->__toArrayRemoteSelect());
                }
                $return = array(
                    "status" => true,
                    "items" => $arrayReturn
                );

            } else {
                $return = array(
                    "status" => true,
                    "items" => array(),
                );
            }
        } catch (Exception $ex) {
            $return = array(
                "status" => false
            );
        }
        return $return;
    }
}