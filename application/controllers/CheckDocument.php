<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Classe de validação de documentos
 * 
 * @author Rauany Esperandim rauany@imaxis.com.br>
 */
class CheckDocument extends CI_Controller {



    /**
     * Construtor padrão
     * 
     */
    public function __construct() {
        parent::__construct();
    }



    /**
     * 
     * Método para troca da senha do usuário
     * Ação é realizada por AJAX através do formulário
     * 
     * 
     * @return Array
     */
    public function index($hash) {
        __loadCMS("GenericCtrl");
        __loadCMS("TripleDES");
        __loadCMS("ActionLogCtrl");
        __loadCMS("EAS");
        __loadCMS("OfficialLetterCtrl");
        __loadCMS("TripleDES");

        $EAS = new EAS();
        try {
            $code = $EAS->decryptFromUrl($hash);
            $officialLetterCtrl = new OfficialLetterCtrl();
            $officialLetter = $officialLetterCtrl->getOfficialLetterByNumber($code);
            if($officialLetter != null){
                $tripleDES = new TripleDES();
                $hashUrl = $officialLetter->getNumber().'|'.date('d-m-Y H:i:s', strtotime('+48 hours'));
                $hashUrl = $tripleDES->encrypt($hashUrl);     
                $linkOriginalDocument = base_url('officialletter/generate/external/'.$hashUrl);
    
                $this->checkOfficeLetter(true, $officialLetter, $linkOriginalDocument);
            } else {
                $this->checkOfficeLetter(false, null, '#');
            }

        } catch (Exception $e) {
            $this->checkOfficeLetter(true, null, '#');
        }  
    }

    /**
     * 
     * Método para carregar a view de validação de documento
     * 
     * @param boolean $status
     * @param Entity\OfficialLetter $officialLetter|null
     * 
     * @return Array
     */
    public function checkOfficeLetter($status, $officialLetter, $linkOriginalDocument){
        $this->load->view('checkDocument',
            array("status" => $status, 
                "document" => $officialLetter, 
                "linkOriginalDocument" => $linkOriginalDocument,
                "mode" => 'officialLetter'));
    }
}