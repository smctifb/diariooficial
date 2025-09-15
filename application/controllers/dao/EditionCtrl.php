<?php

use setasign\Fpdi\Fpdi;

require_once APPPATH . "controllers/dao/GenericCtrl.php";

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
     * Retorna a lista de documentos a partir do id da edição
     * 
     * @param integer $editionId
     * @return array
     */
    public function getDocumentsByEdition($editionId) {
        $documents = [];
        $relDocumentCtrl = new GenericCtrl("EditionDocument", false);
        $relDocuments = $relDocumentCtrl->getObjectByField("editionId", $editionId);
        foreach($relDocuments as $r){
            $documents[] = $r->getDocument();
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
                    $return = $generator->generateEditionPDF($edition, $documents, true);
                    if($return->status){
                        $return = $this->signEdition($edition, $password);
                        if($return->status){
                            $this->save($edition);
                            foreach($documents as $d){
                                $d->setStatus(\Entity\Document::STATUS_PUBLISHED);
                                $d->setSignedBy($user);
                                $d->setSignedAt(date("Y-m-d H:i:s"));
                                $d->setPublicationDate(date("Y-m-d H:i:s")); 
                                $documentCtrl->save($d);

                                $documentStatus = new \Entity\DocumentStatus();
                                $documentStatus->setUser($user);
                                $documentStatus->setDocument($d);
                                $documentStatus->setCreatedAt(date("Y-m-d H:i:s"));
                                $documentStatus->setStatus(\Entity\Document::STATUS_PUBLISHED);
                                $documentStatusCtrl->save($documentStatus);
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
    public function searchDocuments($departmentId, $typeId, $title, $word, $dateIni, $dateEnd, $page) {
        $qb = $this->manager->createQueryBuilder(); 
        $qb->select('d')
            ->from("Entity\\Document", 'd') 
            ->innerJoin("d.department", 'dpt') 
            ->innerJoin("d.type", 't')
            ->where("d.status = :status")->setParameter('status', \Entity\Document::STATUS_PUBLISHED);
        if(!empty($departmentId)){
           $qb->andWhere("dpt.id = " . $departmentId);//->setParameter('department', $departmentId);    
        }
        if(!empty($typeId)){
           $qb->andWhere("t.id = :type")->setParameter('type', $typeId);
        }
        if(!empty($title)){
           $qb->andWhere("d.title LIKE '%".$title."%'");
        }
        if(!empty($word)){
           $qb->andWhere("(d.content LIKE '%".$word."%' OR d.title LIKE '%".$word."%')");
        }
        if(!empty($dateIni)){
           $qb->andWhere("d.publicationDate >= :dateIni")->setParameter('dateIni', convertDateBRtoDateSQL($dateIni));
        }
        if(!empty($dateEnd)){
           $qb->andWhere("d.publicationDate <= :dateEnd")->setParameter('dateEnd', convertDateBRtoDateSQL($dateEnd));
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
           $qb->andWhere("e.publicationDate >= :dateIni")->setParameter('dateIni', convertDateBRtoDateSQL($dateIni));
        }
        if(!empty($dateEnd) && $mode == "DATE"){
           $qb->andWhere("e.publicationDate <= :dateEnd")->setParameter('dateEnd', convertDateBRtoDateSQL($dateEnd));
        }
        $qb->orderBy("e.publicationDate", "DESC");
        $query = $qb->getQuery();
        return $query->getResult();
    }



    private function signEdition($edition, $password) { 
        $result = [];
        try {  
            $data = [];
        //  return openssl_pkcs12_read(file_get_contents($certificate), $data, $password);

            $certificatePath =  'uploads/certificates/' . $edition->getPublishedBy()->getId() . '/' . $edition->getPublishedBy()->getCertificate();
            $originalPdf =  'uploads/editions/' . $edition->getId() . '/' . $edition->getHash() . '.pdf';
            $signedPdf =  'uploads/editions/' . $edition->getId() . '/signed_' . $edition->getHash() . '.pdf';
            $info = [
                'Name' => 'Prefeitura Municipal de Francisco Beltrão',
                'Location' => 'Rua Octaviano teixeira dos Santos, 1000 - Centro - Francisco Beltrão-PR',
                'Reason' => 'Assinatura da ' . $edition->getTitle(). ' do diário Oficial Eletrônico de Francisco Beltrão',
                'ContactInfo' => 'smcti@franciscobeltrao.pr.gov.br',
            ];

            // Criação do objeto FPDI
            $pdf = new Fpdi();
            // Configuração da assinatura
            $pdf->setSignature(
                'file://' . $certificatePath,
                'file://' . realpath($certificatePath), // Assumindo que o .crt contém a chave privada
                $password,
                '', // Opcional: sub-assinatura
                2,  // Opções visuais da assinatura
                $info
            );
            $pdf->setSourceFile($originalPdf);
            $tplId = $pdf->importPage(1);
            $pdf->useTemplate($tplId, 0, 0);
            $pdf->Output($signedPdf, 'F'); // 'F' para salvar em arquivo
            $result = ["status" => true];
        } catch (Exception $e){
            $result = ["status" => false, "message" => "Não foi possível assinar o documento: " . $e->getMessage()];
        }
        return (object) $result;
    }
}