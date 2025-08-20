<?php

use Entity\Notification;

require_once APPPATH . "controllers/dao/GenericCtrl.php";

/**
 * Classe de controle de "Notificações"
 * 
 * @author Rauany Esperandim <rauany@imaxis.com.br>
 */
class NotificationCtrl extends GenericCtrl {

    var $model = "Notification";


    /**
     * Construtor principal
     */
    public function __construct() {
        parent::__construct($this->model);
        parent::setConnection($this->model);
    }



    /**
     * Metodo para apagar notificações através dos IDS 
     * 
     * @param type $ids
     */
    public function delete($ids) {
        $qr = $this->manager->createQuery("DELETE FROM Entity\\" . $this->model . " x where x.id IN(" . $ids . ")");
        $qr->getResult();
    }


    /**
     * Retorna as notificações de um agente específico
     * 
     * @param int $agentId
     * @param string $agentType
     * @param bool $viewed
     * @param int $limit
     * 
     * @return int total
     */
    public function getNotificationsOfAgent($agentId, $agentType, $viewed=null, $limit=0) {
        $qb = $this->manager->createQueryBuilder();
        $qb->select('n');
        $qb->from("Entity\\".$this->model, 'n');
        $qb->where("n.agentId = :agentId")->setParameter('agentId', $agentId);
        $qb->andWhere("n.agentType = :agentType")->setParameter('agentType', $agentType);   
        if(!is_null($viewed)){
            $qb->andWhere("n.viewed = :viewed")->setParameter('viewed', $viewed);
            
        }

        if($limit > 0){
            $qb->setMaxResults($limit);
        }

        $qb->orderBy('n.createdAt', 'DESC');
       
        $query = $qb->getQuery();
        $result = $query->getResult();

        return $result;
    }


    /**
     * Marca as notificações como lidas de acordo com o local, agente, tipo e objeto
     * 
     * 
     * @param int $agentId
     * @param string $agentType
     * @param string $_local
     * @param int $objectId
     * 
     * @return int total
     */
    public function setReadNotification($agentId, $agentType, $_local, $objectId) {

        if (is_null($_local) || is_null($objectId)) {
            return 0; 
        }
        $notificationTypes = $this->getNotificationTypesByLocal($_local);

        if (empty($notificationTypes)) {
            return 0; 
        }

        $qb = $this->manager->createQueryBuilder();
        $qb->select('n');
        $qb->from("Entity\\" . $this->model, 'n');
        $qb->where("n.viewed = :viewed")->setParameter('viewed', false);
        $qb->andWhere("n.agentId = :agentId")->setParameter('agentId', $agentId);
        $qb->andWhere("n.agentType = :agentType")->setParameter('agentType', $agentType);
        $qb->andWhere($qb->expr()->in("n.type", ":types"))->setParameter('types', $notificationTypes);
        $qb->andWhere("n.objectId = :objectId")->setParameter('objectId', $objectId);

        $query = $qb->getQuery();
        $result = $query->getResult();

        foreach ($result as $notification) {
            $notification->setViewed(true);
            $notification->setViewedDt(date("Y-m-d H:i:s"));
            $this->save($notification);
        }

        return count($result);
    }



    /**
     * Retorna os tipos de notificações compatíveis com o local fornecido.
     * 
     * @param string $_local
     * 
     * @return array $notificationTypes
     */
    private function getNotificationTypesByLocal($_local) {

        // Verifica os tipos de notificações correspondentes ao local
        switch ($_local) {
            case 'OfficialLetter':
                return [
                    Entity\Notification::TYPE_NEW_OFFICIAL_LETTER
                ];
            case 'Request':
                return [
                    Entity\Notification::TYPE_TIME_COMMITTED,
                    Entity\Notification::TYPE_REQUEST_CANCELED,
                    Entity\Notification::TYPE_REQUEST_CONFIRMED,
                    Entity\Notification::TYPE_REQUEST_COMMITTED
                ];
            case 'ItemRequest':
                return [
                    Entity\Notification::TYPE_REQUEST_COMMITTED_ITEM,
                    Entity\Notification::TYPE_REQUEST_CONFIRMED_ITEM,
                    Entity\Notification::TYPE_REQUEST_CANCELED_ITEM
                ];
            default:
                return []; // Retorna vazio se o local não corresponder a nenhum caso
        }
    }




    /**
     * Traz o total de notificações ainda não visualizadas pelo agente destinatário sem limite
     * 
     * @param int $agentId
     * @param string $agentType
     * 
     * @return int total
     */
    public function getTotalNotificationsNotDisplayed($agentId, $agentType) {
        $qb = $this->manager->createQueryBuilder();
        $qb->select('COUNT(n.id)');
        $qb->from("Entity\\".$this->model, 'n');
        $qb->where("n.viewed = :viewed")->setParameter('viewed', false);
        $qb->andWhere("n.agentId = :agentId")->setParameter('agentId', $agentId);
        $qb->andWhere("n.agentType = :agentType")->setParameter('agentType', $agentType);
        $query = $qb->getQuery();
        $total = $query->getSingleScalarResult();

        return $total;
    }


    /**
     * Gera o link de redirecionamento das notificações de acordo com o seu tipo
     * 
     * @param Notification $notification
     * 
     * @return string $link
     */

    public function generateNotificationLink($notification) {
        $type = $notification->getType();
        $objectId = $notification->getObjectId();
        switch ($type) {
            case Entity\Notification::TYPE_NEW_OFFICIAL_LETTER:
                return base_url('admin/OfficialLetter/Form/' . $objectId);
            case Entity\Notification::TYPE_TIME_COMMITTED:
            case Entity\Notification::TYPE_REQUEST_CANCELED:
            case Entity\Notification::TYPE_REQUEST_CONFIRMED:
            case Entity\Notification::TYPE_REQUEST_COMMITTED:
                return base_url('admin/Request/Form/' . $objectId);
            case Entity\Notification::TYPE_REQUEST_COMMITTED_ITEM:
            case Entity\Notification::TYPE_REQUEST_CONFIRMED_ITEM:
            case Entity\Notification::TYPE_REQUEST_CANCELED_ITEM:
                return base_url('admin/ItemRequest/Form/' . $objectId);
            default:
                return '#';
        }
    }





    
    /**
     * Método para criação de notificações, considere $person a pessoa que receberá a notificação 
     * 
     * @param string $title
     * @param string $message
     * @param string $agentType
     * @param int $agentId
     * @param string $type 
     * 
     * @return Entity\Notification $notification
     */
    public function createNotification($title, $message, $agentType, $agentId, $type, $objectId = null) {
      
        $notification = new Entity\Notification();
        $notification->setTitle($title);
        $notification->setMessage($message);
        $notification->setCreatedAt(date("Y-m-d H:i:s"));
        $notification->setViewed(false);
        $notification->setAgentType($agentType);
        $notification->setAgentId($agentId);
        $notification->setType($type);
        $notification->setObjectId($objectId);

        return $this->save($notification);
    }

    /**
     * método para criar uma notificação 
     * 
     * @param string $type
     * @param string $agentType
     * @param int $agentId
     * @param Object $object
     * @param bool $isSchedule
     * @param string $sendIn
     * @param string $sendEmail
     * @param int $objectId
     * 
     * @return bool $shoot 
    */

    public function composeNotificationMessage($type, $agentType, $agentId, $object, $isSchedule = false, $sendIn = null, $sendEmail = null) {
        __loadCMS('NotificationScheduleCtrl');
        $notificationScheduleCtrl = new NotificationScheduleCtrl();
        $shoot = false;
        switch ($type){

            case Entity\Notification::TYPE_GUEST: 
                $shoot = true;
                $title = 'Convite: '.$object->getPublicHearing()->getName();
                $message = 'Convidamos o(a) Sr(a). <b>'.$object->getName().'</b>, representante da instituição <b>'.$object->getEntityName().'</b>, a participar da <b> '.$object->getPublicHearing()->getName().'</b>.<br>';
                $message.= 'Data: <b>'.convertDateSQLtoDateBR($object->getPublicHearing()->getDate()).' - '.convertTimeSQLtoBR($object->getPublicHearing()->getTime()).'<b><br>';
            break;
            
            //Solicitação
            case Entity\Notification::TYPE_NEW_OFFICIAL_LETTER: 
                $title = 'Um novo ofício foi gerado';
                $message = 'O oficio Nº '.$object->getNumber().' foi gerado, e possui uma menção a sua instituição.';
            break;
    
            case Entity\Notification::TYPE_REQUEST_CONFIRMED:
                $title = 'Solicitação Nº'.$object->getId().' foi confirmada';
                if($agentType == Entity\UserRepresentedAgent::TYPE_SUPPLIER){
                   
                    $message = 'A solicitação Nº '.$object->getId().' foi confirmada com sucesso, é necessário que o fornecedor também confirme a solicitação.';
                }else{
                    $message = 'A solicitação Nº '.$object->getId().' foi confirmada com sucesso, pelo consórcio.';
                }
            break;
            
            case Entity\Notification::TYPE_REQUEST_CONFIRMED_ITEM:
                $title = 'A solicitação do item Nº '.$object->getId().' foi confirmada';
                $message = 'A solicitação do item: '.$object->getItemPriceAgreement()->getItem()->getName().' foi confirmada com sucesso.';
            break;
            
            //Empenho
            case Entity\Notification::TYPE_REQUEST_COMMITTED:
                $title = 'A solicitação Nº'.$object->getId().' foi empenhada';
                $message = 'A solicitação Nº '.$object->getId().' foi empenhada com sucesso.';
            break;

            case Entity\Notification::TYPE_REQUEST_COMMITTED_ITEM:
                $title = 'A solicitação do item Nº '.$object->getId().' foi empenhada';
                $message = 'A solicitação do item: '.$object->getItemPriceAgreement()->getItem()->getName().' foi empenhada com sucesso.';
            break;
                
            case Entity\Notification::TYPE_TIME_COMMITTED:
                $title = 'Atenção: Tempo Limite para Empenho Nº'.$object->getId();
                $message = 'Faltam apenas '.calculateRemainingDays($object->getDeadline()).' dias para o prazo final de empenho da solicitação '.$object->getId();
            break;

            //Cancelamento
            case Entity\Notification::TYPE_REQUEST_CANCELED:
                $title = 'Solicitação Nº'.$object->getId().' foi cancelada';
                $message = 'A solicitação foi cancelada.';
            break;

            case Entity\Notification::TYPE_REQUEST_CANCELED_ITEM:
                $title = 'A solicitação do item Nº '.$object->getId().' foi cancelada';
                $message = 'A solicitação do item: '.$object->getItemPriceAgreement()->getItem()->getName().' foi cancelada com sucesso.';
            break;

            //Finalização 
            case Entity\Notification::TYPE_REQUEST_FINISHED:
                $title = 'Solicitação Finalizada';
                $message = 'A solicitação '.$object->getId().' foi finalizada. Todos os itens associados foram processados.';
            break;

            
            
        }
        
        $notification = $this->createNotification($title, $message, $agentType, $agentId, $type, $object->getId());
        if($shoot){
            if($isSchedule){
                $notificationScheduleCtrl->scheduleNotification($sendEmail, $type, 'Notification', $notification->getId(), $sendIn);
            }
        }

    }

    /**
     * Método para enviar uma notificação por email
     * 
     * @param int $notificationId
     * @param string $email
     * 
     * @return bool $shoot 
     */
    public function sendEmailNotification($notificationId, $email) {
        $notification = $this->getObject($notificationId);
        if($notification != null){
            __loadCMS('Mail');
            __loadCMS('MailMessages');
            __loadCMS('GuestPublicHearing');
            $emailCtrl = new Mail();
            $emailMsgCtrl = new MailMessages();
            $emailCtrl->setSubject($notification->getTitle());
            if($notification->getType() == Entity\Notification::TYPE_GUEST){
                $guestPublicHearingCtrl = new GenericCtrl('GuestPublicHearing');
                $guestPublicHearing = $guestPublicHearingCtrl->getObject($notification->getAgentId());
                $emailCtrl->setMessage($emailMsgCtrl->getMessageNotificationLink($notification, $guestPublicHearing->getPublicHearing()->getLinkMeeting(),'Link da Reunião'));
            }else{
                $emailCtrl->setMessage($emailMsgCtrl->getMessageNotification($notification));
            }
            $emailCtrl->addAddress($email);
            return $emailCtrl->send();
        }else{
            return false;
        }
    }



}