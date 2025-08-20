<?php
__loadREL("ReportCtrl");

class RelIntentionItem extends ReportCtrl {
    
    protected $_format;

    public function __construct($format = \Report::FORMAT_PDF) {
        $this->_local = 'RelIntention';
        $this->_format = $format;
        parent::__construct($this->_local, $this->_format);
    }
    
    public function createOutputData() {
        if($this->_format == \Report::FORMAT_PDF){
            $this->mpdf->WriteHTML($this->getData());   
            parent::createOutputData();  
            //echo $this->getData();
        }else {
            $this->createCSV();
            $this->getData();
        }
    }


    
    private function getData() {
        
        __loadCMS("GenericCtrl");
        __loadCMS("CMSFunctions");
        __loadCMS("IntentionRegisterPriceCtrl");

        $intentionRegisterPriceCtrl = new IntentionRegisterPriceCtrl();
        $orderBy = filter_input(INPUT_POST, 'orderBy') ?? 'itemName';

        if(!empty(filter_input(INPUT_POST, 'intentionRegisterPriceId'))){
            $intentionRegisterPrice = $intentionRegisterPriceCtrl->getObject(filter_input(INPUT_POST, 'intentionRegisterPriceId'));
            $intentionRegisterPriceId = $intentionRegisterPrice->getId();
        }else{
            $intentionRegisterPriceId = null;
        }

        $dataReport = $intentionRegisterPriceCtrl->getTotalItemsIntentionRegisterPrice($intentionRegisterPriceId, $orderBy);
        
        if($this->_format == \Report::FORMAT_PDF){
            $html= '<section>';
            $html.= '<div style="width:100%;padding:6px 0px;color:">';
                $html.= '<div class="grid-user">';
                    $html.= '<p><strong>EMITIDO PARA</strong></p>';
                    $html.= '<p style="font-size:3mm;">';
                        $html.= '<strong>'.strtoupper(getStringAccessLevel($this->session->level)).': </strong>'.strtoupper($this->representedAgent->getName()) . '<br>';
                        $html.= '<strong>CNPJ: </strong>'.formatCpfCnpj($this->representedAgent->getCnpj()) . '<br>';
                    $html.= '</p>';
                $html.= '</div>';
                $html.= '<div class="grid-filters">';
                    $html.= '<p><strong>FILTROS</strong></p>'; 
                    $html.= '<p style="font-size:3mm;">';
                        if($intentionRegisterPriceId != null){
                            $html.= '<strong>IRP: </strong>'. mb_strtoupper($intentionRegisterPrice->getName()).'<br>';
                        }
                    $html.= '</p>';    
                $html.= '</div>';
            $html.= '</div>';
            $html.= '</section>';
            $html.= '<section>';
            if(!is_null($dataReport)){
                $html.= '<table class="report report-sub" style="width: 100%; margin-bottom:30px">';
                    $html.= '<thead>';
                        $html.= '<tr>';
                            $html.= '<th style="width:5%">CÓD.</th>';
                            $html.= '<th style="width:65%">ITEM</th>';
                            $html.= '<th style="width:30%;border-right: 0px !important;">QUANTIDADE</th>';
                        $html.= '</tr>';
                    $html.= '</thead>';
                $html.= '<tbody>';
                foreach ($dataReport as $index => $objectItem) {
                    $rowClass = ($index % 2 == 0) ? 'zebra-striped-odd' : 'zebra-striped-even'; 
                    $html.= '<tr class="' . $rowClass . '"   style="width: 100%">';
                        $html.= '<td style="width:5%">';
                            $html.= '<span class="text-12">'.$objectItem['itemId']. '</span>';
                        $html.= '</td>';

                        $html.= '<td style="width:65%;text-align:left;">';
                            $html.= '<span class="text-12">'. mb_strtoupper($objectItem['itemName']). '</span><br>';                             
                        $html.= '</td>';

                        $html.= '<td style="width:30%;text-align:center;">';
                            $html.= '<span class="text-12">'.$objectItem['totalQuantity'].'</span>';
                        $html.= '</td>';
                    $html.= '</tr>';
                }
                $html.= '</tbody>';
                $html.= '</table>';    
            }else{
                $html.= '<tr><td colspan="7" style="height: 90px; width: 100%"><span class="text-12">Não constam registros para a pesquisa realizada.</span></td></tr>';
            }    
            $html.= '</section>'; 
        
           

            return $html;
        }else{

            fputcsv($this->outputCSV,
                array(
                    'CÓD. ARP',
                    'ARP',
                    'CÓD. ITEM',
                    'ITEM',
                    'QUANTIDADE',
                ), 
            ';');
         
            if(!is_null($dataReport)){ 
                foreach ($dataReport as $index => $objectItem) {

                    $line = [
                        $intentionRegisterPrice->getId(),
                        $intentionRegisterPrice->getName(),
                        $objectItem['itemId'],
                        mb_strtoupper($objectItem['itemName']),
                        $objectItem['totalQuantity'],
                    ];
                        
                    fputcsv($this->outputCSV, $line, ';');
                }
            }
        }
    }
}
