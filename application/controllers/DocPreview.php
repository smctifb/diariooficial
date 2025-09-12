<?php
ini_set('memory_limit', '1024M');
use Mpdf\Config\ConfigVariables;
/**
 * Classe de controle de "Relatórios"
 * @author Cledson Lodi <cledson@imaxis.com.br>
 */


class DocPreview {
    
    protected $mpdf;
    protected $orientation = 'P';
    protected $title = '';
    protected $content = '';
    protected $session;
    

    public function __construct() {
        $defaultConfig = (new ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];
        $defaultFontConfig = (new Mpdf\Config\FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];
        $dir = __DIR__ . '/../../assets/docpdf';
            
        $this->mpdf = new \Mpdf\Mpdf([
            'mode' => 'pt-BR',
            'format' => 'A4',
            'margin_left' => 5,
            'margin_right' => 5,
            'margin_top' => 38,
            'margin_bottom' => 6,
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
        $this->mpdf->SetAuthor($_SESSION['name']);
        $this->mpdf->SetTitle($this->title);
        $this->mpdf->SetProtection(array('print'));
        $this->mpdf->WriteHTML($this->getCSS(), 1);
        $this->mpdf->SetHTMLHeader($this->getHeader());   
    }
    


    public function previewUnique(){
        $this->title = filter_input(INPUT_POST, 'title');
        $this->content = filter_input(INPUT_POST, 'content');
        $this->mpdf->WriteHTML($this->getData());
        $this->mpdf->Output("preview_document.pdf", 'I');
    }

      
    /**
     * Metodo para retornar o HTML do HEADER do Relátorio.
     * 
     * Será levado em consideração a orientação para posicionar as informações 
     * @return string
     */
    public function getHeader() {
        $html = '<header style="padding-top: 2mm">';
            $html.= '<table width="100%" style="vertical-align: bottom; font-size: 9pt;">';
                $html.= '<tr>';
                    $html.= '<td width="100%" style="text-align: center; background-color: #b1afafff">';
                        $html.= '<h3><b>ESTADO DO PARANÁ</b></h3>';
                        $html.= '<h3><b>PREFEITURA MUNICIPAL DE FRANCISCO BELTRÃO</b></h3>';
                    $html.= '</td>';
                $html.= '</tr>';
            $html.= '</table>';
        $html.= '</header>';
        return $html;
    }


    /**
     * Método que é sobreescrito para geração final do relatório
     *
     */
    protected function getData() {
        $html= '<section>';
            $html.= '<div style="width:100%; padding: 0px 0px 12px 0px">';
                $html.= '<p><strong>'.$this->title.'</strong></p>';
                $html.= '<p style="font-size:3mm;">';
                    $html.= $this->content;
                $html.= '</p>';
            $html.= '</div>';
        $html.= '</section>';
    }
    

    
    public function getCSS() {
        $css = 'body {';
            $css.= 'color: #181c32';
            $css.= 'font-family: productsans;';
            $css.= 'margin: 0;';
            $css.= 'padding: 0;';
        $css.= '} ';
        $stylesheet = file_get_contents(__DIR__ . '../../../../../assets/docpdf/style.css');
        return $css.$stylesheet;
    }
}
