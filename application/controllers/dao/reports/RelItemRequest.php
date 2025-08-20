<?php
__loadREL("ReportCtrl");

class RelItemRequest extends ReportCtrl {
    
    protected $_format;

    public function __construct($format = \Report::FORMAT_PDF) {
        $this->_local = 'RelItemRequest';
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

        if(!empty(filter_input(INPUT_POST, 'priceAgreementId'))){
            $priceAgreementCtrl = new GenericCtrl('PriceAgreement');
            $priceAgreement = $priceAgreementCtrl->getObject(filter_input(INPUT_POST, 'priceAgreementId'));
            $priceAgreementId = $priceAgreement->getId();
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
        
        if($this->session->level == Entity\User::LEVEL_SUPPLIER){
            $supplierId = $this->session->representedAgentId;
        }else{
            if(!empty(filter_input(INPUT_POST, 'supplierId'))){
                $supplierCtrl = new GenericCtrl('Supplier');
                $supplier = $supplierCtrl->getObject(filter_input(INPUT_POST, 'supplierId'));
                $supplierId = $supplier->getId();
            }else{
                $supplierId = null;
            }
        }

        $dataReport = $requestCtrl->generateReportItemRequest($priceAgreementId, $itemPriceAgreementId, $supplierId, $orderBy);
       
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
                        if($itemPriceAgreementId != null){ 
                            $html.= '<strong>ITEM: </strong>'. mb_strtoupper($itemPriceAgreement->getItem()->getName()).'<br>';
                        }
                    $html.= '</p>';    
                $html.= '</div>';
            $html.= '</div>';
            $html.= '</section>';

            if(count($dataReport) > 0){
                foreach ($dataReport as $index => $objectItem) {

                    $itemPriceAgreement = $objectItem['itemPriceAgreementObject'];
                    $totalItemRequests = $objectItem['totalItemRequests'];
                    $totalCommitted = $objectItem['totalCommitted'];
                    $totalConfirmed = $objectItem['totalConfirmed'];
                    $totalPending = $objectItem['totalPending'];
                    $totalFinished = $objectItem['totalFinished'];

                    $initialQuantity = (int) $itemPriceAgreement->getInitialQuantity();
                    $currentQuantityAccession = (int) $itemPriceAgreement->getCurrentQuantityAccession();
                    $ratioRide = (int) $itemPriceAgreement->getPriceAgreement()->getRatioRide();
                    $currentQuantityRide = (int) $itemPriceAgreement->getCurrentQuantityRide();

                    $remainingQuantityAccession = $initialQuantity - $currentQuantityAccession;
                    $rideQuantity = $initialQuantity * ($ratioRide / 100);
                    $remainingRideQuantity = $rideQuantity - $currentQuantityRide;

                    $html.= '<section>';
                        $html.= '<table class="report" style="width: 100%">';
                            $html.= '<thead>';
                                $html.= '<tr>';
                                    $html.= '<th style="width:5%">CÓD.</th>';
                                    $html.= '<th style="width:95%; border-right: 0px !important">ITEM</th>';
                                $html.= '</tr>';
                            $html.= '</thead>';
                            $html.= '<tbody>';
                            $html.= '<tr class="zebra-striped-even"   style="width: 100%">';
                                $html.= '<td style="width:5%; height:65px">';
                                    $html.= '<span class="text-12">'. $itemPriceAgreement->getId(). '</span>';
                                $html.= '</td>';
                                $html.= '<td style="width:95%;text-align:left;">';
                                    $html.= '<span class="text-12">'. mb_strtoupper($itemPriceAgreement->getItem()->getName()). '</span><br>'; 
                                    $html.= '<span class="text-10"><em>Fornecedor: '.mb_strtoupper($itemPriceAgreement->getSupplier()->getName()).'</em></span><br>';    
                                    $html.= '<span class="text-10"><em>CNPJ: '.mb_strtoupper(formatCpfCnpj($itemPriceAgreement->getSupplier()->getCnpj())).'</em></span>';                                
                                $html.= '</td>';
                            $html.='</tr>';

                            $html.= '</tbody>';
                        $html.= '</table>';
                    $html.= '</section>';
            
                    $html.= '<section>';
                        $html.= '<table class="report report-sub" style="width: 100%;">';
                            $html.= '<thead>';
                                $html.= '<tr>';
                                    $html.= '<th style="width:12.5%;">INICIAL ADESÃO</th>';
                                    $html.= '<th style="width:12.5%;">DISPONÍVEL ADESÃO</th>';
                                    $html.= '<th style="width:12.5%;">INICIAL CARONA</th>';
                                    $html.= '<th style="width:12.5%;">DISPONÍVEL CARONA</th>';
                                    $html.= '<th style="width:12.5%;">PENDENTE</th>';
                                    $html.= '<th style="width:12.5%;">CONFIRMADO</th>';
                                    $html.= '<th style="width:12.5%;">EMPENHADO</th>';
                                    $html.= '<th style="width:12.5%; border-right: 0px !important;">CONCLUÍDO</th>';
                                $html.= '</tr>';
                            $html.= '</thead>';
                            $html.= '<tbody>';
                            
                          

                            $rowClass = ($index % 2 == 0) ? 'zebra-striped-odd' : 'zebra-striped-even'; 
                            if($itemPriceAgreement instanceof Entity\ItemPriceAgreement) {
                             

                                $html.= '<tr class="' . $rowClass . '"   style="width: 100%">';
                               
                                    $html .= '<td style="width:10%;text-align:center; height:40px">';
                                        $html .= '<span class="text-12">' . $initialQuantity . '</span>';
                                    $html .= '</td>';
                                    
                                    $html .= '<td style="width:10%;text-align:center;">';
                                        $html .= '<span class="text-12">' . $remainingQuantityAccession . '</span>';
                                    $html .= '</td>';
                                    
                                    $html .= '<td style="width:10%;text-align:center;">';
                                        $html .= '<span class="text-12">' . $rideQuantity . '</span>';
                                    $html .= '</td>';
                                    
                                    $html .= '<td style="width:10%;text-align:center;">';
                                        $html .= '<span class="text-12">' . $remainingRideQuantity . '</span>';
                                    $html .= '</td>';

                                    $html.= '<td style="width:10%;text-align:center; ">';
                                        $html.= '<span class="text-12">'.$totalPending .'</span>';
                                    $html.= '</td>';

                                    $html.= '<td style="width:10%;text-align:center; ">';
                                        $html.= '<span class="text-12">'.$totalConfirmed.'</span>';
                                    $html.= '</td>';

                                    $html.= '<td style="width:10%;text-align:center; ">';
                                        $html.= '<span class="text-12">'.$totalCommitted.'</span>';
                                    $html.= '</td>';

                                    $html.= '<td style="width:10%;text-align:center; ">';
                                        $html.= '<span class="text-12">'.$totalFinished.'</span>';
                                    $html.= '</td>';

                                $html.= '</tr>';
                            }
                            $html.= '</tbody>';
                        $html.= '</table>';
                    $html.= '</section>';

                    $html.= "<br>";
                }   
            } else {
                $html.= '<tr><td colspan="5" style="height: 90px; width: 100%"><span class="text-12">Não constam registros para a pesquisa realizada.</span></td></tr>';
            }         
            if(count($dataReport) > 0){
                $html.= '<section>';
                    $html.= '<table class="report-total" style="width: 100%">';
                        $html.= '<tbody>';
                            $html.= '<tr>';
                                $html.= '<td style="background-color: #ffffff; border-top: 5px solid #18485d; font-weight:600;"><span class="text-gray text-12">Período de vigência: <strong>'.$itemPriceAgreement->getPriceAgreement()->getDateInit()->format('d/m/Y') . ' a ' . $itemPriceAgreement->getPriceAgreement()->getDateEnd()->format('d/m/Y').'</strong></span></td>';
                            $html.= '</tr>';
                        $html.= '</tbody>';
                    $html.= '</table>';
                $html.= '</section>';
            }

            return $html;
        }else{

            fputcsv($this->outputCSV,
                array(
                    'CÓD.',
                    'NÚMERO ARP', 
                    'ARP',
                    'ITEM',
                    'FORNECEDOR',
                    'CNPJ',
                    'QUANT. INICIAL',
                    'QUANT. RESTANTE (ADESÃO)',
                    'QUANT. RIDE',
                    'QUANT. RESTANTE (RIDE)',
                    'QUANT. SOLICITADO',
                    'QUANT. PENDENTE',
                    'QUANT. CONFIRMADO',
                    'QUANT. EMPENHADO',
                    'QUANT. CONCLUÍDO',	
                ), 
            ';');
         
            if(count($dataReport) > 0){ 
                foreach ($dataReport as $index => $objectItem) {
                    $itemPriceAgreement = $objectItem['itemPriceAgreementObject'];
                    $totalItemRequests = $objectItem['totalItemRequests'];
                    $totalCommitted = $objectItem['totalCommitted'];
                    $totalConfirmed = $objectItem['totalConfirmed'];
                    $totalPending = $objectItem['totalPending'];
                    $totalFinished = $objectItem['totalFinished'];

                    // Cálculos extraídos
                    $initialQuantity = (int) $itemPriceAgreement->getInitialQuantity();
                    $currentQuantityAccession = (int) $itemPriceAgreement->getCurrentQuantityAccession();
                    $ratioRide = (int) $itemPriceAgreement->getPriceAgreement()->getRatioRide();
                    $currentQuantityRide = (int) $itemPriceAgreement->getCurrentQuantityRide();

                    $remainingQuantityAccession = $initialQuantity - $currentQuantityAccession;
                    $rideQuantity = $initialQuantity * ($ratioRide / 100);
                    $remainingRideQuantity = $rideQuantity - $currentQuantityRide;

                    $line = [
                        $itemPriceAgreement->getId(),
                        $priceAgreement->getNumber(),
                        $priceAgreement->getName(),
                        mb_strtoupper($itemPriceAgreement->getItem()->getName()),
                        mb_strtoupper($itemPriceAgreement->getSupplier()->getName()),
                        mb_strtoupper(formatCpfCnpj($itemPriceAgreement->getSupplier()->getCnpj())),
                        $initialQuantity,                     
                        $remainingQuantityAccession,         
                        $rideQuantity,                        
                        $remainingRideQuantity,               
                        $totalItemRequests,                   
                        $totalPending,                        
                        $totalConfirmed,                     
                        $totalCommitted,                      
                        $totalFinished,          
                    ];
                        
                    fputcsv($this->outputCSV, $line, ';');
                }
            }
        }
    }
}
