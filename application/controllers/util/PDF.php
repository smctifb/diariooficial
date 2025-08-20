<?php

class PDF {
    
    private $tripleDES;
    
    public function __construct() {
        __loadCMS("TripleDES");
        $this->tripleDES = new TripleDES();
    }


    
    private function getHeader(Entity\Atendimento $atendimento) {
        $html = '<table cellpadding="0" width="100%" border="0" style="padding-bottom: 20px; font-family: Poppins,Helvetica,sans-serif;">';
            $html.= '<tr>';
                $html.= '<td align="middle" width="40%">';
                    $html.= '<img src="'. base_url('assets/media/logo-azul.gif').'" alt="AGILIZA.MED" height="40" border="0" />';
                $html.= '</td>';
                $html.= '<td align="center" width="20%">';
                    $html.= '<h5 style="font-family: Poppins,Helvetica,sans-serif; color: #3f4254; font-size: 14px; font-style: normal; font-weight: normal;">';
                        $html.= 'Atendimento<br>';
                        $html.= '<strong>Nº.: '.addZeros($atendimento->getId(), 7).'</strong>';
                    $html.= '</h5>';
                $html.= '</td>';
                $html.= '<td align="right" width="40%">';
                    $html.= '<h1 style="font-family: Poppins,Helvetica,sans-serif; color: #3f4254; font-size: 22px; font-style: normal; font-weight: bold;">PARECER FINAL</h1>';
                    $html.= '<h5 style="font-family: Poppins,Helvetica,sans-serif; color: #3f4254; font-size: 12px; font-style: normal; font-weight: normal;">';
                        $html.= 'Gerado em: '.$atendimento->getDtEncerramento()->format('d/m/Y').' às '.$atendimento->getHrEncerramento()->format('H:i:s').'<br>';
                    $html.= '</h5>';
                $html.= '</td>';
            $html.= '</tr>';
        $html.= '</table>';
        return $html;
    }
    
    private function getAssinaturaDigital(Entity\Atendimento $atendimento) {
        $tokenEncrypt = $this->tripleDES->encryptToken(addZeros($atendimento->getId(), 10));
        $html = '<table width="100%" style="border: 1px solid #000; font-family: Poppins,Helvetica,sans-serif;" cellpadding="0">';
            $html.= '<tr>';
                $html.= '<td width="40%">';
                    $html.= '<div class="barcodecell"><barcode code="'.$tokenEncrypt.'" height="0.6" type="C39" class="barcode" /></div>';
                $html.= '</td>';
                $html.= '<td width="60%" align="left" style="color: #000; font-size: 8px">';               
                    $html.= 'Assinado Digitalmente por: <strong>'. strtoupper($atendimento->getMedicoConsultor()->getName()) .'</strong><br/>';
                    $html.= 'Validação deste documento em https://Sigarp.com.br/ - Identificador: '. $tokenEncrypt;                    
                $html.= '</td>';
            $html.= '</tr>';
        $html.= '</table>';
        return $html;
    }
    
    private function getDadosPaciente(Entity\Atendimento $atendimento) {
       
        $paciente = json_decode($atendimento->getPacienteJSON());
        
        $html = '<div style="padding:3mm; width:240mm;background-color:#f5f5f5;border:1px solid #ebedf3;border-radius:3mm; font-family: Poppins,Helvetica,sans-serif; margin-bottom: 5mm;">';
            $html.= '<div style="text-align: center; width:240mm; font-size: 18px; border-bottom: 2px solid #cecece; font-weight: bold; margin-bottom: 2mm;">';
                $html.= 'DADOS DO PACIENTE (Prontuário: '. addZeros($paciente->id, 7).')';
            $html.= '</div>';
            $html.= '<div style="font-size: 12px; width:70%; float: left; margin-bottom: 3px;">';
                $html.= '<strong>';
                    $html.= 'NOME: ';
                $html.= '</strong>';
                $html.= strtoupper($paciente->nome);
            $html.= '</div>';
            $html.= '<div style="font-size: 12px; width:28%; float: right; text-align: right; margin-bottom: 3px;">';
                $html.= '<strong>';
                    $html.= 'DT. NASCIMENTO: ';
                $html.= '</strong>';
                $html.= convertDateSQLtoDateBR($paciente->dtNascimento);
            $html.= '</div>';
            $html.= '<div style="font-size: 12px; width:30%; float: left; margin-bottom: 3px;">';
                $html.= '<strong>';
                    $html.= 'CPF: ';
                $html.= '</strong>';
                $html.= formatCpfCnpj($paciente->cpf);
            $html.= '</div>';
            $html.= '<div style="font-size: 12px; width:30%; float: left; margin-bottom: 3px;">';
                $html.= '<strong>';
                    $html.= 'CELULAR: ';
                $html.= '</strong>';
                $html.= formatCellPhone($paciente->celular);
            $html.= '</div>';
            $html.= '<div style="font-size: 12px; width:30%; float: right; text-align: left; margin-bottom: 3px;">';
                $html.= '<strong>';
                    $html.= 'TELEFONE: ';
                $html.= '</strong>';
                $html.= formatPhone($paciente->telefone);
            $html.= '</div>';
            $html.= '<div style="font-size: 12px; width:30%; float: left; margin-bottom: 3px;">';
                $html.= '<strong>';
                    $html.= 'SEXO BIOLÓGICO: ';
                $html.= '</strong>';
                $html.= strtoupper($paciente->sexo);
            $html.= '</div>';
            $html.= '<div style="font-size: 12px; width:15%; float: left; margin-bottom: 3px;">';
                $html.= '<strong>';
                    $html.= 'PESO: ';
                $html.= '</strong>';
                $html.= $paciente->peso . ' KG';
            $html.= '</div>';
            $html.= '<div style="font-size: 12px; width:18%; float: left; margin-bottom: 3px;">';
                $html.= '<strong>';
                    $html.= 'ALTURA: ';
                $html.= '</strong>';
                $html.= $paciente->altura . ' CM';
            $html.= '</div>';
            $html.= '<div style="font-size: 12px; width:18%; float: left; margin-bottom: 3px;">';
                $html.= '<strong>';
                    $html.= 'DIABÉTICO: ';
                $html.= '</strong>';
                $html.= $paciente->diabetico ? 'SIM' : 'NÃO';
            $html.= '</div>';
            $html.= '<div style="font-size: 12px; width:18%; float: right; text-align: right; margin-bottom: 3px;">';
                $html.= '<strong>';
                    $html.= 'HIPERTENSO: ';
                $html.= '</strong>';
                $html.= $paciente->hipertenso ? 'SIM' : 'NÃO';
            $html.= '</div>';
            $html.= '<div style="font-size: 12px; width:88%; float: left; margin-bottom: 3px;">';
                $html.= '<strong>';
                    $html.= 'ENDEREÇO: ';
                $html.= '</strong>';
                $html.= strtoupper($paciente->rua);
            $html.= '</div>';
            $html.= '<div style="font-size: 12px; width:10%; float: right; text-align: right; margin-bottom: 3px;">';
                $html.= '<strong>';
                    $html.= 'Nº.: ';
                $html.= '</strong>';
                $html.= $paciente->numero;
            $html.= '</div>';
            $html.= '<div style="font-size: 12px; width:40%; float: left; margin-bottom: 3px;">';
                $html.= '<strong>';
                    $html.= 'BAIRRO: ';
                $html.= '</strong>';
                $html.= strtoupper($paciente->bairro);
            $html.= '</div>';
            $html.= '<div style="font-size: 12px; width:48%; float: left; margin-bottom: 3px;">';
                $html.= '<strong>';
                    $html.= 'CIDADE: ';
                $html.= '</strong>';
                $html.= strtoupper($paciente->cidade);
            $html.= '</div>';
            $html.= '<div style="font-size: 12px; width:10%; float: right; text-align: right; margin-bottom: 3px;">';
                $html.= '<strong>';
                    $html.= 'UF: ';
                $html.= '</strong>';
                $html.= strtoupper($paciente->estado);
            $html.= '</div>';
        $html.= '</div>';
        return $html;
    }
    
    private function getInfoQueixaInicial(Entity\Atendimento $atendimento) {
        $html = '';
        if ($atendimento->getInteracaoTriagemAtendimento() != null) {
            $html.= '<div style="padding:3mm; width:240mm;background-color:#f5f5f5;border:1px solid #ebedf3;border-radius:3mm; font-family: Poppins,Helvetica,sans-serif; margin-bottom: 5mm;">';
                $html.= '<div style="text-align: center; width:240mm; font-size: 14px; border-bottom: 2px solid #cecece; font-weight: bold; margin-bottom: 2mm;">';
                    $html.= 'QUEIXA INICIAL / DESCRIÇÃO DE ABERTURA';
                $html.= '</div>';
                $html.= '<div style="font-size: 12px; width:100%; float: left; text-align: justify;">';
                    $html.= strtoupper($atendimento->getInteracaoTriagemAtendimento()->getDescricao());
                $html.= '</div>';
            $html.= '</div>';
        }
        return $html;
    }
    
    private function getInfoAberturaMedicoAssistente(Entity\Atendimento $atendimento) {
        $html = '';
        $html.= '<div style="padding:3mm; width:240mm;background-color:#f5f5f5;border:1px solid #ebedf3;border-radius:3mm; font-family: Poppins,Helvetica,sans-serif; margin-bottom: 5mm;">';
            $html.= '<div style="text-align: center; width:240mm; font-size: 14px; border-bottom: 2px solid #cecece; font-weight: bold; margin-bottom: 2mm;">';
                $html.= 'HISTÓRIA DA DOENÇA ATUAL (HDA)';
            $html.= '</div>';
            $html.= '<div style="font-size: 12px; width:100%; float: left; text-align: justify;">';
                $html.= strtoupper($atendimento->getInteracaoAberturaAtendimento()->getDescricao());
            $html.= '</div>';
        $html.= '</div>';
        return $html;
    }
    
    private function getInfoEncerramento(Entity\Atendimento $atendimento) {
        $html = '';
        $html.= '<div style="padding:3mm; width:240mm;background-color:#f5f5f5;border:1px solid #ebedf3;border-radius:3mm; font-family: Poppins,Helvetica,sans-serif; margin-bottom: 5mm;">';
            $html.= '<div style="text-align: center; width:240mm; font-size: 14px; border-bottom: 2px solid #cecece; font-weight: bold; margin-bottom: 2mm;">';
                $html.= 'HIPÓTESE DIAGNÓSTICA';
            $html.= '</div>';
            $html.= '<div style="font-size: 12px; width:100%; float: left; text-align: justify;">';
                $html.= strtoupper($atendimento->getHipotese());
            $html.= '</div>';
        $html.= '</div>';
        $html.= '<div style="padding:3mm; width:240mm;background-color:#f5f5f5;border:1px solid #ebedf3;border-radius:3mm; font-family: Poppins,Helvetica,sans-serif; margin-bottom: 5mm;">';
            $html.= '<div style="text-align: center; width:240mm; font-size: 14px; border-bottom: 2px solid #cecece; font-weight: bold; margin-bottom: 2mm;">';
                $html.= 'CONDUTA';
            $html.= '</div>';
            $html.= '<div style="font-size: 12px; width:100%; float: left; text-align: justify;">';
                $html.= strtoupper($atendimento->getConduta());
            $html.= '</div>';
        $html.= '</div>';
        $html.= '<div style="padding:3mm; width:240mm;background-color:#f5f5f5;border:1px solid #ebedf3;border-radius:3mm; font-family: Poppins,Helvetica,sans-serif; margin-bottom: 5mm;">';
            $html.= '<div style="text-align: center; width:240mm; font-size: 14px; border-bottom: 2px solid #cecece; font-weight: bold; margin-bottom: 2mm;">';
                $html.= 'RECOMENDAÇÕES';
            $html.= '</div>';
            $html.= '<div style="font-size: 12px; width:100%; float: left; text-align: justify;">';
                $html.= strtoupper($atendimento->getRecomendacoes());
            $html.= '</div>';
        $html.= '</div>';
        return $html;
    }
    
    private function getAreaAssinaturas(Entity\Atendimento $atendimento) {
        $html = '';
        $html.= '<table border="0" width="100%" style="margin-top:80px">';
            $html.= '<tr style="min-height: 15px">';
                $html.= '<td width="5%"></td>';
                $html.= '<td width="40%" style="border-bottom: 2px solid #000; text-align: center"></td>';
                $html.= '<td width="10%"></td>';
                $html.= '<td width="40%" style="border-bottom: 2px solid #000; text-align: center">';
                    $html.= '<span style="color: red; font-size: 10px">ASSINADO DIGITALMENTE</span>';
                $html.= '</td>';
                $html.= '<td width="5%"></td>';
            $html.= '</tr>';
            $html.= '<tr style="min-height: 15px">';
                $html.= '<td width="5%"></td>';
                $html.= '<td width="40%" style="text-align: center">';
                    $html.= '<span style="font-size: 10px">';
                        $html.= "MÉDICO ASSISTENTE<br/>";
                        $html.= 'ASSINATURA E CARIMBO';
                    $html.= '</span>';
                $html.= '</td>';
                $html.= '<td width="10%"></td>';
                $html.= '<td width="40%" style="text-align: center">';
                    $html.= '<span style="font-size: 10px">';
                        $html.= strtoupper($atendimento->getMedicoConsultor()->getName())."<br/>";
                        $html.= 'CRM '. strtoupper($atendimento->getMedicoConsultor()->getCrm()).' / '.strtoupper($atendimento->getMedicoConsultor()->getCrmestado()->getUf());
                    $html.= '</span>';
                $html.= '</td>';
                $html.= '<td width="5%"></td>';
            $html.= '</tr>';
        $html.= '</table>';
        
        return $html;
    }


    public function handleGerarParecerAtendimento(Entity\Atendimento $atendimento) {
        $html = '';
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 10,
            'margin_bottom' => 10
        ]);
        $html.= $this->getHeader($atendimento);
        $html.= $this->getDadosPaciente($atendimento);
        $html.= $this->getInfoQueixaInicial($atendimento);
        $html.= $this->getInfoAberturaMedicoAssistente($atendimento);
        $html.= $this->getInfoEncerramento($atendimento);
        $html.= $this->getAreaAssinaturas($atendimento);
        
        $mpdf->SetHTMLFooter($this->getAssinaturaDigital($atendimento));
        $mpdf->WriteHTML($html);
        $mpdf->WriteHTML($this->getCSS(), 1);
        $mpdf->SetCreator('AGILIZA.MED');
        $mpdf->SetAuthor('AGILIZA.MED');
        $mpdf->SetTitle('Parecer de Atendimento Médico');
        $mpdf->SetProtection(array('print'));
        $mpdf->Output('parecer.pdf', 'I');
    }
    
    public function getCSS() {
        $css = '.barcode {';
            $css.= 'padding: 0;';
            $css.= 'margin: 0;';
            $css.= 'vertical-align: top;';
            $css.= 'color: #000;';
        $css.= '}';
        $css.= '.barcodecell  {';
            $css.= 'text-align: left;';
            $css.= 'vertical-align: middle;';
        $css.= '}';
        return $css;
    }
}
