<?php
ini_set('memory_limit', '1024M');
__loadCMS("CMSApp");

/**
 * Classe de controle de "Relatórios"
 * @author Cledson Lodi <cledson@imaxis.com.br>
 */

__loadCMS("TripleDES");
class ReportCtrl extends CMSApp {
    
    protected $_local;
    protected $_format;
    protected $mpdf;
    protected $orientation = 'P';
    protected $title = 'Relatório Cronos';
    protected $tripleDES;
    protected $session;
    protected $representedAgent;
    public    $fullBackground = true;
    public    $outputCSV = "";
    
    


    public function __construct($_local, $_format, $fullBackground = true) {
        $ci = &get_instance();
        $ci->load->library('session');
        $this->session = $ci->session;

        parent::__construct($_local, true);
        $this->setFullBackground($fullBackground);
        $this->_local = $_local;
        $this->_format = $_format;
        if($_format == \Report::FORMAT_PDF){
            $this->title = $this->getOptionValue('title') != null ? $this->getOptionValue('title') : 'Relatório PREF FB';
            $this->orientation = $this->getOptionValue('orientation') != null ? $this->getOptionValue('orientation') : 'P';
            $defaultConfig = (new Mpdf\Config\ConfigVariables())->getDefaults();
            $fontDirs = $defaultConfig['fontDir'];
            $defaultFontConfig = (new Mpdf\Config\FontVariables())->getDefaults();
            $fontData = $defaultFontConfig['fontdata'];
            $dir = __DIR__ . '/../../../../assets/docpdf';
            
            $this->mpdf = new \Mpdf\Mpdf([
                'mode' => 'pt-BR',
                'format' => 'A4',
                'margin_left' => 5,
                'margin_right' => 5,
                'margin_top' => 38,
                'margin_bottom' => ($fullBackground ? 8 : 6),
                'orientation' => $this->orientation,
                'fontDir' => array_merge($fontDirs, [
                    $dir,
                ]),
                'fontdata' => $fontData + [
                    'productsans' => [
                        'R' => 'ProductSans-Medium.ttf',
                        'I' => 'ProductSans-Italic.ttf',
                        'B' => 'ProductSans-Black.ttf'
                    ]
                ],
                'default_font' => 'productsans'
            ]);
            
            $this->mpdf->SetCreator('franciscobeltrao.pr.gov.br');
            $this->mpdf->SetAuthor($this->session->name);
            $this->mpdf->SetTitle($this->title);
            $this->mpdf->SetProtection(array('print'));
            $this->mpdf->WriteHTML($this->getCSS(), 1);
            $this->mpdf->SetHTMLHeader($this->getHeader());      
        }          
    }
    
    
    public function setFullBackground($full){
        $this->fullBackground = $full;
    }       
    
    
    /**
     * Método que é sobreescrito para geração final do relatório
     *
     */
    protected function createOutputData() {
        if($this->_format == \Report::FORMAT_PDF){
            $this->mpdf->Output($this->composeFileName().'.pdf', 'I');
        } else {
           // $this->writeCsv();
        }
    }
    
    /**
     * Metodo para retornar o HTML do HEADER do Relátorio.
     * 
     * Será levado em consideração a orientação para posicionar as informações 
     * @return string
     */
    public function getHeader() {
        $html = '<header style="padding-top: '.($this->fullBackground ? 5 : 2).'mm">';
            $html.= '<table width="100%" style="vertical-align: bottom; font-size: 9pt;">';
                $html.= '<tr>';
                    $html.= ' <td width="25%"></td>';
                    $html.= '<td width="75%" style="text-align: right; color: #5c215f">';
                        $html.= '<h2><b>'.$this->title.'</b></h2>';
                        $html.= '<h4>Gerado por: '. strtoupper($this->session->name).' em {DATE j/m/Y} às {DATE H:i:s}</h4>';
                        $html.= '<h5><i>Página {PAGENO} de {nb}</i></h5>';
                    $html.= '</td>';
                $html.= '</tr>';
            $html.= '</table>';
        $html.= '</header>';
        return $html;
    }
    
    public function getCSS() {
        $background = 'background_'.$this->orientation.'.jpg';
        $resize = 6;
        if(!$this->fullBackground){
            $background = 'background_top_'.$this->orientation.'.jpg';
            $resize = 4;
        }
        $css = 'body {';
            $css.= 'color: #181c32';
            $css.= 'font-family: productsans;';
            $css.= 'background:url('.base_url('assets/docpdf/'.$background).') no-repeat;';
            $css.= 'background-image-resolution:300dpi;';
            $css.= 'background-image-resize:'.$resize.';'; 
            $css.= 'margin: 0;';
            $css.= 'padding: 0;';
        $css.= '} ';
        $stylesheet = file_get_contents(__DIR__ . '../../../../../assets/docpdf/style.css');
        
        return $css.$stylesheet;
    }

    
    public function createCSV(){
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="'.$this->composeFileName().'.csv"');
        $this->outputCSV = fopen('php://output', 'w');

        //Força o excel a interpretar caracteres especiais em um csv 
        fprintf($this->outputCSV, chr(0xEF).chr(0xBB).chr(0xBF));
    }

    private function composeFileName(){
        return 'relatorio_'.$this->getFriendlyName().'_'.date('d_m_Y_H_i_s');
    }

    private function getFriendlyName(){
        $reportMap = [
            'RelItemRequest' => 'quantitativos_itens',
            'RelAccessLog' => 'logs_acesso',
            'RelCommission' => 'comissao_consorcio',
            'RelCommissionSupplier' => 'comissao_fornecedor',
            'RelRequest' => 'solicitacoes',
        ];
    
        return isset($reportMap[$this->_local]) ? $reportMap[$this->_local] : '';
    }


}
