<?php

use Entity\FileAnalysis;

defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Classe de Tratamento da Tela Inicial"
 * 
 * @property CI_Input $input
 * @author Cledson Lodi
 */
class HotSite extends CI_Controller {


    public $siteTitle = '';


    public function __construct() {
        parent::__construct();
    }



    /**
     * Método de redirecionamento para tela inicial do HOTSITE
     */
    public function index() {
        $this->siteTitle = 'Utilitários | Prefeitura Municipal de Francisco Beltrão';
        //$this->load->view('hotsite/index', array("siteTitle" => $this->siteTitle ));
        $this->load->view('login', array("siteTitle" => $this->siteTitle ));
    }



    /**
     * load view privacy
     * 
     * @return void
     */
    public function privacy() {
        $this->siteTitle = 'Política de Privacidade';
        $this->load->view('hotsite/privacy', array("siteTitle" => $this->siteTitle));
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
            $this->load->view('hotsite/form-rh', array("siteTitle" => "Atualização Cadastral - Prefeitura Mun. de Francisco Beltrão" ));
        } else if($code == "form-tools"){
            $this->load->view('hotsite/form-tools', array("siteTitle" => "Utilitários- Prefeitura Mun. de Francisco Beltrão" ));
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



    /**
     * Salva o formulário de atualização cadastral de servidores
     * Utilizado a partir de Janeiro / 2025
     * 
     * @param $request
     */
    public function saveFormRhUpdate($request, $files) {
        try{
            __loadCMS("FileUpload");
            __loadCMS("GenericCtrl");
            __loadCMS("CMSApp");
            __loadCMS("FormData");
            $CMSApp = new CMSApp(\Entity\FormData::class);
            $fileUpload = new FileUpload();
            $dependentCtrl = new GenericCtrl(\Entity\Dependent::class);
            $formDataCtrl = new GenericCtrl(\Entity\FormData::class);
            $register = new \Entity\FormData();
            $register->setName($request->name);
            $register->setDocument(removeSeparators($request->cpf));
            $register->setRg($request->rg);
            $register->setCtps($request->ctps);
            $register->setRace($request->race);
            $register->setMaritalStatus($request->maritalStatus);
            $register->setBirthDate(convertDateBRToDateSQL($request->birthDate));
            $register->setCtpsDate(convertDateBRToDateSQL($request->ctpsDate));
            $register->setRgDate(convertDateBRToDateSQL($request->rgDate));
            $register->setFile(renameFile($files["file"]['name'], "file"));
            if($request->maritalStatus == "Casado(a)" || $request->maritalStatus == "União Estável"){
                $register->setConsortName($request->consortName);
                $register->setConsortDocument(removeSeparators($request->consortCpf));
                $register->setConsortBirthDate(convertDateBRToDateSQL($request->consortBirthDate));
                $register->setConsortFile(renameFile($files["consortFile"]['name'], "consort"));
            }
            $register->setRole($request->role);
            $register->setWorkplace($request->workplace);
            $register->setStreet($request->street);
            $register->setNumber($request->number);
            $register->setNeighborhood($request->neighborhood);
            $register->setPostalCode($request->postalCode);
            $register->setComplement($request->complement);
            $register->setCity($request->city);
            $register->setState($request->state);
            $register->setPhone($request->phone);
            $register->setEmail($request->email);
            $register->setCreatedAt(date("Y-m-d"));
            $register->setStatus("Ag. Validação");
            $register->setFormId($request->formId);
            $register->setNumDependents($request->dependentCounter);
            $register = $formDataCtrl->save($register);
            $fileUpload->upload($files['file']['tmp_name'], $CMSApp->getUploadFolder(), $register->getId(), $register->getFile());

            for($i=1; $i <= $request->dependentCounter; $i++){
                $dependent = new \Entity\Dependent();
                $dependent->setName($request->{"dependentName" . $i});
                $dependent->setDocument(removeSeparators($request->{"dependentCpf".$i}));
                $dependent->setBirthDate(convertDateBRToDateSQL($request->{"dependentBirthDate" . $i}));
                $dependent->setFile(renameFile($files["dependentFile" . $i]['name'], "dependent_".($i + 1)));
                $dependent->setRelationship($request->{"dependentRelationship" . $i});
                $dependent->setFormDataId($register->getId());
                $dependent->setCreatedAt(date("Y-m-d"));
                $dependentCtrl->save($dependent);
                $fileUpload->upload($files['dependentFile'. $i]['tmp_name'], $CMSApp->getUploadFolder(), $register->getId(), $dependent->getFile());
            }
            if (!empty($files["consortDocument"]['name'])) {
                $fileUpload->upload($files['consortFile']['tmp_name'], $CMSApp->getUploadFolder(), $register->getId(), $register->getConsortFile());
            }
            $arrayReturn = array(
                "status" => true, 
                "siteTitle" => "Atualização Cadastral", 
                "title" =>"Atualização Cadastral",  
                "subtitle" => "Formulário para atualização cadastral dos servidores <br>da Prefeitura Municipal de Francisco Beltrão",
                "message01" => "Formulário enviado com sucesso.", 
                "message02" => "Obrigado por responder ao nosso questionário.", 
            );
        }catch(Exception $e){    
            echo $e; 
            $arrayReturn = array("status" => false, 
                                 "title" => "Atualização Cadastral", 
                                 "siteTitle" => "Atualização Cadastral", 
                                 "subtitle" => "Formulário para atualização cadastral dos servidores <br>da Prefeitura Municipal de Francisco Beltrão",
                                 "message01" => "Lamento, algo não saiu como esperado!",
                                 "message02" => "Tente novamente mais tarde.<br>Se o problema persistir, consulte o administrador do sistema.");
        }
        return $arrayReturn;
    }


    /**
     * Salva o formulário de atualização cadastral de servidores
     * Utilizado a partir de Janeiro / 2025
     * 
     * @param $request
     */
    public function __processTools() {
        header ("Content-Type: application/octet-stream");
        header ("Content-disposition: attachment; filename=convertido_".$_FILES['file']['name']);
        try{
            __loadCMS("FileUpload");
            $inputRequest = $this->input->post();
            $request = (object) $inputRequest;
            $newLine = [];
            $fileUpload = new FileUpload();
            $fileName = date("YmdHi")."_".$_FILES['file']['name'];
            $fileUpload->upload($_FILES['file']['tmp_name'], "tools", date("Ymd"), $fileName);
            $lines = file ("uploads/tools/" . date("Ymd") . "/" . $fileName);
            foreach ($lines as $lineNum => $line) {
                $line = str_replace("'", "", $line);
                $line = str_replace('"', "", $line);
                $temp = [];
                $content = explode(";", ltrim($line));
                if($request->layout == "Receita_Arrecadada"){
                    for($i=0; $i < count($content); $i++){
                        if($i < (count($content) - 1) && !empty($content[$i])){
                            $temp[] = $content[$i];
                        }
                    }
                    if(count($temp) == 8 && (is_numeric($temp[0]) || $temp[0] == "Número")){
                        $newLine[] =  $temp;
                    }
                }

                if($request->layout == "Saldo_Despesa"){
                    if(!empty($content[1]) && isValidDate($content[1])){
                        for($i=1; $i < count($content); $i++){
                            if($i < (count($content) - 1)){
                                $temp[] = $content[$i];
                            }
                        }
                        $newLine[] =  $temp;
                    }
                }
            }
            foreach($newLine as $line){
                foreach($line as $value){
                    echo ($value).";";
                }
                echo PHP_EOL;
            }

        }catch(Exception $e){    
            echo $e->getMessage();
        }
    }


    public function processTools() {
       // header ("Content-Type: application/octet-stream");
       // header ("Content-disposition: attachment; filename=convertido_".$_FILES['file']['name']);
        try{
            __loadCMS("FileUpload");
            $fileUpload = new FileUpload();
            $fileName = date("YmdHi")."_".$_FILES['file']['name'];
            $fileUpload->upload($_FILES['file']['tmp_name'], "tools", date("Ymd"), $fileName);
            $lines = file ("uploads/tools/" . date("Ymd") . "/" . $fileName);
            foreach ($lines as $lineNum => $line) {
                /*list($ordem, $processo, $protocolo, $nome, $valor, $ajuizamento, $objeto, $tribunal, $natureza, $preferencial, $dataCronologica, $horaCronologica, $valorCorrigido) = explode(";", $line);
                $tribunalId = substr($tribunal, 0, 1) == "T" ? 1 : 2;
                $fieldDtCronologica = ""; 
                $dtCronologica = "";
                if(!empty($dataCronologica)){
                    $fieldDtCronologica = "chronological_date,"; 
                    $dtCronologica = "'" . convertDateBRtoDateSQL($dataCronologica)." ".$horaCronologica . "',";
                }
                
                $objeto = str_replace("\n", "", $objeto);
                $valorCorrigido = str_replace("\n", "", trim($valorCorrigido));
                echo "INSERT INTO court_orders (name, process_number, object, nature, preferential_payment, amount, corrected_amount, status, protocol_date, ".$fieldDtCronologica." filing_year, chronological_order, court_id, created_at, correction_date)"
                      . " VALUES ('".$nome."', '".$processo."', '".$objeto."', '".substr($natureza, 0, 1)."', '".substr(strtoupper($preferencial), 0, 1)."', '".formatFloat(trim($valor))."', '".formatFloat(!empty($valorCorrigido) ? $valorCorrigido : "0,00")."', 'Em Aberto', "
                      . " '".convertDateBRtoDateSQL($protocolo)."',".$dtCronologica." '".$ajuizamento."', '".$ordem."', ".$tribunalId.", '2025-06-13', '2024-04-20');\n";
                */
                list($mes, $_2018, $_2019, $_2020, $_2021, $_2022, $_2023, $_2024, $_2025) = explode(";", $line);
                $mes = utf8_decode($mes);
                if(!empty(trim($_2018)))
                    echo "INSERT INTO correction_index (year, month, value, created_at) VALUES ('2018', '".$mes."', '".str_replace(",", ".", $_2018)."', '2025-07-03');<br>";
                if(!empty(trim($_2019)))
                    echo "INSERT INTO correction_index (year, month, value, created_at) VALUES ('2019', '".$mes."', '".str_replace(",", ".", $_2019)."', '2025-07-03');<br>";
                if(!empty(trim($_2020)))
                    echo "INSERT INTO correction_index (year, month, value, created_at) VALUES ('2020', '".$mes."', '".str_replace(",", ".", $_2020)."', '2025-07-03');<br>";
                if(!empty(trim($_2021)))
                    echo "INSERT INTO correction_index (year, month, value, created_at) VALUES ('2021', '".$mes."', '".str_replace(",", ".", $_2021)."', '2025-07-03');<br>";
                if(!empty(trim($_2022)))
                    echo "INSERT INTO correction_index (year, month, value, created_at) VALUES ('2022', '".$mes."', '".str_replace(",", ".", $_2022)."', '2025-07-03');<br>";
                if(!empty(trim($_2023)))
                    echo "INSERT INTO correction_index (year, month, value, created_at) VALUES ('2023', '".$mes."', '".str_replace(",", ".", $_2023)."', '2025-07-03');<br>";
                if(!empty(trim($_2024)))
                    echo "INSERT INTO correction_index (year, month, value, created_at) VALUES ('2024', '".$mes."', '".str_replace(",", ".", $_2024)."', '2025-07-03');<br>";
                if(!empty(trim($_2025)))
                    echo "INSERT INTO correction_index (year, month, value, created_at) VALUES ('2025', '".$mes."', '".str_replace(",", ".", $_2025)."', '2025-07-03');<br>";
            }

        }catch(Exception $e){    
            echo $e->getMessage();
        }
    }
}