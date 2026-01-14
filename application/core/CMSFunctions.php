<?php

use Symfony\Component\Routing\Loader\ObjectLoader;

__loadCMS("Date");
__loadCMS("TripleDES");

/**
 * Classe com funções a serem executadas no CMS
 * 
 * Parte das funções são apontamentos para funções que 
 * existem dentro do 'functions_helper'
 * 
 * 
 * @author Cledson Lodi cledson@imaxis.com.br>
 * 
 */
class CMSFunctions {


    /**
     * Retorna a data atual
     * 
     * @return \DateTime
     */
    public function getActualDate() {
        return new DateTime();
    }

     
    /**
     * Retorna mes e ano
     * 
     * @param $date
     * @return string
     */
    function dateMonthAndYear($dateSql) {
        $dateSql = $dateSql->format('Y-m-d');
        list($y, $m, $d) = explode("-", $dateSql);

        
        return  $m . "/" . $y;
    }

    

    /**
     * Retorna status inicial de um cartão
     * 
     * @return string
     */
    public function getInicialStatusCard() {
        //return Entity\Card::STATUS_PENDING;
    }


    /**
     * Retorna a data de expiração (data atual + 4 anos)
     *
     * @return DateTime
     */
    public function getExpiresIn() {
        $date = new DateTime(); 
        $date->modify('+4 years'); 
        return $date;
    }

    /**
     * Retorna o ip atual
     * 
     * @return string
     */
    public function getIp() {
        return getenv("REMOTE_ADDR");
    }



    /**
     * Retorna o HOST atual
     * 
     * @return string
     */
    public function getHost() {
        return $_SERVER['REMOTE_ADDR'];
    }

    /**
     * Retorna a Hora atual
     * 
     * @return \DateTime
     */
    public function getActualHour() {
        return new DateTime();
    }

    /**
     * Retorna um dateTimeBR
     * @param DateTime $dateTime
     * 
     * @return string
     */
    public function convertDateTimeSQLtoDateTimeBR($dateTimeSql) {
        if($dateTimeSql != null && $dateTimeSql != ''){
            try {
                return $dateTimeSql->format('d/m/Y H:i:s');
            } catch (Exception $e) {
                return '';
            }
        }
    }

    /**
     * Retorna um dateTimeBR
     * @param DateTime $dateTime
     * 
     * @return string
     */
    function convertDateTimeBRtoSQL($dateTimeBR) {
        return convertDateTimeBRtoSQL($dateTimeBR);
    }

     /**
     * Retorna um timeSQL
     * @param DateTime $dateTime
     * 
     * @return string
     */
    function convertTimeBRtoSQL($dateTimeBR) {
        return convertTimeBRtoSQL($dateTimeBR);
    }


    /**
     * Retorna um timeSQL
     * @param DateTime $dateTime
     * 
     * @return string
     */
    function convertTimeSQLtoBR($dateTimeBR) {
        return convertTimeSQLtoBR($dateTimeBR);
    }

    
    

    /**
     * retorna o status de uma reserva
     * @param string $status
     * @return string
     */
    public function getStatusDelivery($status) {
    
        $statusMap = [
            'pending' => 'Pendente',
            'preparing' => 'Preparando',
            'finished' => 'Finalizado',
            'delivered' => 'Entregue',
            'canceled' => 'Cancelado',
        ];
    
        if (isset($statusMap[$status])) {
            return $statusMap[$status];
        }
    
        return 'Desconhecido';
    
    }


    /**
     * Retorna o tipo de um ofício 
     * 
     * @param string $type
     * @return string
     */
    public function getOfficialLetterType($type) {
    
        $typeMap = [
            'item_addition' => 'Adição de Item',
            'item_remission' => 'Diminuição de Item',
            'request_new' => 'Nova Solicitação',
            'request_cancelled' => 'Cancelamento',
            'request_time' => 'Prazo Limite',
            'request_committed' => 'Emissão Empenho',
            'request_finished' => 'Processo Finalizado',
        ];
    
        if (isset($typeMap[$type])) {
            return $typeMap[$type];
        }
    
        return 'Desconhecido';
    
    }

    
    /**
     * retorna o estado brasileiro conforme a unidade federativa
     * 
     * @param string $uf
     * 
     * @return string $state
     */
    public function convertUFToState($uf) {
    
        $stateMap = [
            'AC' => 'Acre',
            'AL' => 'Alagoas',
            'AP' => 'Amapá',
            'AM' => 'Amazonas',
            'BA' => 'Bahia',
            'CE' => 'Ceará',
            'DF' => 'Distrito Federal',
            'ES' => 'Espírito Santo',
            'GO' => 'Goiás',
            'MA' => 'Maranhão',
            'MT' => 'Mato Grosso',
            'MS' => 'Mato Grosso do Sul',
            'MG' => 'Minas Gerais',
            'PA' => 'Pará',
            'PB' => 'Paraíba',
            'PR' => 'Paraná',
            'PE' => 'Pernambuco',
            'PI' => 'Piauí',
            'RJ' => 'Rio de Janeiro',
            'RN' => 'Rio Grande do Norte',
            'RS' => 'Rio Grande do Sul',
            'RO' => 'Rondônia',
            'RR' => 'Roraima',
            'SC' => 'Santa Catarina',
            'SP' => 'São Paulo',
            'SE' => 'Sergipe',
            'TO' => 'Tocantins',
        ];
    
        if (isset($stateMap[$uf])) {
            return $stateMap[$uf];
        }
    
        return 'Desconhecido';
    
    }


    /**
     * Retorna o tamanho da coluna do input de acordo com o tipo do campo 
     * @param string $type
     * @return string
     */
    public function getColumnSizePerTypeInput($type) {
    
        $columnSizeMap = [
            'string' => 'col-md-6',
            'text' => 'col-md-12',
            'tags' => 'col-md-12',
            'selectLinkEntity' => 'col-md-12',
        ];
        if (isset($columnSizeMap[$type])) {
            return $columnSizeMap[$type];
        }
        return 'col-md-6';
    }


    /**
     * Retorna a String do Status
     * 
     * @param string $status
     * @return string
     */
    public function getStatus($status) {
        if ($status == 'A') {
            return 'Ativo';
        } else if ($status == 'I') {
            return 'Inativo';
        } else if ($status == 'R') {
            return 'Restrito';
        } else if ($status == 'W') {
            return 'Aguardando';
        } else if ($status == 'D') {
            return 'Entregue';
        }
    }


    /**
     * Retorna a String do Status
     * 
     * @param string $status
     * @return string
     */
    public function getStatusImport($status) {
        if ($status == 'pending') {
            return 'Pendente';
        } else if ($status == 'confirmed') {
            return 'Confirmado';
        } else {
            return 'Desconhecido';
        }
    }

   
    /**
     * Retorna a String do do tipo da solicitação
     * 
     * @param string $status
     * @return string
     */

    function getTypeRequest($status) {
        $statusMap = [
            'accession' => 'Adesão',
            'ride' => 'Carona',
        ];
    
        return isset($statusMap[$status]) ? $statusMap[$status] : 'Tipo desconhecido';
    }

    /**
     * Retorna o nome da agência publica de uma solicitação
     * 
     * @param Entity/Request $request
     * @return string
     */
    function getPublicAgencyNameByRequest($request) {
        return $request->getPublicAgency()->getName();
    }
    

    /**
     * Retorna o nome do acordo de preço de uma solicitação
     * 
     * @param Entity/Request $request
     * @return string
     */
    function getPriceAgreementNameByRequest($request) {
        return $request->getPriceAgreement()->getName();
    }




    /**
     * Retorna a tradução de um tipo de usuário
     *
     * @param string $type
     * @return string
     */
    function getTypeUser($type) {
        $statusMap = [
            Entity\User::LEVEL_ADMINISTRATOR => "Administrador"
        ];

        return isset($statusMap[$type]) ? $statusMap[$type] : 'Desconhecido';
    }


    /**
     * Retorna a tradução dos tipos de status de uma solicitação
     *
     * @param string $type
     * @return string
     */
    function getStatusRequest($type) {
        $statusMap = [
            Entity\Request::STATUS_PENDING   => 'Pendente',
            Entity\Request::STATUS_CONFIRMED => 'Confirmado',
            Entity\Request::STATUS_COMMITTED => 'Empenhado',
            Entity\Request::STATUS_CANCELED  => 'Cancelado',
            Entity\Request::STATUS_FINISHED  => 'Finalizado',
        ];

        return isset($statusMap[$type]) ? $statusMap[$type] : 'Desconhecido';
    }

     /**
     * Retorna a tradução dos tipos de status de uma solicitação
     *
     * @param string $type
     * @return string
     */
    function getStatusIntention($type) {
        $statusMap = [
            Entity\Intention::STATUS_CONFIRMED => 'Confirmado',
            Entity\Intention::STATUS_CANCELED  => 'Cancelado',
        ];

        return isset($statusMap[$type]) ? $statusMap[$type] : 'Desconhecido';
    }


    public function renderStatusForIntentionDetail($status){

       
        $html= '<p class="form-control-detail d-inline-block text-truncate font-weight-bold detail-'.$status.'" >'.$this->getStatusIntention($status).'</p>';
      
   
        return $html;
    }

     /**
     * Retorna uma cor para o Status das reservas
     * 
     * @param string $status
     * @return string
     */

    function getColorStatus($status) {
        $statusMap = [
            'pending' => '#c17e1a',
            'confirmed' => '#2196f3',
            'preparing' => '#4255da',
            'finished' => '#19a41d',
            'delivered' => '#19a48b',
            'canceled' => '#ff1616',
        ];
    
        return isset($statusMap[$status]) ? $statusMap[$status] : '#303030';
    }

    /**
     * Retorna a String do Status de um cartão
     * 
     * @param string $status
     * @return string
     */

     function getStatusCard($status) {
        $statusMap = [
            'pending' => 'Pendente',
            'in_production' => 'Em Produção',
            'finished' => 'Finalizado',
            'active' => 'Ativado',
            'blocked' => 'Bloqueado'
        ];
    
        return isset($statusMap[$status]) ? $statusMap[$status] : 'Status desconhecido';
    }

    /**
     * Retorna o tipo de uma importação
     * 
     * @param string $type
     * @return string
     */

     function getTypeImport($type) {
        $typesMap = [
            'Item' => 'Itens',
            'Supplier' => 'Fornecedores',
        ];
    
        return isset($typesMap[$type]) ? $typesMap[$type] : 'Tipo Desconhecido';
    }

    /**
     * Retorna o nível de perfil de um usuário
     * 
     * @param string $level
     * @return string
     */

     function getLevelProfile($level) {
        $levelsMap = [
            'Administrator' => 'Administradores/Editores',
            'Autor' => 'Autores',
        ];
    
        return isset($levelsMap[$level]) ? $levelsMap[$level] : 'Tipo Desconhecido';
    }




     /**
     * Retorna o nome de uma tabela para ser exibido para o usuário 
     * tentando cria ruma referencia a uma area do sistema 
     * 
     * @param string $table
     * @return string
     */

     function getFriendlyTableName($table) {
        $tableMap = [
            'access_log' => 'Log de Acesso',
            'actions_log' => 'Log de Ações',
            'admins' => 'Administradores',
            'banks' => 'Bancos',
            'brand' => 'Marca',
            'ci_sessions' => 'Sessões CI',
            'city' => 'Cidade',
            'consortium' => 'Consórcio',
            'document_price_agreement' => 'Documentos ARP',
            'error_log' => 'Log de Erro',
            'importation' => 'Importação',
            'item' => 'Item',
            'items' => 'Itens',
            'items_price_agreement' => 'Itens das ARP',
            'items_request' => 'Itens da Solicitação',
            'notifications' => 'Notificações',
            'notify_official_letter' => 'Notificação de Ofício',
            'official_letter' => 'Carta Ofício',
            'permissions' => 'Permissões',
            'persons' => 'Pessoas',
            'price_agreement' => 'Ata Registro de Preços',
            'profiles' => 'Perfis',
            'public_agency' => 'Órgão Público',
            'rel_consortium_public_agency' => 'Relação Consórcio e Agência Pública',
            'rel_items_modules' => 'Relação de Itens e Módulos',
            'rel_price_agreement_public_agency' => 'Relação de Acordo de Preço e Agência Pública',
            'reports_log' => 'Log de Relatórios',
            'request' => 'Requisição',
            'security_log' => 'Log de Segurança',
            'supplier' => 'Fornecedor',
            'suppliers_categories' => 'Categorias de Fornecedores',
            'users' => 'Usuários',
            'users_permissions' => 'Permissões de Usuários'
        ];
    
        return isset($tableMap[$table]) ? $tableMap[$table] : null;
    }


    /**
     * Retorna o nome de uma tabela para ser atribuido ao titulo de um arquivo
     * 
     * @param string $table
     * @return string
     */

     function getFriendlyTableNameToFile($table) {
        
    
        $friendlyName = $this->getFriendlyTableName(strtolower($table));

        if ($friendlyName) {
            $friendlyName = strtoupper($friendlyName);
            $friendlyName = removeAccents($friendlyName);
            $friendlyName = str_replace(' ', '_', $friendlyName);
            $unwantedWords = [' DE ', ' E '];
            $friendlyName = str_replace($unwantedWords, ' ', $friendlyName);

            $friendlyName = preg_replace('/\s+/', '_', trim($friendlyName));
    
            return $friendlyName;
        }else{
            return 'GENERICO';
        }
    }

     /**
     * Retorna a tradução do nível de ensino do aluno
     *
     * @param string $level
     * @return string
     */
    function getEducationLevel($level) {
        $n = '';
        switch ($level) {
            case 'kindergarten' : $n = "Ensino Infantil";
                break;
            case 'kindergartenI' : $n = "Ensino Infantil I";
                break; 
            case 'kindergartenII' : $n = "Ensino Infantil II";
                break; 
            case 'kindergartenIII' : $n = "Ensino Infantil III";
                break;          
            case 'elementarySchoolI' : $n = "Ensino Fundamental I";
                break;
            case 'elementarySchoolII' : $n = "Ensino Fundamental II";
                break;
            case 'elementarySchoolIII' : $n = "Ensino Fundamental III";
                break;
            case 'highSchool' : $n = "Ensino Médio";
                break;
            case 'higherEducation' : $n = "Ensino Superior";
                break;
        }
        return $n;
    }


    /**
     * realiza uma tradução simples nas actions previstas 
     * 
     * @param string $status
     * @return string
     */

     function translateAction($action) {
        $actionMap = [
            'Consult' => 'Consultar',
            'Insert' => 'Incluir',
            'Update'  => 'Editar',
            'Delete'  => 'Deletar'
        ];
    
        return isset($actionMap[$action]) ? $actionMap[$action] : $action;
    }


     /**
     * Cria um numero para os cartões
     * 
     * @param string $entity
     * @param string $student
     * 
     * @return string
     */

    function generateCardNumber($entity, $student) {
           
        $preFix = "60";
        $year = date('y'); 
        $month = date('m'); 
        $entity = substr(str_pad($entity, 3, '0', STR_PAD_LEFT), -3);

        $cardNumber = str_pad($student, 16 - strlen($preFix.$year.$month.$entity), '0', STR_PAD_LEFT);        
        $finalNumber = $preFix.$year.$month.$entity.$cardNumber;
        return $finalNumber;
    }

    /**
     * Cria um CVV para os cartões
     * 
     * @param string $cardNumber
     * 
     * @return string $cvv
     */

    function generateCVV($cardNumber) {
      
        $cvvLength = 3;
        $currentDate = date('Ymd');
        $base = $cardNumber . $currentDate;
        $md5Hash = md5($base);
        $numericHash = preg_replace("/[^0-9]/", '', $md5Hash);
        $cvv = substr($numericHash, 0, $cvvLength);
    
        $cvv = str_pad($cvv, $cvvLength, '0', STR_PAD_RIGHT);
        return $cvv;
    }

    /**
     * Formata o numero de um cartão colocando os espaços em branco
     * 
     * @param string $cardNumber
     * 
     * @return string  $formattedNumber
     */
    function formatCreditCardNumber($cardNumber) {
        // Insere um espaço a cada 4 dígitos e remove o espaço extra no final
        $formattedNumber = rtrim(chunk_split($cardNumber, 4, ' '));
    
        return $formattedNumber;
    }


    /**
     * Converte a data de SQL para padrão brasileiro
     * 
     * @param string $date
     * @return string
     */
    public function getInstitutions($dateSql) {
        $date = new Date();
        return $date->convertDateSQLtoDateBR($dateSql);
    }


    /**
     * Converte a data de SQL para padrão brasileiro
     * 
     * @param string $date
     * @return string
     */
    public function convertDateSQLToDateBR($dateSql) {
        $date = new Date();
        return $date->convertDateSQLtoDateBR($dateSql);
    }




    /**
     * Converte a data do padrão brasileiro para SQL
     * 
     * @param string $date
     * @return string
     */
    public function convertDateBRToDateSQL($dateBr) {
        try {
            $date = new Date();
            return $date->convertDateBRtoDateSQL($dateBr);
        } catch (\Throwable $th) {
            return null;
        }
    }

    /**
     * Retorna o nível de acesso do usuário usado p
     * 
     * @return string $level
     */
    public function getCurrentUserLevel() {
        return $_SESSION['level'];
    }


     /**
     * Retorna o nível de acesso do usuário usado p
     * 
     * @return int $id
     */
    public function getCurrentUserId() {
        return $_SESSION['id'];
    }

    
    /**
     * Converte o objeto time em hora no padrão brasileiro
     * 
     * @param DateTime $hour
     * @return string
     */
    public function convertHourBR($hour) {
        $date = new Date();
        return $date->convertHourBR($hour);
    }

    /**
     * Trata o valor do campo inputTags, transformando em string separadas por virgula
     * 
     * @param String $value
     * @return string
     */
    function handleInputTag($value) {
        $array = json_decode($value, true);
        $valores = array();
        foreach ($array as $item) {
            $valores[] = $item['value'];
        }
        return implode(',', $valores);
    }


    

     /**
     * Usa a virgula como delimitado para retornar um opção de tamanho
     * 
     * @param String $value
     * @return string
     */
    function optionsDetail($value) {
        $options = explode(',', $value);
        $result = '';
    
        foreach ($options as $option) {
            $result .= '<span class="label label-lg label-light-primary label-inline font-weight-bold py-2">' . trim($option) . '</span> ';
        }
    
        return $result;
    }

    
    /**
     * Converte o CPNJ ou CPF para o padrão
     * 
     * @param string $cpfCnpj
     * @return string
     */
    public function formatCpfCnpj($cpfCnpj) {
        return formatCpfCnpj($cpfCnpj);
    }


    /**
     * Adiciona separadores a cada 4 caracteres
     * 
     * @param string $number
     * @return string
     */
    function formatCardNumber($number) {
        $numberFormatted = chunk_split($number, 4, ' '); // Adiciona um espaço a cada 4 dígitos
        return trim($numberFormatted); // Remove espaços extras no início e no final, se houver
    }





    /**
     * Remove todos os tipos de separadores da String
     * 
     * @param string $string
     * @return string
     */
    public function removeSeparators($string) {
        return removeSeparators($string);
    }



    /**
     * Método para formatação do telefone
     * 
     * @param string $phone
     * @return string
     */
    public function formatPhone($phone) {
        return formatPhone($phone);
    }



    /**
     * Método para formatação do celular
     * 
     * @param string $celular
     * @return string
     */
    public function formatCellPhone($cellPhone) {
        return formatCellPhone($cellPhone);
    }



    /**
     * Metodo para descriptografar a senha
     * 
     * @param string $senha
     * @return string
     */
    public function deCript($senha) {
        $tripleDES = new TripleDES();
        return $tripleDES->decrypt($senha);
    }



    /**
     * Metodo para criptografar a senha
     * 
     * @param string $senha
     * @return string
     */
    public function cript($senha) {
        $tripleDES = new TripleDES();
        return $tripleDES->encrypt($senha);
    }



    /**
     * Retorna uma mensagem para campo boolean
     * 
     * @param boolean $isTrue
     * @return string
     */
    public function getBoolean($isTrue) {
        if ($isTrue) {
            return '<strong style="color:red">Sim</strong>';
        } else {
            return '<strong style="color:green">Não</strong>';
        }
    }

    
    /**
     * Lista um valor boolean
     * 
     * @param boolean $isTrue
     * @return string
     */
    public function listBoolean($isTrue) {
        if ($isTrue) {
            return 'Sim';
        } else {
            return 'Não';
        }
    }

    

    /**
     * Método para formatação do CEP
     * 
     * @param type $postalCode
     * @return type
     */
    public function formatPostalCode($postalCode) {
        return formatPostalCode($postalCode);
    }




    



    /**
     * Método para formatação de valor double/float para monetário
     *
     * @param double $value
     * @return string
     */
    public function formatMoney($value) {
        return formatMoney($value);
    }


    
    /**
     * Método para formatação de valor double/float para monetário
     *
     * @param double $value
     * @return string6
     */
    public function formatMoney7($value) {
        return formatMoney7($value);
    }


    /**
     * Método para formatação de valor monetário para double/float
     *
     * @param string $valor
     * @return double
     */
    public function formatFloat($valor) {
        return formatFloat($valor);
    }
    
    

    /**
     * Transforma a string em maiúscula
     * 
     * @param type $string
     * @return String
     */
    public function toUpperCase($string) {
        return mb_strtoupper($string);
    }



    /**
     * Método para montagem do html de listagem do usuários
     *
     * @param Array $users
     * @return String
     */
    public function getUsersDetailView($users){
        __loadCMS("GenericCtrl");
        $html = "";
        if(count($users) > 0){
            foreach($users as $user){
                $representedAgentCtrl = new GenericCtrl($user->getUserRepresentedAgent()->getType());
                $representedAgent =  $representedAgentCtrl->getObject($user->getUserRepresentedAgent()->getRepresentedAgentId());
                $html.='<div class="d-flex align-items-center mt-2 bg-primary-o-20 rounded p-5 mb-9">';
                    $html.='<span class="svg-icon svg-icon-primary mr-5">';
                    $html.='    <span class="svg-icon svg-icon-lg">';
                    $html.='        <i class="fad fa-user-shield text-primary fa-2x"></i>';
                    $html.='    </span>';
                    $html.='</span>';
                    $html.='<a class="d-flex flex-column flex-grow-1 mr-2" href="'.base_url('admin/User/Detail/'.$user->getId()).'" target="_blank">';
                    $html.='    <div  class="font-weight-bold text-dark-75 text-hover-primary font-size-lg mb-1">'.$representedAgent->getName().'</div>';
                    $html.='    <span class="text-gray font-weight-bold">Login: '.$user->getEmail().'</span>';
                    $html.='    <span class="text-gray font-weight-bold">Nível: '.$this->getTypeUser($user->getLevel()).'</span>';
                    $html.='</a>';
                    $html.= $this->getBlocked($user->getBlocked());
                $html.='</div>';
            }
        }else{
            $html.='<div class="bg-gray-300 mt-2 py-4 px-4 font-weight-bold text-dark-50 rounded"><i class="fad fa-user-slash text-dark-50"></i>  <b>Sem usuários vinculados</b></div>';
        }
        return $html;
    }

    /**
     * Método para montagem do html do status do usuário
     *
     * @param bool $status
     * 
     * @return string  $html
     */

    private function getBlocked($blocked) {
        if ($blocked) {
            return '<span class="label label-lg label-light-danger label-inline font-weight-bold py-4"><i class="fad fa-unlock-alt text-danger"></i>&nbsp;Bloqueado</span>';
        } else {
            return '<span class="label label-lg label-light-success label-inline font-weight-bold py-2"><i class="fad fa-unlock-alt text-success"></i> &nbsp;Liberado</span>';
        }
    }

     /**
     * Método para montagem do html de listagem dos itens que compõe uma reserva
     *
     * @param Array $itens
     * @return String
     */
    public function getItemsOfKitBookingReport($itens){
        $html = "";
        foreach($itens as $i){
            $html.='<p> ('.$i->getBooking()->getKit()->getQuantityOfItem($i->getItem()->getId()).'x) '.$i->getItem()->getName().' <b>(Opc: '.$i->getOption().')</b></p><br>';
        }
        return $html;
    }

     /**
     * Método para montagem do html de listagem dos itens que compõe uma reserva
     *
     * @param Array $itens
     * @return String
     */
    public function getItemsOfKitBookingReportCsv($itens){
        $html = "";
        foreach($itens as $i){
            $html.=  '('.$i->getBooking()->getKit()->getQuantityOfItem($i->getItem()->getId()).'x) '.$i->getItem()->getName().' ( '.$i->getOption().' ) ';
        }
        return $html;
    }



    /**
     * Método para montagem do html de listagem dos itens que compõe um kit
     *
     * @param Array $itens
     * @return String
     */
    public function getItensKit($itens){
        $html = "";
        foreach($itens as $i){
            $html.='<div class="bg-success-o-50 mt-2 py-2 px-4 font-weight-bold text-success rounded">'.$i->getItem()->getName().' <b>(Quant: '.$i->getQuantity().')</b></div>';
        }
        return $html;
    }

    /**
     * Método para montagem do html de listagem dos itens de um grupo de medidas
     *
     * @param Array $itens
     * @return String 
     */
    public function getItensMensuration($mensurationItems){
        $html = "";
        foreach($mensurationItems as $mi){
            $html.= $mi->getName()." - ".$this->getGender( $mi->getGender())."<br>";
        }
        return $html;
    }

    /**
     * Método retorna os gêneros por extenso de acordo com a letra
     *
     * @param Array $itens
     * @return String 
     */
    function getGender($gender) {
        $genderMap = array(
            'F' => 'Feminino',
            'M' => 'Masculino',
            'U' => 'Unissex'
        );
    
        return isset($genderMap[$gender]) ? $genderMap[$gender] : 'Sem opção';
    }

    /**
     * Cria um encadeamento dinâmico de métodos "get" 
     * para obter o valor desejado de um registro
     *
     * @param string $filed 
     * @param Object $object
     * @return String
     */

    public function getRelationWithObject($field, $object){
        if (strpos($field, '.') === false) {
            $genericGetter = "get" . ucfirst($field);  
            return $object->$genericGetter();
        } else {
            $relation = explode(".", $field);
            foreach ($relation as $r) {
                $genericGetter = "get" . ucfirst($r);  
                $object = $object->$genericGetter();
            }
            return $object;
        }
    }


    /**
     * Cria um encadeamento dinâmico de métodos "get" 
     * para obter o valor desejado de um registro
     *  
     * @param string $filed 
     * @param Object $object
     * @return String
     */

     public function getToModelClass($field, $object){
        if (strpos($field, '.') === false) {
            $genericGetter = "get" . ucfirst($field);  
            return $object->$genericGetter();
        } 
    }


    public function getTotalAmountItemRequest($field, $object){
        return formatMoney($object->getItemPriceAgreement()->getCurrentAmount() * $object->getQuantity());
    }


    /**
     * Retorna o agente representado de acordo com o tipo do usuário 
     * 
     *
     * @param User $user
     * @return Object $representedAgent
     */

    public function getUserRepresentedAgent($user){

        $representedAgentCtrl = new GenericCtrl($user->getUserRepresentedAgent()->getType());
        $representedAgent =  $representedAgentCtrl->getObject($user->getUserRepresentedAgent()->getRepresentedAgentId());

        return $representedAgent;
        
    }

   
  
    /**
     * Retorna um numero de caracteres e remove possíveis tags html
     *
     * @param String $string 
     * @param int $maxChars 
     * 
     * @return String
     */
    public function getFirstNChars($string, $maxChars = 100) {
        // Remove qualquer HTML
        $string = strip_tags($string);
    
        // Verifica se a string é mais longa que o limite máximo de caracteres
        if (strlen($string) > $maxChars) {
            // Pega apenas os primeiros N caracteres
            $string = substr($string, 0, $maxChars);
    
            // Certifique-se de que a string não termine em meio a uma palavra
            $lastSpace = strrpos($string, ' ');
            if ($lastSpace !== false && $lastSpace > ($maxChars - 10)) { // Ajuste o valor conforme necessário
                $string = substr($string, 0, $lastSpace);
            }
    
            // Adiciona reticências se a string original era mais longa que o limite
            $string .= '...';
        }
    
        return $string;
    }


    /**
     * Retorna a descrição da diferença de tempo entre duas datas
     *
     * @param string $startDate
     * @param string $endDate
     * @return string
     */
    public function getTimeDifferenceDescription($startDate, $endDate) {
        $start = new DateTime($startDate);
        $end = new DateTime($endDate);
        
    
        $interval = $start->diff($end);
    
     
        if ($interval->invert == 1) {
            return "O tempo já expirou.";
        }

        $timeComponents = [
            'y' => ['ano', 'anos'],
            'm' => ['mês', 'meses'],
            'd' => ['dia', 'dias']
        ];
    
        $result = [];
    
        foreach ($timeComponents as $key => $labels) {
            if ($interval->$key > 0) {
                $result[] = $interval->$key . ' ' . ($interval->$key > 1 ? $labels[1] : $labels[0]);
            }
        }

        if (empty($result)) {
            return "Menos de um dia restante.";
        }
    
        return implode(', ', $result);
    }

    /**
     * Gera uma Url amigável de acordo com um titulo e um id
     * de modo que sempre ficará o "id" na frente separado por um hífen e o título
     * 
     * @param int $id
     * @param string $title
     * 
     * @return string $friendlyUrl
     */

    function generateFriendlyUrl($id, $title) {
        $title = strtolower($title);
    
        $title = preg_replace('/[áàâãäå]/u', 'a', $title);
        $title = preg_replace('/[éèêë]/u', 'e', $title);
        $title = preg_replace('/[íìîï]/u', 'i', $title);
        $title = preg_replace('/[óòôõö]/u', 'o', $title);
        $title = preg_replace('/[úùûü]/u', 'u', $title);
        $title = preg_replace('/[ç]/u', 'c', $title);
        $title = preg_replace('/[ñ]/u', 'n', $title);
        $title = preg_replace('/[^a-z0-9\s-]/', '', $title); // Remove caracteres especiais
        $title = preg_replace('/[\s-]+/', '-', $title); // Substitui espaços por hífens
    
        $title = trim($title, '-');

        // Concatena o ID com o título amigável
        $friendlyUrl = $id . '-' . $title;
    
        return $friendlyUrl;
    }

    /**
     * Gera uma parte de uma url amigável
     * 
     * @param string $string
     * 
     * @return string $friendlyUrl
     */
    function generatePartialFriendlyUrl($string) {
        $string = mb_strtolower($string, 'UTF-8');
    
        $unwanted_array = [
            'á' => 'a', 'à' => 'a', 'ã' => 'a', 'â' => 'a', 'ä' => 'a',
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i',
            'ó' => 'o', 'ò' => 'o', 'õ' => 'o', 'ô' => 'o', 'ö' => 'o',
            'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'ü' => 'u',
            'ç' => 'c', 'ñ' => 'n',
            'Á' => 'a', 'À' => 'a', 'Ã' => 'a', 'Â' => 'a', 'Ä' => 'a',
            'É' => 'e', 'È' => 'e', 'Ê' => 'e', 'Ë' => 'e',
            'Í' => 'i', 'Ì' => 'i', 'Î' => 'i', 'Ï' => 'i',
            'Ó' => 'o', 'Ò' => 'o', 'Õ' => 'o', 'Ô' => 'o', 'Ö' => 'o',
            'Ú' => 'u', 'Ù' => 'u', 'Û' => 'u', 'Ü' => 'u',
            'Ç' => 'c', 'Ñ' => 'n'
        ];
        $string = strtr($string, $unwanted_array);
        $string = preg_replace('/\d+/', '', $string);
        $string = preg_replace('/[^a-z\s-]/', '', $string);
        $string = preg_replace('/\s+/', ' ', $string);
        $string = str_replace(' ', '-', $string);
        $string = trim($string, '-');
    
        return $string;
    }

    /**
     * Retorna o ID de um registro a partir de uma URL amigável
     *
     * @param Object $consortium
     *
     * @return string $url
     *
     */
    function getFriendlyUrlConsortium($consortium) {
        return '<div class="input-group">
                    <input type="text" class="form-control" value="'.base_url('consorcio/'.$consortium->getId().'-'.$consortium->getFriendlyUrl()).'" disabled>
                    <div class="input-group-append">
                        <a href="'.base_url('consorcio/'.$consortium->getId().'-'.$consortium->getFriendlyUrl()).'" target="_blank" class="btn btn-primary" type="button"><i class="fad fa-external-link-alt"></i></a>
                    </div>
                </div>';
    }

    

    /**
     * Retorna o ID de um registro a partir de uma URL amigável
     *
     * @param string $friendlyUrl
     *
     * @return int $id
     *
     */
    function getIdByFriendlyUrl($friendlyUrl) {
        $id = explode('-', $friendlyUrl)[0];
        return is_numeric($id) ? (int) $id : null;
    }

    /**
     * Método para montagem do html de listagem de itens vinculados a uma Ata
     *
     * @param Array $items
     * @return String
     */
    public function getItemsOfPriceAgreement($items){
        if(is_null($items) || empty($items)){
            $html='<div class="row bg-light rounded-lg mr-1 ml-1 pt-2 mb-12">
                        <div class="text-center w-100 m-4">
                            <h5 class="text-dark-50">Sem Itens Vinculados.</h5>
                        </div>
                    </div>';  
        }else{
            $html='<div class="row rounded-lg mr-1 ml-1  mb-12">';
                $html.='<div class="col-md-12 pl-0 pr-0">';
                    $html.='<div class="table-responsive">';
                            $html.='<table class="table align-middle mb-0 bg-white table-vertical-center " style="min-width: 860px;">';
                                $html.='<thead class="bg-primary text-white">
                                            <tr>
                                                <th>Item</th>
                                                <th>Quantidade</th>
                                                <th>Valor</th>
                                            </tr>
                                        </thead>';
                                $html.='<tbody>';
                                        foreach($items as $i){
                                            $html.='<tr>
                                                        <td>
                                                            <div class="d-flex align-items-center">';
                                                                if(!empty($i->getItem()->getImage())){

                                                                    $html.='<div class="symbol symbol-60 symbol-2by3 flex-shrink-0 mr-4">
                                                                                <div class="symbol-label" style="background-image: url('.mountImageUploadUrl($i->getItem()->getImage(),'items', $i->getItem()->getId()).')">
                                                                                    <i class="fad fa-pallet text-primary fa-2x"></i>
                                                                                </div>
                                                                            </div>';        

                                                                }else{
                                                                    $html.='<div class="symbol symbol-60 symbol-2by3 flex-shrink-0 mr-4">
                                                                                <div class="symbol-label" style="background-image: url()">
                                                                                    <i class="fad fa-pallet text-primary fa-2x"></i>
                                                                                </div>
                                                                            </div>';
                                                                }         
                                                                $html.= '<div class="ms-3">
                                                                            <a class="text-dark-75 font-weight-bolder text-hover-primary font-size-lg mb-2"  href="'.base_url('admin/ItemPriceAgreement/Detail/'.$i->getId()).'" target="_blank">'.$i->getId().' - '.$i->getItem()->getName().'</a>
                                                                            <p class="text-dark-50 font-weight-bold font-size-sm my-1">'.$i->getSupplier()->getName().'</p>
                                                                            <p class="text-dark-50 font-weight-bold font-size-sm my-1">CNPJ:'.$this->formatCpfCnpj($i->getSupplier()->getCnpj()).'</p>
                                                                        </div>
                                                            </div>
                                                        </td>
                                                        <td class="justify-content-center align-items-center">
                                                            <span class="label label-xl label-light-primary label-inline my-lg-0 my-2 text-primary font-weight-bolder">'.$i->getInitialQuantity().' un</span>
                                                        </td>
                                                        <td class="justify-content-center align-items-center" style="height:100%">
                                                            <span class="label label-xl label-light-primary label-inline my-lg-0 my-2 text-primary font-weight-bolder" style="margin-bottom: 4px !important;">R$ '.$this->formatMoney($i->getCurrentAmount()).'</span>
                                                        </td>
                                                    </tr>';
                                        } 
                                $html.='</tbody>
                                    </table>';
                    $html.='</div>';
                $html.='</div>';                   
            $html.='</div>';                 
        }            

       

        return $html;
    }

    /**
     * Método para montagem do html de listagem de itens de uma intenção de registro de preço
     *
     * @param Array $itemsIntention
     * @return String
     */
    public function getItemsIntention($itemsIntention){

        if(is_null($itemsIntention) || empty($itemsIntention)){
            $html='<div class="row bg-light rounded-lg mr-1 ml-1 pt-2 mb-12">
                        <div class="text-center w-100 m-4">
                            <h5 class="text-dark-50">Sem Itens Vinculados.</h5>
                        </div>
                    </div>';  
        }else{
            $html='<div class="row rounded-lg mr-1 ml-1 mb-12">
                        <div class="col-md-12 pl-0 pr-0">
                            <div class="table-responsive">
                                <table class="table table-head-custom table-head-bg  table-vertical-center">
                                    <thead>
                                        <tr class="text-left text-uppercase">
                                            <th class="min-w-250px">Item</th>
                                            <th class="text-center w-250px min-w-250px">Quant. Solicitada</th>
                                        </tr>
                                    </thead>
                                    <tbody>';
                                    
                                    foreach($itemsIntention as $itemIntention){    
                                        $html.='<tr class="item">
                                                    <td class="pl-0 py-4">
                                                        <div class="d-flex align-items-center">
                                                            <div class="symbol symbol-45 symbol-light mr-4">
                                                                <span class="symbol-label">';
                                                                if(!empty($itemIntention->getItemIntentionRegisterPrice()->getItem()->getImage())){
                                                                    $html.='<img class="h-75 align-self-end" src="'.mountImageUploadUrl($itemIntention->getItemIntentionRegisterPrice()->getItem()->getImage(),'items', $itemIntention->getItemIntentionRegisterPrice()->getItem()->getId()).'" >';
                                                                }else{
                                                                    $html.='<i class="fad fa-pallet text-primary"></i>';
                                                                }
                                                        $html.='</span>
                                                            </div>
                                                            <div>
                                                                <a href="'.base_url('admin/Item/Detail/'.$itemIntention->getItemIntentionRegisterPrice()->getItem()->getId()).'" class="text-dark-75 font-weight-bolder text-hover-primary mb-1 font-size-xs" target="_blank">'.$itemIntention->getItemIntentionRegisterPrice()->getItem()->getId().' - '.$itemIntention->getItemIntentionRegisterPrice()->getItem()->getName().'</a>
                                                                <span class="text-muted font-weight-bold d-block font-size-xs">'.summarizeText($itemIntention->getItemIntentionRegisterPrice()->getItem()->getDescription(), 120).'</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                
                                                    <td class="text-center align-middle w-225px">
                                                    <p class="form-control-detail d-inline-block text-truncate font-weight-bold mt-2">'.$itemIntention->getQuantity().'</p>
                                                    </td>
                                                </tr>';
                                    }
                            $html.='</tbody>
                            </table>
                        </div>
                    </div>
                </div>';
        }            
        return $html;
    }


     /**
     * Método para montagem do html de listagem de itens de uma IRP
     *
     * @param Array $items
     * @return String
     */
    public function getItemsOfIRP($items){
        if(is_null($items) || empty($items)){
            $html='<div class="row bg-light rounded-lg mr-1 ml-1 pt-2 mb-12">
                        <div class="text-center w-100 m-4">
                            <h5 class="text-dark-50">Sem Itens Vinculados.</h5>
                        </div>
                    </div>';  
        }else{
            $html='<div class="row rounded-lg mr-1 ml-1  mb-12">';
                $html.='<div class="col-md-12 pl-0 pr-0">';
                    $html.='<div class="table-responsive">';
                            $html.='<table class="table align-middle mb-0 bg-white table-vertical-center " style="min-width: 860px;">';
                                $html.='<thead class="bg-primary text-white">
                                            <tr>
                                                <th>Item</th>
                                            </tr>
                                        </thead>';
                                $html.='<tbody>';
                                        foreach($items as $i){
                                            $html.='<tr>
                                                        <td>
                                                            <div class="d-flex align-items-center">';
                                                                if(!empty($i->getItem()->getImage())){

                                                                    $html.='<div class="symbol symbol-60 symbol-2by3 flex-shrink-0 mr-4">
                                                                                <div class="symbol-label" style="background-image: url('.mountImageUploadUrl($i->getItem()->getImage(),'items', $i->getItem()->getId()).')">
                                                                                    <i class="fad fa-pallet text-primary fa-2x"></i>
                                                                                </div>
                                                                            </div>';        

                                                                }else{
                                                                    $html.='<div class="symbol symbol-60 symbol-2by3 flex-shrink-0 mr-4">
                                                                                <div class="symbol-label" style="background-image: url()">
                                                                                    <i class="fad fa-pallet text-primary fa-2x"></i>
                                                                                </div>
                                                                            </div>';
                                                                }         
                                                                $html.= '<div class="ms-3">
                                                                            <a class="text-dark-75 font-weight-bolder text-hover-primary font-size-lg mb-2"  href="'.base_url('admin/Item/Detail/'.$i->getItem()->getId()).'" target="_blank">'.$i->getItem()->getId().' - '.$i->getItem()->getName().'</a>
                                                                            <p class="text-dark-50 font-weight-bold font-size-sm my-1">'.summarizeText($i->getItem()->getDescription(),160).'</p>
                                                                        </div>
                                                            </div>
                                                        </td>
                                                        
                                                    </tr>';
                                        } 
                                $html.='</tbody>
                                    </table>';
                    $html.='</div>';
                $html.='</div>';                   
            $html.='</div>';                 
        }            

       

        return $html;
    }


    /**
     * Método para montagem do html de listagem dos itens associados a um oficio 
     *
     * @param Array $items
     * @return String
     */
    public function getItensOfficeLetter($officialLetter){

        $request = json_decode($officialLetter);
        $totalAmount = 0;

        if(isset($request->request->id)){
            $items = $request->request->itemsRequest;
        }else{
            $items = null;
        }

        if(is_null($items) || empty($items)){
            $html='<div class="row bg-light rounded-lg mr-1 ml-1 pt-2 mb-12">
                        <div class="text-center w-100 m-4">
                            <h5 class="text-dark-50">Sem Itens Vinculados.</h5>
                        </div>
                    </div>';  
        }else{
            $html='<div class="row rounded-lg mr-1 ml-1 mb-12 mt-8">';
                $html.='<div class="col-md-12 pl-0 pr-0">';
                    $html.='<div class="table-responsive">'; 
                            $html.='<table class="table align-middle mb-0 bg-white table-vertical-center table-striped" style="min-width: 860px;">';
                                $html.='<thead class="bg-primary text-white">
                                            <tr>
                                                <th style="width:5%">CÓD.</th>
                                                <th style="width:50%">ITEM</th>
                                                <th style="width:10%">QUANTIDADE</th>
                                                <th style="width:15%">VALOR UNI.</th>
                                                <th style="width:20%; border-right: 0px !important; text-align:center">SUB TOTAL</th>
                                            </tr>
                                        </thead>';
                                $html.='<tbody>';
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
                                                $html.= '<td style="width:20%;text-align:center">';
                                                    $html.= '<span class="text-12">R$ '. formatMoney(($item->quantity*$item->amount)). '</span>';
                                                $html.= '</td>';
                                            $html.= '</tr>';
                                        
                                    }
                                
                                
                                } else {
                                    $html.= '<tr><td colspan="5" style="height: 90px; width: 100%; margin-left:32px; margin-right:32px; "><span class="text-12">Não constam registros para a pesquisa realizada.</span></td></tr>';
                                }
                                $html.='</tbody>
                                    </table>';
                    $html.='</div>';
                $html.='</div>';                   
            $html.='</div>';                 
        }            
        return $html;    
    }


    /**
     * Método para montagem do html de listagem de itens vinculados a uma Ata
     *
     * @param Array $relPriceAgreementPublicAgencies
     * @return String
     */
    public function getPublicAgenciesOfPriceAgreement($relPriceAgreementPublicAgencies){

        if(is_null($relPriceAgreementPublicAgencies) || empty($relPriceAgreementPublicAgencies)){
            $html='<div class="row bg-light rounded-lg mr-1 ml-1 pt-2 mb-12">
                        <div class="text-center w-100 m-4">
                            <h5 class="text-dark-50">Sem Órgãos Públicos Vinculados.</h5>
                        </div>
                    </div>';  
        }else{
            $html='<div class="row bg-light rounded-lg mr-1 ml-1 pt-6 mb-12">';

            foreach($relPriceAgreementPublicAgencies as $rel){
                $publicAgency = $rel->getPublicAgency();
                $html.='<div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="card card-custom card-stretch gutter-b bg-primary-o-40">
                                <div class="card-body pt-5 pb-5">
                                    <div class="d-flex align-items-center flex-wrap mb-0">
                                        <div class="d-flex flex-column flex-grow-1 mr-2">
                                            <span class="font-weight-bolder text-primary text-hover-primary font-size-sm">'.$publicAgency->getName().'</span>
                                            <span class="font-weight-bold text-dark-50 font-size-sm">CNPJ:'.formatCpfCnpj( $publicAgency->getCnpj()).' </span>
                                        </div>
                                    </div>
                                </div>
                            </div>    
                        </div>';

            }

            $html.='</div>';
        }

        

        return $html;
    }

    /**
     * Método para montagem do html de listagem de documentos
     *
     * @param Array $documents
     * @return String
     */
    public function documentsARPs($documents){
       
        if(is_null($documents)|| empty($documents)){
            $html='<div class="row bg-light rounded-lg mr-1 ml-1 pt-2 mb-12">
                        <div class="text-center w-100 m-4">
                            <h5 class="text-dark-50">Não encontramos documentos anexados.</h5>
                        </div>
                    </div>';       
            }else{

            $html='<div class="row bg-light rounded-lg mr-1 ml-1 pt-6 mb-12">';
            foreach($documents as $doc){
                $html.='<div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">	
                                <div class="card card-custom gutter-b card-stretch flex">
                                    <div class="card-body">
                                        <a  href="'.base_url('admin/DocumentPriceAgreement/Detail/'.$doc->getId()).'" target="_blank" class="d-flex flex-column align-items-center text-center">
                                            <i class="fad '.getIconByExtension($doc->getFile()).' text-primary fa-4x"></i>
                                            <span class="text-dark-75 font-weight-bold mt-4 font-size-sm">'.$doc->getName().'</span>
                                            <span class="font-weight-bold text-dark-50 font-size-sm d-inline-block text-truncate w-100" >'.$doc->getFile().' </span>
                                        </a>
                                    </div>
                                </div>
                            </div>';
            }
    
            $html.='</div>';
        }
        return $html;
    }

     /**
     * Retorna a descrição 
     *
     * @param Array $documents
     * @return String
     */
    public function descriptionOfficialLetter($officialLetter){
        $html = '<div class="col-lg-12 col-sm-12">';
        $html.= '<div class="form-group">';
        $html.= '<label>Descrição</label>';
        $html.= '<div class="form-control-detail-text ">'.$officialLetter->getId().'</div>';
        $html.= '</div>';
        $html.= '</div>';
        return $html;
    }


    /**
     * Montagem do html da descrição do texto de uma ação em uma solicitação baseado em seu status 
     *
     * @param string $status
     * @return string
     */
    function composeTextActionRequest($status) {
        $statusMap = [
            "pending" => '<span class="text-warning font-weight-bold">Pendente<span class="font-weight-normal text-dark-75">, ou seja, a solicitação ainda está aguardando a confirmação do gestor do consórcio.</span></span>',
            "confirmed" => '<span class="text-primary font-weight-bold">Confirmado<span class="font-weight-normal text-dark-75">, ou seja, a solicitação já foi confirmada pelo órgão gestor, e os fornecedores foram notificados. Agora é necessário aguardar a confirmação de cada fornecedor e, posteriormente, realizar o empenho.</span></span>',
            "committed" => '<span class="text-success font-weight-bold">Empenhado</span>',
            "canceled" => '<span class="text-danger font-weight-bold">Cancelado</span>',
            "finished" => '<span class="text-info font-weight-bold">Finalizado</span>',
        ];
    
        return $statusMap[$status] ?? '<span class="text-muted font-weight-bold">Desconhecido</span>';
    }


    /**
     * Renderiza o html para o botão de complemento da importação
     *
     * @param Array $documents
     * @return String
     */
    public function renderButtonImportationTools($importation){
        $enable = false;
        if($importation->getStatus() == Entity\Importation::STATUS_CONFIRMED && $importation->getType() == Entity\Importation::TYPE_ITEMS){
           $enable = true;
        }
        $html= '<label>Ferramenta Complementar</label>';
        $html.= '<div class="mt-0">';
        if($enable){
            $html.= '<a href="'.base_url('admin/Quantitative/Tool/').$importation->getId().'" class="btn btn-light btn-text-primary btn-hover-text-primary font-weight-bold"><i class="fad fa-file-import text-info"></i> Gerar Quantitativos</a>';
        }else{
            $html.= '<button class="btn btn-secondary font-weight-bold" disabled><i class="fad fa-file-import "></i> Gerar Quantitativos</button>';
        }
       
        $html.= '</div>';
        if(!$enable){
            $html.= '<span class="form-text text-danger">A importação precisa ser do tipo "Itens" e precisa estar "Confirmada".</span>';
        }
        
        return $html;
    }


    public function convertDateTimeBRtoDateTimeSQL($dateTime) {
        list($date, $time) = explode(" ", $dateTime);
        list($d, $m, $y) = explode("/", $date);
        return new DateTime($y . "-" . $m . "-" . $d." ".$time);
    }


    public function getPreferentialPayment($status) {
        $statusMap = [
            'S' => 'Sim',
            'N' => 'Não',
            'P' => 'Parcelado',
        ];
        return isset($statusMap[$status]) ? $statusMap[$status] : 'Desconhecido';
    }


    public function getDocumentStatus($status) {
        $statusMap = [
            Entity\Document::STATUS_DRAFT   => '<span class="label label-lg label-light-warning label-inline font-weight-bold py-2 ml-5"><i class="far fa-file text-warning"></i>&nbsp;Rascunho</span>',
            Entity\Document::STATUS_WAITING_APPROVAL => '<span class="label label-lg label-light-primary label-inline font-weight-bold py-2 ml-5"><i class="fad fa-user-clock text-primary"></i>&nbsp;Aguardando Homologação</span>',
            Entity\Document::STATUS_WAITING_PUBLICATION => '<span class="label label-lg label-light-success label-inline font-weight-bold py-2 ml-5"><i class="fad fa-calendar-day text-success"></i>&nbsp;Aguardando Publicação</span>',
            Entity\Document::STATUS_CANCELED  => '<span class="label label-lg label-light-danger label-inline font-weight-bold py-2 ml-5"><i class="fad fa-times-circle text-danger"></i>&nbsp;Cancelado</span>',
            Entity\Document::STATUS_REJECTED  => '<span class="label label-lg label-light-danger label-inline font-weight-bold py-2 ml-5"><i class="fad fa-times-circle text-danger"></i>&nbsp;Rejeitado</span>',
            Entity\Document::STATUS_PUBLISHED  => '<span class="label label-lg label-light-success label-inline font-weight-bold py-2 ml-5"><i class="fad fa-check-circle text-success"></i>&nbsp;Publicado</span>',
        ];
        return isset($statusMap[$status]) ? $statusMap[$status] : '<span class="label label-lg label-light-secondary label-inline font-weight-bold py-2 ml-5"><i class="fad fa-question-circle text-secondary"></i>&nbsp;Desconhecido</span>';
    }


    /**
     * Retorna o html do tipo de uma edição
     * 
     * @param string $type
     * @return string $html
     */
    public function getEditionType($type) {
        $typeMap = [
            Entity\Edition::TYPE_ORDINARY  => '<span class="label label-lg label-light-primary label-inline font-weight-bold py-2"><i class="fad fa-user-clock text-primary"></i>&nbsp;Ordinária</span>',
            Entity\Edition::TYPE_EXTRAORDINARY => '<span class="label label-lg label-light-success label-inline font-weight-bold py-2"><i class="fad fa-calendar-day text-success"></i>&nbsp;Extraordinária</span>',
        ];
        return isset($typeMap[$type]) ? $typeMap[$type] : '<span class="label label-lg label-light-secondary label-inline font-weight-bold py-2"><i class="fad fa-question-circle text-secondary"></i>&nbsp;Desconhecido</span>';
    }

} 