<?php
__loadREL("ReportCtrl");

class RelCommissionSupplier extends ReportCtrl {
    
    protected $_format;

    public function __construct($format = \Report::FORMAT_PDF) {
        $this->_local = 'RelCommissionSupplier';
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
        $supplierId = filter_input(INPUT_POST, 'supplierId');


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

        if($this->session->level == Entity\User::LEVEL_SUPPLIER){
            $supplierId = $this->session->representedAgentId;
        }else{
            if($supplierId){
                $supplierCtrl = new GenericCtrl('Supplier');
                $supplier = $supplierCtrl->getObject($supplierId);
            }else{
                $supplierId = null;
            }
        }

        if(!empty(filter_input(INPUT_POST, 'itemPriceAgreementId'))){
            $itemPriceAgreementCtrl = new GenericCtrl('ItemPriceAgreement');
            $itemPriceAgreement = $itemPriceAgreementCtrl->getObject(filter_input(INPUT_POST, 'itemPriceAgreementId'));
            $itemPriceAgreementId = $itemPriceAgreement->getId();
        }else{
            $itemPriceAgreementId = null;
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

        $dataReport = $requestCtrl->getItemRequestCommitted($priceAgreementId, $supplierId, $itemPriceAgreementId, $dtInit, $dtEnd);
       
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

                        if($supplierId != null){
                            $html.= '<strong>FORNECEDOR: </strong>'. mb_strtoupper($supplier->getName()).'<br>';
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
                            $html.= '<th style="width:5%">CÓD.</th>';
                            $html.= '<th style="width:25%">ITEM</th>';
                            $html.= '<th style="width:25%">ÓRGÃO PÚBLICO</th>';
                            $html.= '<th style="width:15%">DATA DO EMPENHO</th>';
                            $html.= '<th style="width:15%">VALOR DO EMPENHO</th>';
                            $html.= '<th style="width:15%;border-right: 0px !important;">TAXA DO FORNECEDOR</th>';
                        $html.= '</tr>';
                    $html.= '</thead>';
                    $html.= '<tbody>';
                    if(!is_null($dataReport)){
                        foreach ($dataReport as $index => $objectItem) {
                            if($objectItem instanceof Entity\ItemRequest) {
                                $rowClass = ($index % 2 == 0) ? 'zebra-striped-odd' : 'zebra-striped-even'; 
                                if($objectItem->getRequest()->getType() == Entity\Request::TYPE_RIDE){
                                    $taxSupplier = ($objectItem->getQuantity()*$objectItem->getItemPriceAgreement()->getCurrentAmount())*($objectItem->getItemPriceAgreement()->getPriceAgreement()->getCommissionRateRide()/100);
                                    $rateTaxSupplier = $objectItem->getItemPriceAgreement()->getPriceAgreement()->getCommissionRateRide();
                                }else{
                                    $taxSupplier = ($objectItem->getQuantity()*$objectItem->getItemPriceAgreement()->getCurrentAmount())*($objectItem->getItemPriceAgreement()->getPriceAgreement()->getCommissionRateAccess()/100);
                                    $rateTaxSupplier = $objectItem->getItemPriceAgreement()->getPriceAgreement()->getCommissionRateAccess();
                                }    

                                $html.= '<tr class="' . $rowClass . '"   style="width: 100%">';
                                    $html.= '<td style="width:5%">';
                                        $html.= '<span class="text-12">'. $objectItem->getId(). '</span>';
                                    $html.= '</td>';
                                    $html.= '<td style="width:25%;text-align:left;">';
                                        $html.= '<span class="text-12">'. mb_strtoupper($objectItem->getItemPriceAgreement()->getItem()->getName()). '</span><br>'; 
                                        $html.= '<span class="text-10"><em>Fornecedor: '.mb_strtoupper($objectItem->getItemPriceAgreement()->getSupplier()->getName()).'</em></span><br>';    
                                        $html.= '<span class="text-10"><em>CNPJ: '.mb_strtoupper(formatCpfCnpj($objectItem->getItemPriceAgreement()->getSupplier()->getCnpj())).'</em></span>';                                
                                    $html.= '</td>';
                               
                                    $html.= '<td style="width:25%;text-align:left; ">';
                                        $html.= '<span class="text-12">'. mb_strtoupper($objectItem->getRequest()->getPublicAgency()->getName()). '</span><br>';    
                                        $html.= '<span class="text-10"><em>CNPJ: '.mb_strtoupper(formatCpfCnpj($objectItem->getRequest()->getPublicAgency()->getCnpj())).'</em></span>';       
                                    $html.= '</td>';

                                    $html.= '<td style="width:12%;text-align:center; ">';
                                       $html.= '<span class="text-12">'.convertDateSQLtoDateBR($objectItem->getCommittedIn()).'</span>';
                                    $html.= '</td>';

                                    $html.= '<td style="width:12%;text-align:center; ">';
                                       $html.= '<span class="text-12">R$ '.formatMoney($objectItem->getQuantity()*$objectItem->getItemPriceAgreement()->getCurrentAmount()).'</span><br>';
                                       $html.= '<span class="text-10"><em>Quant. Itens: '.$objectItem->getQuantity().'</em></span>';
                                    $html.= '</td>';

                                    $html.= '<td style="width:12%;text-align:center; ">';
                                        $html.= '<span class="text-12">R$ '.formatMoney($taxSupplier).'</span><br>';
                                        $html.= '<span class="text-10"><em>Alíquota: '.$rateTaxSupplier.'%</em></span>';
                                    $html.= '</td>';

                                $html.= '</tr>';
                            }
                        }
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
                    'CÓD.',
                    'NÚMERO ARP', 
                    'ARP',
                    'ITEM',
                    'FORNECEDOR',
                    'CNPJ',
                    'ÓRGÃO PÚBLICO',
                    'CNPJ',
                    'DATA DO EMPENHO',
                    'VALOR DO EMPENHO',
                    'TAXA DO FORNECEDOR',
                ), 
            ';');
         
            if(count($dataReport) > 0){ 
                foreach ($dataReport as $index => $objectItem) {

                    if($objectItem->getRequest()->getType() == Entity\Request::TYPE_RIDE){
                        $taxSupplier = ($objectItem->getQuantity()*$objectItem->getItemPriceAgreement()->getCurrentAmount())*($objectItem->getItemPriceAgreement()->getPriceAgreement()->getCommissionRateRide()/100);
                        $rateTaxSupplier = $objectItem->getItemPriceAgreement()->getPriceAgreement()->getCommissionRateRide();
                    }else{
                        $taxSupplier = ($objectItem->getQuantity()*$objectItem->getItemPriceAgreement()->getCurrentAmount())*($objectItem->getItemPriceAgreement()->getPriceAgreement()->getCommissionRateAccess()/100);
                        $rateTaxSupplier = $objectItem->getItemPriceAgreement()->getPriceAgreement()->getCommissionRateAccess();
                    }    

                    $line = [
                        $objectItem->getId(),
                        $priceAgreement->getNumber(),
                        $priceAgreement->getName(),
                        mb_strtoupper($objectItem->getItemPriceAgreement()->getItem()->getName()),
                        mb_strtoupper($objectItem->getItemPriceAgreement()->getSupplier()->getName()),
                        mb_strtoupper(formatCpfCnpj($objectItem->getItemPriceAgreement()->getSupplier()->getCnpj())),
                        mb_strtoupper($objectItem->getRequest()->getPublicAgency()->getName()),
                        mb_strtoupper(formatCpfCnpj($objectItem->getRequest()->getPublicAgency()->getCnpj())),
                        convertDateSQLtoDateBR($objectItem->getCommittedIn()),
                        formatMoney($objectItem->getQuantity()*$objectItem->getItemPriceAgreement()->getCurrentAmount()),
                        formatMoney($taxSupplier)
                    ];
                        
                    fputcsv($this->outputCSV, $line, ';');
                }
            }
        }
    }
}
