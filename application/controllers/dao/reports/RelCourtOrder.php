<?php
__loadREL("ReportCtrl");

class RelCourtOrder extends ReportCtrl {
    
    protected $_format;

    public function __construct($format = \Report::FORMAT_PDF) {
        $this->_local = 'RelCourtOrder';
        $this->_format = $format;
        parent::__construct($this->_local, $this->_format);
    }
    


    public function createOutputData() {
        if($this->_format == \Report::FORMAT_PDF){
            $this->mpdf->WriteHTML($this->createPDF());
            parent::createOutputData();  
        } else {
            $this->createXLS();
        }
    }


    
    private function getData() {
        __loadCMS("GenericCtrl");
        __loadCMS("CMSFunctions");
        __loadCMS("RequestCtrl");
        __loadCMS("GenericCtrl");
        $genericCtrl = new GenericCtrl();
        $qb = $genericCtrl->manager->createQueryBuilder();
        $qb->select('co')->from("Entity\\CourtOrder", 'co');
        $qb->innerJoin("co.court", "c");
        if(!empty(filter_input(INPUT_POST, 'court'))){
            $qb->andWhere("c.id = " . filter_input(INPUT_POST, 'court'));
        }
        if(!empty(filter_input(INPUT_POST, 'nature'))){
            $qb->andWhere("co.nature = '" . filter_input(INPUT_POST, 'nature')."'");
        }
        if(!empty(filter_input(INPUT_POST, 'filingYear'))){
            $qb->andWhere("co.filingYear = '" . filter_input(INPUT_POST, 'filingYear')."'");
        }
        if(!empty(filter_input(INPUT_POST, 'status'))){
            $qb->andWhere("co.status = '" . filter_input(INPUT_POST, 'status')."'");
        }
        if(!empty(filter_input(INPUT_POST, 'preferentialPayment'))){
            $qb->andWhere("co.preferentialPayment = '" . filter_input(INPUT_POST, 'preferentialPayment')."'");
        }
        if (!empty(filter_input(INPUT_POST, 'chronologicalDate_INI'))) { 
            $qb->andWhere("co.chronologicalDate >= '" . convertDateBRtoDateSQL(filter_input(INPUT_POST, 'chronologicalDate_INI'))." 00:00:00'");
        }
        if (!empty(filter_input(INPUT_POST, 'chronologicalDate_END'))) { 
            $qb->andWhere("co.chronologicalDate <= '" . convertDateBRtoDateSQL(filter_input(INPUT_POST, 'chronologicalDate_END'))." 23:59:59'");
        }
        if (!empty(filter_input(INPUT_POST, 'paymentDate_INI'))) { 
            $qb->andWhere("co.paymentDate >= '" . convertDateBRtoDateSQL(filter_input(INPUT_POST, 'paymentDate_INI'))."'");
        }
        if (!empty(filter_input(INPUT_POST, 'paymentDate_END'))) { 
            $qb->andWhere("co.paymentDate <= '" . convertDateBRtoDateSQL(filter_input(INPUT_POST, 'paymentDate_END'))."'");
        }
        $qb->add("orderBy", filter_input(INPUT_POST, '_order'));
        $qr = $qb->getQuery();
        return $qr->getResult();
    }



    public function createPDF(){
        return $this->createtable(\Report::FORMAT_PDF);
    }



    public function createXLS(){
        header("Content-Disposition: attachment; filename=precatorios_".date("dmY").".xls");
        header("Content-Type: application/vnd.ms-excel;");
        header("Cache-Control: max-age=0");
        echo $str = mb_convert_encoding($this->createtable(\Report::FORMAT_XLS), "ISO-8859-1", "UTF-8");
    }
    


    public function createTable($format){
        __loadCMS("CorrectionIndexCtrl");
        $correctionIndexCtrl = new CorrectionIndexCtrl();
        $actualIndex = $correctionIndexCtrl->getCorrectionIndex(new DateTime('1 month ago'));
        $anos = [];
        $total = 0;
        $totalCorrected = 0;
        $totalPaied = 0;
        $totalA = 0;
        $totalC = 0;
        $totalNE = 0;
        $totalACorrected = 0;
        $totalCCorrected = 0;
        $totalNECorrected = 0;
        $totalAPaied = 0;
        $totalCPaied = 0;
        $totalNEPaied = 0;
        $hasCorrectedA = true;
        $hasCorrectedC = true;
        $hasCorrectedNE = true;
        $info = $this->getData();
        $html= '<section>';
            $html.= '<div style="width:100%; padding: 0px 0px 12px 0px">';
                    if($format == \Report::FORMAT_XLS){
                        $html.= '<div class="grid-user" style="text-align-center">';
                            $html.= '<table style="width: 100%; margin-top: 30px">';
                                $html.= '<tr>';
                                    $html.= '<td colspan="7" style="text-align: center">RELATÓRIO ANALÍTICO DE PRECATÓRIOS</td>';
                                $html.= '</tr>';
                                $html.= '<tr>';
                                    $html.= '<td colspan="7">Emitido para ' . strtoupper($this->session->name) . '</td>';
                                $html.= '</tr>';
                            $html.= '</table>';
                        $html.= '</div>';
                    } else {
                        $html.= '<div class="grid-user">';
                            $html.= '<p style="text-align-center"><strong>RELATÓRIO ANALÍTICO DE PRECATÓRIOS</strong></p><br>';
                            $html.= '<p><strong>EMITIDO PARA </strong></p>';
                            $html.= '<p style="font-size:3mm;">';
                                $html.= '<strong>'.strtoupper(getStringAccessLevel($this->session->level)).': </strong>'.strtoupper($this->session->name) . '<br>';
                            $html.= '</p>';
                        $html.= '</div>';
                    }
                
            $html.= '</div>';
        $html.= '</section>';
        $html.= '<section>';
            $html.= '<table class="report" style="width: 100%">';
                $html.= '<thead>';
                    $html.= '<tr>';
                        $html.= '<th style="width:35%; font-size: 13px !important">NOME</th>';
                        if($format == \Report::FORMAT_XLS){
                            $html.= '<th style="font-size: 13px !important">PROCESSO</th>';
                            $html.= '<th style="font-size: 13px !important">OFICIO REQUISITÓRIO</th>';
                            $html.= '<th style="font-size: 13px !important">PRECATÓRIO</th>';
                            $html.= '<th style="font-size: 13px !important">STATUS</th>';
                            $html.= '<th style="font-size: 13px !important">DATA PROTOCOLO</th>';
                            $html.= '<th style="font-size: 13px !important">DATA CRONOLÓGICA</th>';
                            $html.= '<th style="font-size: 13px !important">VALOR INICIAL(R$)</th>';
                            $html.= '<th style="font-size: 13px !important">CORRIGIDO ANTERIOR (R$)</th>';
                            $html.= '<th style="font-size: 13px !important">DATA CORREÇÃO</th>';
                            $html.= '<th style="font-size: 13px !important">CORRIGIDO HOJE (R$)</th>';
                            $html.= '<th style="font-size: 13px !important">DATA PAGAMENTO</th>';
                            $html.= '<th style="font-size: 13px !important">VALOR PAGO(R$)</th>';
                            $html.= '<th style="font-size: 13px !important">TRIBUNAL</th>';
                            $html.= '<th style="width:12%; font-size: 13px !important">AJUIZAMENTO</th>';
                            $html.= '<th style="width:12%; font-size: 13px !important">NATUREZA</th>';
                        } else{
                            $html.= '<th style="width:20%; font-size: 13px !important">DATA</th>';
                            $html.= '<th style="width:20%; font-size: 13px !important">VALOR (R$)</th>';
                            $html.= '<th style="width:12%; font-size: 13px !important">AJUIZAMENTO</th>';
                            $html.= '<th style="width:12%; font-size: 13px !important">STATUS</th>';
                        }
                        $html.= '<th style="width:12%; font-size: 13px !important">PGTO PREF</th>';
                        if($format == \Report::FORMAT_XLS){
                            $html.= '<th style="font-size: 13px !important">OBJETO</th>';
                        }

                    $html.= '</tr>';
                $html.= '</thead>';
                $html.= '<tbody>';
                if(count($info) > 0){
                    foreach ($info as $i => $r) {
                        $rowClass = ($i % 2 == 0) ? 'zebra-striped-odd' : 'zebra-striped-even'; 
                        $initialIndex = (!is_null($r->getCorrectedAmount()) && !is_null($r->getCorrectionDate()) ? $correctionIndexCtrl->getCorrectionIndex($r->getCorrectionDate()) : null);
                        $total+= $r->getAmount();
                        $correctedAmount = !is_null($initialIndex) ? $correctionIndexCtrl->calculateValue($initialIndex, $actualIndex, $r->getCorrectedAmount()) : 0;
                        $paiedAmount = !is_null($r->getPaymentAmount()) && $r->getStatus() == "Quitado" ? $r->getPaymentAmount() : 0;
                        $totalPaied+= $paiedAmount;
                        $totalCorrected+= $correctedAmount;
                        if(!isset($anos[$r->getFilingYear()])){
                            $anos[$r->getFilingYear()] = ["initial"=>0.0, "paied"=>0.0, "corrected" => 0.0, "hasCorrected" => true];
                        }
                        $anos[$r->getFilingYear()]["initial"]+= $r->getAmount();
                        $anos[$r->getFilingYear()]["paied"]+= $paiedAmount;
                        $anos[$r->getFilingYear()]["corrected"]+= $correctedAmount;
                        $anos[$r->getFilingYear()]["hasCorrected"] = is_null($correctedAmount) || $correctedAmount == 0 ? false : $anos[$r->getFilingYear()]["hasCorrected"];
                        if($r->getNature() == "A"){
                            $totalA+= $r->getAmount();
                            $totalACorrected+= $correctedAmount;
                            $hasCorrectedA = $correctedAmount == 0 ? false : $hasCorrectedA;
                            $totalAPaied+= $paiedAmount;
                        } else  if($r->getNature() == "C"){
                            $totalC+= $r->getAmount();
                            $totalCCorrected+= $correctedAmount;
                            $hasCorrectedC = $correctedAmount == 0 ? false : $hasCorrectedC;
                            $totalCPaied+= $paiedAmount;
                        } else {
                            $totalNE+= $r->getAmount();
                            $totalACorrected+= $correctedAmount;
                            $hasCorrectedNE = $correctedAmount == 0 ? false : $hasCorrectedNE;
                            $totalNEPaied+= $paiedAmount;
                        }
                        $html.= '<tr class="' . $rowClass . '"   style="width: 100%">';
                        //    $html.= '<td style="width:5%;text-align:left;">';
                        //        $html.= '<span class="text-11"><strong>'.$r->getChronologicalOrder().'</strong></span>';                                 
                        //    $html.= '</td>';

                            if($format == \Report::FORMAT_XLS){
                                $html.= '<td>'.$r->getName().'</td>';
                                $html.= '<td>'.$r->getProcessNumber().'</td>';
                                $html.= '<td>' . (!empty($r->getRequisitionLetter()) ? $r->getRequisitionLetter() : "-----------") . '</td>';
                                $html.= '<td>' . (!empty($r->getCourtOrderNumber()) ? $r->getCourtOrderNumber() : "-----------") . '</td>';
                                $html.= '<td>'.formatCourtOrderStatus($r->getStatus()).'</td>';
                                $html.= '<td>'.$r->getProtocolDate()->format("d/m/Y").'</td>';
                                $html.= '<td>'.(!is_null($r->getChronologicalDate()) ? $r->getChronologicalDate()->format("d/m/Y H:i") : "--/--/----").'</td>';
                                $html.= '<td>'.formatMoney($r->getAmount()).'</td>';
                                $html.= '<td>'.(!is_null($r->getCorrectedAmount()) ? formatMoney($r->getCorrectedAmount()) : "").'</td>';
                                $html.= '<td>'.(!is_null($r->getCorrectionDate()) ? $r->getCorrectionDate()->format("d/m/Y") : "--/--/----").'</td>';
                                $html.= '<td>'.(!is_null($r->getCorrectedAmount()) ? formatMoney($correctedAmount) : "").'</td>';
                                $html.= '<td>'.(!is_null($r->getPaymentDate()) && $r->getStatus() == "Quitado" ? $r->getPaymentDate()->format("d/m/Y") : "--/--/----").'</td>'; 
                                $html.= '<td>'.($r->getStatus() == "Quitado" && !is_null($r->getPaymentAmount()) ? formatMoney($r->getPaymentAmount()) : "").'</td>';
                                $html.= '<td>'.$r->getCourt()->getName().'</td>';
                                $html.= '<td>'.$r->getFilingYear().'</td>';
                                $html.= '<td>'.formatCourtOrderNature($r->getNature()).'</td>';
                            } else {
                                $html.= '<td style="width:35%;text-align:left;">';
                                    $html.= '<span class="text-11"><strong>'.mb_strtoupper($r->getName()).'</strong></span><br>'; 
                                    $html.= '<span class="text-11"><em>Processo: '.$r->getProcessNumber().'</em></span><br>';     
                                    $html.= '<span class="text-11"><em>Of. Requisitório: ' . (!empty($r->getRequisitionLetter()) ? $r->getRequisitionLetter() : "-----------") . '</em></span><br>';  
                                    $html.= '<span class="text-11"><em>Precatório (Projudi): ' . (!empty($r->getCourtOrderNumber()) ? $r->getCourtOrderNumber() : "-----------") . '</em></span><br>';                   
                                $html.= '</td>';

                                $html.= '<td style="width:20%;text-align:left;">';
                                    $html.= '<span class="text-11">Prot.: <strong>'.$r->getProtocolDate()->format("d/m/Y").'</strong></span><br>';
                                        $html.= '<span class="text-11">Cron.: <strong>'. (!is_null($r->getChronologicalDate()) ? $r->getChronologicalDate()->format("d/m/Y H:i") : "------") . '</strong></span><br>';
                                            $html.= '<span class="text-11">Pgto: <strong>'. (!is_null($r->getPaymentDate()) && $r->getStatus() == "Quitado" ? $r->getPaymentDate()->format("d/m/Y") : "------") . '</strong></span><br>';
                                $html.= '</td>';

                                $html.= '<td style="width:20%;text-align:left;">';
                                    $html.= '<span class="text-11">Inicial: <strong>R$ '.formatMoney($r->getAmount()).'</strong></span><br>';
                                        $html.= '<span class="text-11">Corrigido: <strong>R$ '. (!is_null($r->getCorrectedAmount()) && $r->getCorrectedAmount() > 0 ? formatMoney($correctedAmount) : "------") . '</strong></span><br>';
                                        $html.= '<span class="text-11">Pago: <strong>R$ '. (!is_null($r->getPaymentAmount()) && $r->getPaymentAmount() > 0 && $r->getStatus() == "Quitado" ? formatMoney($r->getPaymentAmount()) : "------") . '</strong></span><br>';
                                $html.= '</td>';

                                $html.= '<td style="width:15%;text-align:center;">';
                                    $html.= '<span class="text-11"><strong>' . $r->getFilingYear(). '</strong></span><br>';
                                        $html.= '<span class="text-11"><em>Nat. '. (!empty($r->getNature()) ? formatCourtOrderNature($r->getNature()) : "Não Especificada") .'</em></span><br>';
                                $html.= '</td>';
                                $html.= '<td style="width:15%;text-align:center;">';
                                    $html.= '<span class="text-11 text-blue"> '.$r->getStatus().'</span>';
                                $html.= '</td>';
                            }
                            $html.= '<td style="width:12%;text-align:center;">';
                                $html.= '<span class="text-11 text-blue"> '.formatPreferentialPayment($r->getPreferentialPayment()). '<span>';
                            $html.= '</td>';
                            if($format == \Report::FORMAT_XLS){
                                $html.= '<td>'.$r->getObject().'</td>';
                            }
                        $html.= '</tr>';
                    }
                } else {
                    $html.= '<tr><td colspan="6" style="height: 90px; width: 100%"><span class="text-12">Não constam registros para a pesquisa realizada.</span></td></tr>';
                }
                $html.= '</tbody>';
            $html.= '</table>';
        $html.= '</section>';


        if(filter_input(INPUT_POST, 'showResume') == "S"){
            $html.= '<section>';
                $html.= '<table style="width: 100%; margin-top: 30px">';
                    if($format == \Report::FORMAT_XLS){
                        $html.= '<tr>';
                            $html.= '<td colspan="2"></td>';
                        $html.= '</tr>';
                    }
                    $html.= '<tr>';
                        $html.= '<td style="width: 50%; vertical-align: top">';
                            $html.= '<table class="report" style="width: 95%">';
                                $html.= '<thead>';
                                    $html.= '<tr>';
                                        $html.= '<th style="font-size: 13px !important" colspan="4">RESUMO FINANCEIRO</th>';
                                    $html.= '</tr>';
                                    $html.= '<tr>';
                                        $html.= '<th style="font-size: 13px !important">DESCRIÇÃO</th>';
                                        $html.= '<th style="font-size: 13px !important">INICIAL (R$)</th>';
                                        $html.= '<th style="font-size: 13px !important">CORRIGIDO (R$)</th>';
                                        $html.= '<th style="font-size: 13px !important">PAGO (R$)</th>';
                                    $html.= '</tr>';
                                $html.= '</thead>';
                                $html.= '<tbody>';
                                    $html.= '<tr>';
                                        $html.= '<td style="width:40%; text-align:left;">';
                                            $html.= '<span class="text-11">Nat. Alimentar:</span>';                                 
                                        $html.= '</td>';
                                        $html.= '<td style="width:30%; text-align:right;">';
                                            $html.= '<span class="text-11"><strong>'.formatMoney($totalA).'</strong></span>';                                 
                                        $html.= '</td>';
                                        $html.= '<td style="width:30%; text-align:right;">';
                                            $html.= '<span class="text-11"><strong>' . ($hasCorrectedA ? formatMoney($totalACorrected) : "------") . '</strong></span>';                                 
                                        $html.= '</td>';
                                        $html.= '<td style="width:30%; text-align:right;">';
                                            $html.= '<span class="text-11"><strong>' . formatMoney($totalAPaied) . '</strong></span>';                                 
                                        $html.= '</td>';
                                    $html.= '</tr>';
                                    $html.= '<tr>';
                                        $html.= '<td style="width:40%; text-align:left;">';
                                            $html.= '<span class="text-11">Nat. Comum:</span>';                                 
                                        $html.= '</td>';
                                        $html.= '<td style="width:30%; text-align:right;">';
                                            $html.= '<span class="text-11"><strong>'.formatMoney($totalC).'</strong></span>';                                 
                                        $html.= '</td>';
                                        $html.= '<td style="width:30%; text-align:right;">';
                                            $html.= '<span class="text-11"><strong>' . ($hasCorrectedC ? formatMoney($totalCCorrected) : "------") . '</strong></span>';                                 
                                        $html.= '</td>';
                                        $html.= '<td style="width:30%; text-align:right;">';
                                            $html.= '<span class="text-11"><strong>' . formatMoney($totalCPaied) . '</strong></span>';                                 
                                        $html.= '</td>';
                                    $html.= '</tr>';
                                    $html.= '<tr>';
                                        $html.= '<td style="width:40%; text-align:left;">';
                                            $html.= '<span class="text-11">Nat. Não Especif.:</span>';                       
                                        $html.= '</td>';
                                        $html.= '<td style="width:30%; text-align:right;">';
                                            $html.= '<span class="text-11"><strong>'.formatMoney($totalNE).'</strong></span>';                                 
                                        $html.= '</td>';
                                        $html.= '<td style="width:30%; text-align:right;">';
                                            $html.= '<span class="text-11"><strong>' . ($hasCorrectedNE ?  formatMoney($totalNECorrected) : "------") . '</strong></span>';                                 
                                        $html.= '</td>';
                                    $html.= '</tr>';
                                    $html.= '<tr>';
                                        $html.= '<td style="width:40%; text-align:left;">';
                                            $html.= '<span class="text-11">Valor Total (R$):</span>';                                 
                                        $html.= '</td>';
                                        $html.= '<td style="width:30%; text-align:right;">';
                                            $html.= '<span class="text-11"><strong>'.formatMoney($total).'</strong></span>';                                 
                                        $html.= '</td>';
                                        $html.= '<td style="width:30%; text-align:right;">';
                                            $html.= '<span class="text-11"><strong>' . ($hasCorrectedA && $hasCorrectedC && $hasCorrectedNE ?  formatMoney($totalCorrected) : "------") . '</strong></span>';                                 
                                        $html.= '</td>';
                                        $html.= '<td style="width:30%; text-align:right;">';
                                            $html.= '<span class="text-11"><strong>' . formatMoney($totalNEPaied) . '</strong></span>';                                 
                                        $html.= '</td>';
                                    $html.= '</tr>';
                                $html.= '</tbody>';
                            $html.= '</table>';
                        $html.= '</td>';
                        $html.= '<td style="width: 50%; text-align: right; vertical-align: top">';
                            $html.= '<table class="report" style="width: 95%">';
                                $html.= '<thead>';
                                    $html.= '<tr>';
                                        $html.= '<th style="font-size: 13px !important" colspan="4">RESUMO POR ANO 
                                        / AJUIZAMENTO</th>';
                                    $html.= '</tr>';
                                    $html.= '<tr>';
                                        $html.= '<th style="font-size: 13px !important">ANO</th>';
                                        $html.= '<th style="font-size: 13px !important">VALOR (R$)</th>';
                                        $html.= '<th style="font-size: 13px !important">CORRIGIDO (R$)</th>';
                                        $html.= '<th style="font-size: 13px !important">PAGO (R$)</th>';
                                    $html.= '</tr>';
                                $html.= '</thead>';
                                $html.= '<tbody>';
                                ksort($anos);
                                    foreach($anos as $ano => $value){
                                        $html.= '<tr>';
                                            $html.= '<td style="width:40%; text-align:center;">';
                                                $html.= '<span class="text-11">' . $ano . '</span>';                                 
                                            $html.= '</td>';
                                            $html.= '<td style="width:30%; text-align:right;">';
                                                $html.= '<span class="text-11"><strong>'.formatMoney($value['initial']).'</strong></span>';                                 
                                            $html.= '</td>';
                                            $html.= '<td style="width:30%; text-align:right;">';
                                                $html.= '<span class="text-11"><strong>' . ($value['hasCorrected'] ? formatMoney($value['corrected']) : "------") . '</strong></span>';                                 
                                            $html.= '</td>';
                                            $html.= '<td style="width:30%; text-align:right;">';
                                                $html.= '<span class="text-11"><strong>'.formatMoney($value['paied']).'</strong></span>';                                 
                                            $html.= '</td>';
                                        $html.= '</tr>';
                                    }
                                $html.= '</tbody>';
                            $html.= '</table>';
                        $html.= '</td>';
                    $html.= '</tr>'; 
                $html.= '</table>';
            $html.= '</section>';
        }
        return $html;
    } 
}