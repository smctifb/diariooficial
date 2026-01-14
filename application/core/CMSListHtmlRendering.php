<?php

/**
 * Classe para Renderizaçõ de HTML nas Listagens do CMS
 * 
 * @author Cledson Lodi <cledson@imaxis.com.br>
 */
class CMSListHtmlRendering extends CMSFunctions {


    /**
     * Renderiza o objeto 
     *
     * @param Object $reflectionClass
     * @param Object $object
     * @param string $render
     * @return Object
     */
    public function getHtmlRendering($reflectionClass, $object, $render) {
        if (preg_match_all("/{{.*?}}/", $render, $m)) {
            foreach ($m as $varname) {
                foreach ($varname as $var) {
                    if (strpos($var, '|') === false) {
                        if (strpos($var, '.') === false) {
                            $typeProperty = $reflectionClass->getProperty(str_replace('{', '', str_replace('}', '', $var)));
                            $typeProperty->setAccessible(true);
                            $data = $typeProperty->getValue($object);
                            if ($data instanceof DateTime) {
                                $data = $data->format('d/m/Y');
                            }
                            $render = str_replace($var, $data, $render);
                        } else {
                            $relation = explode(".", str_replace('{', '', str_replace('}', '', $var)));
                            $typeProperty = $reflectionClass->getProperty($relation[0]);
                            $typeProperty->setAccessible(true);
                            $data = $typeProperty->getValue($object);
                            if ($data != null) {
                                $method = "get" . ucfirst($relation[1]);
                                $render = str_replace($var, call_user_func_array(array($data, $method), array()), $render);
                            } else {
                                $render = '';
                            }
                        }
                    } else {
                        $options = explode("|", str_replace('{', '', str_replace('}', '', $var)));
                        $function = $options[1];
                        
                        if($function == 'getRelationWithObject'){
                            $valor = $this->$function($options[0], $object);
                            $render = str_replace($var, $valor, $render);
                        }else{
                            if (strpos($options[0], '.') === false) {
                            
                                $typeProperty = $reflectionClass->getProperty($options[0]);
                                $typeProperty->setAccessible(true);
                                
                                $valor = $this->$function($typeProperty->getValue($object), $object);
                                $render = str_replace($var, $valor, $render);
                            
                            } else {

                                $relation = explode(".", $options[0]);
                                $typeProperty = $reflectionClass->getProperty($relation[0]);
                                $typeProperty->setAccessible(true);
                                $data = $typeProperty->getValue($object);                            
                                $method = "get" . ucfirst($relation[1]);   
                                $valor = null;
                                if ($data != null) {
                                    $valor = $this->$function(call_user_func_array(array($data, $method), array()), $object);
                                }
                                $render = str_replace($var, $valor, $render);
                            
                            }
                        }
                    }
                }
            }
        }
        return $render;
    }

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
    
    public function formatCpfCnpj($doc){
        return formatCpfCnpj($doc);
    }

    public function formatCreditCardNumber($number){
        __loadCMS("CMSFunctions");
        $function = new CMSFunctions();
        return $function->formatCreditCardNumber($number);
    }

    public function convertDateSQLToDateBR($date){
        __loadCMS("CMSFunctions");
        $function = new CMSFunctions();
        return $function->convertDateSQLToDateBR($date);
    }

    
    /**
     * Retorna o nome e o tipo do agente representado 
     * 
     *
     * @param UserRepresentedAgent $userRepresentedAgent
     * @return String $nameAndType
    **/

    public function getUserNameAndType($userRepresentedAgent){
        $representedAgent =  $this->getUserRepresentedAgent($userRepresentedAgent->getUser());
        return $representedAgent->getName() . " - " . $userRepresentedAgent->getTypeInPt();
    }


    
    private function getStatusRenderHtml($status) {
        $statusMap = [
            'A' => '<span class="label label-lg label-light-success label-inline font-weight-bold py-2"><i class="fad fa-check-circle text-success"></i>&nbsp;Ativo</span>',
            'I' => '<span class="label label-lg label-light-danger label-inline font-weight-bold py-2"><i class="fad fa-times-circle text-danger"></i>&nbsp;Inativo</span>',
            'R' => '<span class="label label-lg label-light-warning label-inline font-weight-bold py-2"><i class="fad fa-exclamation-circle text-warning"></i> &nbsp;Restrito</span>',
        ];
        return isset($statusMap[$status]) ? $statusMap[$status] : '<span class="label label-lg label-light-primary label-inline font-weight-bold py-2"><i class="fad fa-exclamation-circle text-primary"></i> &nbsp;Desconhecido</span>';
    }


    private function getPower($p) {
        $statusMap = [
            'E' => 'Poder Executivo',
            'L' => 'Poder Legislativo',
        ];
        return isset($statusMap[$p]) ? $statusMap[$p] : 'Desconhecido';
    }


    /**
     * Retorna o html do status de um item
     * 
     * @param string $status
     * @return string $html
     */
    private function getStatusImportRenderHtml($status) {
    
        $statusMap = [
            'confirmed' => '<span class="label label-lg label-light-success label-inline font-weight-bold py-2"><i class="fad fa-check-circle text-success"></i>&nbsp;Importação Confirmado</span>',
            'pending' => '<span class="label label-lg label-light-warning label-inline font-weight-bold py-2"><i class="fad fa-exclamation-circle text-warning"></i> &nbsp;Falhou</span>',
        ];
    
        return isset($statusMap[$status]) ? $statusMap[$status] : '<span class="label label-lg label-light-primary label-inline font-weight-bold py-2"><i class="fad fa-exclamation-circle text-primary"></i> &nbsp;Desconhecido</span>';
    }

    /**
     * Retorna o tipo de um ofício renderizado em HTML 
     *
     * @param string $type
     * @return string
     */
    public function getOfficialLetterTypeRenderHtml($type)
    {
        $typeMap = [
            'item_addition' => '<span class="label label-lg label-light-success label-inline font-weight-bold py-2"><i class="fad fa-plus-circle text-success"></i>&nbsp;Adição de Item</span>',
            'item_remission' => '<span class="label label-lg label-light-warning label-inline font-weight-bold py-2"><i class="fad fa-minus-circle text-warning"></i>&nbsp;Diminuição de Item</span>',
            'request_new' => '<span class="label label-lg label-light-primary label-inline font-weight-bold py-2"><i class="fad fa-plus text-primary"></i>&nbsp;Nova Solicitação</span>',
            'request_cancelled' => '<span class="label label-lg label-light-danger label-inline font-weight-bold py-2"><i class="fad fa-times text-danger"></i>&nbsp;Cancelamento</span>',
            'request_time' => '<span class="label label-lg label-light-warning label-inline font-weight-bold py-2"><i class="fad fa-hourglass-half text-warning"></i>&nbsp;Prazo Limite</span>',
            'request_committed' => '<span class="label label-lg label-light-primary label-inline font-weight-bold py-2"><i class="fad fa-file-signature text-primary"></i>&nbsp;Emissão Empenho</span>',
            'request_finished' => '<span class="label label-lg label-light-success label-inline font-weight-bold py-2"><i class="fad fa-check-circle text-success"></i>&nbsp;Processo Finalizado</span>',
            'request_confirmed' => '<span class="label label-lg label-light-primary label-inline font-weight-bold py-2"><i class="fad fa-check-circle text-primary"></i>&nbsp;Confirmado</span>',
            'item_request_cancelled' => '<span class="label label-lg label-light-danger label-inline font-weight-bold py-2"><i class="fad fa-times text-danger"></i>&nbsp;Cancelamento de Item</span>',
            'item_request_confirmed' => '<span class="label label-lg label-light-primary label-inline font-weight-bold py-2"><i class="fad fa-check-circle text-primary"></i>&nbsp;Item Confirmado</span>',
            'item_request_finished' => '<span class="label label-lg label-light-success label-inline font-weight-bold py-2"><i class="fad fa-check-circle text-success"></i>&nbsp;Item Finalizado</span>',
            'item_request_committed' => '<span class="label label-lg label-light-primary label-inline font-weight-bold py-2"><i class="fad fa-file-signature text-primary"></i>&nbsp;Empenho de Item Emitido</span>',
            'item_request_confirmed_consortium' => '<span class="label label-lg label-light-primary label-inline font-weight-bold py-2"><i class="fad fa-check-circle text-primary"></i>&nbsp;Conf. Item Consórcio</span>',
            'item_request_deadline_exceeded' => '<span class="label label-lg label-light-danger label-inline font-weight-bold py-2"><i class="fad fa-times text-danger"></i>&nbsp;Cancelamento Automático</span>',
            'request_deadline_exceeded' => '<span class="label label-lg label-light-danger label-inline font-weight-bold py-2"><i class="fad fa-times text-danger"></i>&nbsp;Cancelamento Automático</span>',
        ];
    
        return isset($typeMap[$type]) ? $typeMap[$type] : '<span class="label label-lg label-light-secondary label-inline font-weight-bold py-2"><i class="fad fa-question-circle text-secondary"></i>&nbsp;Desconhecido</span>';
    }


    
   

    /**
     * Retorna a String do Status de um cartão
     * 
     * @param string $status
     * @return string $html
     */

    function getStatusCard($status) {
        $statusMap = [
            'pending' => ['Pendente', 'label-light-warning'],
            'in_production' => ['Em Produção', 'label-light-info'],
            'finished' => ['Finalizado', 'label-light-primary'],
            'active' => ['Ativado', 'label-light-info'],
            'blocked' => ['Bloqueado', 'label-light-danger']
        ];

        if (isset($statusMap[$status])) {
            $statusInfo = $statusMap[$status];
            return "<span class=\"label label-inline {$statusInfo[1]} font-weight-bold\">{$statusInfo[0]}</span>";
        }
    
        return '<span class="label label-inline label-light-dark font-weight-bold">Status desconhecido</span>';
    }


     /**
     * Retorna o tipo de um html com o tipo requisição 
     * 
     * @param string $type
     * @return string $html
     */

    function getTypeRequestRenderHtml($type) {
        $typeMap = [
            'accession' => '<span class="label label-lg label-light-primary label-inline font-weight-bold py-2"><i class="fad fa-handshake text-primary"></i>&nbsp;Adesão</span>',
            'ride' => '<span class="label label-lg label-light-success label-inline font-weight-bold py-2"><i class="fad fa-cars text-success"></i>&nbsp;Carona</span>',
        ];
    
        return isset($typeMap[$type]) ? $typeMap[$type] : '<span class="label label-lg label-light-danger label-inline font-weight-bold py-2"><i class="fad fa-exclamation-circle text-danger"></i> &nbsp;Desconhecido</span>';
    }

    /**
     * Retorna o html do status de um documento
     * 
     * @param string $type
     * @return string $html
     */
    public function getDocumentStatus($status) {
        $statusMap = [
            Entity\Document::STATUS_DRAFT   => '<span class="label label-lg label-light-warning label-inline font-weight-bold py-2"><i class="far fa-file text-warning"></i>&nbsp;Rascunho</span>',
            Entity\Document::STATUS_WAITING_APPROVAL => '<span class="label label-lg label-light-primary label-inline font-weight-bold py-2"><i class="fad fa-user-clock text-primary"></i>&nbsp;Aguardando Homologação</span>',
            Entity\Document::STATUS_WAITING_PUBLICATION => '<span class="label label-lg label-light-success label-inline font-weight-bold py-2"><i class="fad fa-calendar-day text-success"></i>&nbsp;Aguardando Publicação</span>',
            Entity\Document::STATUS_CANCELED  => '<span class="label label-lg label-light-danger label-inline font-weight-bold py-2"><i class="fad fa-times-circle text-danger"></i>&nbsp;Cancelado</span>',
            Entity\Document::STATUS_REJECTED  => '<span class="label label-lg label-light-danger label-inline font-weight-bold py-2"><i class="fad fa-times-circle text-danger"></i>&nbsp;Rejeitado</span>',
            Entity\Document::STATUS_PUBLISHED  => '<span class="label label-lg label-success label-inline font-weight-bold py-2"><i class="fad fa-check-circle text-white"></i>&nbsp;Publicado</span>',
        ];
        return isset($statusMap[$status]) ? $statusMap[$status] : '<span class="label label-lg label-light-secondary label-inline font-weight-bold py-2"><i class="fad fa-question-circle text-secondary"></i>&nbsp;Desconhecido</span>';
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

    function getTypeImport($type) {
        $typesMap = [
            'Item' => 'Itens',
            'Supplier' => 'Fornecedores',
        ];
    
        return isset($typesMap[$type]) ? $typesMap[$type] : 'Tipo Desconhecido';
    }

    public function getIsSignedOfficialLetter($signDate) {
        if(isset($signDate)) {
            return '<span class="label label-lg label-light-info label-inline font-weight-bold py-2"><i class="fad fa-signature text-info"></i>&nbsp;Assinado em: '.$signDate->format('d/m/Y').'</span>';
        } else {
            return '<span class="label label-lg label-light-warning label-inline font-weight-bold py-2"><i class="fad fa-signature text-warning"></i>&nbsp;Aguardando Assinatura</span>';
        }
    }


    private function getViewed($viewed) { 
        if ($viewed) {
            return '<span class="label label-lg label-light-primary label-inline font-weight-bold py-4"><i class="fad fa-check-double text-info"></i>&nbsp;Visualizado</span>';
        } else {
            return '<span class="label label-lg label-light-warning label-inline font-weight-bold py-2"><i class="fad fa-clock text-warning"></i>&nbsp; Aguardando</span>';
        }
    }

    private function getBlocked($blocked) {
        if ($blocked) {
            return '<span class="label label-lg label-light-danger label-inline font-weight-bold py-4"><i class="fad fa-unlock-alt text-danger"></i>&nbsp;Bloqueado</span>';
        } else {
            return '<span class="label label-lg label-light-success label-inline font-weight-bold py-2"><i class="fad fa-unlock-alt text-success"></i> &nbsp;Liberado</span>';
        }
    }


    private function getPowerString($p) {
        $return = "";
        switch($p) {
            case "L": $return = "Poder Legislativo"; break;
            case "E": $return = "Poder Executivo"; break;
        }
        return $return;
    }



    private function getNameInstitutionForGrade($grade) {
        if(is_object($grade)){
            return $grade->getInstitution()->getName();
        }else{
            return 'Sem vinculo';
        }
    }

    private function getNameEntityForKit($entity) {
        if(is_object($entity)){
            return $entity->getEntity()->getName();
        }else{
            return 'Sem vinculo';
        }
    }

    private function getAge($birthay) {
        return getAge($birthay);
    }

    public function formatCourtOrderStatus($status) {
        $s = '';
        switch ($status) {
            case 'Em Aberto' : $s = "<span class=\"label label-lg label-light-warning label-inline font-weight-bold py-2\">Em Aberto</span>";
                break;
            case 'Em Processamento' : $s = "<span class=\"label label-lg label-primary label-inline font-weight-bold py-2\">Em Processamento</span>";
                break;     
            case 'Cancelado' : $s = "<span class=\"label label-lg label-light-primary label-inline font-weight-bold py-2\">Cancelado</span>";
                break; 
            case 'Quitado' : $s = "<span class=\"label label-lg label-success label-inline font-weight-bold py-2\">Quitado</span>";
                break; 
        }
        return $s;
    }


    private function getStringAccessLevel($s) {
        return getStringAccessLevel($s);
    }

}