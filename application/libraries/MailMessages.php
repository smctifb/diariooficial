<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . "controllers/util/TripleDES.php";

class MailMessages {
    
    /**
     * Metodo para retorno do HTML para Mensagem de Recuperação de senha
     * 
     * @param Entity\User $person
     * @return string
     */
    public function getMessageForgotPassword(Entity\user $user) {
        __loadCMS("TripleDES");
        $tripleDES = new TripleDES();
        $hashUrl = $user->getId().'|'.date('d-m-Y H:i:s', strtotime('+2 hours'));
        $hashUrl = $tripleDES->encrypt($hashUrl);                           
        $html = '<table border="1" cellpadding="0" cellspacing="0" width="100%" class="c-1qv5bbj" style="border: 0 none;  background: #FBFCFC; padding: 40px 54px 42px;">';
            $html.= '<tbody>';
                $html.='<tr style="border: 0 none; ">';
                    $html.='<td class="c-1m9emfx c-zjwfhk" style="border: 0 none; vertical-align: middle; font-weight: bold; font-style: normal; color: #217397 !important; font-size: 25px;" valign="middle">';
                    $html.='Olá, '. mb_strtoupper($user->getPerson()->getName());
                    $html.='</td>';
                $html.='</tr>';
                $html.= '<tr style="border: 0 none; border-collapse: separate;">';
                    $html.= '<td class="c-46vhq4 c-4w6eli" style="border: 0 none; border-collapse: separate; font-weight: 400; color: #54666c; font-size: 15.45455px; padding-top: 20px;"';
                        $html.= 'valign="middle">Parece que você perdeu sua senha?</td>';
                $html.= '</tr>';
                $html.= '<tr style="border: 0 none; border-collapse: separate;">';
                    $html.= '<td class="c-eitm3s c-16v5f34" style="border: 0 none; border-collapse: separate; font-weight: 500; font-size: 13.63636px; padding-top: 12px;"';
                        $html.= 'valign="middle">Nós estamos aqui para ajudar. Clique no botão abaixo para alterar sua senha.</td>';
                $html.= '</tr>';
                $html.= '<tr style="border: 0 none; border-collapse: separate;">';
                    $html.= '<td class="c-rdekwa" style="border: 0 none; border-collapse: separate; vertical-align: middle; padding-top: 38px;" valign="middle">';
                        $html.= '<a href="'. base_url().'recover/'.$hashUrl.'" target="_blank" class="c-1eb43lc c-1sypu9p c-16v5f34" style=" font-family:sans-serif;font-weight: bold; font-size: 13.63636px; line-height: 15px; display: inline-block; letter-spacing: .7px; text-decoration: none; -moz-border-radius: 4px; -ms-border-radius: 4px; -o-border-radius: 4px; border-radius: 4px; background-color: #0098C7; color: #ffffff; padding: 12px 24px;">';
                            $html.= 'Recuperar minha senha';
                        $html.= '</a>';
                    $html.= '</td>';
                $html.= '</tr>';
            $html.= '</tbody>';
        $html.= '</table>';
        return $this->createMessage($html,"Recuperação de Senha"); 
    }
    
    /**
     * Método para retorno do HTML para Mensagem de Confirmação de email
     * 
     * @param Entity\User $user
     * 
     * @return string
     */
    
    public function getMessageConfirmMail(Entity\User $user) { 
        __loadCMS("TripleDES");
        $tripleDES = new TripleDES();
        $hashUrl = $user->getId().'|'.date('d-m-Y H:i:s', strtotime('+48 hours'));
        $hashUrl = $tripleDES->encrypt($hashUrl);                         
        $html = '<table border="0" cellpadding="0" cellspacing="0" width="100%" class="c-1qv5bbj" style="border: 0 none; width: 100%; background: #FBFCFC; padding: 40px 54px 42px;">';
            $html.= '<tbody>';
                $html.= '<tr style="border: 0 none;">';
                    $html.='<td class="c-1m9emfx c-zjwfhk" style="border: 0 none; vertical-align: middle; font-weight: bold; font-style: normal; color: #217397 !important; font-size: 25px;" valign="middle">';
                    $html.='Olá, '. mb_strtoupper($user->getPerson()->getName());
                    $html.='</td>';
                $html.= '</tr>';
                $html.= '<tr style="border: 0 none;">';
                    $html.='<td class="c-46vhq4 c-4w6eli" style="border: 0 none; vertical-align: middle; padding-top:20px" valign="middle">';
                    $html.='Bem-vindo ao SIGARP!<br><br>Estamos felizes em ter você conosco! ';
                    $html.='Para finalizar seu cadastro, por favor, confirme seu e-mail  <br><br> É só clicar no botão abaixo:';
                    $html.='</td>';
                $html.= '</tr>';
           
                $html.= '<tr style="border: 0 none;">';
                    $html.= '<td class="c-rdekwa" style="border: 0 none; vertical-align: middle; padding-top: 38px;" valign="middle">';
                        $html.= '<a href="'. base_url('email/actions/confirm/'.$hashUrl).'" target="_blank" class="c-1eb43lc c-1sypu9p c-16v5f34" style="color: #000000; -webkit-border-radius: 4px; font-family:sans-serif;font-weight: bold; font-size: 13.63636px; line-height: 15px; display: inline-block; letter-spacing: .7px; text-decoration: none; -moz-border-radius: 4px; -ms-border-radius: 4px; -o-border-radius: 4px; border-radius: 4px; background-color: #0098C7; color: #ffffff; padding: 12px 24px;">';
                            $html.= 'Confirmar e-mail';
                        $html.= '</a>';
                    $html.= '</td>';
                $html.= '</tr>';
                $html.= '<tr style="border: 0 none;">';
                    $html.='<td class="c-46vhq4 c-4w6eli" style="border: 0 none; vertical-align: middle; padding-top:30px" valign="middle">';
                    $html.='Qualquer dúvida, estamos à disposição no <a style="color:#217397 !important" href="mailto:suporte@sigarp.com">suporte@sigarp.com</a>';
                    $html.='</td>';
                $html.= '</tr>';
            $html.= '</tbody>';
        $html.= '</table>';
        return $this->createMessage($html, "Confirmação de E-mail sigarp.com.br", "Confirme seu e-mail para ter acesso ao sistema.", true, true);
    }

    /**
     * Método para retorno do HTML para Mensagem de definição de senha
     * 
     * @param Entity\User $user
     * 
     * @return string
     */
    
     public function getMessageSetPasswordMail(Entity\User $user) { 
        __loadCMS("TripleDES");
        $tripleDES = new TripleDES();
        $hashUrl = $user->getId().'|'.date('d-m-Y H:i:s', strtotime('+48 hours')).'|'.date('dmYHis').$user->getId();
        $hashUrl = $tripleDES->encrypt($hashUrl);                         
        $html = '<table border="0" cellpadding="0" cellspacing="0" width="100%" class="c-1qv5bbj" style="border: 0 none; width: 100%; background: #FBFCFC; padding: 40px 54px 42px;">';
            $html.= '<tbody>';
                $html.= '<tr style="border: 0 none;">';
                    $html.='<td class="c-1m9emfx c-zjwfhk" style="border: 0 none; vertical-align: middle; font-weight: bold; font-style: normal; color: #217397 !important; font-size: 25px;" valign="middle">';
                    $html.='Olá, '. mb_strtoupper($user->getPerson()->getName());
                    $html.='</td>';
                $html.= '</tr>';
                $html.= '<tr style="border: 0 none;">';
                    $html.='<td class="c-46vhq4 c-4w6eli" style="border: 0 none; vertical-align: middle; padding-top:20px" valign="middle">';
                    $html.='Bem-vindo ao SIGARP!<br><br>Estamos felizes em ter você conosco! ';
                    $html.='Para concluir seu cadastro, defina uma senha para acessar a plataforma.<br><br>';
                    $html.='O seu login é <b>'.$user->getEmail().'</b><br><br>';
                    $html.='Basta clicar no botão abaixo para continuar:';
                    $html.='</td>';
                $html.= '</tr>';
           
                $html.= '<tr style="border: 0 none;">';
                    $html.= '<td class="c-rdekwa" style="border: 0 none; vertical-align: middle; padding-top: 32px;" valign="middle">';
                        $html.= '<a href="'. base_url().'setpass/'.$hashUrl.'" target="_blank" class="c-1eb43lc c-1sypu9p c-16v5f34" style="color: #000000; -webkit-border-radius: 4px; font-family:sans-serif;font-weight: bold; font-size: 13.63636px; line-height: 15px; display: inline-block; letter-spacing: .7px; text-decoration: none; -moz-border-radius: 4px; -ms-border-radius: 4px; -o-border-radius: 4px; border-radius: 4px; background-color: #0098C7; color: #ffffff; padding: 12px 24px;">';
                            $html.= 'Definir Senha';
                        $html.= '</a>';
                    $html.= '</td>';
                $html.= '</tr>';
                $html.= '<tr style="border: 0 none;">';
                    $html.='<td class="c-46vhq4 c-4w6eli" style="border: 0 none; vertical-align: middle; padding-top:30px" valign="middle">';
                    $html.='Qualquer dúvida, estamos à disposição no <a style="color:#217397 !important" href="mailto:suporte@sigarp.com">suporte@sigarp.com</a>';
                    $html.='</td>';
                $html.= '</tr>';
            $html.= '</tbody>';
        $html.= '</table>';
        return $this->createMessage($html, "Confirmação de E-mail sigarp.com", "Confirme seu e-mail para ter acesso ao sistema.", true, true);
    }

    /**
     * Método para retorno do HTML para Mensagem de Confirmação de email
     * 
     * @param Entity\OfficialLetter $officialLetter
     * 
     * @return string
     */
    
    public function getMessageOfficialLetter(Entity\OfficialLetter $officialLetter) { 
        __loadCMS("TripleDES");
        $tripleDES = new TripleDES();
        $hashUrl = $officialLetter->getNumber().'|'.date('d-m-Y H:i:s', strtotime('+48 hours'));
        $hashUrl = $tripleDES->encrypt($hashUrl);                         
        $html = '<table border="0" cellpadding="0" cellspacing="0" width="100%" class="c-1qv5bbj" style="border: 0 none; width: 100%; background: #FBFCFC; padding: 40px 54px 42px; text-align:justify; line-height:1.4">';
            $html.= '<tbody>';
                $html.= '<tr style="border: 0 none;">';
                    $html.='<td class="c-1m9emfx c-zjwfhk" style="border: 0 none; vertical-align: middle; font-weight: bold; font-style: normal; color: #217397 !important; font-size: 18px;" valign="middle">';
                    $html.= mb_strtoupper('Ofício Nº '.$officialLetter->getNumber()).'<br><br>';
                    $html.='</td>';
                $html.= '</tr>';
             
                $html.= '<tr style="border: 0 none;">';
                    $html.='<td class="c-1m9emfx c-zjwfhk" style="border: 0 none; vertical-align: middle; font-weight: bold; font-style: normal; color: #217397 !important; font-size: 16px;" valign="middle">';
                    $html.= mb_strtoupper($officialLetter->getName());
                    $html.='</td>';
                $html.= '</tr>';
                $html.= '<tr style="border: 0 none;">';
                    $html.='<td class="c-46vhq4 c-4w6eli" style="border: 0 none; vertical-align: middle; padding-top:20px" valign="middle">';
                    $html.='<p>'.$officialLetter->getDescription().'</p>';
                    $html.='</td>';
                $html.= '</tr>';
                $html.= '<tr style="border: 0 none;">';
                    $html.= '<td class="c-rdekwa" style="border: 0 none; vertical-align: middle; padding-top: 38px;" valign="middle">';
                        $html.= '<a href="'. base_url('officialletter/generate/external/'.$hashUrl).'" target="_blank" class="c-1eb43lc c-1sypu9p c-16v5f34" style="color: #000000; -webkit-border-radius: 4px; font-family:sans-serif;font-weight: bold; font-size: 13.63636px; line-height: 15px; display: inline-block; letter-spacing: .7px; text-decoration: none; -moz-border-radius: 4px; -ms-border-radius: 4px; -o-border-radius: 4px; border-radius: 4px; background-color: #0098C7; color: #ffffff; padding: 12px 24px;">';
                            $html.= 'Ver Ofício';
                        $html.= '</a>';
                    $html.= '</td>';
                $html.= '</tr>';
                $html.= '<tr style="border: 0 none;">';
                    $html.='<td class="c-46vhq4 c-4w6eli" style="border: 0 none; vertical-align: middle; padding-top:30px" valign="middle">';
                    $html.='Qualquer dúvida, estamos à disposição no <a style="color:#217397 !important" href="mailto:suporte@sigarp.com">suporte@sigarp.com</a>';
                    $html.='</td>';
                $html.= '</tr>';
            $html.= '</tbody>';
        $html.= '</table>';
        return $this->createMessage($html, "Confirmação de E-mail sigarp.com.br", "Confirme seu e-mail para ter acesso ao sistema.", true, true);
    }


    /**
     * Método para retorno do HTML para Mensagem de Confirmação de email
     * 
     * @param Entity\Notification $notification
     * 
     * @return string
     */
    
    public function getMessageNotification(Entity\Notification $notification) { 
        $html = '<table border="0" cellpadding="0" cellspacing="0" width="100%" class="c-1qv5bbj" style="border: 0 none; width: 100%; background: #FBFCFC; padding: 40px 54px 42px; text-align:justify; line-height:1.4">';
            $html.= '<tbody>';
                $html.= '<tr style="border: 0 none;">';
                    $html.='<td class="c-1m9emfx c-zjwfhk" style="border: 0 none; vertical-align: middle; font-weight: bold; font-style: normal; color: #217397 !important; font-size: 18px;" valign="middle">';
                    $html.= $notification->getTitle().'<br><br>';
                    $html.='</td>';
                $html.= '</tr>';
              
                $html.= '<tr style="border: 0 none;">';
                    $html.='<td class="c-46vhq4 c-4w6eli" style="border: 0 none; vertical-align: middle; padding-top:20px" valign="middle">';
                    $html.='<p>'.$notification->getMessage().'</p>';
                    $html.='</td>';
                $html.= '</tr>';

                $html.= '<tr style="border: 0 none;">';
                    $html.='<td class="c-46vhq4 c-4w6eli" style="border: 0 none; vertical-align: middle; padding-top:30px" valign="middle">';
                    $html.='Qualquer dúvida, estamos à disposição no <a style="color:#217397 !important" href="mailto:suporte@sigarp.com">suporte@sigarp.com</a>';
                    $html.='</td>';
                $html.= '</tr>';
            $html.= '</tbody>';
        $html.= '</table>';
        return $this->createMessage($html, "Confirmação de E-mail sigarp.com.br", "Confirme seu e-mail para ter acesso ao sistema.", true, true);
    }


    /**
     * Método para retorno do HTML para Mensagem de Confirmação de email
     * 
     * @param Entity\Notification $notification
     * @param string $link
     * @param string $btnName
     * 
     * @return string
     */
    
     public function getMessageNotificationLink(Entity\Notification $notification, $link, $btnName) { 
                        
        $html = '<table border="0" cellpadding="0" cellspacing="0" width="100%" class="c-1qv5bbj" style="border: 0 none; width: 100%; background: #FBFCFC; padding: 40px 54px 42px; text-align:justify; line-height:1.4">';
            $html.= '<tbody>';
                $html.= '<tr style="border: 0 none;">';
                    $html.='<td class="c-1m9emfx c-zjwfhk" style="border: 0 none; vertical-align: middle; font-weight: bold; font-style: normal; color: #217397 !important; font-size: 18px;" valign="middle">';
                    $html.= $notification->getTitle().'<br><br>';
                    $html.='</td>';
                $html.= '</tr>';
             
                $html.= '<tr style="border: 0 none;">';
                    $html.='<td class="c-46vhq4 c-4w6eli" style="border: 0 none; vertical-align: middle; padding-top:20px" valign="middle">';
                    $html.='<p>'.$notification->getMessage().'</p>';
                    $html.='</td>';
                $html.= '</tr>';
                
                $html.= '<tr style="border: 0 none;">';
                    $html.= '<td class="c-rdekwa" style="border: 0 none; vertical-align: middle; padding-top: 38px;" valign="middle">';
                        $html.= '<a href="'.$link.'" target="_blank" class="c-1eb43lc c-1sypu9p c-16v5f34" style="color: #000000; -webkit-border-radius: 4px; font-family:sans-serif;font-weight: bold; font-size: 13.63636px; line-height: 15px; display: inline-block; letter-spacing: .7px; text-decoration: none; -moz-border-radius: 4px; -ms-border-radius: 4px; -o-border-radius: 4px; border-radius: 4px; background-color: #0098C7; color: #ffffff; padding: 12px 24px;">';
                            $html.= $btnName;
                        $html.= '</a>';
                    $html.= '</td>';
                $html.= '</tr>';

                $html.= '<tr style="border: 0 none;">';
                    $html.='<td class="c-46vhq4 c-4w6eli" style="border: 0 none; vertical-align: middle; padding-top:30px" valign="middle">';
                    $html.='Qualquer dúvida, estamos à disposição no <a style="color:#217397 !important" href="mailto:suporte@sigarp.com">suporte@sigarp.com</a>';
                    $html.='</td>';
                $html.= '</tr>';
            $html.= '</tbody>';
        $html.= '</table>';
        return $this->createMessage($html, "Confirmação de E-mail sigarp.com.br", "Confirme seu e-mail para ter acesso ao sistema.", true, true);
    }
    
    
   
    /**
     * Método para criação de e-mail informando sobre novo contato através do formulário da página inicial do site
     * 
     * @param $name
     * @param $subject
     * @param $message
     * @param $email
     * @param $phone
     * 
     * 
     * @return string
     */
    public function getMessageFormContactSite($name, $subject, $message, $email, $phone) {
        $html= '<table border="0" cellpadding="0" cellspacing="0" width="100%" class="c-1qv5bbj" style="border: 0 none; border-collapse: separate; border-color: #E3E3E3; border-style: solid; width: 100%; border-width: 1px 1px 0; background: #FBFCFC; padding: 40px 54px 42px;">';
            $html.= '<tbody>';
                $html.= '<tr style="border: 0 none; border-collapse: separate;">';
                    $html.= '<td class="c-1m9emfx c-zjwfhk" style="border: 0 none; vertical-align: middle; font-weight: bold; font-style: normal; color: #217397 !important; font-size: 25px;"';
                        $html.= 'valign="middle">Olá, tudo bem?</td>';
                $html.= '</tr>';
                $html.= '<tr style="border: 0 none; border-collapse: separate;">';
                    $html.= '<td class="c-46vhq4 c-4w6eli" style="border: 0 none; border-collapse: separate; font-weight: 400; color: #54666c; font-size: 14; padding-top: 20px;"';
                        $html.= 'valign="middle">Um usuário chamado <strong>'. $name .'</strong>, enviou uma mensagem através do formulário de contato do site do SIGARP:</td>';
                    $html.= '</tr>';
                $html.= '<tr style="border: 0 none; border-collapse: separate;">';
                    $html.= '<td class="c-eitm3s c-16v5f34" style="border: 0 none; border-collapse: separate; font-weight: 500; font-size: 13.63636px; padding-top: 12px;" valign="middle">';
                        $html.='Assunto: <strong>'.$subject.'</strong><br><br>';
                        $html.='<i>'.$message.'</i>';
                    $html.= '</td>'; 
                $html.= '</tr>';
                $html.= '<tr style="border: 0 none; border-collapse: separate;">';
                    $html.= '<td class="c-eitm3s c-16v5f34" style="border: 0 none; border-collapse: separate; font-weight: 500; font-size: 12px; padding-top: 30px;" valign="middle">';
                        $html.='<hr style="width: 50px; border-top: 1px solid rgba(0, 0, 0, .1); background-color: #217397; margin-left: 0;">';
                        $html.='<h4 style="font-size:14px; font-weight: 600; margin-top: 10px;" > Informações de Contato</h4>';
                        $html.='<strong> E-mail: <a style="color:#217397 !important;text-decoration:none;" href="mailto:'.$email.'">'.$email.'</a></strong><br>';
                    $html.= '</td>'; 
                   
                $html.='</tr>';
                $html.='<tr style="border: 0 none; border-collapse: separate;">';
                    $html.='<td class="c-eitm3s c-16v5f34" style="border: 0 none; border-collapse: separate; font-weight: 500; font-size: 12px; padding-top: 10px;" valign="middle">';
                        $html.='<strong> Telefone: <a style="color:#217397 !important;text-decoration:none; margin-top:30px" href="tel:+55'.$phone.'" >'.formatPhone($phone).'</a></strong>';
                    $html.='</td>'; 
                $html.='</tr>';


            $html.= '</tbody>';
        $html.= '</table>';
        return $this->createMessage($html, "Novo contato através do site", true);
    }

    
    

    
    /**
     * Monta a estrutura da mensagem a ser enviada
     * 
     * @param type $body
     * @param type $headerMessage
     * @param type $sumaryMessage
     * @param type $showLogo
     * @return string
     */
    private function createMessage($body, $headerMessage, $showLogo=true){
        $html = $this->createHeader($headerMessage);
        $html.= '<body style="margin: 0; padding: 0; font-family:Roboto,sans-serif; font-stretch: normal; font-size: 14px; letter-spacing:.85px; background:#e5e5e5; color: #54666c;">';
            $html.= '<table border="0" cellpadding="0" cellspacing="0" align="center" class="c-v84rpm" style="border: 0 none; border-collapse: separate; width: 720px;" width="720">';
                $html.= '<tbody>';
                    $html.= $this->createLogoBlock($showLogo);
                    $html.= $this->createBody($body);
                    $html.= $this->createFooter();
                $html.= '</tbody>';
            $html.= '</table>';
        $html.= '</body>';
        return $html;
        
    }
    
    
    
    /**
     * Monta o header da mensagem
     * 
     * @param type $title
     * @return string
     */
    private function createHeader($title){
        $html = '<head>';
            $html.= '<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">';
            $html.= '<meta name="viewport" content="width=device-width, initial-scale=1">';
            $html.= '<style>';
                $html.= 'html{font-family: "Roboto", sans-serif; line-height: 1.3; color: #54666c}';
                $html.= '@media screen and (max-width:720px){body .c-v84rpm{width:100%!important;max-width:720px!important}body .c-v84rpm .c-7bgiy1 .c-1c86scm{display:none!important}body .c-v84rpm .c-7bgiy1 .c-f1bud4 .c-1c9o9ex .c-1qv5bbj,body .c-v84rpm .c-7bgiy1 .c-f1bud4 .c-90qmnj .c-1qv5bbj,body .c-v84rpm .c-7bgiy1 .c-f1bud4 .c-pekv9n .c-1qv5bbj{border-width:0px 0 0!important}body .c-v84rpm .c-7bgiy1 .c-f1bud4 .c-183lp8j .c-1qv5bbj{border-width:0px 0!important}body .c-v84rpm .c-7bgiy1 .c-f1bud4 .c-pekv9n .c-1qv5bbj{padding-left:12px!important;padding-right:12px!important}body .c-v84rpm .c-7bgiy1 .c-f1bud4 .c-1c9o9ex .c-1qv5bbj,body .c-v84rpm .c-7bgiy1 .c-f1bud4 .c-90qmnj .c-1qv5bbj{padding-left:8px!important;padding-right:8px!important}body .c-v84rpm .c-ry4gth .c-1dhsbqv{display:none!important}}@media screen and (max-width:720px){body .c-v84rpm .c-ry4gth .c-1vld4cz{padding-bottom:10px!important}}';
            $html.= '</style>';
            $html.= '<title>'.$title.'</title>';
        $html.= '</head>';
        return $html;        
    }
    


    /**
     * Monta o corpo da mensagem a ser enviada
     *  
     * @param type $body
     * 
     * @return string
     */
    private function createBody($body){
        $html = '<tr class="c-7bgiy1" style="border: 0 none;">';
            $html.= '<td style="border: 0 none; border-collapse: separate; vertical-align: middle;" valign="middle">';
                $html.= '<table align="center" border="0" cellpadding="0" cellspacing="0" class="c-f1bud4" style="border: 0 none; border-collapse: separate; width: 100%;" width="100%">';
                   $html.= '<tbody>';

                        $html.= '<tr class="c-pekv9n" style="border: 0 none; border-collapse: separate; text-align: left;" align="center">';
                            $html.= '<td style="border: 0 none; border-collapse: separate; vertical-align: middle;" valign="middle">';
                                $html.= $body;  
                            $html.= '</td>';
                        $html.= '</tr>';
                        $html.= $this->createNotAnswer();
                        
                    $html.= '</tbody>';
                $html.= '</table>';
            $html.= '</td>';
        $html.= '</tr>';   
        return $html;
    } 

    
    /**
     * Monta o rodapé da mensagem
     * 
     * @return string
     */
    private function createFooter(){
        $html= '<tr class="c-ry4gth" style="border: 0 none; border-collapse: separate;">';
            $html.= '<td style="border: 0 none; border-collapse: separate; vertical-align: middle;" valign="middle">';
                $html.= '<table border="1" cellpadding="0" cellspacing="0" width="100%" class="c-1vld4cz" style="border: 0 none; border-collapse: separate; padding-top: 26px; padding-bottom: 26px;">';
                    $html.= '<tbody>';
                        $html.= '<tr style="border: 0 none; border-collapse: separate;">';
                            $html.= '<td style="border: 0 none; border-collapse: separate; vertical-align: middle;" valign="middle">';
                                $html.= '<table border="1" cellpadding="0" cellspacing="0" width="100%" class="c-15u37ze" style="border: 0 none; border-collapse: separate; font-size: 10.90909px; text-align: center; color: #54666c;" align="center">';
                                    $html.= '<tbody>';
                                        $html.= '<tr style="border: 0 none; border-collapse: separate;">';
                                            $html.= '<td style="border: 0 none; border-collapse: separate; vertical-align: middle;" valign="middle">';
                                                $html.= '©'.date("Y").' Sollos | Soluções e Inovações para Gestão - Todos os direitos reservados.';
                                            $html.= '</td>';
                                        $html.= '</tr>';
                                    $html.= '</tbody>';
                                $html.= '</table>';
                            $html.= '</td>';
                        $html.= '</tr>';
                    $html.= '</tbody>';
                $html.= '</table>';
            $html.= '</td>';
        $html.= '</tr>';
        return $html;
    }
    
    

    /**
     * Monta o bloco da logomarca
     * 
     * @param type $showLogo
     * @return string
     */
    private function createLogoBlock($showLogo=true){
        $html = '<tr class="c-1syf3pb" style="border: 0 none; border-collapse: separate; height: 130px; background-color: #18485d">';
            $html.= '<td style="border: 0 none; border-collapse: separate; vertical-align: middle;" valign="middle">';
                $html.= '<table align="center" border="1" cellpadding="0" cellspacing="0" class="c-f1bud4" style="border: 0 none; border-collapse: separate;">';
                    $html.= '<tbody>';
                        $html.= '<tr align="center" class="c-1p7a68j" style="border: 0 none; border-collapse: separate; padding: 16px 0 15px;">';
                            $html.= '<td style="border: 0 none; border-collapse: separate; vertical-align: middle;" valign="middle">';
                                if($showLogo):
                                    $html.= '<img alt="SIGARP" src="'.base_url('assets/media/logo_mail_sigarp.png').'" class="c-1shuxio" style="border: 0 none; line-height: 100%; outline: none; text-decoration: none; width: 190px;" width="190">';
                                endif;
                            $html.= '</td>';
                        $html.= '</tr>';
                    $html.= '</tbody>';
                $html.= '</table>';
            $html.= '</td>';
        $html.= '</tr>';
        return $html;
    }
    
    
     
    /**
     * Insere o texto sobre o aplicativo e formas de acesso
     * 
     * @return string
     */
    private function createNotAnswer(){
        $html = '<table border="0" cellpadding="0" cellspacing="0" width="100%" class="c-1qv5bbj" style="border: 0 none; border-collapse: separate; width: 100%; background: #f4f5f7; padding: 20px 54px 30px;">';
            $html.= '<tbody>';
                $html.= '<tr style="border: 0 none; border-collapse: separate;">';
                    $html.= '<td class="c-46vhq4 c-4w6eli" style="border: 0 none; border-collapse: separate; vertical-align: middle; font-weight: 500; color: #54666c; font-size: 12px;" valign="middle">';
                        $html.= '<strong style="font-size:14px !important">Abraços,<br> Equipe SIGARP.<br><br></strong>Por favor, pedimos que você não responda esse e-mail, pois se trata de uma mensagem automática e não é possível dar continuidade ao seu atendimento por aqui.';
                    $html.= '</td>';
                $html.= '</tr>';
            $html.= '</tbody>';
        $html.= '</table>';

        return $html;
    }
}

?>
