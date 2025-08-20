<?php


class ComposeLetter {

    protected $mpdf;
    protected $orientation = 'P';
    protected $title = '';
    protected $number = '';
    protected $showItens = false;
    protected $isSigned = false;
    protected $signedObject = false;
    protected $object;
    protected $tripleDES;
    protected $fileName;
    public    $fullBackground = true;



    /**
     * Método para preparar o objeto que será 
     * utilizado para a composição do ofício
     * 
     * @param Object $object
     * @param string $type
     * 
     * @return void
     * 
     */
    public function prepare($object, $type) {
        $this->object = $object;
        $this->title = 'Oficio Nº '.$object->getNumber();
        $this->number = $object->getNumber();
        $this->fileName = $object->getNumber().'.pdf';

        if($this->object->getSignedHash() != null){
            $this->isSigned = true;
        }

        $hiddenItemsTypes = [
            Entity\OfficialLetter::TYPE_REQUEST_TIME,
            Entity\OfficialLetter::TYPE_REQUEST_COMMITTED,
            Entity\OfficialLetter::TYPE_REQUEST_CONFIRMED,
        ];

        $this->showItens = !in_array($type,  $hiddenItemsTypes);
        
    }
    
    /**
     * Método para escrever o ofício
     * 
     * @return void
     */
    public function writeOfficialLetter(){
        
        $this->orientation = 'P';
        $this->fullBackground = true;
        $defaultConfig = (new Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];
        $defaultFontConfig = (new Mpdf\Config\FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];
        $dir = __DIR__ . '/../../assets/docpdf';
        
        $this->mpdf = new \Mpdf\Mpdf([
            'mode' => 'pt-BR',
            'format' => 'A4',
            'margin_left' => 5,
            'margin_right' => 5,
            'margin_top' => 46,
            'margin_bottom' =>20,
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
        
        $this->mpdf->SetCreator('sigarp.com');
        if (isset($_SESSION['name'])) {
            $this->mpdf->SetAuthor($_SESSION['name']);
        } 
        $this->mpdf->SetTitle($this->title);
        $this->mpdf->SetProtection(array('print'));
        $this->mpdf->WriteHTML($this->getCSS(), 1);
        $this->mpdf->SetHTMLHeader($this->getHeader());      
        $this->mpdf->SetHTMLFooter($this->getFooter());
        if($this->isSigned){
            $this->mpdf->SetWatermarkText($this->number);
            $this->mpdf->showWatermarkText = true;
            $this->mpdf->watermarkTextAlpha = 0.09;
        }
        $this->mpdf->WriteHTML($this->getBodyOfficeRequest());
        if($this->isSigned){
            $this->mpdf->WriteHTML($this->getSignature());
        }
        $this->mpdf->Output($this->fileName.'.pdf', 'I');
    }


    /**
     * Método para retornar o css do Officio
     */
    private function getCSS() {
        $background = 'background_oficio_'.$this->orientation.'.jpg';
        $resize = 6;
        $css = 'body {';
            $css.= 'color: #181c32';
            $css.= 'font-family: productsans;';
            $css.= 'background:url('.base_url('assets/docpdf/'.$background).') no-repeat;';
            $css.= 'background-image-resolution:300dpi;';
            $css.= 'background-image-resize:'.$resize.';'; 
            $css.= 'margin: 0;';
            $css.= 'padding: 0;';
        $css.= '} ';
        $stylesheet = file_get_contents(__DIR__ . '../../../assets/docpdf/style.css');
        
        return $css.$stylesheet; 
    }

    
    private function getSignature() {
        $html= '<div class="signature"> 
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <td style="width: 32px; border: 0"> 
                                <img class="img-signature" src="'.base_url('assets/docpdf/logo_resumid_gray.png').'" alt="Assinatura">
                            </td>
                            <td style="border: 0">
                                <div class="sig-description">
                                    <p class="sig-p">Assinado por <b>'.$this->object->getSignedObject()->name.'</b> CPF <b>'.$this->object->getSignedObject()->cpf.'</b></p>
                                    <p class="sig-p">Representando '.$this->object->getSignedObject()->representedAgent->name.' em '.$this->object->getSignedAt()->format('d/m/Y H:i:s').'</p>
                                    <p class="sig-p-link">Para conferência de autenticidade e conteúdo, escaneie o <i>QR Code</i> ou acesse o <i>'.base_url('/validated/').'<b>'. $this->object->getSignedHash().'</b></i></p>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>';
        return $html;
    }


    /**
     * Método para retornar o HTML do footer do Officio
     * 
     * @return string
     */
    private function getFooter() {
        $html= '<div class="footer"  style="text-align: center; width: 100%;">';
        $html.= '<h5><i>Página {PAGENO} de {nb}</i> </h5>';
        $html.= '<span><i>Gerado em '.date('d/m/Y H:i:s').'</i></span>'; 
        $html.= '</div> ';

        return $html;
    }   

    /**
     * Método para retornar o HTML do BODY do Officio de Solicitação de 
     * Adesão à Ata de Registro de Preços
     * 
     * @return string
     */

    private function getBodyOfficeRequest() {
        $request =  $this->object->getOriginalObject();
        $totalAmount = 0;

        if(isset($request->request->id)){
            $items = $request->request->itemsRequest;
        }else{
            $items = null;
        }
        
        $html= '<section>';
        $html.= '<div style="width:100%;padding:34px 34px 0px 34px; " >';
        $html.= '<h3 class="c-blue" style="text-align:center;">'.$this->object->getName().'</h3>';
        $html.= '</div>';
        $html.= '<div style="width:100%;padding:34px ">';
        $html.= '<p style="text-align:justify;line-height: 1.5;">'.$this->object->getDescription().'</p>';
        $html.= '</div>';
        $html.= '</section>';
        if($this->showItens){
            $html.= '<section>';
            $html.= '<div style="width:100%;padding:4px 34px 34px 34px;">';
            $html.= '<p class="c-blue" style="text-align:left;">Relação de itens:</p>';
            $html.= '</div>';
            $html.= '</section>';
        }
  
        if($this->showItens){
            $html.= '<section>';
                $html.= '<table class="report" style="width: 100%; margin-left:32px; margin-right:32px;">';
                    $html.= '<thead>';
                        $html.= '<tr>';
                            $html.= '<th style="width:5%">CÓD.</th>';
                            $html.= '<th style="width:50%">ITEM</th>';
                            $html.= '<th style="width:10%">QUANTIDADE</th>';
                            $html.= '<th style="width:15%">VALOR UNI.</th>';
                            $html.= '<th style="width:20%; border-right: 0px !important;">SUB TOTAL</th>';
                        $html.= '</tr>';
                    $html.= '</thead>';
                    $html.= '<tbody>';
                    
                    if(!is_null($items)){
                        foreach ($items as $index => $item) {
                            $rowClass = ($index % 2 == 0) ? 'zebra-striped-odd' : 'zebra-striped-even'; 
                                $totalAmount =  $totalAmount + ($item->quantity*$item->amount);
                                $html.= '<tr class="' . $rowClass . '"   style="width: 100%">';
                                    $html.= '<td style="width:5%">';
                                        $html.= '<span class="text-12">'. $item->id. '</span>';
                                    $html.= '</td>';
                                    $html.= '<td style="width:50%;text-align:left;">';
                                        $html.= '<span class="text-12">'. mb_strtoupper($item->item->name). '</span><br>';
                                        $html.= '<span class="text-10"><em>Fornecedor: '.mb_strtoupper($item->supplier->name).'</em></span><br>';
                                                                       
                                    $html.= '</td>';
                                
                                    $html.= '<td style="width:10%;text-align:left;">';
                                        $html.= '<span class="text-12">'. mb_strtoupper($item->quantity). '</span><br>';
                                    $html.= '</td>';
                                    $html.= '<td style="width:15%;text-align:left;">';
                                        $html.= '<span class="text-12">R$ '. formatMoney($item->amount). '</span><br>';
                                    $html.= '</td>';
                                    $html.= '<td style="width:20%">';
                                        $html.= '<span class="text-12">R$ '. formatMoney(($item->quantity*$item->amount)). '</span>';
                                    $html.= '</td>';
                                $html.= '</tr>';
                            
                        }
                    
                    
                    } else {
                        $html.= '<tr><td colspan="5" style="height: 90px; width: 100%; margin-left:32px; margin-right:32px; "><span class="text-12">Não constam registros para a pesquisa realizada.</span></td></tr>';
                    }
                    $html.= '</tbody>';
                $html.= '</table>';
            $html.= '</section>';
        }

        if(!is_null($items) && ($this->showItens) && (!$request->request->isTargetChange)){
            $html.= '<section>';
                $html.= '<table class="office-letter-total" style="width: 100%; margin-left:28px; margin-right:30px; margin-top:10px">';
                    $html.= '<tbody>';
                        $html.= '<tr>';
                            $html.= '<td style="font-weight:600;"><span class="text-12">Total <strong>R$ '.formatMoney($request->request->amount).'</strong></span></td>';
                        $html.= '</tr>';
                    $html.= '</tbody>';
                $html.= '</table>';
            $html.= '</section>';
        }
        return $html;
    }


    /**
     * Método para retornar o HTML do HEADER do Officio.
     * 
     * Será levado em consideração a orientação para posicionar as informações 
     * @return string
     */
    private function getHeader() {
        __loadCMS("EAS");
        $EAS = new EAS();
        $html = '<header style="padding-top: 0mm;">';
            $html.= '<table width="100%" class="h-official-letter" style="vertical-align: bottom; font-size: 9pt;">';
                $html.= '<tr>';
                    $html.= '<td width="30%" ></td>';
                    $html.= '<td width="30%" class="header-title-of-letter" >';
                    $html.= '<h2 class="c-blue">'. $this->title .'<br></h2>';
                    $html.= '</td>';
                    $html.= '<td width="20%" style="text-align: right; vertical-align: top; color: #5e707d;">';
                        //$html.= '<h5 style="margin-top:20px; margin-bottom:20px">Autenticidade  asdf asdf&nbsp;</h5>';
                        $html.= '<barcode code="'.base_url('check/document/'.$EAS->encryptForUrl($this->number)).'" type="QR" class="barcode" size="1.2" error="M" disableborder="0" color="#18485d" background-color="#fffff" style="border: 1px solid #18485d"  />';
                        //$html.= '<h5 style="margin-top:20px; margin-bottom:20px">Gerado em {DATE j/m/Y}  {DATE H:i:s}</h5>';
                    $html.= '</td>';
                $html.= '</tr>';
            $html.= '</table>';
        $html.= '</header>';
        return $html;
    }

    /**
     * Cria a descrição padrão de um oficio de solicitação de adesão à Ata de Registro de Preços
     *
     * @param Request $request
     * @param boolean $isHtml
     * @return  string
     **/
    public function generateDescriptionRequest($request, $isHtml = false) {

        $description = 'Nos termos do <b>'.$request->getPriceAgreement()->getLegislation().'</b>,';
        $description.= 'o órgão público <b>'.$request->getPublicAgency()->getName().'</b>, ';
        $description.= 'inscrito no <b>CNPJ nº '.formatCpfCnpj($request->getPublicAgency()->getCnpj()).' </b> vem por meio deste, '; 
        $description.= 'informar o interesse em aderir à Ata de Registro de Preços do Pregão <b>nº '.$request->getPriceAgreement()->getNumber().'</b>, '; 
        $description.= 'referente ao edital <b>nº '.$request->getPriceAgreement()->getNoticeNumber().'</b>, '; 
        $description.= 'cujo objeto é o '.$request->getPriceAgreement()->getObjective().', ';
        $description.= 'firmada com o <b>'.$request->getPriceAgreement()->getConsortium()->getName().'</b>, '; 
        $description.= 'inscrito no <b>CNPJ nº '.formatCpfCnpj($request->getPriceAgreement()->getConsortium()->getCnpj()).'</b>, '; 
        $description.= 'para a aquisição dos itens relacionados na tabela abaixo, na modalidade <b>'.getTypeRequest($request->getType()).'</b>.';

        if (!$isHtml) {
            $description = strip_tags($description);
        }

        return $description;

    }

    /**
     * Cria a descrição padrão de um oficio de solicitação de adesão à Ata de Registro de Preços
     *
     * @param Request $request
     * @param string $type
     * @param boolean $isHtml
     * @return  string
     **/
    public function generateDescriptionUpdate($request, $type, $isHtml = false) {

        $description = 'Nos termos do <b>'.$request->getPriceAgreement()->getLegislation().'</b>, ';
        $description.= 'o órgão publico <b>'.$request->getPublicAgency()->getName().'</b>, ';
        $description.= 'inscrito no <b>CNPJ nº '.formatCpfCnpj($request->getPublicAgency()->getCnpj()).' </b> vem por meio deste, '; 
        $description.= 'informar uma modificação ('.getOfficialLetterType($type).') em sua '.getTypeRequest($request->getType()).' à Ata de Registro de Preços do Pregão <b>nº '.$request->getPriceAgreement()->getNumber().'</b>, '; 
        $description.= 'referente ao edital <b>nº '.$request->getPriceAgreement()->getNoticeNumber().'</b>, '; 
        $description.= 'cujo objeto é o '.$request->getPriceAgreement()->getObjective().', ';
        $description.= 'firmada com o <b>'.$request->getPriceAgreement()->getConsortium()->getName().'</b>, '; 
        $description.= 'inscrito no <b>CNPJ nº '.formatCpfCnpj($request->getPriceAgreement()->getConsortium()->getCnpj()).'</b>, '; 
        $description.= 'sendo assim, abaixo consta a tabela com a nova relação dos itens.';

        if (!$isHtml) {
            $description = strip_tags($description);
        }

        return $description;

    }

    /**
     * Cria a descrição padrão de um oficio de cancelamento de solicitação de adesão à Ata de Registro de Preços
     *
     * @param Request $request
     * @param boolean $isHtml
     * @return  string
     **/
    public function generateDescriptionCancelRequest($request, $isHtml = false) {

        $description = 'O órgão público <b>' . $request->getPublicAgency()->getName() . '</b>, ';
        $description .= 'inscrito no <b>CNPJ nº ' . formatCpfCnpj($request->getPublicAgency()->getCnpj()) . '</b>, vem, por meio deste, informar ao ';
        $description .= '<b>' . $request->getPriceAgreement()->getConsortium()->getName() . '</b>, ';
        $description .= 'inscrito no <b>CNPJ nº ' . formatCpfCnpj($request->getPriceAgreement()->getConsortium()->getCnpj()) . '</b>, ';
        $description .= 'o <b>cancelamento</b> do pedido de adesão <b>Nº ' . $request->getId() . '</b> ';
        $description .= 'referente à Ata de Registro de Preços do Pregão <b>nº ' . $request->getPriceAgreement()->getNumber() . '</b> ';
        $description .= 'com a seguinte justificativa: <b>' . $request->getJustification() . '</b>.';


        if (!$isHtml) {
            $description = strip_tags($description);
        }

        return $description;
    }

    public function generateDescriptionDeadlineExceededRequest($request, $isHtml=false) {
        $description = 'A Solicitação do <b>'.$request->getPublicAgency()->getName().'</b>';
        $description .= ' inscrito no <b>CNPJ nº ' . formatCpfCnpj($request->getPublicAgency()->getCnpj()) . '</b>';
        $description .= ' referente à Ata de Registro de Preços do Pregão <b>nº ' . $request->getPriceAgreement()->getNumber() . '</b> ';
        $description .= 'foi cancelada automaticamente pelo sistema pois excedeu a data limite para empenho.';

        if (!$isHtml) {
            $description = strip_tags($description);
        }

        return $description;
    }

    public function generateDescriptionDeadlineExceededItemRequest($request, $isHtml=false) {
        $description = 'A Solicitação do <b>'.$request->getPublicAgency()->getName().'</b>';
        $description .= ' inscrito no <b>CNPJ nº ' . formatCpfCnpj($request->getPublicAgency()->getCnpj()) . '</b>';
        $description .= ' referente à Ata de Registro de Preços do Pregão <b>nº ' . $request->getPriceAgreement()->getNumber() . '</b> ';
        $description .= 'do item listado abaixo, presente na solicitação de ' . getTypeRequest($request->getType()) . ' ';
        $description .= '<b>Nº ' . $request->getId() . '</b>, foi automaticamente cancelado pelo sistema pois excedeu a data limite para empenho.';

        if (!$isHtml) {
            $description = strip_tags($description);
        }

        return $description;
    }

    /**
     * Cria a descrição padrão de um oficio de cancelamento de solicitação de adesão à Ata de Registro de Preços
     *
     * @param Request $request
     * @param boolean $isHtml
     * @return  string
     **/
    public function generateDescriptionCommittedRequest($request, $isHtml = false) {

        $description = 'O órgão público <b>'.$request->getPublicAgency()->getName().'</b>, ';
        $description.= 'inscrito no <b>CNPJ nº '.formatCpfCnpj($request->getPublicAgency()->getCnpj()).' </b> vem, por meio deste, informar ao '; 
        $description.= '<b>'.$request->getPriceAgreement()->getConsortium()->getName().'</b>,';
        $description.= 'inscrito no <b>CNPJ nº '.formatCpfCnpj($request->getPriceAgreement()->getConsortium()->getCnpj()).'</b>, ';
        $description.= 'que realizou o <b>empenho</b>, na data de '.convertDateSQLtoDateBR($request->getCommittedDate()).', ';
        $description.= 'referente à '.getTypeRequest($request->getType()).', <b>Nº '.$request->getId().'</b> ';
        $description.= 'à Ata de Registro de Preços do Pregão <b>nº '.$request->getPriceAgreement()->getNumber().'</b>, '; 
        $description.= 'no valor de <b>R$ '.formatMoney($request->getAmount()).'</b>.';

        if (!$isHtml) {
            $description = strip_tags($description);
        }

        return $description;

    }

    /**
     * Cria a descrição padrão de um ofício de alerta referente ao prazo de empenho da solicitação de adesão à Ata de Registro de Preços
     *
     * @param Request $request
     * @param boolean $isHtml
     * @return string
     **/

    public function generateDescriptionDeadlineRequest($request, $isHtml = false) {
    
        $description = 'O <b>'.$request->getPriceAgreement()->getConsortium()->getName().'</b>, ';
        $description.= 'inscrito no <b>CNPJ nº '.formatCpfCnpj($request->getPriceAgreement()->getConsortium()->getCnpj()).'</b>, vem, por meio deste, ';
        $description.= 'informar ao órgão público <b>'.$request->getPublicAgency()->getName().'</b>, ';
        $description.= 'inscrito no <b>CNPJ nº '.formatCpfCnpj($request->getPublicAgency()->getCnpj()).' </b> ';
        $description.= 'que a data limite para o empenho referente à '.getTypeRequest($request->getType()).', <b>Nº '.$request->getId().'</b> ';
        $description.= 'à Ata de Registro de Preços do Pregão <b>nº '.$request->getPriceAgreement()->getNumber().'</b>, '; 
        $description.= 'é '.convertDateSQLtoDateBR($request->getDeadline()).', restando  '.calculateRemainingDays($request->getDeadline()).' dias para o prazo final.';         

        if (!$isHtml) {
            $description = strip_tags($description);
        }

        return $description;

    }


    /**
     * Cria a descrição padrão de um ofício de finalização de processo de solicitação de adesão à Ata de Registro de Preços
     *
     * @param Request $request
     * @param boolean $isHtml
     * @return string
     **/
    public function generateDescriptionFinalizedRequest($request, $isHtml = false) {

        $description = '<b>' . $request->getPriceAgreement()->getConsortium()->getName() . '</b>, ';
        $description .= 'inscrito no <b>CNPJ nº ' . formatCpfCnpj($request->getPriceAgreement()->getConsortium()->getCnpj()) . '</b>, ';
        $description .= 'vem, por meio deste, informar ao <b>' . $request->getPublicAgency()->getName() . '</b>, ';
        $description .= 'inscrito no <b>CNPJ nº ' . formatCpfCnpj($request->getPublicAgency()->getCnpj()) . '</b>, ';
        $description .= 'que o processo de <b>solicitação de adesão</b>, <b>Nº ' . $request->getId() . '</b>, ';
        $description .= 'à Ata de Registro de Preços do Pregão <b>nº ' . $request->getPriceAgreement()->getNumber() . '</b> ';
        $description .= 'foi finalizado com sucesso. O valor empenhado foi de <b>R$ ' . formatMoney($request->getAmount()) . '</b>, ';
        $description .= 'realizado na data de <b>' . convertDateSQLtoDateBR($request->getCommittedDate()) . '</b>.';

        if (!$isHtml) {
            $description = strip_tags($description);
        }

        return $description;
    }


    /**
     * Cria a descrição padrão de um ofício de confirmação de solicitação de adesão à Ata de Registro de Preços
     *
     * @param Request $request
     * @param boolean $isHtml
     * @return string
     **/
    public function generateDescriptionConfirmedRequest($request, $isHtml = false) {

        $description = 'O <b>' . $request->getPriceAgreement()->getConsortium()->getName() . '</b> ';
        $description .= 'inscrito no <b>CNPJ nº ' . formatCpfCnpj($request->getPriceAgreement()->getConsortium()->getCnpj()) . '</b>, ';
        $description .= 'vem, por meio deste, informar ao <b>' . $request->getPublicAgency()->getName() . '</b>, ';
        $description .= 'inscrito no <b>CNPJ nº ' . formatCpfCnpj($request->getPublicAgency()->getCnpj()) . '</b>, ';
        $description .= 'que o processo de solicitação de <b>'.getTypeRequest($request->getType()).' </b>, <b>Nº ' . $request->getId() . '</b>, ';
        $description .= 'à Ata de Registro de Preços do Pregão <b>nº ' . $request->getPriceAgreement()->getNumber() . '</b> ';
        $description .= 'foi <b>CONFIRMADO</b>.<br>';
        $description .= 'O valor à ser empenhado é de <b>R$ ' . formatMoney($request->getAmount()) . '</b>, ';
        $description .= 'e deve ser realizado até a data de <b>' . convertDateSQLtoDateBR($request->getDeadline()) . '</b>.';

        if (!$isHtml) {
            $description = strip_tags($description);
        }

        return $description;
    }

    /**
     * Cria a descrição padrão de um oficio de cancelamento de um item
     *
     * @param Request $request
     * @param ItemRequest $item
     * @param boolean $isHtml
     * @return  string
     **/
    public function generateDescriptionCancelItemRequest($request, $item, $actor, $isHtml = false) {

        if($actor == Entity\User::LEVEL_SUPPLIER){
            $description = 'O fornecedor <b>' . $item->getItemPriceAgreement()->getSupplier()->getName() . '</b>, ';
            $description .= 'inscrito no <b>CNPJ nº ' . formatCpfCnpj($item->getItemPriceAgreement()->getSupplier()->getCnpj()) . '</b>, ';
            $description .= 'informa ao <b>' . $request->getPriceAgreement()->getConsortium()->getName() . '</b>, ';
            $description .= 'inscrito no <b>CNPJ nº ' . formatCpfCnpj($request->getPriceAgreement()->getConsortium()->getCnpj()) . '</b>, ';
            $description .= 'o <b>cancelamento</b> do item listado abaixo, presente na solicitação de ' . getTypeRequest($request->getType()) . ' ';
            $description .= '<b>Nº ' . $request->getId() . '</b>, referente à Ata de Registro de Preços do Pregão <b>nº ' . $request->getPriceAgreement()->getNumber() . '</b>, ';
            $description .= 'feita pelo órgão público <b>' . $request->getPublicAgency()->getName() . '</b>, ';
            $description .= 'com a seguinte justificativa: <b>' . $item->getJustification() . '</b>.';

        }else{
            $description = 'O órgão público <b>' . $request->getPublicAgency()->getName() . '</b>, ';
            $description .= 'inscrito no <b>CNPJ nº ' . formatCpfCnpj($request->getPublicAgency()->getCnpj()) . '</b>, informa ao ';
            $description .= '<b>' . $request->getPriceAgreement()->getConsortium()->getName() . '</b>, ';
            $description .= 'inscrito no <b>CNPJ nº ' . formatCpfCnpj($request->getPriceAgreement()->getConsortium()->getCnpj()) . '</b>, ';
            $description .= 'o <b>cancelamento</b> do item listado abaixo, presente na solicitação de ' . getTypeRequest($request->getType()) . ' ';
            $description .= '<b>Nº ' . $request->getId() . '</b>, referente à Ata de Registro de Preços do Pregão <b>nº ' . $request->getPriceAgreement()->getNumber() . '</b>, ';
            $description .= 'com a seguinte justificativa: <b>' . $item->getJustification() . '</b>.';

        }
       

        if (!$isHtml) {
            $description = strip_tags($description);
        }

        return $description;

    }


     /**
     * Cria a descrição padrão de um oficio de cancelamento de um item
     *
     * @param Request $request
     * @param ItemRequest $item
     * @param boolean $isHtml
     * @return  string
     **/
    public function generateDescriptionConfirmedItemRequest($request, $item, $isHtml = false) {

        $description = 'A empresa <b>' .$item->getItemPriceAgreement()->getSupplier()->getName() . '</b> ';
        $description .= 'inscrita no <b>CNPJ nº ' . formatCpfCnpj($item->getItemPriceAgreement()->getSupplier()->getCnpj()) . '</b>, ';
        $description .= 'vem, por meio deste, informar ao <b>' . $request->getPublicAgency()->getName() . '</b>, ';
        $description .= 'inscrito no <b>CNPJ nº ' . formatCpfCnpj($request->getPublicAgency()->getCnpj()) . '</b>, ';
        $description .= 'que a solicitação do item descrito na tabela abaixo, presente na solicitação de <b>'.getTypeRequest($request->getType()).' </b>, <b>Nº ' . $request->getId() . '</b>, ';
        $description .= 'à Ata de Registro de Preços do Pregão <b>nº ' . $request->getPriceAgreement()->getNumber() . '</b> ';
        $description .= 'foi <b>CONFIRMADO</b>.<br>';
        $description .= 'O emprenho referente ao valor deste item deve ser realizado até a data de <b>' . convertDateSQLtoDateBR($request->getDeadline()) . '</b>.';

        if (!$isHtml) {
            $description = strip_tags($description);
        }

        return $description;

    }


    /**
     * Cria a descrição de um oficio de confirmação de uma solicitação realizada pelo consorcio com destino ao fornecedor
     *
     * @param Request $request
     * @param ItemRequest $item
     * @param boolean $isHtml
     * @return  string
     **/
    public function generateDescriptionConfirmedConsortiumItemRequest($request, $item, $isHtml = false) {

        $description = 'O <b>'.$request->getPriceAgreement()->getConsortium()->getName().'</b>, ';
        $description.= 'inscrito no <b>CNPJ nº '.formatCpfCnpj($request->getPriceAgreement()->getConsortium()->getCnpj()).'</b>, vem, por meio deste, ';
        $description.= 'informar ao fornecedor <b>'.$item->getItemPriceAgreement()->getSupplier()->getName().'</b>, ';
        $description.= 'inscrito no <b>CNPJ nº '. formatCpfCnpj($item->getItemPriceAgreement()->getSupplier()->getCnpj()).' </b> ';
        $description .= 'que a solicitação do item descrito na tabela abaixo, presente na solicitação de <b>'.getTypeRequest($request->getType()).' </b>, <b>Nº ' . $request->getId() . '</b>, ';
        $description .= 'à Ata de Registro de Preços do Pregão <b>nº ' . $request->getPriceAgreement()->getNumber() . '</b> ';
        $description .= 'foi <b>CONFIRMADO</b> pelo consórcio.<br>';
        $description .= 'Agora é necessária a sua confirmação para o andamento do processo.';

        if (!$isHtml) {
            $description = strip_tags($description);
        }

        return $description;

    }

     /**
     * Cria a descrição padrão de um oficio de empenho de um item específico 
     *
     * @param Request $request
     * @param ItemRequest $item
     * @param boolean $isHtml
     * @return  string
     **/
    public function generateDescriptionCommittedItemRequest($request, $item, $isHtml = false) {

        $description = 'O órgão público <b>'.$request->getPublicAgency()->getName().'</b>, ';
        $description.= 'inscrito no <b>CNPJ nº '.formatCpfCnpj($request->getPublicAgency()->getCnpj()).' </b> vem, por meio deste, informar ao '; 
        $description.= '<b>'.$request->getPriceAgreement()->getConsortium()->getName().'</b>,';
        $description.= 'inscrito no <b>CNPJ nº '.formatCpfCnpj($request->getPriceAgreement()->getConsortium()->getCnpj()).'</b> e ao fornecedor ';
        $description.= '<b>'.$item->getItemPriceAgreement()->getSupplier()->getName().'</b>, ';
        $description.= 'inscrito no <b>CNPJ nº '.formatCpfCnpj($item->getItemPriceAgreement()->getSupplier()->getCnpj()).'</b>, ';
        $description.= 'que realizou o <b>empenho</b>, na data de '.convertDateSQLtoDateBR($request->getCommittedDate()).', ';
        $description.= 'referente ao item listado na tabela abaixo, referente a solicitação de '.getTypeRequest($request->getType()).', <b>Nº '.$request->getId().'</b> ';
        $description.= 'à Ata de Registro de Preços do Pregão <b>nº '.$request->getPriceAgreement()->getNumber().'</b>, '; 
        $description.= 'no valor de <b>R$ '.formatMoney($item->getQuantity()*$item->getItemPriceAgreement()->getCurrentAmount()).'</b>.';

        if (!$isHtml) {
            $description = strip_tags($description);
        }

        return $description;

    }


     /**
     * Cria a descrição padrão de um oficio de finalização de solicitação de um item
     *
     * @param Request $request
     * @param ItemRequest $item
     * @param boolean $isHtml
     * @return  string
     **/
    public function generateDescriptionFinishedItemRequest($request, $item, $isHtml = false) {

        $description = 'O órgão público <b>' . $request->getPublicAgency()->getName() . '</b>, ';
        $description .= 'inscrito no <b>CNPJ nº ' . formatCpfCnpj($request->getPublicAgency()->getCnpj()) . '</b>, vem, por meio deste, informar ao ';
        $description .= '<b>' . $request->getPriceAgreement()->getConsortium()->getName() . '</b>, ';
        $description .= 'inscrito no <b>CNPJ nº ' . formatCpfCnpj($request->getPriceAgreement()->getConsortium()->getCnpj()) . '</b>, e ao fornecedor ';
        $description .= '<b>' . $item->getItemPriceAgreement()->getSupplier()->getName() . '</b>, ';
        $description .= 'inscrito no <b>CNPJ nº ' . formatCpfCnpj($item->getItemPriceAgreement()->getSupplier()->getCnpj()) . '</b>, ';
        $description .= 'que o processo referente ao item listado na tabela abaixo foi dado como <b>finalizado</b>, ';
        $description .= 'na solicitação de ' . getTypeRequest($request->getType()) . ', <b>Nº ' . $request->getId() . '</b>, ';
        $description .= 'à Ata de Registro de Preços do Pregão <b>nº ' . $request->getPriceAgreement()->getNumber() . '</b>.';


        if (!$isHtml) {
            $description = strip_tags($description);
        }

        return $description;

    }

   
}