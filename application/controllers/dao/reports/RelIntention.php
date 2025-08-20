<?php
__loadREL("ReportCtrl");

class RelIntention extends ReportCtrl {
    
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
        __loadCMS("IntentionCtrl");

        $intentionCtrl = new IntentionCtrl();

        $orderByOptions = [
            'public_agency' => 'pu.name ASC',
            'created_at' => 'r.createdAt ASC',
        ];
        
        $orderBy = $orderByOptions[filter_input(INPUT_POST, 'orderBy')] ?? 'pu.name ASC';

        if(!empty(filter_input(INPUT_POST, 'intentionRegisterPriceId'))){
            $intentionRegisterPriceCtrl = new GenericCtrl('IntentionRegisterPrice');
            $intentionRegisterPrice = $intentionRegisterPriceCtrl->getObject(filter_input(INPUT_POST, 'intentionRegisterPriceId'));
            $intentionRegisterPriceId = $intentionRegisterPrice->getId();
        }else{
            $intentionRegisterPriceId = null;
        }

        if(!empty(filter_input(INPUT_POST, 'publicAgencyId'))){
            $publicAgencyCtrl = new GenericCtrl('PublicAgency');
            $publicAgency = $publicAgencyCtrl->getObject(filter_input(INPUT_POST, 'publicAgencyId'));
            $publicAgencyId = $publicAgency->getId();
        }else{
            $publicAgencyId = null;
        }  


        if (!empty(filter_input(INPUT_POST, 'dtRequest_INI'))) { 
            $dtInit = convertDateBRtoDateSQL(filter_input(INPUT_POST, 'dtRequest_INI'));
        }else{
            $dtInit = null;
        }

        if (!empty(filter_input(INPUT_POST, 'dtRequest_END'))) {
            $dtEnd = convertDateBRtoDateSQL(filter_input(INPUT_POST, 'dtRequest_END'));
        }else{
            $dtEnd = null;
        }

        if (!empty(filter_input(INPUT_POST, 'status'))) {
            $status = filter_input(INPUT_POST, 'status');
        }else{
            $status = null;
        }

        if (!empty(filter_input(INPUT_POST, '_modeView'))) {
            $modeView = filter_input(INPUT_POST, '_modeView');
        }else{
            $modeView = 'compact';
        }

        $dataReport = $intentionCtrl->getIntentionsByIRP($intentionRegisterPriceId, $publicAgencyId, $status,  $dtInit, $dtEnd, $orderBy);
       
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
                        if($publicAgencyId != null){ 
                            $html.= '<strong>ÓRGÃO PUBLICO: </strong>'. mb_strtoupper($publicAgency->getName()).'<br>';
                        }
                        if($dtInit != null &&  $dtEnd != null){
                            $html.=  '<strong>PERÍODO: </strong>'. convertDateSQLtoDateBR($dtInit) . ' a ' . convertDateSQLtoDateBR($dtEnd) . '<br>';
                        }
                    $html.= '</p>';    
                $html.= '</div>';
            $html.= '</div>';
            $html.= '</section>';
            if($modeView == 'compact'){
                $html.= '<section>';
                    $html.= '<table class="report" style="width: 100%">';
                        $html.= '<thead>';
                            $html.= '<tr>';
                                $html.= '<th style="width:5%">CÓD.</th>';
                                $html.= '<th style="width:55%">ÓRGÃO PUBLICO</th>';
                                $html.= '<th style="width:20%">STATUS</th>';
                                $html.= '<th style="width:20% border-right: 0px !important;">DATA SOLICITAÇÃO</th>';
                            $html.= '</tr>';
                        $html.= '</thead>';
                        $html.= '<tbody>';
                        if(!is_null($dataReport)){
                            foreach ($dataReport as $index => $objectItem) {

                                $rowClass = ($index % 2 == 0) ? 'zebra-striped-odd' : 'zebra-striped-even'; 
                                
                                $html.= '<tr class="' . $rowClass . '"   style="width: 100%">';
                                    $html.= '<td style="width:5%">';
                                        $html.= '<span class="text-12">'. $objectItem->getId(). '</span>';
                                    $html.= '</td>';

                                    $html.= '<td style="width:55%;text-align:left;">';
                                        $html.= '<span class="text-12">'. mb_strtoupper($objectItem->getPublicAgency()->getName()). '</span><br>'; 
                                        $html.= '<span class="text-10"><em>Fornecedor: '.mb_strtoupper($objectItem->getPublicAgency()->getName()).'</em></span><br>';    
                                        $html.= '<span class="text-10"><em>CNPJ: '.mb_strtoupper(formatCpfCnpj($objectItem->getPublicAgency()->getCnpj())).'</em></span>';                                
                                    $html.= '</td>';

                                    $html.= '<td style="width:20%;text-align:center;">';
                                        $html.= '<span class="text-12 '.getTextColorByStatusRequest($objectItem->getStatus()).'">'.getStatusRequest($objectItem->getStatus()).'</span>';
                                    $html.= '</td>';

                                    $html.= '<td style="width:20%;text-align:center;">';
                                        $html.= '<span class="text-12">'.convertDateSQLtoDateBR($objectItem->getCreatedAt()).'</span>';
                                    $html.= '</td>';                         
                                $html.='</tr>';
                            }
                        } else {
                            $html.= '<tr><td colspan="7" style="height: 90px; width: 100%"><span class="text-12">Não constam registros para a pesquisa realizada.</span></td></tr>';
                        }
                        $html.= '</tbody>';
                    $html.= '</table>';
                $html.= '</section>';
            }else{
                $html.= '<section>';
                if(!is_null($dataReport)){
                    foreach ($dataReport as $index => $objectItem) {
                        $rowClass = ($index % 2 == 0) ? 'zebra-striped-odd' : 'zebra-striped-even'; 
                        $html.= '<table class="report" style="width: 100%;">';
                            $html.= '<thead>';
                                $html.= '<tr>';
                                    $html.= '<th style="width:5%">CÓD.</th>';
                                    $html.= '<th style="width:55%">ÓRGÃO PUBLICO</th>';
                                    $html.= '<th style="width:20%">STATUS</th>';
                                    $html.= '<th style="width:20% border-right: 0px !important;">DATA SOLICITAÇÃO</th>';
                                $html.= '</tr>';
                            $html.= '</thead>';
                            $html.= '<tbody>';
                                $html.= '<tr class="' . $rowClass . '"   style="width: 100%">';
                                    $html.= '<td style="width:5%">';
                                        $html.= '<span class="text-12">'. $objectItem->getId(). '</span>';
                                    $html.= '</td>';

                                    $html.= '<td style="width:55%;text-align:left;">';
                                        $html.= '<span class="text-12">'. mb_strtoupper($objectItem->getPublicAgency()->getName()). '</span><br>';   
                                        $html.= '<span class="text-10"><em>CNPJ: '.mb_strtoupper(formatCpfCnpj($objectItem->getPublicAgency()->getCnpj())).'</em></span>';                                
                                    $html.= '</td>';

                                    $html.= '<td style="width:20%;text-align:center;">';
                                        $html.= '<span class="text-12 '.getTextColorByStatusRequest($objectItem->getStatus()).'">'.getStatusRequest($objectItem->getStatus()).'</span>';
                                    $html.= '</td>';

                                    $html.= '<td style="width:20%;text-align:center;">';
                                        $html.= '<span class="text-12">'.convertDateSQLtoDateBR($objectItem->getCreatedAt()).'</span>';
                                    $html.= '</td>';

                                $html.= '</tr>';
                            $html.= '</tbody>';
                        $html.= '</table>';
                        $html.= '<table class="report report-sub" style="width: 100%; margin-bottom:30px">';
                            $html.= '<thead>';
                                $html.= '<tr>';
                                    $html.= '<th style="width:5%">CÓD.</th>';
                                    $html.= '<th style="width:65%">ITEM</th>';
                                    $html.= '<th style="width:30%;border-right: 0px !important;">QUANTIDADE</th>';
                                $html.= '</tr>';
                            $html.= '</thead>';
                        $html.= '<tbody>';
                            
                            foreach($objectItem->getItemsIntention() as $itemIntention){
                                $rowSubClass = ($index % 2 == 0) ? 'zebra-striped-odd' : 'zebra-striped-even'; 
                          
                                $html.= '<tr class="' . $rowSubClass . '"   style="width: 100%">';
                                    $html.= '<td style="width:5%">';
                                        $html.= '<span class="text-12">'.$itemIntention->getItemIntentionRegisterPrice()->getItem()->getId(). '</span>';
                                    $html.= '</td>';

                                    $html.= '<td style="width:65%;text-align:left;">';
                                        $html.= '<span class="text-12">'. mb_strtoupper($itemIntention->getItemIntentionRegisterPrice()->getItem()->getName()). '</span><br>';                             
                                    $html.= '</td>';

                                    $html.= '<td style="width:30%;text-align:center;">';
                                        $html.= '<span class="text-12">'.$itemIntention->getQuantity().'</span>';
                                    $html.= '</td>';
 
                                $html.= '</tr>';
                            }
                        
                        $html.= '</tbody>';
                        $html.= '</table>';    
                            
                    }
                }else{
                    $html.= '<tr><td colspan="7" style="height: 90px; width: 100%"><span class="text-12">Não constam registros para a pesquisa realizada.</span></td></tr>';
                }    
                $html.= '</section>'; 
            }
           

            return $html;
        }else{

            fputcsv($this->outputCSV,
                array(
                    'CÓD.',
                    'NÚMERO ARP', 
                    'ARP',
                    'ÓRGÃO PUBLICO',
                    'CNPJ',
                    'TIPO',
                    'STATUS',
                    'DATA SOLICITAÇÃO',
                    'DATA LIMITE EMP.',
                    'VALOR TOTAL',	
                ), 
            ';');
         
            if(!is_null($dataReport)){ 
                foreach ($dataReport as $index => $objectItem) {

                    $line = [
                        $objectItem->getId(),
                        $intentionRegisterPrice->getNumber(),
                        $intentionRegisterPrice->getName(),
                        mb_strtoupper($objectItem->getPublicAgency()->getName()),
                        mb_strtoupper(formatCpfCnpj($objectItem->getPublicAgency()->getCnpj())),
                       
                        getStatusRequest($objectItem->getStatus()),
                        convertDateSQLtoDateBR($objectItem->getCreatedAt()),
                    ];
                        
                    fputcsv($this->outputCSV, $line, ';');
                }
            }
        }
    }
}
