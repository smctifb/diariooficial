<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Classe de Tratamento da Área de Listagem
 * @author Rauany Esperandim rauany@imaxis.com.br>
 * 
 * @property CI_Session $session
 * @property Auth $auth
 */
class Listing extends CI_Controller {

    /**
     * Construtor padrão
     */
    public function __construct() {
        parent::__construct();
        $this->load->library('auth');
    }



    /**
     * Método acionado por AJAX para retornar os registros para as listanges
     * Preparado para níveis de acesso e busca
     * 
     */
    public function index() {
        $_action = '';
        $security = false;
        // se a requisição não for por AJAX não é respondida
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            //se a requisição vir de fora do sistema não é respondida
            if (isset($_SERVER['HTTP_REFERER']) && strpos(strtolower($_SERVER['HTTP_REFERER']), strtolower(base_url())) === false) {
                $security = true;
                $_action = "base";
            } else {
                if ($this->auth->validSession()) {
                    if (filter_input(INPUT_POST, '_lc') != null) {
                        $_local = filter_input(INPUT_POST, '_lc');
                        if ($this->auth->validArea($_local)) {
                            try {
                                __loadCMS("CMSApp");
                                __loadCMS("CMSListDefault");
                                __loadCMS("ListingCtrl");
                                $CMSApp = new CMSApp($_local);
                                $CMSListDefault = new CMSListDefault($CMSApp->getFields(), $_local);
                                $listingCtrl = new ListingCtrl($_local);
                                $CMSFields = $CMSApp->getFields(); 
                                $CMSFields['export'] = false;
                                $limit = (isset($_POST['pagination']['perpage']) && is_numeric($_POST['pagination']['perpage']) ? $_POST['pagination']['perpage'] : $CMSListDefault->getResultByPage());
                                $offset = $limit * ($_POST['pagination']['page'] - 1);
                                $controlListingMethod = ($CMSApp->getOptionValue("controlListingMethod"))?$CMSApp->getOptionValue("controlListingMethod"):'getObjectsForSearchToGrid';
                                $objects = $listingCtrl->$controlListingMethod($CMSFields, true, $limit, $offset, $CMSApp->getOptionValue("orderBy"), false);
                                $totalRows = (float) $listingCtrl->$controlListingMethod($CMSFields, false, 0, 0, $CMSApp->getOptionValue("orderBy"), true);
                                $records = $CMSListDefault->getGridTbody($objects);        
                                $meta = array();
                                $meta['page'] = $_POST['pagination']['page'];
                                $meta['pages'] = ceil($totalRows / $limit);
                                $meta['perpage'] = $limit;
                                $meta['total'] = $totalRows;
                                $records['meta'] = $meta;
                                echo json_encode($records);
                            } catch (Exception $e) {
                                $return = array(
                                    "error" => array(
                                        "message" => $e->getMessage(),
                                        "parameter_name" => "undefined",
                                        "type" => "Exception"
                                    )
                                );
                                __loadCMS("ErrorLogCtrl");
                                $errorLogCtrl = new ErrorLogCtrl();
                                $errorLogCtrl->register($return['error'], 'Listing', 'index');
                                echo json_encode($return);
                            }
                        } else {
                            $security = true;
                            $_action = "area";
                        }
                    } else {
                        $security = true;
                        $_action = "_lc";
                    }
                } else {
                    $security = true;
                    $_action = "session";
                }
            }
        } else {
            $security = true;
            $_action = "ajax";
        }    
    }



   /**
     * Método acionado por AJAX para retornar os registros para as listanges
     * Preparado para níveis de acesso e busca
     * 
     */
    public function export($_local) {
        
        //se a requisição não for por AJAX não é respondida
        //se a requisição vir de fora do sistema não é respondida
        if ($this->auth->validSession()) {
            if ($this->auth->validArea($_local)) {
                __loadCMS("Export");
                __loadCMS("CMSFunctions");    
                __loadCMS("CMSApp");
                __loadCMS("ListingCtrl");
                $CMSApp = new CMSApp($_local);
                $daoCtrl = new ListingCtrl($_local);
                $CMSFunctions = new CMSFunctions();
                  
                try {
                    ini_set('memory_limit', '1024M');
                    header('Content-Type: text/csv; charset=utf-8');
                    header('Content-Disposition: attachment; filename="SIGARP_'.$CMSFunctions->getFriendlyTableNameToFile($_local).'.csv"');
                    $output = fopen('php://output', 'w');

                    //Força o excel a interpretar caracteres especiais em um csv 
                    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

                 
                    $controlListingMethod = ($CMSApp->getOptionValue("controlListingMethod"))?$CMSApp->getOptionValue("controlListingMethod"):'getObjectsForSearchToGrid';
                    
                    $CMSFields = $CMSApp->getFields();
                    $CMSFields['export']= true;
                    $objects = $daoCtrl->$controlListingMethod($CMSFields);

                    $export = new Export($output, $objects);
                    $export->export($_local);

                    //echo $header . $lines;
                } catch (Exception $e) {
                    $return = array(
                        "error" => array(
                            "message" => $e->getMessage(),
                            "parameter_name" => "undefined",
                            "type" => "Exception"
                        )
                    );
                    __loadCMS("ErrorLogCtrl");
                    $errorLogCtrl = new ErrorLogCtrl();
                    $errorLogCtrl->register($return['error'], 'Listing', 'export');
                    echo json_encode($return);
                }
            } 
        }
    }
}