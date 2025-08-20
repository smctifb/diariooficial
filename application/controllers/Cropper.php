<?php

use Entity\Entidade;

defined('BASEPATH') or exit('No direct script access allowed');
require_once APPPATH . "controllers/dao/GenericCtrl.php";

/** 
 *  
 * @property Auth $auth
 * @property CI_Session $session
 * 
 */

class Cropper extends CI_Controller {

    private $actions_array = array(
        'cropper'
    );

    public function index() {
        $_action = '';
        $security = false;

        $this->load->helper('functions');

        // se a requisição não for por AJAX não é respondida
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            //se a requisição vir de fora do sistema não é respondida
            if (isset($_SERVER['HTTP_REFERER']) && strpos(strtolower($_SERVER['HTTP_REFERER']), strtolower(base_url())) === false) {
                $security = true;
                $_action = "base";
                $return = array(
                    "status" => false,
                    "error" => array(
                        "message" => "Requisição Não Permitida - BASE",
                        "parameter_name" => "not_allowed",
                        "type" => "access"
                    )
                );
            } else {
                if (filter_input(INPUT_POST, '_action') != null) {
                    if (filter_input(INPUT_POST, '_action') == 'cropper') {
                        if ($this->auth->validArea(filter_input(INPUT_POST, '_lc'))) {
                            if ($this->auth->validSession()) {
                                __loadCMS("CMSApp");
                                $CMSApp = new CMSApp(filter_input(INPUT_POST, '_lc'));

                                __loadCMS("FileUpload");
                                $fileUpload = new FileUpload();
                                $filename = filter_input(INPUT_POST, '_prefix') . ".jpg";
                                $upload = $fileUpload->upload($_FILES['image']['tmp_name'], $CMSApp->getUploadFolder(), filter_input(INPUT_POST, '_id'), $filename);
                                if ($upload) {
                                    $resize = $fileUpload->imageResize($CMSApp->getUploadFolder(), filter_input(INPUT_POST, '_id'), $filename, filter_input(INPUT_POST, '_width'), filter_input(INPUT_POST, '_height'));
                                    if ($resize) {
                                        $return = array(
                                            "status" => true
                                        );
                                    } else {
                                        $return = array(
                                            "status" => false
                                        );
                                    }
                                } else {
                                    $return = array(
                                        "status" => false
                                    );
                                }
                            } else {
                                $security = true;
                                $_action = "session";
                                $return = array(
                                    "status" => false
                                );
                            }
                        } else {
                            $security = true;
                            $_action = "_lc";
                            $return = array(
                                "status" => false
                            );
                        }
                    } else {
                        $security = true;
                        $_action = "_action";
                        $return = array(
                            "status" => false
                        );
                    }
                } else {
                    $security = true;
                    $_action = "_action";
                    $return = array(
                        "status" => false
                    );
                }
            }
        } else {
            $security = true;
            $_action = "ajax";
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

}
