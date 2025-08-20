<?php
__loadREL("ReportCtrl");

class RelRequest extends ReportCtrl {
    
    protected $_format;

    public function __construct($format = \Report::FORMAT_PDF) {
        $this->_local = 'RelRequest';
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
        __loadCMS("RequestCtrl");
        __loadCMS("GenericCtrl");

        $requestCtrl = new RequestCtrl();

        $orderByOptions = [
            'public_agency' => 'pu.name ASC',
            'created_at' => 'r.createdAt ASC',
        ];
        
        $orderBy = $orderByOptions[filter_input(INPUT_POST, 'orderBy')] ?? 'pu.name ASC';

        if(!empty(filter_input(INPUT_POST, 'priceAgreementId'))){
            $priceAgreementCtrl = new GenericCtrl('PriceAgreement');
            $priceAgreement = $priceAgreementCtrl->getObject(filter_input(INPUT_POST, 'priceAgreementId'));
            $priceAgreementId = $priceAgreement->getId();
        }else{
            $priceAgreementId = null;
        }

        if(!empty(filter_input(INPUT_POST, 'publicAgencyId'))){
            $publicAgencyCtrl = new GenericCtrl('PublicAgency');
            $publicAgency = $publicAgencyCtrl->getObject(filter_input(INPUT_POST, 'publicAgencyId'));
            $publicAgencyId = $publicAgency->getId();
        }else{
            if($this->session->level == Entity\User::LEVEL_PUBLIC_AGENCY) {
                $publicAgencyCtrl = new GenericCtrl('PublicAgency');
                $publicAgencyId = $this->session->person->representedAgent->id;
                $publicAgency = $publicAgencyCtrl->getObject($publicAgencyId);

                $orderBy = $orderByOptions['created_at'];
            } else {
                $publicAgencyId = null;
            }
        }  

        if (!empty(filter_input(INPUT_POST, 'type'))) { 
            $typeRequest = convertDateBRtoDateSQL(filter_input(INPUT_POST, 'type'));
        }else{
            $typeRequest = null;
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

  
        $dataReport = $requestCtrl->getRequestsByPriceAgreement($priceAgreementId, $publicAgencyId, $status,  $dtInit, $dtEnd, $orderBy);
       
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
                        if($priceAgreementId != null){
                            $html.= '<strong>ARP: </strong>'. mb_strtoupper($priceAgreement->getName()).'<br>';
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
                                $html.= '<th style="width:35%">ÓRGÃO PUBLICO</th>';
                                $html.= '<th style="width:12%">TIPO</th>';
                                $html.= '<th style="width:12%">STATUS</th>';
                                $html.= '<th style="width:12%">DATA SOLICITAÇÃO</th>';
                                $html.= '<th style="width:12%">DATA LIMITE EMP.</th>';
                                $html.= '<th style="width:12%;border-right: 0px !important;">VALOR TOTAL</th>';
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

                                    $html.= '<td style="width:35%;text-align:left;">';
                                        $html.= '<span class="text-12">'. mb_strtoupper($objectItem->getPublicAgency()->getName()). '</span><br>';    
                                        $html.= '<span class="text-10"><em>CNPJ: '.mb_strtoupper(formatCpfCnpj($objectItem->getPublicAgency()->getCnpj())).'</em></span>';                                
                                    $html.= '</td>';

                                    $html.= '<td style="width:12%;text-align:center;">';
                                        $html.= '<span class="text-12 ">'.getTypeRequest($objectItem->getType()).'</span>';
                                    $html.= '</td>';

                                    $html.= '<td style="width:12%;text-align:center;">';
                                        $html.= '<span class="text-12 '.getTextColorByStatusRequest($objectItem->getStatus()).'">'.getStatusRequest($objectItem->getStatus()).'</span>';
                                    $html.= '</td>';

                                    $html.= '<td style="width:12%;text-align:center;">';
                                        $html.= '<span class="text-12">'.convertDateSQLtoDateBR($objectItem->getCreatedAt()).'</span>';
                                    $html.= '</td>';

                                    $html.= '<td style="width:12%;text-align:center; ">';
                                        $html.= '<span class="text-12">'.convertDateSQLtoDateBR($objectItem->getDeadline()).'</span>';
                                    $html.= '</td>';

                                    $html.= '<td style="width:12%;text-align:center; ">';
                                        $html.= '<span class="text-12">R$ '.formatMoney($objectItem->getAmount()).'</span>';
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
                                    $html.= '<th style="width:35%">ÓRGÃO PUBLICO</th>';
                                    $html.= '<th style="width:12%">TIPO</th>';
                                    $html.= '<th style="width:12%">STATUS</th>';
                                    $html.= '<th style="width:12%">DATA SOLICITAÇÃO</th>';
                                    $html.= '<th style="width:12%">DATA LIMITE EMP.</th>';
                                    $html.= '<th style="width:12%;border-right: 0px !important;">VALOR TOTAL</th>';
                                $html.= '</tr>';
                            $html.= '</thead>';
                            $html.= '<tbody>';
                                $html.= '<tr class="' . $rowClass . '"   style="width: 100%">';
                                    $html.= '<td style="width:5%">';
                                        $html.= '<span class="text-12">'. $objectItem->getId(). '</span>';
                                    $html.= '</td>';

                                    $html.= '<td style="width:35%;text-align:left;">';
                                        $html.= '<span class="text-12">'. mb_strtoupper($objectItem->getPublicAgency()->getName()). '</span><br>'; 
                                        $html.= '<span class="text-10"><em>CNPJ: '.mb_strtoupper(formatCpfCnpj($objectItem->getPublicAgency()->getCnpj())).'</em></span>';                                
                                    $html.= '</td>';

                                    $html.= '<td style="width:12%;text-align:center;">';
                                        $html.= '<span class="text-12">'.getTypeRequest($objectItem->getType()).'</span>';
                                    $html.= '</td>';

                                    $html.= '<td style="width:12%;text-align:center;">';
                                        $html.= '<span class="text-12 '.getTextColorByStatusRequest($objectItem->getStatus()).'">'.getStatusRequest($objectItem->getStatus()).'</span>';
                                    $html.= '</td>';

                                    $html.= '<td style="width:12%;text-align:center;">';
                                        $html.= '<span class="text-12">'.convertDateSQLtoDateBR($objectItem->getCreatedAt()).'</span>';
                                    $html.= '</td>';

                                    $html.= '<td style="width:12%;text-align:center; ">';
                                        $html.= '<span class="text-12">'.convertDateSQLtoDateBR($objectItem->getDeadline()).'</span>';
                                    $html.= '</td>';

                                    $html.= '<td style="width:12%;text-align:center; ">';
                                        $html.= '<span class="text-12">R$ '.formatMoney($objectItem->getAmount()).'</span>';
                                    $html.= '</td>';     
                                $html.= '</tr>';
                            $html.= '</tbody>';
                        $html.= '</table>';
                        $html.= '<table class="report report-sub" style="width: 100%; margin-bottom:30px">';
                            $html.= '<thead>';
                                $html.= '<tr>';
                                    $html.= '<th style="width:5%">CÓD.</th>';
                                    $html.= '<th style="width:47%">ITEM</th>';
                                    $html.= '<th style="width:12%">DATA EMP.</th>';
                                    $html.= '<th style="width:12%">STATUS</th>';
                                    $html.= '<th style="width:12%">QUANTIDADE</th>';
                                    $html.= '<th style="width:12%;border-right: 0px !important;">VALOR TOTAL</th>';
                                $html.= '</tr>';
                            $html.= '</thead>';
                        $html.= '<tbody>';
                            
                            foreach($objectItem->getItemsRequest() as $item){
                                $rowSubClass = ($index % 2 == 0) ? 'zebra-striped-odd' : 'zebra-striped-even'; 
                                $dtCommittedIn = (!empty($item->getCommittedIn())) ? convertDateSQLtoDateBR($item->getCommittedIn()) : '-';
                                $html.= '<tr class="' . $rowSubClass . '"   style="width: 100%">';
                                    $html.= '<td style="width:5%">';
                                        $html.= '<span class="text-12">'. $item->getId(). '</span>';
                                    $html.= '</td>';

                                    $html.= '<td style="width:47%;text-align:left;">';
                                        $html.= '<span class="text-12">'. mb_strtoupper($item->getItem()->getName()). '</span><br>';                             
                                    $html.= '</td>';

                                    $html.= '<td style="width:12%;text-align:center;">';
                                        $html.= '<span class="text-12">'.  $dtCommittedIn .'</span>';
                                    $html.= '</td>';

                                    $html.= '<td style="width:12%;text-align:center;">';
                                        $html.= '<span class="text-12 '.getTextColorByStatusRequest($item->getStatus()).' ">'.getStatusRequest($item->getStatus()).'</span>';
                                    $html.= '</td>';

                                    $html.= '<td style="width:12%;text-align:center;">';
                                        $html.= '<span class="text-12">'.$item->getQuantity().'</span>';
                                    $html.= '</td>';

                                    $html.= '<td style="width:12%;text-align:center;">';
                                        $html.= '<span class="text-12">R$ '.formatMoney($item->getQuantity() * $item->getItemPriceAgreement()->getCurrentAmount()).'</span>';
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
                        $priceAgreement->getNumber(),
                        $priceAgreement->getName(),
                        mb_strtoupper($objectItem->getPublicAgency()->getName()),
                        mb_strtoupper(formatCpfCnpj($objectItem->getPublicAgency()->getCnpj())),
                        getTypeRequest($objectItem->getType()),
                        getStatusRequest($objectItem->getStatus()),
                        convertDateSQLtoDateBR($objectItem->getCreatedAt()),
                        convertDateSQLtoDateBR($objectItem->getDeadline()),
                        formatMoney($objectItem->getAmount())
                    ];
                        
                    fputcsv($this->outputCSV, $line, ';');
                }
            }
        }
    }
}
