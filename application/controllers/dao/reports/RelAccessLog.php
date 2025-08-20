<?php
__loadREL("ReportCtrl");

class RelAccessLog extends ReportCtrl {
    
    protected $_format;

    public function __construct($format = \Report::FORMAT_PDF) {
        $this->_local = 'RelAccessLog';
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
        __loadCMS("AccessLogCtrl");
        __loadCMS("UserCtrl");
        __loadCMS("CMSFunctions");
        __loadCMS("GenericCtrl");

        $accessLogCtrl = new AccessLogCtrl();
        $userCtrl = new UserCtrl();
        $entityCtrl = new GenericCtrl("Entity");
        $functions = new CMSFunctions(); 
   
        $user = $userCtrl->getObject(filter_input(INPUT_POST, 'user'));

      
        $dtInit = '';
        $dtEnd  = '';
       

        if (!empty(filter_input(INPUT_POST, 'dtAccess_INI'))) { 
            $dtInit = convertDateBRtoDateSQL(filter_input(INPUT_POST, 'dtAccess_INI'));
        }

        if (!empty(filter_input(INPUT_POST, 'dtAccess_END'))) {
            $dtEnd = convertDateBRtoDateSQL(filter_input(INPUT_POST, 'dtAccess_END'));
        }

     

        $accessLogs = $accessLogCtrl->getAccessByUser($user->getId(), $dtInit, $dtEnd);
                                
       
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
                        $html.= '<strong>USUÁRIO SELECIONADO: </strong>'. mb_strtoupper($user->getPerson()->getName()).'<br>';
                        if (filter_input(INPUT_POST, 'dtAccess_INI') != null) {
                            $html.= '<strong> PERÍODO: </strong>'.filter_input(INPUT_POST, 'dtAccess_INI').' a '.filter_input(INPUT_POST, 'dtAccess_END').'</br> ';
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
                            $html.= '<th style="width:30%">USUÁRIO</th>';
                            $html.= '<th style="width:30%">ENTIDADE</th>';
                            $html.= '<th style="width:15%">DATA</th>';
                            $html.= '<th style="width:20%; border-right: 0px !important;">IP</th>';
                        $html.= '</tr>';
                    $html.= '</thead>';
                    $html.= '<tbody>';
                    if(count($accessLogs) > 0){
                        foreach ($accessLogs as $index => $logAccess) {
                            $rowClass = ($index % 2 == 0) ? 'zebra-striped-odd' : 'zebra-striped-even'; 
                            $accessTime = $logAccess->getTime();
                            $representedAgentCtrl = new GenericCtrl($user->getUserRepresentedAgent()->getType());
                            $representedAgent =  $representedAgentCtrl->getObject($user->getUserRepresentedAgent()->getRepresentedAgentId());
                                $html.= '<tr class="' . $rowClass . '"   style="width: 100%">';
                                    $html.= '<td style="width:5%">';
                                        $html.= '<span class="text-12">'. $logAccess->getId(). '</span>';
                                    $html.= '</td>';
                                    $html.= '<td style="width:30%;text-align:left;">';
                                        $html.= '<span class="text-12">'. mb_strtoupper($logAccess->getUser()->getPerson()->getName()). '</span><br>'; 
                                        $html.= '<span class="text-10"><em>CPF - '.mb_strtoupper(formatCpfCnpj($logAccess->getUser()->getPerson()->getCpf())).'</em></span><br>';    
                                        $html.= '<span class="text-10"><em>Login - '.mb_strtoupper($logAccess->getUser()->getEmail()).'</em></span>';                                
                                    $html.= '</td>';

                                    $html.= '<td style="width:30%;text-align:left;">';
                                        $html.= '<span class="text-12">'. mb_strtoupper($representedAgent->getName()). '</span><br>'; 
                                        $html.= '<span class="text-10"><em>CNPJ - '.mb_strtoupper(formatCpfCnpj($representedAgent->getCnpj())).'</em></span>';                   
                                    $html.= '</td>';
                                    $html.= '<td style="width:15%;">';
                                        $html.= '<span class="text-12">'.$logAccess->getDate()->format('d/m/Y'). '</span><br>';
                                        $html.= '<span class="text-12">'.mb_strtoupper( $accessTime->format('H:i:s')).'</span>';
                                    $html.= '</td>';
                                    $html.= '<td style="width:20%">';
                                        $html.= '<span class="text-12">'.$logAccess->getHost(). '</span><br>';
                                        $html.= '<span class="text-10"><em>Plataforma'.mb_strtoupper( ($logAccess->getMobile())?'Mobile':'Web').'</em></span>';
                                    $html.= '</td>';
                                $html.= '</tr>';
                            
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
                    'USUÁRIO',
                    'DOCUMENTO',
                    'DATA',
                    'HORA',
                    'IP',
                ), 
            ';');
         
            if(count($accessLogs) > 0){ 
                foreach ($accessLogs as $index => $logAccess) { 
                    $accessTime = $logAccess->getTime();
                    $accessTime = $accessTime->modify('-3 hours');
                    
                    $line = [
                        $logAccess->getId(),
                        mb_strtoupper($logAccess->getPerson()->getName()),
                        mb_strtoupper($functions->formatCpfCnpj($logAccess->getPerson()->getDoc())),
                        $logAccess->getDate()->format('d/m/Y'),
                        mb_strtoupper( $accessTime->format('H:i:s')),
                        $logAccess->getHost().' '.mb_strtoupper( ($logAccess->getMobile())?'Mobile':'Web'),
                    ];
                    
                    fputcsv($this->outputCSV, $line, ';');
                }
            }
        }
    }
}
