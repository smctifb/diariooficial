<?php

use Entity\FileAnalysis;

defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Classe de Tratamento da Tela Inicial"
 * 
 * @property CI_Input $input
 * @author Cledson Lodi
 */
class Site extends CI_Controller {


    public $siteTitle = '';


    public function __construct() {
        parent::__construct();
    }



    /**
     * Método de redirecionamento para tela inicial do HOTSITE
     */
    public function index() {
        __loadCMS("GenericCtrl");
        __loadCMS("EditionCtrl");
        $departmentCtrl = new GenericCtrl("Department");
        $typeCtrl = new GenericCtrl("DocType");
        $editionCtrl = new EditionCtrl();
        $departments = $departmentCtrl->getAllObjects(false, 0, 0, "name");
        $types       = $typeCtrl->getAllObjects(false, 0, 0, "name");
        $lastEdition = $editionCtrl->getLastPublishedEdition();
        $this->siteTitle = 'Diário Oficial | Prefeitura Municipal de Francisco Beltrão';
        $this->load->view('site/index', array("siteTitle" => $this->siteTitle, 'departments'=> $departments, "types" => $types, "edition" => $lastEdition));
    }



    /**
     * Exibe o PDF temporário do documento<br>
     * 
     */
    public function previewDocumentForm() {
        __loadCMS("PDFGenerator");
        __loadCMS("GenericCtrl");
        $pdfGenerator = new PDFGenerator();
        $departmentCtrl = new GenericCtrl("Department");
        $subtypeCtrl = new GenericCtrl("DocSubType");
        $userCtrl = new GenericCtrl("User");
        $inputRequest = $this->input->post();
        $request = (object) $inputRequest;
        $subtype = $subtypeCtrl->getObject($request->preview_subtype);

        $document = new \Entity\Document();
        $document->setStatus(\Entity\Document::STATUS_DRAFT);
        $document->setTitle($request->preview_title);
        $document->setContent(str_replace('\\chr_34\\', '"', $request->preview_content));
        $document->setType($subtype->getType());
        $document->setSubType($subtype);
        $document->setDepartment($departmentCtrl->getObject($request->preview_department));
        $document->setCreatedAt(date("Y-m-d H:i:s"));
        $document->setCreatedBy($userCtrl->getObject($_SESSION['userId']));
        $document->setCode("*********");
        $document->setHash(uniqid());
        $pdfGenerator->generateDocumentPDF($document);
    }




    /**
     * Exibe o PDF do documento<br>
     * Caso o documento tenha sido publicado, exibe o arquivo salvo em uploads, caso contrário prepara o PDF para exibição
     * 
     */
    public function showDocumentFile($hash) {
        __loadCMS("EditionCtrl");
        __loadCMS("PDFGenerator");
        $documentCtrl = new GenericCtrl("Document");
        $pdfGenerator = new PDFGenerator();
        $editionCtrl = new EditionCtrl();
        $document = $documentCtrl->getObject($documentCtrl->tripleDES->decryptWithoutFaseTwo($hash));
        if($document->getStatus() == \Entity\Document::STATUS_PUBLISHED || $document->getContentType() == \Entity\Document::CONTENT_TYPE_FILE){
            $document->addView();
            $documentCtrl->save($document);
            header("Content-type: application/pdf");
            if($document->getContentType() == \Entity\Document::CONTENT_TYPE_FILE){
                if($document->getStatus() == \Entity\Document::STATUS_PUBLISHED){
                    redirect(base_url("uploads/documents/" . $document->getId() . "/" . $document->getHash().".pdf"));
                } else {
                    $this->load->view("../../uploads/documents/" . $document->getId() . "/" . $document->getFile());
                }
            } else {
                $this->load->view("../../uploads/documents/" . $document->getId() . "/" .  $document->getHash().".pdf");
            }
        } else {
            $pdfGenerator->generateDocumentPDF($document);
        }
    }



    /**
     * Exibe o PDF da edição<br>
     * Caso a edição tenha sido publicada, exibe o arquivo salvo em uploads, caso contrário prepara o PDF para exibição
     * 
     */
    public function showEditionFile($hash) {   
        __loadCMS("EditionCtrl");
        __loadCMS("PDFGenerator");
        $editionCtrl = new EditionCtrl();
        $pdfGenerator = new PDFGenerator();
        $edition = $editionCtrl->getObject($editionCtrl->tripleDES->decryptWithoutFaseTwo($hash));
        if($edition->getStatus() == \Entity\Edition::STATUS_PUBLISHED){
            $edition->addView();
            $editionCtrl->save($edition);
            $this->load->helper('url');

            redirect(base_url("uploads/editions/" . $edition->getId() . "/signed_" . $edition->getHash().".pdf"));
        //    header("Content-type: application/pdf");

        //    $this->load->view("../../uploads/editions/" . $edition->getId() . "/signed_" . $edition->getHash().".pdf");
        } else {
            __loadCMS("PDFGenerator");
            $documents = $editionCtrl->getDocumentsByEdition($edition->getId());
            $pdfGenerator->generateEditionPDF($edition, $documents);
        }
    }


    /**
     * load view privacy
     * 
     * @return void
     */
    public function privacy() {
        $this->siteTitle = 'Política de Privacidade';
        $this->load->view('site/privacy', array("siteTitle" => $this->siteTitle));
    }


    /**
     * Função para envio de e-mail de contato efetuado pelo site
     * 
     * @return void
     */

    public function contact(){
        $inputRequest = $this->input->post();
        $inputRequest = json_encode($inputRequest);
        $request = json_decode($inputRequest);
        try{   
            __loadCMS("Mail");
            __loadCMS("MailMessages");
            $recaptchaSecret = '6LdNyxoqAAAAAG7Q8A2vLXoD2FfDvnd5rq8yDrVq';
            $recaptchaResponse =$this->input->post('g-recaptcha-response');
            $url = 'https://www.google.com/recaptcha/api/siteverify';
            $data = [
                'secret' => $recaptchaSecret,
                'response' => $recaptchaResponse
            ];
            $options = [
                'http' => [
                    'method' => 'POST',
                    'header' => 'Content-Type: application/x-www-form-urlencoded',
                    'content' => http_build_query($data)
                ]
            ];
            $context = stream_context_create($options);
            $verify = file_get_contents($url, false, $context);
            $captchaVerified = json_decode($verify); 
            if ($captchaVerified->success) {
                $emailCtrl = new Mail();
                $emailMsgCtrl = new MailMessages();
                $emailCtrl->setSubject("Contato realizado em Cronos");
                $emailCtrl->setMessage($emailMsgCtrl->getMessageFormContactSite($request->name, "Contato Realizado no Site", $request->message, $request->email, removeSeparators($request->phone)));
                $emailCtrl->addAddress(MAIL_CONTACT);
                if($emailCtrl->send()){
                    $arrayReturn = array("status" => true, "redirect" =>base_url(),  "message" => "Sua mensagem foi enviada, em breve entraremos em contato!");
                }else{
                    $arrayReturn = array(
                        "status" => false, 
                        "redirect" => base_url(),  
                        "message" => "Algo não saiu como esperado.", 
                    );    
                }   
            } else {
                $arrayReturn = array(
                    "status" => false, 
                    "redirect" => base_url(),  
                    "message" => "Não foi possível enviar sua mensagem, tente novamente.", 
                );    
            }  
        }catch(Exception $e){     
            $arrayReturn = array(
                "status" => false, 
                "redirect" =>base_url(),  
                "message" => "Lamento algo não saiu como esperado!", 
                "exception" => $e->getMessage()
            );
        }
        echo json_encode($arrayReturn);
    }



    /**
     * Método de redirecionamento para formulários manuais
     */
    public function externalForm($code) {
        if($code == "form-rh"){
            $this->load->view('site/form-rh', array("siteTitle" => "Atualização Cadastral - Prefeitura Mun. de Francisco Beltrão" ));
        } else if($code == "form-tools"){
            $this->load->view('site/form-tools', array("siteTitle" => "Utilitários- Prefeitura Mun. de Francisco Beltrão" ));
        }
    }



    /**
     * Função para tratamento de requisições via formulário 
     * 
     * @return void
     */
    public function saveForm() {
        $inputRequest = $this->input->post();
        $request = (object) $inputRequest;
        try{
            if($request->area == "rh-update"){
                $arrayReturn = $this->saveFormRhUpdate($request, $_FILES);
            }
            $this->load->view('hotsite/form-confirm', $arrayReturn);
        }catch(Exception $e){     
            echo $e;
            $arrayReturn = array("status" => false, 
                                "title" => "Formulário online", 
                                "subtitle" => "Prefeitura Municipal de Francisco Beltrão",
                                "message01" => "Lamento algo não saiu como esperado!",
                                "message02" => "Tente novamente mais tarde, se o problem apersistir, consulte o administrador do sistema."
                            );
        }
    }
}