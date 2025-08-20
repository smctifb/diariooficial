<?php
__loadREL("ReportCtrl");

class RelCommission extends ReportCtrl {
    
    protected $_format;

    public function __construct($format = \Report::FORMAT_PDF) {
        $this->_local = 'RelCommission';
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
            'cod_item' => 'ipa.id ASC',
            'name_item' => 'i.name ASC',
            'name_supplier' => 's.name ASC',
        ];
        
        $orderBy = $orderByOptions[filter_input(INPUT_POST, 'orderBy')] ?? 'ipa.id DESC';
        $priceAgreementIds = filter_input(INPUT_POST, 'priceAgreementId', FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);

        if (!empty($priceAgreementIds)) {
            $priceAgreementCtrl = new GenericCtrl('PriceAgreement');
            for ($i = 0; $i < count($priceAgreementIds); $i++) {
                $priceAgreement =  $priceAgreementCtrl->getObject($priceAgreementIds[$i]);
                $priceAgreements[] = $priceAgreement;
                $priceAgreementId[] = $priceAgreement->getId();
            }
        }else{
            $priceAgreementId = null;
        }

        if(!empty(filter_input(INPUT_POST, 'itemPriceAgreementId'))){
            $itemPriceAgreementCtrl = new GenericCtrl('ItemPriceAgreement');
            $itemPriceAgreement = $itemPriceAgreementCtrl->getObject(filter_input(INPUT_POST, 'itemPriceAgreementId'));
            $itemPriceAgreementId = $itemPriceAgreement->getId();
        }else{
            $itemPriceAgreementId = null;
        }  
       
        if(!empty(filter_input(INPUT_POST, 'publicAgencyId'))){
            $publicAgencyCtrl = new GenericCtrl('PublicAgency');
            $publicAgency = $publicAgencyCtrl->getObject(filter_input(INPUT_POST, 'publicAgencyId'));
            $publicAgencyId = $publicAgency->getId();
        }else{
            $publicAgencyId = null;
        }
        
        if (!empty(filter_input(INPUT_POST, 'dtCommitted_INI'))) { 
            $dtInit = convertDateBRtoDateSQL(filter_input(INPUT_POST, 'dtCommitted_INI'));
        }else{
            $dtInit = null;
        }

        if (!empty(filter_input(INPUT_POST, 'dtCommitted_END'))) {
            $dtEnd = convertDateBRtoDateSQL(filter_input(INPUT_POST, 'dtCommitted_END'));
        }else{
            $dtEnd = null;
        }

        $dataReport = $requestCtrl->getItemRequestCommittedByPublicAgency($priceAgreementId, $dtInit, $dtEnd, $itemPriceAgreementId, $publicAgencyId);
       
        if($this->_format == \Report::FORMAT_PDF){
            $html= '<section>';
            $html.= '<div style="width:100%; padding: 0px 0px 12px 0px">';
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
                            foreach ($priceAgreements as $priceAgreement) {
                                $html.= '<strong>ARP: </strong>'. mb_strtoupper($priceAgreement->getName()).'<br>';
                            }
                        }
                        if($itemPriceAgreementId != null){ 
                            $html.= '<strong>ITEM: </strong>'. mb_strtoupper($itemPriceAgreement->getItem()->getName()).'<br>';
                        }

                        if($dtInit != null && $dtEnd != null){
                            $html.= '<strong>PERÍODO: </strong>'.convertDateSQLtoDateBR($dtInit).' a '.convertDateSQLtoDateBR($dtEnd).'<br>';
                        }

                    $html.= '</p>';    
                $html.= '</div>';
            $html.= '</div>';
            $html.= '</section>';
            
            $html.= '<section>';
                $html.= '<table class="report" style="width: 100%">';
                    $html.= '<thead>';
                        $html.= '<tr>';
                            $html.= '<th style="width:34%">ÓRGÃO PÚBLICO</th>';
                            $html.= '<th style="width:15%">VALOR DO EMPENHO</th>';
                            $html.= '<th style="width:15%">TAXA FORNECEDOR</th>';
                            $html.= '<th style="width:12%">IMPOSTO</th>';
                            $html.= '<th style="width:12%">VAL. CONSÓRCIO</th>';
                            $html.= '<th style="width:12%;border-right: 0px !important;">VAL. SIGARP</th>';
                        $html.= '</tr>';
                    $html.= '</thead>';
                    $html.= '<tbody>';
                    if(!is_null($dataReport)){
                        $totalCommitted = 0;
                        $totalTaxSupplier = 0;
                        $totalTax = 0;
                        $totalConsortium = 0;
                        $totalSIGARP = 0;

                        foreach ($dataReport as $index => $objectItem) {
                            //echo $objectItem['publicAgencyName'].' - '.$objectItem['totalQuantity'].' - '.$objectItem['totalAmount'].' - '.$objectItem['totalCommission'].'<br>';
                        
                            $rowClass = ($index % 2 == 0) ? 'zebra-striped-odd' : 'zebra-striped-even'; 
                            $valTax = ($objectItem['totalCommission']*($priceAgreement->getTaxRate()/100));
                            $valFree = $objectItem['totalCommission'] - $valTax;
                            $valSIGARP = $valFree*($priceAgreement->getSplit()/100);
                            $valConsortium = $valFree - $valSIGARP;

                            $totalCommitted += $objectItem['totalAmount'];
                            $totalTaxSupplier += $objectItem['totalCommission'];
                            $totalTax += $valTax;
                            $totalConsortium += $valConsortium;
                            $totalSIGARP += $valSIGARP;


                            $html.= '<tr class="' . $rowClass . '"   style="width: 100%">';
                            
                                $html.= '<td style="width:34%;text-align:left;">';
                                    $html.= '<span class="text-12">'. mb_strtoupper($objectItem['publicAgencyName']). '</span><br>'; 
                                    $html.= '<span class="text-10"><em>CNPJ: '.mb_strtoupper(formatCpfCnpj($objectItem['publicAgencyCnpj'])).'</em></span><br>'; 
                                    $html.= '<span class="text-10"><em>'.mb_strtoupper($objectItem['cityName'].' - '.$objectItem['cityUf']).'</em></span>';                                    
                                $html.= '</td>';

                                $html.= '<td style="width:15%;text-align:center;">';
                                    $html.= '<span class="text-12">R$ '.formatMoney($objectItem['totalAmount']).'</span><br>';
                                $html.= '</td>';
                                
                                $html.= '<td style="width:15%;text-align:center;">';
                                    $html.= '<span class="text-12 text-blue">R$ '.formatMoney($objectItem['totalCommission']).'</span><br>';
                                    $html.= '<span class="text-10"><em>Percentual:'.(($objectItem['totalCommission']/$objectItem['totalAmount'])*100).'%</em></span>';   
                                $html.= '</td>';

                                $html.= '<td style="width:12%;text-align:center;">';
                                    $html.= '<span class="text-12 text-red">R$ '.formatMoney($valTax).'</span><br>';
                                    $html.= '<span class="text-10"><em>Alíquota:'.$priceAgreement->getTaxRate().'%</em></span>';   
                                $html.= '</td>';

                                $html.= '<td style="width:12%;text-align:center;">';
                                    $html.= '<span class="text-12 text-green">R$ '.formatMoney($valSIGARP).'</span><br>';
                                    $html.= '<span class="text-10"><em>Percentual:'.(100 - $priceAgreement->getSplit()).'%</em></span>';   
                                $html.= '</td>';

                                $html.= '<td style="width:12%;text-align:center;">';
                                    $html.= '<span class="text-12 text-green">R$ '.formatMoney($valConsortium).'</span><br>';
                                    $html.= '<span class="text-10"><em>Percentual:'.($priceAgreement->getSplit()).'%</em></span>';   
                                $html.= '</td>';

                            $html.= '</tr>';
                        }

                        $html.= '<tr class="row-total">';
                            
                            $html.= '<td style="width:34%;text-align:center;font-weight:bold;">';
                                $html.= '<span class="text-12">TOTAL</span><br>';                      
                            $html.= '</td>';

                            $html.= '<td style="width:15%;text-align:center;font-weight:bold;">';
                                $html.= '<span class="text-12">R$ '.formatMoney($totalCommitted).'</span><br>';
                            $html.= '</td>';
                            
                            $html.= '<td style="width:15%;text-align:center;font-weight:bold;">';
                                $html.= '<span class="text-12 text-blue">R$ '.formatMoney($totalTaxSupplier).'</span><br>';
                            $html.= '</td>';

                            $html.= '<td style="width:12%;text-align:center;font-weight:bold;">';
                                $html.= '<span class="text-12 text-red">R$ '.formatMoney($totalTax).'</span><br>'; 
                            $html.= '</td>';

                            $html.= '<td style="width:12%;text-align:center;font-weight:bold;">';
                                $html.= '<span class="text-12 text-green">R$ '.formatMoney($totalConsortium).'</span><br>';   
                            $html.= '</td>';

                            $html.= '<td style="width:12%;text-align:center;font-weight:bold;">';
                                $html.= '<span class="text-12 text-green">R$ '.formatMoney($totalSIGARP).'</span><br>';   
                            $html.= '</td>';

                        $html.= '</tr>';
                    } else {
                        $html.= '<tr><td colspan="6" style="height: 90px; width: 100%"><span class="text-12">Não constam registros para a pesquisa realizada.</span></td></tr>';
                    }
                    $html.= '</tbody>';
                $html.= '</table>';
            $html.= '</section>';

            return $html;
        }else{

            fputcsv($this->outputCSV,
                array(
                    'ÓRGÃO PÚBLICO.',
                    'CNPJ',
                    'CIDADE',
                    'UF',
                    'VALOR DO EMPENHO',
                    
                    'TAXA FORNECEDOR',
                    'IMPOSTO',
                    'VALOR CONSÓRCIO',
                    'VALOR SIGARP',	
                ), 
            ';');
         
            if(!is_null($dataReport)){
                $totalCommitted = 0;
                $totalTaxSupplier = 0;
                $totalTax = 0;
                $totalConsortium = 0;
                $totalSIGARP = 0;

                foreach ($dataReport as $index => $objectItem) {
                    $valTax = ($objectItem['totalCommission']*($priceAgreement->getTaxRate()/100));
                    $valFree = $objectItem['totalCommission'] - $valTax;
                    $valSIGARP = $valFree*($priceAgreement->getSplit()/100);
                    $valConsortium = $valFree - $valSIGARP;

                    $totalCommitted += $objectItem['totalAmount'];
                    $totalTaxSupplier += $objectItem['totalCommission'];
                    $totalTax += $valTax;
                    $totalConsortium += $valConsortium;
                    $totalSIGARP += $valSIGARP;

                    $line = [
                        mb_strtoupper($objectItem['publicAgencyName']),
                        mb_strtoupper(formatCpfCnpj($objectItem['publicAgencyCnpj'])),
                        mb_strtoupper($objectItem['cityName']),
                        mb_strtoupper($objectItem['cityUf']),
                        formatMoney($objectItem['totalAmount']),

                        formatMoney($objectItem['totalCommission']),
                        formatMoney($valTax),
                        formatMoney($valSIGARP),
                        formatMoney($valConsortium)
                    ];
                        
                    fputcsv($this->outputCSV, $line, ';');
                }
            }
        }
    }
}
