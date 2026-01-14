<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class Mail {
   
    public $mailer;
    /**
     * Construtor padrão
     * Inicializa a conexao á base de dados
     * Efetua a leitura de acordo com a inicialização desejada
     */
    public function __construct() {
        
        $this->mailer = new PHPMailer();
        $this->mailer->SMTPDebug = 4;
        $this->mailer->CharSet = "UTF-8";
        $this->mailer->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );
        $this->mailer->IsSMTP();
        $this->mailer->Host = MAIL_HOST;
        $this->mailer->SMTPAuth = true;
        $this->mailer->Username = MAIL_USERNAME;
        $this->mailer->Password = MAIL_PASSWORD;
        $this->mailer->SMTPSecure = '';
        $this->mailer->From = 'tecnologiaeinovacao@franciscobeltrao.pr.gov.br';
        $this->mailer->FromName = 'DOM-FB';
        $this->mailer->WordWrap = 50;
        //$this->mailer->Port = 25;
        $this->mailer->Port = 465;
        $this->mailer->IsHTML(true);
    }

    public function addAddress($email) {
        $this->mailer->AddAddress($email);
    }

    public function addAnswerTo($email, $senderName) {
        $this->mailer->addReplyTo($email, $senderName);
    }

    public function setSubject($subject) {
        $this->mailer->Subject = $subject;
    }

    public function addAttachment($file) {
        $this->mailer->AddAttachment($file);
    }

    public function setSenderName($senderName) {
        $this->mailer->FromName = $senderName;
    }

    public function setMessage($message) {
        $this->mailer->Body = $message;
    }

    public function send() {
        if (!$this->mailer->Send()) {
            //echo "///  " . $this->mailer->ErrorInfo;
            return false;
        } else {
            return true;
        }
    }

}

?>
