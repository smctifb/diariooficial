<?php

require_once APPPATH . "controllers/dao/GenericCtrl.php";


use Mpdf\QrCode\QrCode;
use Mpdf\QrCode\Output;

/**
 * Classe para controle das permissões de acesso
 *  
 * @property Doctrine\DBAL\Connection $connection 
 * 
 * @author Cledson Lodi <cledson@imaxis.com.br>
 * 
 */
class PDFGenerator {

    protected $mpdf;
    protected $targetFolder = __DIR__ . "/../../../uploads/";


    public function __construct() {
        $this->initMPDF();
    }



    public function initMPDF($type="EDITION"){
        $defaultConfig = (new Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];
        $defaultFontConfig = (new Mpdf\Config\FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];
        $dir = __DIR__ . '/../../../assets/docpdf';
        $this->mpdf = new \Mpdf\Mpdf([
            'mode' => 'pt-BR',
            'format' => 'A4',
            'margin_left' => 5,
            'margin_right' => 5,
            'margin_top' => $type == "DOCUMENT" ? 20 : 10,
            'margin_bottom' => 6,
            'orientation' => 'P',
            'fontDir' => array_merge($fontDirs, [
                $dir,
            ]),
            'fontdata' => $fontData + [
                /*'productsans' => [
                    'R' => 'ProductSans-Medium.ttf',
                    'I' => 'ProductSans-Italic.ttf',
                    'B' => 'ProductSans-Black.ttf'
                ],*/
                'arial' => [
                    'R' => 'ARIAL.ttf',
                    'I' => 'ARIALI.ttf',
                    'B' => 'ARIALBD.ttf'
                ],
            ],
            'default_font' => 'arial'
        ]);
        $this->mpdf->SetCreator('Prefeitura de Francisco Beltrão');
    }



    public function generateEditionPDF(\Entity\Edition $edition, $documents, ?bool $createFile=false, ?bool $signFile=false, ?\Entity\User $user=null, ?string $password=""){
        try {
            $this->initMPDF("EDITION");
            $targetFolderTemp = $this->targetFolder . "editions/" . $edition->getId();
            $this->mpdf->SetCreator('Prefeitura de Francisco Beltrão');
            $this->mpdf->SetAuthor($edition->getStatus() == \Entity\Edition::STATUS_PUBLISHED 
                                   ? $edition->getPublishedBy()->getPerson()->getName()
                                   : $edition->getCreatedBy()->getPerson()->getName());
            $this->mpdf->SetTitle($edition->getTitle());
            $this->mpdf->WriteHTML($this->getEditionCSS(), 1);
           // $this->mpdf->SetHTMLHeader($this->getEditionHeader($edition)); 
            $this->mpdf->WriteHTML($this->getEditionHeader($edition)); 
            $this->getEditionContent($edition, $documents);  

          //  $this->mpdf->WriteHTML($this->getEditionContent($edition, $documents));  
            if($createFile){
                $this->mpdf->SetHTMLFooter($this->getFooterEdition($edition)); 
                if($signFile && $user instanceof \Entity\User){
                    $certificatePath = __DIR__ . '/../../../uploads/certificates/' . $user->getId() . '/' . $user->getCertificate();
                    $this->mpdf->setSignature(
                        file_get_contents($certificatePath),
                        file_get_contents($certificatePath),
                        $password,
                        '',              // extra certs (opcional)
                        2                // nível de certificação (opcional)
                    );
                }
                if (!is_dir($targetFolderTemp)) {
                    mkdir($targetFolderTemp, 0777);
                }
                $this->mpdf->Output($targetFolderTemp . "/" . $edition->getHash() . ".pdf", 'F');
            } else {
                $this->mpdf->Output($edition->getHash() . ".pdf", 'I');
            }
            return (object) ['status' => true];
        } catch (Exception $e){
            echo $e->getMessage();
            return (object) ['status' => false, 'message' => $e->getMessage()];
        }
    }   


    public function generateDocumentsPDF(\Entity\Edition $edition, $documents){
        $return = ["status" => true];
        try {
            foreach($documents as $document){
                $temp = $this->generateDocumentPDF($document, true, $edition);
                if(!$temp->status){
                    $return = $temp;
                }
            }
        } catch (Exception $e){
            $return = ['status' => false, 'message' => $e->getMessage()];
        }
        return (object) $return;
    }   



    public function generateDocumentPDF(\Entity\Document $document, bool $createFile=false, ?\Entity\Edition $edition=null){
        try {
            $this->initMPDF("DOCUMENT");
            $targetFolderTemp = $this->targetFolder . "documents/" . $document->getId();
            $this->mpdf->SetCreator('Prefeitura de Francisco Beltrão');
            $this->mpdf->SetAuthor($document->getCreatedBy()->getPerson()->getName());
            $this->mpdf->SetTitle($document->getTitle());
         //   $this->mpdf->SetProtection(array('print'));
            $this->mpdf->WriteHTML($this->getEditionCSS(), 1);
            if($document->getContentType() == \Entity\Document::CONTENT_TYPE_FILE){
                $this->createContentFromFile($document, true);
                if($createFile){
                    $this->mpdf->WriteHTML('<pagebreak />');
                }
            } else {
                $this->mpdf->WriteHTML($this->getDocumentHeader($document)); 
                $this->mpdf->WriteHTML($this->getDocumentContent($document));  
            }

        //  $ht = "<style>" . $this->getEditionCSS() . "</style>" . $this->getDocumentHeader($document) . $this->getDocumentContent($document) . $this->getFooterDocument(null, $document);
         ///   echo $ht;
       //     $this->mpdf->WriteHTML($this->getEditionCSS(), 1);
       //     $this->mpdf->WriteHTML($this->getDocumentHeader($document)); 
        //    $this->mpdf->WriteHTML($this->getDocumentContent($document));  
        //    $this->mpdf->SetHTMLFooter($this->getFooterDocument($edition, $document)); 
            if($createFile && $edition instanceof \Entity\Edition){
                $this->mpdf->SetHTMLFooter($this->getFooterDocument($edition, $document)); 
                if (!is_dir($targetFolderTemp)) {
                    mkdir($targetFolderTemp, 0777);
                }
                $this->mpdf->Output($targetFolderTemp . "/" . $document->getHash() . ".pdf", 'F');
            } else {
                $this->mpdf->Output($document->getHash() . ".pdf", 'I');
            }
            return (object) ['status' => true];
        } catch (Exception $e){
            echo $e->getMessage();
            return (object) ['status' => false, 'message' => $e->getMessage()];
        }
    }   
    


    /**
     * Metodo para retornar o HTML do HEADER do Relátorio.
     * 
     * Será levado em consideração a orientação para posicionar as informações 
     * @return string
     */
    public function getEditionHeader(\Entity\Edition $edition) {
        $html = '<section>';
            $html.= '<table width="100%" style="vertical-align: bottom; font-size: 14pt;">';
                $html.= '<tr>';
                    $html.= '<td width="15%"><img src="' . base_url("/assets/img/logo.png") .'" style="width: 90px"/></td>';
                    $html.= '<td width="85%" style="text-align: center;">';
                        $html.= '<h1><b>DIÁRIO OFICIAL ELETRÔNICO</b></h1>';
                        $html.= '<h3>MUNICÍPIO DE FRANCISCO BELTRÃO - PARANÁ</h3>';
                    $html.= '</td>';
                $html.= '</tr>';
                $html.= '<tr>';
                    $html.= '<td colspan="2"></td>';
                $html.= '</tr>';
                $html.= '<tr>';
                    $html.= '<td colspan="2" style="border-bottom: 1px solid black; border-top: 1px solid black; background-color: #F0F0F0">';
                        $html.= '<table width="100%" style="vertical-align: bottom; font-size: 9pt;">';
                            $html.= '<tr>';
                                $html.= '<td width="40%">' . (dateExtense($edition->getStatus() == \Entity\Edition::STATUS_PUBLISHED ? $edition->getPublicationDate() : new DateTime())) . '</td>';
                                $html.= '<td width="20%" style="text-align: center">ANO: ' . numberToRoman($edition->getYear()) . '</td>';
                                $html.= '<td width="40%" style="text-align: right">EDIÇÃO Nº: ' . $edition->getNumber() . sequenceLetter($edition->getSequence()).'</td>';
                            $html.= '</tr>';
                        $html.= '</table>';
                    $html.= '</td>';
                $html.= '</tr>';
            $html.= '</table>';
        $html.= '</section>';
        return $html;
    }


        /**
     * Metodo para retornar o HTML do HEADER do Relátorio.
     * 
     * Será levado em consideração a orientação para posicionar as informações 
     * @return string
     */
    public function getDocumentHeader(\Entity\Document $document) {
        $html = '<header style="padding-top: 0mm">';
            $html.= '<table width="100%" style=" font-size: 8pt; background-color: #F0F0F0">';
                $html.= '<tr>';
                    $html.= '<td style="text-align: center; border-bottom: 1px solid black; border-top: 1px solid black;">';
                        $html.= '<h2><strong>ESTADO DO PARANÁ</strong></h2>';
                        $html.= '<h2><strong>' . ($document->getDepartment()->getPower() == "L" ? "CÂMARA MUNICIPAL" : "PREFEITURA MUNICIPAL") . ' DE FRANCISCO BELTRÃO</strong></h2>';
                    $html.= '</td>';
                $html.= '</tr>';
            $html.= '</table>';
        $html.= '</header>';
        return $html;
    }


    public function getEditionCSS() {
        $resize = 6;
        $css = 'body {';
            $css.= 'color: #181c32';
            $css.= 'font-family: arial;';
         //   $css.= 'background:url('.base_url('assets/docpdf/'.$background).') no-repeat;';
            $css.= 'background-image-resolution:300dpi;';
            $css.= 'background-image-resize:'.$resize.';'; 
            $css.= 'margin: 0;';
            $css.= 'padding: 0;';
        $css.= '} ';
        $css.= 'table { ';
           // $css.= 'border-collapse: collapse;'; 
           $css.= "color: #000 !important;";
           $css.= "border-color: #000 !important;";
        $css.= '}';
        $css.= 'td { ';
           $css.= "border-color: #000 !important;";
        $css.= '}';
        $css.= 'span { ';
           // $css.= 'border-collapse: collapse;'; 
           $css.= "color: #000 !important;";
        $css.= '}';
        $stylesheet = file_get_contents(__DIR__ . '/../../../assets/docpdf/style_diario.css');
        return $css.$stylesheet;
    }


    public function getEditionContent($edition, $documents){
        $lastType = null;
        foreach($documents as $document){
            try {
                if($document->getContentType() == \Entity\Document::CONTENT_TYPE_FILE){
                    $this->createContentFromFile($document);
                    $lastType = \Entity\Document::CONTENT_TYPE_FILE;
                } else {
                    if($lastType == \Entity\Document::CONTENT_TYPE_FILE){
                //     $this->mpdf->AddPage("P");
                        $orientation = "P";
                        $this->mpdf->_setPageSize(array(210, 297), $orientation);
                        $this->mpdf->WriteHTML('<pagebreak />');
                    }
                    $this->mpdf->WriteHTML($this->getDocumentContent($document));
                    $lastType = \Entity\Document::CONTENT_TYPE_HTML;
                }
            } catch (Exception $e){
                echo $e->getMessage() . "<br>";
                echo "Erro ao processar o documento: " . $document->getTitle() . "(ID: " . $document->getId()." )<br>";    
            }
        }
        $this->mpdf->WriteHTML('<pagebreak />');
    }



    public function createContentFromFile(\Entity\Document $document, $uniqueFile = false){
        $pagesInFile = $this->mpdf->SetSourceFile(__DIR__ . '/../../../uploads/documents/' . $document->getId() . '/' . $document->getFile());
        for ($i = 1; $i <= $pagesInFile; $i++) {
            if(($uniqueFile && $i > 1) || !$uniqueFile){
                $this->mpdf->WriteHTML('<pagebreak />');
            }
            $tplId = $this->mpdf->importPage($i);
            $size = $this->mpdf->getTemplateSize($tplId);
            $this->mpdf->useTemplate($tplId, 0, 0, $size['width'], $size['height'], true);
        }
    }


    public function getDocumentContent($document){
        $html = '<section style="margin-top: 50px; border-bottom: 1px solid black;">';
            $html.= '<div style="text-align: center; padding: 15px">';
                $html.= '<p><br><strong>' . $document->getTitle() . '</strong></p>';
            $html.= '</div>';
            $html.= '<div style="margin-top: 35px; padding: 15px; font-size: 8pt">';
                $html.= '<br><br>'. $document->getContent();
            $html.= '</div>';
            $html.= '<div style="text-align: right; padding: 15px; font-family: arial; font-size: 8pt">';
                $html.= '<strong>Publicado por:</strong><br>';
                $html.= $document->getCreatedBy()->getPerson()->getName().'<br>';
                $html.= '<strong>Código identificador: </strong>' . $document->getCode();
            $html.= '</div>';
        $html.= '</section>';
        return $html;
    }


    
    public function getFooterEdition(\Entity\Edition $edition){
        $qrCode = new QrCode(base_url('show-edition/' . $edition->getHash()), QrCode::ERROR_CORRECTION_LOW);
        $output = new Output\Mpdf();
        $html = '<section style="margin-top: 15px; ">';
            $html.= '<div style="border: 1px solid black; background-color: #F0F0F0;padding: 10px">';
                //$html.= '<div style="width: 20%; float: left">';
                    $html.= $output->output($qrCode, $this->mpdf, 8, 266, 19, [240, 240, 240]);
                //$html.= "</div>";
                $html.= '<div style="width: 100%; font-size: 8pt; float: left; padding-left: 85px">';
                    $html.= '<p>';
                        $html.= 'Documento assinado eletronicamente com certificado padrão ICP-Brasil e Protocolado';
                        $html.= ' com Carimbo de Tempo SCT de acordo com a Medida Provisória 2200-2 do Art. 10º de 24.08.01 da ICP-Brasil.<br><br>';
                        $html.= 'É possível consultar a autenticidade deste documento através do endereço <a href="https://www.franciscobeltrao.pr.gov.br/">https://www.franciscobeltrao.pr.gov.br/</a> no link Diário Oficial.<br>';
                        $html.= 'Código identificador: <strong>' . $edition->getCode() . '</strong>';
                    $html.= '</p>';
                $html.= '</div>';
            $html.= '</div>';
        $html.= '</section>';
        return $html;
    }



    public function getFooterDocument(?\Entity\Edition $edition, \Entity\Document $document){
        $qrCode = new QrCode(base_url('show-document/' . $document->getHash()), QrCode::ERROR_CORRECTION_LOW);
        $output = new Output\Mpdf();
        $html = '<section style="margin-top: 15px; ">';
            if($document->getContentType() == \Entity\Document::CONTENT_TYPE_FILE){
                $html.= '<div style="text-align: right; padding: 15px; font-family: arial; font-size: 8pt">';
                    $html.= '<strong>Publicado por:</strong><br>';
                    $html.= $document->getCreatedBy()->getPerson()->getName().'<br>';
                    $html.= '<strong>Código identificador: </strong>' . $document->getCode();
                $html.= '</div>';
            }
            $html.= '<div style="border: 1px solid black; background-color: #F0F0F0;padding: 10px;">';
                $html.= $output->output($qrCode, $this->mpdf, 8, 268, 18, [240, 240, 240]);
                $html.= '<div style="width: 100%; font-size: 9pt; float: left; padding-left: 85px">';
                    $html.= '<p>';
                        $html.= 'Matéria publicada no Diário Oficial Eletrônico do Município de Francisco Beltrão (DOM-FB) em ' . ($edition instanceof \Entity\Edition ? $edition->getPublicationDate()->format("d/m/Y") .' - Edição número ' . $edition->getNumber() . sequenceLetter($edition->getSequence()) : "") . '.<br><br>';
                        $html.= 'É possível consultar a autenticidade deste documento através do endereço <a href="https://diariooficial.franciscobeltrao.com.br/">https://diariooficial.franciscobeltrao.com.br/</a>.';
                    $html.= '</p>';
                $html.= '</div>';
            $html.= '</div>';    
        $html.= '</section>';
        return $html;
    }
}