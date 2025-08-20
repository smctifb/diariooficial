<?php

use Entity\Notification;
use Entity\NotificationSchedule;

defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Classe de Tratamento da Área de "Cron"
 * 
 * @author rauany@imaxis.com.br
 */
class Cron extends CI_Controller {

    public $siteTitle = '';


    public function __construct() {
        parent::__construct();
      
    }

    /**
     * Método de redirecionamento para tela inicial do HOTSITE
     */
    public function index() {   
    }
    

    /**
     * Método para chegar notificações que devem ser enviadas por e-mail
     * 
     */
    public function checkNotificationSchedule() {
        __loadCMS("NotificationCtrl");
        __loadCMS("OfficialLetterCtrl");
        __loadCMS("NotificationScheduleCtrl");

        $notificationCtrl = new NotificationCtrl();
        $notificationScheduleCtrl = new NotificationScheduleCtrl();
        $officialLetterCtrl = new OfficialLetterCtrl();
        
        $notificationsSchedule = $notificationScheduleCtrl->getNotificationPending();

      
        $logFile = __DIR__ . '/../logs/log_notification.txt';

        file_put_contents($logFile, "Método executado em " . date("Y-m-d H:i:s") . "\n", FILE_APPEND);

        if($notificationsSchedule != null){ 
            foreach($notificationsSchedule as $notificationSchedule){
                if($notificationSchedule->getEntity() == NotificationSchedule::ENTITY_NOTIFICATION){
                    if($notificationCtrl->sendEmailNotification($notificationSchedule->getEntityId(), $notificationSchedule->getEmail())){
                        $notificationSchedule->setSentIn(date("Y-m-d H:i:s"));
                        $notificationSchedule->setIsSent(true);
                        $notificationScheduleCtrl->save($notificationSchedule);
                    }
                }else if($notificationSchedule->getEntity() == NotificationSchedule::ENTITY_OFFICIAL_LETTER){
                    if($officialLetterCtrl->sendEmailOfficialLetter($notificationSchedule->getEntityId(), $notificationSchedule->getEmail())){
                        $notificationSchedule->setSentIn(date("Y-m-d H:i:s"));
                        $notificationSchedule->setIsSent(true);
                        $notificationScheduleCtrl->save($notificationSchedule);
                    }
                }
            }
        }
    }

    /**
     * Método para agendar alertas para data de vencimento dos empenhos
     * 
     */
    public function createRequestDeadlineAlert() {
        __loadCMS("RequestCtrl");
        __loadCMS("NotificationCtrl");
        __loadCMS("NotificationScheduleCtrl");
        
        try {
            $requestCtrl = new RequestCtrl();
            $notificationCtrl = new NotificationCtrl();
            $notificationScheduleCtrl = new NotificationScheduleCtrl();
    
            $notificationsArray = $requestCtrl->getNotificationsAlertForRequests();
    
            foreach ($notificationsArray as $ntf) {
                $notification = $notificationCtrl->createNotification(
                    $ntf['title'],
                    $ntf['message'],
                    $ntf['agent'],
                    $ntf['agentId'],
                    $ntf['agentId'],
                );
    
                $notificationScheduleCtrl->scheduleNotification($ntf['email'], $ntf['type'], 'Notification', $notification->getId(), $ntf['date']);
                $requestCtrl->save($ntf['request']);    
            }
        } catch (\Throwable $e) {
            //tryCatchFunction($e);
        }
    }

    /**
     * Método para cancelar as solicitações e os items que exederam o tempo limite para empenho
     * 
     */
    public function cancelRequestsWithExceededDeadline() {
        __loadCMS("RequestCtrl");
        __loadCMS("OfficialLetterCtrl");
    
        try {
            $requestCtrl = new RequestCtrl();
            $officiaLetterCtrl = new OfficialLetterCtrl();
    
            $requests = $requestCtrl->getRequestsToCancel();
    
            foreach ($requests as $req) {
                $isCommitted = false;
    
                //? Iterando pelos Items da requisição
                foreach ($req->getItemsRequest() as $itm) {
                    //? Caso o item esteja empenhado alterar a flag e passar para o próximo
                    if($itm->getStatus() == Entity\ItemRequest::STATUS_COMMITTED) {
                        $isCommitted = true;
                        continue;
                    }
                    
                    //? Caso o item não esteja empenhado cancelar ele
                    $itm->setCancelledIn(new \DateTime());
                    $itm->setJustification("O Item foi cancelado automaticamente pois a data limite para o empenho foi Excedida.");
                    $itm->setStatus(Entity\ItemRequest::STATUS_CANCELED);
                    $requestCtrl->save($itm);
    
                    $officiaLetterCtrl->createOfficialLetter($req, $itm, Entity\User::LEVEL_SIGARP, Entity\OfficialLetter::TYPE_ITEM_REQUEST_DEADLINE_EXCEEDED);
                }
    
                //? Validando se havia um item já empenhado na requisição
                $req->setStatus($isCommitted ? Entity\Request::STATUS_COMMITTED : Entity\Request::STATUS_CANCELED);
    
                //? Alterando e adicionando justificativas para a requisição
                $req->setUpdatedAt(new \DateTime());
                $req->setJustification("A Solicitação foi cancelada automaticamente pelo sistema pois a data limite para o empenho foi Excedida.");
                $requestCtrl->save($req);
    
                //? Criando Ofício de cancelamento automático da requisição
                $officiaLetterCtrl->createOfficialLetter($req, null, Entity\User::LEVEL_SIGARP, Entity\OfficialLetter::TYPE_REQUEST_DEADLINE_EXCEEDED);
            }
    
        } catch (\Throwable $e) {
            //tryCatchFunction($e);
        }
    }
}
