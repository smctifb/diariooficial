<?php

/**
 * Classe para tratamento das requisições assíncronas em campos inputs do tipo select  
 * 
 * @author Rauany Esperandim
 * 
 * @property Auth $auth
 * @property CI_Session $session
 */
class Report extends CI_Controller {

    public const FORMAT_PDF = "PDF";
    public const FORMAT_TXT = "TXT";
    public const FORMAT_XLS = "XLS";



    /**
     * Método padrão para preparação dos relatórios
     *
     */
    public function index() {
        ini_set('pcre.backtrack_limit', '10000000'); 
        if ($this->auth->validSession()) {
            __loadCMS("ReportLogCtrl");
            $_action = filter_input(INPUT_POST, '_action');
            $_local = filter_input(INPUT_POST, '_lc');
            $_format = !empty(filter_input(INPUT_POST, '_format')) ? filter_input(INPUT_POST, '_format') : \Report::FORMAT_PDF;
            if ($_action == 'report' && $_local != null) {
                if ($this->auth->validArea($_local)) {
                        __loadREL($_local);
                        $reportLogCtrl = new ReportLogCtrl();
                        $reportLogCtrl->register($_local);
                        $relCtrl = new $_local($_format);
                        $relCtrl->createOutputData();
                    }  else {
                    redirect(base_url() . 'admin/Init', 'location');
                }
            } else {
                redirect(base_url() . 'admin/Init', 'location');
            }
        } else {
            $this->load->helper('url');
            $this->session->sess_destroy();
            redirect(base_url(), 'location');
        }
    }
}