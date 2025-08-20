<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Classe para tratamento das requisições de Métodos Adicionais do Sistema
 * 
 * @author Rauany Esperandim
 * @property Auth $auth
 * @property CI_Session $session
 */
class Jarvis extends CI_Controller
{

    public function index()
    {
        $this->testData();
    }

    public function testData(){
        __loadCMS("RequestCtrl");
        __loadCMS("ItemPriceAgreementCtrl");
        $itemPriceAgreementCtrl = new ItemPriceAgreementCtrl();

        $isLinked = $itemPriceAgreementCtrl->checkUniqueItemSupplierAndBrandForArp(2, 17, 4, 40);


        echo '->'.$isLinked;
      

        
       /* $officialLetter = $officialLetterCtrl->createOfficialLetter($request, null, $this->session->level, Entity\OfficialLetter::TYPE_REQUEST_CONFIRMED);

        echo 'Carta Oficial: '.$officialLetter->getId();

        foreach($request->getItemsRequest() as $itemRequest){
            $officialLetterCtrl->createOfficialLetter($request, $itemRequest, $this->session->level, Entity\OfficialLetter::TYPE_ITEM_REQUEST_CONFIRMED_CONSORTIUM, true, $officialLetter->getId());
        }*/
        
    }


    function testEmailNotification(){
        __loadCMS('MailMessages');
        __loadCMS('NotificationCtrl');
        $emailMsgCtrl = new MailMessages();
        $notificationCtrl = new NotificationCtrl();
        $notification = $notificationCtrl->getObject(3);

        if($notification->getType() == Entity\Notification::TYPE_GUEST){
            $guestPublicHearingCtrl = new GenericCtrl('GuestPublicHearing');
            $guestPublicHearing = $guestPublicHearingCtrl->getObject($notification->getAgentId());
           
        }else{
            echo 'teste';
        }
        
        echo $emailMsgCtrl->getMessageNotificationLink($notification, $guestPublicHearing->getPublicHearing()->getLinkMeeting(),'Link da Reunião');
    }


    function setOfficialLetter()
    {
        __loadCMS("ComposeLetter");
        __loadCMS("GenericCtrl");
        __loadCMS("CMSFunctions");

        $requestCtrl = new GenericCtrl('Request');
        $officialLetterCtrl = new GenericCtrl('OfficialLetter');
        $functions = new CMSFunctions();
        $request = $requestCtrl->getObject(11);

        $composeLetter = new ComposeLetter();
        echo $composeLetter->generateDescriptionDeadlineRequest($request, false);
        /*
  
    $officialLetter = new Entity\OfficialLetter();
    $officialLetter->setNumber('SIG-00001/2024');
    $officialLetter->setName('Solicitação de adesão à Ata Nº '.$request->getPriceAgreement()->getNumber(), ', pelo órgão publico '.$request->getPublicAgency()->getName());
    $officialLetter->setDescription($composeLetter->generateDescriptionRequest($request, true));
    $officialLetter->setType(Entity\OfficialLetter::TYPE_REQUEST_NEW);
    $officialLetter->setCreatedAt();
    $officialLetter->setOriginalObject($request->__toArrayOfficialLetter());
    $officialLetter->setRequest($request);
    $officialLetterCtrl->save($officialLetter);*/
    }


    function testEmail()
    {

        __loadCMS("Mail");
        __loadCMS("MailMessages");
        __loadCMS("GenericCtrl");

        $userCtrl = new GenericCtrl('User');
        $user = $userCtrl->getObject(2);

        $emailCtrl = new Mail();
        $emailMsgCtrl = new MailMessages();
  

        echo $emailMsgCtrl->getMessageSetPasswordMail($user);

   
    }


    function testOfficeLetter()
    {
        __loadCMS("GenericCtrl");
        __loadCMS("OfficialLetterCtrl");
        __loadCMS("ComposeLetter");

        $requestCtrl = new GenericCtrl('Request');
        $request = $requestCtrl->getObject(14);

        $itemRequestCtrl = new GenericCtrl('ItemRequest');
        $itemRequest = $itemRequestCtrl->getObject(11);

        $officialLetterCtrl = new OfficialLetterCtrl();
        $officialLetter = $officialLetterCtrl->createOfficialLetter($request, $itemRequest, $this->session->level, Entity\OfficialLetter::TYPE_ITEM_REQUEST_CONFIRMED);

        $composeLetter = new ComposeLetter();
        echo $composeLetter->generateDescriptionConfirmedItemRequest($request, $itemRequest,  false);

        //echo $officialLetter->getId().' - '.$officialLetter->getNumber();


    }
}
