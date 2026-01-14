<?php

use setasign\Fpdi\Tcpdf\Fpdi;

require_once APPPATH . "controllers/dao/GenericCtrl.php";

require_once APPPATH . "../vendor/beberlei/doctrineextensions/src/Query/Mysql/Replace.php";

/**
 * Classe para controle das permissões de acesso
 *  
 * @property Doctrine\DBAL\Connection $connection 
 * 
 * @author Cledson Lodi <cledson@imaxis.com.br>
 * 
 */
class EditionCtrl extends GenericCtrl {

    var $model = 'Edition';


    /**
     * Construtor principal - padrão
     *
     * @param array $arrayPermissions
     * @param boolean $form
     */
    public function __construct() {
        parent::__construct($this->model);
        parent::setConnection($this->model);
    }


    /**
     * Pesquisa e retorna uma edição de acordo com o hash informado
     * 
     * @param string $hash
     * @return \Entity\Edition
     */
    public function getEditionByHash($hash) {
        $qb = $this->manager->createQueryBuilder(); 
        $qb->select('e')
            ->from("Entity\\Edition", 'e') 
            ->where("e.hash = :hash")->setParameter('hash', $hash)
            ->orderBy("e.id")
            ->setMaxResults(1);
        $query = $qb->getQuery();
        return $query->getFirstResult();
    }


    /**
     * Verifica se existe alguma permissão para os setores de determinada área
     * 
     * @param Object $areas
     * @return array
     */
    public function getDocumentsByStatus($status) {
        $qb = $this->manager->createQueryBuilder(); 
        $qb->select('d')
            ->from("Entity\\Document", 'd') 
            ->where("d.status = :status")->setParameter('status', $status)
            ->orderBy("d.title");
        $query = $qb->getQuery();
        return $query->getResult();
    }



    /**
     * Retorna um documento de acordo com o código informado
     * 
     * @param string $code
     * @return \Entity\Document
     */
    public function getDocumentByCode(string $code) {
        $qb = $this->manager->createQueryBuilder(); 
        $qb->select('d')
            ->from("Entity\\Document", 'd') 
            ->where("d.status = :status")->setParameter('status', \Entity\Document::STATUS_PUBLISHED)
            ->andWhere("d.code = :code")->setParameter('code', $code)
            ->orderBy("d.id", "DESC")
            ->setMaxResults(1);
        $query = $qb->getQuery();
        $results = $query->getResult();
        return ($results != null && count($results) > 0 ? $results[0] : null);
    }


    /**
     * Retorna a ultima edição publicada
     * 
     * @return \Entity\Edition|null
     */
    public function getLastPublishedEdition() {
        $qb = $this->manager->createQueryBuilder(); 
        $qb->select('e')
            ->from("Entity\\Edition", 'e') 
            ->where("e.status = :status")->setParameter('status', \Entity\Edition::STATUS_PUBLISHED)
            ->orderBy("e.id", "DESC")
            ->setMaxResults(1);
        $query = $qb->getQuery();
        $results = $query->getResult();
        return ($results != null && count($results) > 0 ? $results[0] : null);
    }



    /**
     * Retorna a ultima edição não publicada
     * 
     * @return \Entity\Edition|null
     */
    public function getLastUnpublishedEdition() {
        $qb = $this->manager->createQueryBuilder(); 
        $qb->select('e')
            ->from("Entity\\Edition", 'e') 
            ->where("e.status = :status")->setParameter('status', \Entity\Edition::STATUS_WAITING_PUBLICATION)
            ->orderBy("e.id", "DESC")
            ->setMaxResults(1);
        $query = $qb->getQuery();
        $results = $query->getResult();
        return ($results != null && count($results) > 0 ? $results[0] : null);
    }



    /**
     * Retorna a lista de documentos a partir do id da edição
     * 
     * @param integer $editionId
     * @return array
     */
    public function getDocumentsByEdition($editionId) {
        $documents = [];
        $qb = $this->manager->createQueryBuilder(); 
        $qb->select('ed')
            ->from("Entity\\EditionDocument", 'ed') 
            ->innerJoin("ed.document", "d")
            ->innerJoin("d.department", "dpt")
            ->innerJoin("d.type", "t")
            ->innerJoin("d.subType", "s")
            ->where("ed.editionId = :editionId")->setParameter('editionId', $editionId)
            ->orderBy("dpt.power", "ASC")
            ->addOrderBy('t.order', 'ASC')
            ->addOrderBy('s.order', 'ASC')
            ->addOrderBy('d.title', 'ASC');

        $query = $qb->getQuery();
        $relDocuments = $query->getResult();
        $temp = [];
        foreach($relDocuments as $r){
            if(!in_array($r->getDocument()->getId(), $temp)){
                $temp[] = $r->getDocument()->getId();
                $documents[] = $r->getDocument();
            }
        }
        return $documents;
    }



    /**
     * Retorna a última edição ao qual o documento foi vinculado
     * 
     * @param integer $documentId
     * @return \Entity\Edition
     */
    public function getLastDocumentEdition($documentId) {
        $qb = $this->manager->createQueryBuilder(); 
        $qb->select('ed')
        ->from("Entity\\EditionDocument", 'ed') 
        ->innerJoin("ed.document", "d")
        ->where("d.id = :documentId")->setParameter('documentId', $documentId)
        ->orderBy("ed.id", "DESC")
        ->setMaxResults(1);
        $query = $qb->getQuery();
        $result = $query->getResult();
        return (count($result) > 0 ? $this->getObject($result[0]->getEditionId()) : null);
    }



    public function createHashEdition($edition){
        return $this->tripleDES->encryptWithoutFaseTwo($edition->getId());
    }



    public function createHashDocument($document){
        return $this->tripleDES->encryptWithoutFaseTwo($document->getId());
    }


    public function createEditionPDF($model){

    }



    /**
     * Retorna os dados da próxima publicação
     * 
     * @return object
     */
    public function getInfoNextEdition(){
        $last = $this->getLastPublishedEdition();
        $info = [];
        $isWeekDay = isWeekDay();
        if($last instanceof \Entity\Edition){
            if($last->getPublicationDate()->format("Y-m-d") == date("Y-m-d")){
                $info = ["year" => $last->getYear(), "number"=> $last->getNumber(), "sequence" => $last->getSequence() + 1, "type" => \Entity\Edition::TYPE_EXTRAORDINARY];
            } else {
                if($isWeekDay){
                    $info = ["year" => ($last->getPublicationDate()->format("Y") != date("Y") ? ($last->getYear() + 1) : $last->getYear()), "number"=> $last->getNumber() + 1 , "sequence" => 0, "type" => \Entity\Edition::TYPE_ORDINARY];
                } else {
                    $info = ["year" => ($last->getPublicationDate()->format("Y") != date("Y") ? ($last->getYear() + 1) : $last->getYear()), "number"=> $last->getNumber() + 1 , "sequence" => 1, "type" => \Entity\Edition::TYPE_EXTRAORDINARY];
                }
            }
        } else {
           if($isWeekDay){
                $info = ["year" => 1, "number"=> 1, "sequence" => 0, "type" => \Entity\Edition::TYPE_ORDINARY];
            } else {
                $info = ["year" => 1, "number"=> 1, "sequence" => 1, "type" => \Entity\Edition::TYPE_EXTRAORDINARY];
            }
        }
        return (object) $info;
    }


    /**
     * Remove a relação de um documento com uma edição
     * 
     * @param integer $editionId
     * @param integer $documentId
     */
    public function removeDocumentFromEdition($editionId, $documentId) {
        $stmt = $this->manager->getConnection()->prepare("DELETE FROM edition_documents WHERE edition_id = " . $editionId . " AND document_id = " . $documentId);
        $stmt->executeStatement();
    }



    /**
     * Publica uma nova edição do diário oficial
     * 
     * @param integer $editionId
     * @param string $password
     * @return object
     */
    public function publishEdition($editionId, $password){
        __loadCMS("UserCtrl");
        __loadCMS("PDFGenerator");

        //$st = strtotime("Sep 18 21:23:18.675 2025");
        //echo date("Y-m-d H:i:s", $st);

        $return = (object) [];
        $userCtrl = new UserCtrl();
        $generator = new PDFGenerator();
        $documentCtrl = new GenericCtrl("Document");
        $documentStatusCtrl = new GenericCtrl("DocumentStatus");
        $edition =  $this->getObject($editionId);
        $documents = $this->getDocumentsByEdition($editionId);
        $user = $userCtrl->getObject($_SESSION['userId']);
        if($edition->getStatus() == \Entity\Edition::STATUS_PUBLISHED){
             $return = (object) ["status" => false, "message" => "Esta edição já foi publicada em " . $edition->getPublicationDate()->format("d/m/Y")];
        } else {
            $return = $this->validateCertificatePassword($user, $password);
            if($return->status){
                $edition->setStatus(\Entity\Edition::STATUS_PUBLISHED);
                $edition->setPublishedBy($user);
                $edition->setPublicationDate(date("Y-m-d H:i:s")); 
                $return = $generator->generateDocumentsPDF($edition, $documents);
                if($return->status){
                    $return = $generator->generateEditionPDF($edition, $documents, true, false, $user, $password);
                    if($return->status){
                        $return = $this->signEdition($edition, $password);
                        if($return->status){
                           // $edition->setFileHash($return->fileHash);
                           // $edition->setTimestamp($return->timestamp);
                            $this->save($edition);
                            foreach($documents as $d){
                                $d->setStatus(\Entity\Document::STATUS_PUBLISHED);
                                $d->setSignedBy($user);
                                $d->setSignedAt(date("Y-m-d H:i:s"));
                                $d->setPublicationDate(date("Y-m-d H:i:s")); 
                                $documentCtrl->save($d);
                                try {
                                    $documentStatus = new \Entity\DocumentStatus();
                                    $documentStatus->setUser($user);
                                    $documentStatus->setDocument($d);
                                    $documentStatus->setCreatedAt(date("Y-m-d H:i:s"));
                                    $documentStatus->setStatus(\Entity\Document::STATUS_PUBLISHED);
                                    $documentStatusCtrl->save($documentStatus);
                                } catch (Exception $e){
                                  //  echo $e->getMessage();
                                }
                                
                            }
                        }
                    }
                }
            }
        }
        return $return;
    }


    
    /**
     * Valida a senha do certificado digital
     * 
     * @param string $password
     * @return object
     */
    private function validateCertificatePassword($user, $password){
        __loadCMS("UserCtrl");
        $userCtrl = new UserCtrl();
        $return = ["status" => false, "message" => ""];
        try{
            if (!is_null($user->getCertificateExpiration())){
                if(date('Y-m-d') <= $user->getCertificateExpiration()->format('Y-m-d')) {
                    if($userCtrl->isValidCertificatePassword($user, $password)){
                        $return = ["status" => true, "message" => "Senha correta."];
                    } else {
                        $return = ["status" => false, "message" => "A senha do certificado é inválida."];
                    }
                } else {
                    $return = ["status" => false, "message" => "Certificado encontra-se vencido."];
                }
            } else {
                $return = ["status" => false, "message" => "Não há certificado cadastrado ou a data de expiração é inválida."];
            }
        }catch (Exception $ex) {
            $return = ["status" => false, "error" => $ex->getMessage()];
        }
        return (object) $return;
    }



    /**
     * Verifica se existe alguma permissão para os setores de determinada área
     * 
     * @param Object $areas
     * @return array
     */
    public function searchDocuments($departmentId, $power, $title, $word, $dateIni, $dateEnd, $page) {
        $qb = $this->manager->createQueryBuilder(); 
        $qb->select('d')
            ->from("Entity\\Document", 'd') 
            ->innerJoin("d.department", 'dpt') 
            ->innerJoin("d.type", 't')
            ->where("d.status = :status")->setParameter('status', \Entity\Document::STATUS_PUBLISHED);
        if(!empty($departmentId)){
           $qb->andWhere("dpt.id = " . $departmentId);
        }
        if(!empty($typeId)){
        //   $qb->andWhere("t.id = " . $typeId);
        }
        if(!empty($title)){
           $qb->andWhere("REPLACE(REPLACE(REPLACE(d.title, '.', ''), '-', ''), ',', '') LIKE '%".removeBasicSeparators($title)."%'");
        }
        if(!empty($power)){
           $qb->andWhere("dpt.power = '".$power."'");
        }
        if(!empty($word)){
           $qb->andWhere("(d.content LIKE '%".$word."%' OR d.content LIKE '%".htmlentities($word)."%' OR REPLACE(REPLACE(REPLACE(d.title, '.', ''), '-', ''), ',', '')  LIKE '%".removeBasicSeparators($word)."%')");
        }
        if(!empty($dateIni)){
           $qb->andWhere("d.publicationDate >= :dateIni")->setParameter('dateIni', convertDateBRtoDateSQL($dateIni)." 00:00:00");
        }
        if(!empty($dateEnd)){
           $qb->andWhere("d.publicationDate <= :dateEnd")->setParameter('dateEnd', convertDateBRtoDateSQL($dateEnd)." 23:59:59");
        }
        $qb->orderBy("d.publicationDate", "DESC");
        $query = $qb->getQuery();
        return $query->getResult();
    }


    
    /**
     * Verifica se existe alguma permissão para os setores de determinada área
     * 
     * @param Object $areas
     * @return array
     */
    public function searchEditions($mode, $dateIni, $dateEnd, $page) {
        $qb = $this->manager->createQueryBuilder(); 
        $qb->select('e')
            ->from("Entity\\Edition", 'e') 
            ->where("e.status = :status")->setParameter('status', \Entity\Edition::STATUS_PUBLISHED);
        if(!empty($dateIni) && $mode == "DATE"){
           $qb->andWhere("e.publicationDate >= :dateIni")->setParameter('dateIni', convertDateBRtoDateSQL($dateIni)." 00:00:00");
        }
        if(!empty($dateEnd) && $mode == "DATE"){
           $qb->andWhere("e.publicationDate <= :dateEnd")->setParameter('dateEnd', convertDateBRtoDateSQL($dateEnd)." 23:59:59");
        }
        $qb->orderBy("e.publicationDate", "DESC");
        $query = $qb->getQuery();
        return $query->getResult();
    }



    /**
     * Assina o documento com o certificado digital
     * 
     * @param \Entity\Edition $edition
     * @param string $password
     * @return object
     */
    private function signEdition($edition, $password) { 
        __loadCMS("TimeStampIntegration");
        $result = ["status" => true];
        try {  
            $certificatePath =  __DIR__ . '/../../../uploads/certificates/' . $edition->getPublishedBy()->getId() . '/' . $edition->getPublishedBy()->getCertificate();
            $originalPdf =  __DIR__ . '/../../../uploads/editions/' . $edition->getId() . '/' . $edition->getHash() . '.pdf';
            $tempPdf =  __DIR__ . '/../../../uploads/editions/' . $edition->getId() . '/temp_signed_' . $edition->getHash() . '.pdf';
            $signedPdf =  __DIR__ . '/../../../uploads/editions/' . $edition->getId() . '/signed_' . $edition->getHash() . '.pdf';
            $info = [
                'Name' => 'Prefeitura Municipal de Francisco Beltrão',
                'Location' => 'Rua Octaviano Teixeira dos Santos, 1000 - Centro - Francisco Beltrão-PR',
                'Reason' => 'Assinatura da ' . $edition->getTitle(). ' do diário Oficial Eletrônico de Francisco Beltrão',
                'ContactInfo' => 'smcti@franciscobeltrao.pr.gov.br',
            ];

            // ====== 1) CARREGAR CERTIFICADO PFX/P12 (USANDO OPENSSL DO PHP) ======
            if (!is_readable($certificatePath)) {
                $result = ["status" => false, "message" => "Arquivo PFX/P12 não encontrado ou sem permissão de leitura: {$certificatePath}"];
            }

            $p12Content = file_get_contents($certificatePath);
            if ($p12Content === false) {
                $result = ["status" => false, "message" => "Falha ao ler o arquivo PFX/P12."];
            }

            // $certs terá 'cert' (certificado em PEM) e 'pkey' (chave privada em PEM)
            $certs = [];
            if (!openssl_pkcs12_read($p12Content, $certs, $password)) {
                $result = ["status" => false, "message" => "Não foi possível ler o PFX/P12. Verifique a senha ou a integridade do arquivo."];
            }

            if($result['status']){
                $integration = new TimeStampIntegration();
                $tmpDir = sys_get_temp_dir();
                $certFile = tempnam($tmpDir, 'cert_') ?: $tmpDir . '/cert_' . uniqid() . '.pem';
                $keyFile  = tempnam($tmpDir, 'key_')  ?: $tmpDir . '/key_'  . uniqid() . '.pem';
                $chainFile= null;
                file_put_contents($certFile, $certs['cert']);           // certificado público em PEM
                file_put_contents($keyFile,  $certs['pkey']);           // chave privada em PEM
                // Criação do objeto FPDI
                $pdf = new Fpdi();
                $pdf->setSignature('file://' . $certFile,  'file://' . $keyFile, $password,  $chainFile ?: '', 2, $info);
                $pageCount = $pdf->setSourceFile($originalPdf);
                for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                    $tplId = $pdf->importPage($pageNo);
                    $size  = $pdf->getTemplateSize($tplId);
                    $pdf->AddPage('P', [$size['width'], $size['height']]);
                    $pdf->useTemplate($tplId);
                }
                $pdf->Output($tempPdf, 'F');
                @unlink($certFile);
                @unlink($keyFile);
                $result = $integration->stampDocument($tempPdf);
                if($result->status){
                    $conversion = file_put_contents($signedPdf, base64_decode($result->base64));
                    if($conversion !== false){
                        @unlink($tempPdf);
                        @unlink($originalPdf);
                        $result = ["status" => true];
                    } else {
                        $result = ["status" => false, "message" => "Não foi possível converter o retorno ninario em arquivo PDF"];
                    }
                }
            }
        } catch (Exception $e){
            $result = ["status" => false, "message" => "Não foi possível assinar o documento: " . $e->getMessage()];
        }
        return (object) $result;
    }
}