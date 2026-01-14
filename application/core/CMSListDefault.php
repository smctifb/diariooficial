<?php

/**
 * Classe para controle e geração das Listagens do CMS
 * 
 * @author Cledson Lodi <cledson@imaxis.com.br>
 * 
 */
class CMSListDefault extends CMSApp{

    private $fields;
    private $local;
    private $tripleDES;
    private $permission;
    private $isCrop;



    /**
     * Construtor padrão
     *
     * @param Array $fields
     * @param string $local
     */
    public function __construct($fields, $local) {
        parent::__construct($local);
        $this->fields = $fields;
        $this->local = $local;
        $this->tripleDES = new TripleDES();
        $this->permission = new PermissionCtrl();
        if ($this->hasImageCrop()) {
            $this->isCrop= true;
        } else {
            $this->isCrop = false;
        }
    }



    /**
     * Método para retorno do THEAD da tabela
     * 
     * @return string
     */
    function getGridThead() {
        $records = array();
        $widthActions = 10;
        if ($this->getOptionValue("additionalActions")) {
            $widthActions = $widthActions + 37;
        }
        if ($this->getAdditionalSingleActions()) {
            $widthActions = $widthActions + (37 * count($this->getAdditionalSingleActions()));
        }
        if ($this->getOptionValue('showDetailButton')) {
            $widthActions = $widthActions + 37;
        }
        if ($this->getOptionValue('showEditButton') && $this->permission->getPermissionArea($this->local, \Entity\Permission::PERMISSION_UPDATE)) {
            $widthActions = $widthActions + 37;
            if ($this->isCrop) {
                $widthActions = $widthActions + 37;
            }
        }
        if ($this->getOptionValue('showDeleteButton') && $this->permission->getPermissionArea($this->local, \Entity\Permission::PERMISSION_DELETE)) {
            $widthActions = $widthActions + 37;
        }
        if ($this->getOptionValue('showCancelButton') && $this->permission->getPermissionArea($this->local, \Entity\Permission::PERMISSION_CANCEL)) {
            $widthActions = $widthActions + 37;
        }
        if($this->getOptionValue('showExtraInfoButton')) {
            $widthActions = $widthActions + 37;
        }
        $object = array(
            'field' => 'id',
            'title' => 'Id',
            'width' => 70
        );
        array_push($records, $object);
        foreach ($this->fields as $label => $field) {
            if (isset($field['grid']) && $field['grid'] && (@$field['accessLevel'] == null || substr_count($field['accessLevel'], $_SESSION['level']) > 0)) {
                if(isset($field['gridWidth'])){
                    $object = array(
                        'field' => $label,
                        'title' => $field['name'],
                        'width' => $field['gridWidth'],
                    );
                }else{
                    $object = array(
                        'field' => $label,
                        'title' => $field['name']
                    );
                }
                if (isset($field['text-align'])) {
                    $object += ["textAlign" => $field['text-align']];
                } else {
                    $object += ["textAlign" => 'left'];
                }
                array_push($records, $object);
            }
        }
        $object = array(
            'field' => 'actions',
            'title' => 'ações',
            'sortable' => false,
            'width' => $widthActions,
            'textAlign' => 'right',
            'overflow' => 'visible',
            'autoHide' => false,
        );
        array_push($records, $object);
        return json_encode($records);
    }



    /**
     * Metodo para montagem dinâmica da tabela para listagem dos registros
     * 
     * @param Array $values
     * @return Array
     */
    function getGridTbody($values) {
        __loadCMS("CMSFunctions");
        __loadCMS("CMSListHtmlRendering");
        __loadCMS("Util");
        $util = new Util();
        $class = "Entity\\" . $this->local;
        $instance = new $class();
        $reflectionClass = new \ReflectionClass($instance);
        $functions = new CMSFunctions();
        $render = new CMSListHtmlRendering();
        $records = array();
        if (count($values) > 0) {
            $i = 1;
            foreach ($values as $value) {
                $object = array();
                $object['id'] = '<span class="font-weight-bolder">' . $util->addZeros($value->getId(), 6) . '</span>';
                foreach ($this->fields as $label => $field) { 
                    if (isset($field['grid']) && $field['grid'] && (@$field['accessLevel'] == null || substr_count($field['accessLevel'], $_SESSION['level']) > 0)) {
                        if (@$field['renderGrid']) {
                            $object[$label] = $render->getHtmlRendering($reflectionClass, $value, $field['renderGrid']);
                        } else {
                            $typeProperty = $reflectionClass->getProperty($label);
                            $typeProperty->setAccessible(true);
                            if (@$field['listFunction']) {
                                $listFunction = $field['listFunction'];
                                $object[$label] = $functions->$listFunction($typeProperty->getValue($value), $value);
                            } else if (@$field['relation']) {
                                $relationClass = "Entity\\" . $field['relation'];
                                $relationInstance = new $relationClass();
                                $relationReflectionClass = new \ReflectionClass($relationInstance);
                                $relationTypeProperty = $relationReflectionClass->getProperty($field['labelField']);
                                $relationTypeProperty->setAccessible(true);
                                $relationObject = $typeProperty->getValue($value);
                                $method = "get" . ucfirst($field['labelField']);
                               
                                if ($relationObject != null) {
                                    $object[$label] = call_user_func_array(array($relationObject, $method), array());
                                } else {
                                    $object[$label] = '';
                                }
                            } else {
                                $object[$label] = $typeProperty->getValue($value);
                            }
                        }
                    }
                } 
                //$actions = '<span style="float:right; width: 150px;" class="text-right">';
                $actions = '<span style="overflow: visible; position: relative; width: 130px;">'; 
                if($this->getAdditionalSingleActions()){
                    $actions .= $this->getHTMLAdditionalSingleAction($this->getAdditionalSingleActions(), $this->local, $value->getId(), $value);
                }
                
                if ($this->getOptionValue("additionalActions")) {
                    $actions .= $this->getHTMLAdditionalActions($this->getOptionValue("additionalActions"), $this->local, $value->getId(), $value);
                }
                if ($this->getOptionValue('showDetailButton')) {
                    $actions .= $this->getHTMLButtonDetails($this->local, $value->getId());
                }
                if ($this->getOptionValue('showEditButton') && $this->permission->getPermissionArea($this->local, \Entity\Permission::PERMISSION_UPDATE)) {
                    $actions .= $this->getHTMLButtonEdit($this->local, $value->getId(), $value);
                    if ($this->isCrop) {
                        $actions .= $this->getHTMLButtonCrop($this->local, $value->getId());
                    }
                }
                if ($this->getOptionValue('showDeleteButton') && $this->permission->getPermissionArea($this->local, \Entity\Permission::PERMISSION_DELETE)) {
                    $actions .= $this->getHTMLButtonDelete($this->local, $value->getId());
                }
                if ($this->getOptionValue('showCancelButton') && $this->permission->getPermissionArea($this->local, \Entity\Permission::PERMISSION_CANCEL)) {
                    $actions .= $this->getHTMLButtonCancel($this->local, $value);
                }
                if ($this->getOptionValue('showExtraInfoButton')) {
                    $actions .= $this->getHTMLButtonExtraInfo($this->local, $value->getId(), $value);
                }
                $actions .= '</span>';

                $object['actions'] = $actions;
                $records["data"][] = $object;

                $i++;
            }
        }
        return $records;
    }

    /**
     * Gera o html do botão de exclusão de registro
     *
     * @param string $local
     * @param integer $id
     * @return string
     */
    private function getHTMLButtonCancel($local, $value) {
        $html = "";
        if($local == "Document" && ($value->getStatus() == \Entity\Document::STATUS_PUBLISHED || $value->getStatus() == \Entity\Document::STATUS_WAITING_PUBLICATION)){
            $html.= '<button disabled="disabled" style="cursor: default; opacity: 0.5" class="btn btn-icon btn-light-danger btn-hover-danger btn-sm ml-2" title="Cancelar">';
        } else {
            $html.= '<a id="' . $value->getId() . '" class="btn btn-icon btn-light-danger btn-hover-danger btn-sm ml-2 btnCancel" title="Cancelar">';
        }
        $html .= '<span class="svg-icon svg-icon-md svg-icon-danger">';
        $html .= '<i class="fad fa-ban text-danger"></i>';
        $html .= '</span>';
        $html .= '</a>';
        return $html;
    }

    

    /**
     * Gera o html do botão de exclusão de registro
     *
     * @param string $local
     * @param integer $id
     * @return string
     */
    private function getHTMLButtonDelete($local, $id) {
        $html = '<a id="' . $id . '" class="btn btn-icon btn-light-danger btn-hover-danger btn-sm ml-2 btnDelete" title="Delete">';
        $html .= '<span class="svg-icon svg-icon-md svg-icon-danger">';
        $html .= '<i class="fad fa-trash-alt text-danger"></i>';
        $html .= '</span>';
        $html .= '</a>';
        return $html;
    }


    /**
     * Gera o html do botão de exibição de detalhes do registro
     *
     * @param string $local
     * @param integer $id
     * @return string
     */
    private function getHTMLButtonDetails($local, $id) {
        $html = '<a href="' . base_url() . 'admin/' . $local . '/Detail/' . $id . '" class="btn btn-icon btn-light btn-hover-success btn-sm ml-2 btnDetail" title="Ver Detalhes">';
        $html .= '<i class="fad fa-search text-success"></i>';
        $html .= '</a>';
        return $html;
    }



    /**
     * Gera o html do botão de edição do registro
     *
     * @param string $local
     * @param integer $id
     * @return string
     */
    private function getHTMLButtonEdit($local, $id, $value) {
        $html = '<a href="' . base_url('admin/' . $local . '/Form/' . $id) . '" class="btn btn-icon btn-light btn-hover-primary btn-sm ml-2 btnEdit" title="Editar">';
        $html .= '<i class="fad fa-edit text-primary"></i>';
        $html .= '</a>';
        return $html;
    }

    private function getHTMLButtonExtraInfo($local, $id, $value) {
        $html = '<a href="' . base_url('admin/' . $local . '/Form/' . $id) . '" class="btn btn-icon btn-light btn-hover-primary btn-sm ml-2 btnEdit" title="Mais Informações">';
        $html .= '<i class="fad fa-long-arrow-right text-primary"></i>';
        $html .= '</a>';
        return $html;
    }

    /**
     * Gera o html do botão de recorte de imagens
     *
     * @param string $local
     * @param integer $id
     * @return string
     */
    private function getHTMLButtonCrop($local, $id) {
        $html = '<a href="' . base_url('admin/' . $local . '/Crop/' . $id) . '" class="btn btn-icon btn-light btn-hover-primary btn-sm ml-2" title="Recortar Imagens">';
            $html .= '<span class="svg-icon svg-icon-md svg-icon-primary">';
                $html .= '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">';
                    $html .= '<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">';
                        $html .= '<polygon points="0 0 24 0 24 24 0 24"/>';
                        $html .= '<path d="M6,5 L18,5 C19.6568542,5 21,6.34314575 21,8 L21,17 C21,18.6568542 19.6568542,20 18,20 L6,20 C4.34314575,20 3,18.6568542 3,17 L3,8 C3,6.34314575 4.34314575,5 6,5 Z M5,17 L14,17 L9.5,11 L5,17 Z M16,14 C17.6568542,14 19,12.6568542 19,11 C19,9.34314575 17.6568542,8 16,8 C14.3431458,8 13,9.34314575 13,11 C13,12.6568542 14.3431458,14 16,14 Z" fill="#000000"/>';
                    $html .= '</g>';
                $html .= '</svg>';
            $html .= '</span>';
        $html .= '</a>';
        return $html;
    }



    /**
     * Gera o html das açoes adicionais
     *
     * @param Array $actions
     * @param string $local
     * @param integer $id
     * @param Object $value
     * @return string
     */
    private function getHTMLAdditionalActions($actions, $local, $id, $value) {
        $html = '<div class="dropdown dropdown-inline">';
        $html .= '<a href="javascript:;" class="btn btn-icon btn-light btn-hover-primary btn-sm ml-2" data-toggle="dropdown" title="Ações Adicionais">';
        $html .= '<span class="svg-icon svg-icon-md svg-icon-primary">';
        $html .= '<i class="fad fa-ellipsis-v text-primary"></i>';
        $html .= '</span>';
        $html .= '</a>';
        $html .= '<div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">';
        $html .= '<ul class="navi flex-column navi-hover py-2">';
        $html .= '<li class="navi-header font-weight-bolder text-uppercase font-size-xs text-primary pb-2">';
        $html .= 'Ações Adicionais';
        $html .= '</li>';
        foreach ($actions as $action) {
            if (@$action['type'] == 'modal') {
                $html .= '<li class="navi-item">';
                $html .= '<a href="javascript:;" class="navi-link" data-toggle="modal" data-target="#'.$action['modalId'].'"  data-value="'.$action['value'].'" data-entity-id="' . $id . '" local="' . $local . '" alt="' . $action['name'] . '" title="' . $action['name'] . '">';
                $html .= '<span class="navi-icon">';
                $html .= '<i class="' . $action['icon'] . '"></i>';
                $html .= '</span>';
                $html .= '<span class="navi-text">' . $action['name'] . '</span>';
                $html .= '</a>';
                $html .= '</li>';
            } else if ($action['value'] == 'reenviar_email_senha') {
                if ($value->getSenha() == null || $value->getSenha() == '') {
                    $html .= '<li class="navi-item">';
                    $html .= '<a href="javascript:;" class="navi-link ' . $action['value'] . '" id="' . $id . '" local="' . $local . '" alt="' . $action['name'] . '" title="' . $action['name'] . '">';
                    $html .= '<span class="navi-icon">';
                    $html .= '<i class="' . $action['icon'] . '"></i>';
                    $html .= '</span>';
                    $html .= '<span class="navi-text">' . $action['name'] . '</span>';
                    $html .= '</a>';
                    $html .= '</li>';
                }
            } else {
                $html .= '<li class="navi-item">';
                $html .= '<a href="javascript:;" class="navi-link ' . $action['value'] . '" id="' . $id . '" local="' . $local . '" alt="' . $action['name'] . '" title="' . $action['name'] . '">';
                $html .= '<span class="navi-icon">';
                $html .= '<i class="' . $action['icon'] . '"></i>';
                $html .= '</span>';
                $html .= '<span class="navi-text">' . $action['name'] . '</span>';
                $html .= '</a>';
                $html .= '</li>';
            }
        }
        $html .= '</ul>';
        $html .= '</div>';
        $html .= '</div>';
        return $html;
    }


     /**
     * Gera o html de ações especificas  
     *
     * @param Array $actions
     * @param string $local
     * @param integer $id
     * @param Object $value
     * @return string 
     */
    private function getHTMLAdditionalSingleAction($actions, $local, $id, $value) {
        $html = '';
        $dataHtml = '';
        $attributeLinkHtml = '?';
        foreach ($actions as $action) {
            if($this->isDisplayedAdditionalActions($action)){
                if(@$action['dataAttributes']){
                    foreach ($action['dataAttributes'] as $attributeData){
                        $attributeDataValue = '';
                        $nestedGetter = $this->buildGetterMethod($attributeData);
                        eval('$attributeDataValue = $value->' . $nestedGetter . ';');
    
                        // Adiciona o valor do atributo ao HTML
                        $dataHtml .= ' data-attribute-' . strtolower(str_replace('.', '-', $attributeData)) . '="' . htmlspecialchars($attributeDataValue, ENT_QUOTES) . '" ';
                    }
                }
    
                if(@$action['linkAttributes']){
                    foreach ($action['linkAttributes'] as $attributeLink){
                        if($attributeLink['type'] == 'element'){
                            $attributeLinkValue = '';
                            $nestedGetter = $this->buildGetterMethod($attributeLink['valueField']);
                            eval('$attributeLinkValue = $value->' . $nestedGetter . ';');
                            $attributeLinkHtml.= $attributeLink['urlField'].'='. htmlspecialchars($attributeLinkValue, ENT_QUOTES) . '&';
                        }else  if($attributeLink['type'] == 'constant'){
                            $attributeLinkHtml.= $attributeLink['urlField'].'='.$attributeLink['valueField'].'&';
                        }else if($attributeLink['type'] == 'singleElement'){
                            $attributeLinkValueSingle ='';
                            $nestedGetter = $this->buildGetterMethod($attributeLink['valueField']);
                            eval('$attributeLinkValueSingle = $value->' . $nestedGetter . ';');
                            $attributeLinkHtml = $attributeLinkValueSingle;
                        }
                    }
                }
    
                switch ($action['type']) {
                    case 'modal':
                        $html .= '<button class="btn btn-icon btn-light btn-action-modal btn-hover-'.$action['color'].' btn-sm ml-2" data-action-function="action'.ucfirst(strtolower($local)).ucfirst(strtolower($action['value'])).'" title="'. $action['name'].'" data-modal-target="#'.$action['modalId'].'"  data-value="'.$action['value'].'" data-entity-id="' . $id . '" '.$dataHtml.' local="' . $local . '" alt="' . $action['name'] . '" title="' . $action['name'] . '">';
                        $html .= '<span class="navi-icon">';
                        $html .= '<i class="' . $action['icon'] . ' text-'.$action['color'].'"></i>';
                        $html .= '</span>';
                        $html .= '</button>';
                    break; 
    
                    case 'link':
                        $target = '';
                        if(@$action['target']){
                            $target = 'target="'.$action['target'].'"';
                        }
                        $html .= '<a href="'.base_url($action['value']).''.$attributeLinkHtml.'" '.$target.' class="btn btn-icon btn-light btn-action-modal btn-hover-'.$action['color'].' btn-sm ml-2"  title="'. $action['name'].'" >';
                        $html .= '<span class="navi-icon">';
                        $html .= '<i class="' . $action['icon'] . ' text-'.$action['color'].'"></i>';
                        $html .= '</span>';
                        $html .= '</a>';
                    break; 
    
                    case 'link-importing':
                        $labelLcUrl = $action['labelLcUrl'];
                        $renderLc = 'Init';
                        $nestedGetter = $this->buildGetterMethod($labelLcUrl);
                        eval('$renderLc = $value->' . $nestedGetter . ';');
                        $html .= '<a href="'.base_url('admin/'.ucfirst($renderLc).'/List/Search/').$attributeLinkHtml.'" class="btn btn-icon btn-light btn-action-modal btn-hover-'.$action['color'].' btn-sm ml-2"  title="'. $action['name'].'" >';
                        $html .= '<span class="navi-icon">';
                        $html .= '<i class="' . $action['icon'] . ' text-'.$action['color'].'"></i>';
                        $html .= '</span>';
                        $html .= '</a>';
                    break;
    
                    case 'link-notification':
                        $html .= '<a href="'.base_url('admin/'.$value->getModel().'/Detail/'.$value->getModelId()).'" class="btn btn-icon btn-light btn-action-modal btn-hover-'.$action['color'].' btn-sm ml-2"  title="'. $action['name'].'" >';
                        $html .= '<span class="navi-icon">';
                        $html .= '<i class="' . $action['icon'] . ' text-'.$action['color'].'"></i>';
                        $html .= '</span>';
                        $html .= '</a>';
                    break;    
                    
                    
                    default:
                        $html.= '<a href="" class="btn btn-icon btn-light btn-hover-info btn-sm ml-2 btnEdit" title="Edit">';
                        $html.= '<i class="'.$action['icon'].'"></i>';
                        $html.= '</a>';
                    break;
                }
            }
        }
        
        return $html;
    }

    /**
     * Monta os métodos getter
     * 
     */

    private function buildGetterMethod($attribute) {
       // Separa os componentes da chave aninhada
        $parts = explode('.', $attribute);
        // Constrói o nome do getter a partir dos componentes
        $methodName = '';
        foreach ($parts as $part) {
            $methodName .= 'get' . ucfirst($part) . '()->';
        }
        // Remove o último '->'
        $methodName = rtrim($methodName, '->');
        return $methodName;
    }




    /**
     * Retorna o valor da configuração do número de registros por página
     *
     * @return integer
     */
    public function getResultByPage() {
        return (is_int($this->getOptionValue("resultByPage")) ? $this->getOptionValue("resultByPage") : 50);
    }



    /**
     * Verifica se existem imagens a serem redimensionadas via recorte
     *
     * @return Boolean
     */
    private function hasImageCrop() {
        $imageFields = $this->getOptionValue("images");
        if ($imageFields != null) {
            foreach ($imageFields as $field => $value) {
                return true;
            }
        }
        return false;
    }


    /**
     * Método que verifica se ação deve ser exibida de acordo com o perfil de cada usuário 
     * 
     * @param string $additionalAction
     * @return boolean 
     */
    public function isDisplayedAdditionalActions($additionalAction) {
        $display = true;
        $break = false;
        if (@$additionalAction['showIf']) {
            list($dataSource, $optionsField) = explode("@", $additionalAction['showIf']);
            if (strpos($optionsField, '!=') === false) {
                list($dependentField, $valueDependentField) = explode("=", $optionsField);
                if ($dataSource == "session") {
                    $arrayValueDependentField = explode("|", $valueDependentField);
                    for ($i = 0; $i < count($arrayValueDependentField); $i++) {
                        if ($_SESSION[$dependentField] != trim($arrayValueDependentField[$i]) && !$break) {
                            $display = false;
                        } else {
                            $break = true;
                            $display = true;
                        }
                    }
                }
            } else {
                list($dependentField, $valueDependentField) = explode("!=", $optionsField);
                if ($dataSource == "session") {
                    $arrayValueDependentField = explode("|", $valueDependentField);
                    for ($i = 0; $i < count($arrayValueDependentField); $i++) {
                        if ($_SESSION[$dependentField] == trim($arrayValueDependentField[$i]) && !$break) {
                            $display = false;
                        } else {
                            $break = true;
                            $display = true;
                        }
                    }
                }
            }
        }
        return $display;
    }
}
