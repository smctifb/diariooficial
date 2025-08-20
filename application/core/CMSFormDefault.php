<?php
__loadCMS("CMSFunctions");

/**
 * Classe para controle e geração dos Formulários do CMS
 * 
 * @author Cledson Lodi <cledson@imaxis.com.br>
 */
class CMSFormDefault {

    private $fields;
    protected $validateRules = '';
    private $data;
    private $reflectionClass;
    private $CMSMenu;
    private $local;
    private $id;
    private $actionsScript = '';



    /**
     * Construtor para para a Classe.
     * Recebe os campos dispostos na respectiva área e no caso da existência do
     * $id reconhece que o formlário é para edição do registro
     * 
     * @param type $fields
     * @param type $local
     * @param type $id
     */
    public function __construct($fields, $local = "", $id = null) {
        $this->CMSMenu = new CMSMenu();
        $this->fields = $fields;
        $this->local = $local;
        $this->id = $id;
        $class = "Entity\\" . $this->local;
        $instance = new $class();
        $this->reflectionClass = new ReflectionClass($instance);
        if (isset($this->id)) {
            __loadCMS("GenericCtrl");
            $dao = new GenericCtrl($this->local);
            $this->data = $dao->getObject($this->id);
            if (is_array($this->data)) {
                $this->data = (object) $this->data; // Converte array para objeto
            }
        } else {
            $this->data = null;
        }
    }
    
	
	
    /***
     * Método responsável pela construção do Formulário.<br/>
     * Dispõe os atríbutos baseados no arquivo de configuração yaml<br/>
     * Retorna o HTML.
     */
    function getHTMLForm() {
        $functions = new CMSFunctions();
        $formGroup = array();        
        $html = '';
        foreach ($this->fields  as $label => $field) {
            if(@$field['form']) {
                $this->writeItensActionsScript($label, $field);
                $formStyle = @$field['formStyle'];
                $display = "block";
                if (!$this->isDisplayedItemForm($label, $field)) {
                    $display = "none";
                }
                if(@$field['accessLevel'] == null || substr_count($field['accessLevel'], $_SESSION['level']) > 0) {
                    if ($field['type'] != "hidden") {

                        if(@$field['sizeGrid']){
                            $sizeColumn = $field['sizeGrid'];
                        }else{
                            $sizeColumn = $functions->getColumnSizePerTypeInput($field['type']);
                        }

                       
                        $input = '<div class="form-group '.$sizeColumn.'" style="display: '.$display.';'.$formStyle.'" id="form-item-'.$label.'">';
                            $input.= '<label for="'.$label.'" class="form-control-label">';
                                if (@$field['required']) {
                                    $input.= '<strong>';
                                        $input.= $field['name'];
                                    $input.= '</strong>';
                                    $input.= '<span class="text-danger font-weight-bold"> *</span>';
                                } else {
                                    $input.= $field['name'];
                                }
                            $input.= '</label>';

                            $input.= $this->getInputField($label, $field);
                        $input.= '</div>';
                        
                        $this->validateRules.= $this->writeItensValidationScript($label, $field);
                        
                        if (@$field['formGroup'] && $field['formGroup'] != 'Dados Gerais') {
                            if (!isset($formGroup[$field['formGroup']])) {
                                $formGroup[$field['formGroup']] = array();
                            }
                            array_push($formGroup[$field['formGroup']], $input);
                        } else {
                            if (!isset($formGroup['Dados Gerais'])) {
                                $formGroup['Dados Gerais'] = array();
                            }
                            array_push($formGroup['Dados Gerais'], $input);
                        }
                    } else {
                        $html.= $this->getInputField($label, $field);
                    }
                }
            }
        }
        foreach ($formGroup as $groupName => $inputs) {
            if ($groupName != 'Dados Gerais') {
                $html.='<div class="col-12"> 
                            <div class="separator separator-solid my-7"></div> 
                        </div>';
            }
            $html.= '<div class="col-12">'; 
            $html.= '<h3 class="text-dark font-weight-bold mb-10">'.$groupName.'</h3>';
            $html.= '</div>';               
            foreach ($inputs as $input) {
                $html.= $input;
            }
        }
        return $html;
    }
    
	
	
    /**
     * Recebe o nome e os atríbutos setados no arquivo de configuração yaml <br>
     * Instancia a classe Input baseado em seu tipo.
     * Retorma o HTML para o formulário com o campo e seus devidos tratamentos.
     *
     * @param $label    Nome do campo atual
     * @param $field    Atributos do campo atual
     * @param $md       Modo Form ou List
     * @return String
     */    
    public function getInputField($label, $field, $md = 'Form'){

        $html = '';
        $functions = new CMSFunctions();
        $typeProperty = $this->reflectionClass->getProperty($label);
        $typeProperty->setAccessible(true);
        $value = '';
        if(isset($this->id)) {
            if(@$field['formFunction']) {
                $formFunction = $field['formFunction'];
                $value = $functions->$formFunction($typeProperty->getValue($this->data));
            }else if(@$field['transientForm']) {
                $value = $functions->getRelationWithObject(@$field['transientForm'], $this->data);
            }else{
                $value = $typeProperty->getValue($this->data);
            }
        } else {
            if (@$field['defaultValue']) {
                //necessário implementação caso o metodo traga um defaultValue
            }
        }
        

        $class = 'Input'.ucfirst($field['type']);
        __loadCMS($class);
        $input = new $class($label, $field, $value, $md);
        $html.= $input->getInput();
        
        return $html;
    }
	
	
    
    /**
     * Verifica se o campo deve ou não ser mostrado
     * Utilizado nos casos em que o atributo showIf ou hideIf for setado no arquivo de configuração yaml <br>
     * ou dependendo das configurações de permissão setadas para o campo atual
     *
     * @param $label    Nome do campo atual
     * @param $field    Atributos do campo atual
     * @return String
     */
    protected function isDisplayedItemForm($label, $field){
        $display = true;
        $break = false;
        $showIf_array = array(
            'showIf',
            'showIfSecondCondition'
        );
        foreach ($showIf_array as $showIf) {
            if(@$field[$showIf]) {
                if(isset($this->id)) {
                    list($dataSource, $optionsField) = explode("@", $field[$showIf]);
                    if (strpos($optionsField, '!=') === false) {
                        list($dependentField, $valueDependentField) = explode("=", $optionsField);
                        if($dataSource == "value") {
                            $arrayValueDependentField = explode("|", $valueDependentField);
                            $value = '';
                            $typeProperty = $this->reflectionClass->getProperty($dependentField);
                            $typeProperty->setAccessible(true);
                            $value = $typeProperty->getValue($this->data);                            
                            for($i = 0; $i < count($arrayValueDependentField); $i++){
                                if($value != $arrayValueDependentField[$i] && !$break){
                                    $display = false;
                                }else{
                                    $break = true;
                                    $display = true;
                                }
                            }
                        } else if($dataSource == "session") {
                            $arrayValueDependentField = explode("|", $valueDependentField);
                            for($i = 0; $i < count($arrayValueDependentField); $i++){
                                if($_SESSION[$dependentField] != trim($arrayValueDependentField[$i]) && !$break){
                                    $display = false;
                                } else {
                                    $break = true;
                                    $display = true;
                                }
                            }
                        } else if($dataSource == "checked") {
                            $typeProperty = $this->reflectionClass->getProperty($dependentField);
                            $typeProperty->setAccessible(true);
                            $value = $typeProperty->getValue($this->data);
                            if ($value == filter_var($valueDependentField, FILTER_VALIDATE_BOOLEAN)) {
                                $break = true;
                                $display = true;
                            } else {
                                $display = false;
                            }
                        }
                    } else {
                        list($dependentField, $valueDependentField) = explode("!=", $optionsField);
                        if($dataSource == "value") {
                            $arrayValueDependentField = explode("|", $valueDependentField);
                            $value = '';
                            $typeProperty = $this->reflectionClass->getProperty($dependentField);
                            $typeProperty->setAccessible(true);
                            if(@$field['formFunction']) {
                                $formFunction = $field['formFunction'];
                                $functions = new CMSFunctions();
                                $value = $functions->$formFunction($typeProperty->getValue($this->data));
                            } else {
                                $value = $typeProperty->getValue($this->data);
                            }
                            for($i = 0; $i < count($arrayValueDependentField); $i++){
                                if($value == $arrayValueDependentField[$i] && !$break){
                                    $display = false;
                                }else{
                                    $break = true;
                                    $display = true;
                                }
                            }
                        } else if($dataSource == "session") {
                            $arrayValueDependentField = explode("|", $valueDependentField);
                            for($i = 0; $i < count($arrayValueDependentField); $i++){
                                if($_SESSION[$dependentField] == trim($arrayValueDependentField[$i]) && !$break){
                                    $display = false;
                                } else {
                                    $break = true;
                                    $display = true;
                                }
                            }
                        } else if($dataSource == "checked") {
                            $typeProperty = $this->reflectionClass->getProperty($dependentField);
                            $typeProperty->setAccessible(true);
                            $value = $typeProperty->getValue($this->data);

                            if ($value != filter_var($valueDependentField, FILTER_VALIDATE_BOOLEAN)) {
                                $break = true;
                                $display = true;
                            } else {
                                $display = false;
                            }
                        }
                    }
                } else {
                    $display = false;
                    list($dataSource, $optionsField) = explode("@", $field[$showIf]);
                    if (strpos($optionsField, '!=') === false) {
                        list($dependentField, $valueDependentField) = explode("=", $optionsField);
                        if($dataSource == "session"){
                            $arrayValueDependentField = explode("|", $valueDependentField);
                            for($i = 0; $i < count($arrayValueDependentField); $i++){
                                if($_SESSION[$dependentField] != trim($arrayValueDependentField[$i]) && !$break){
                                    $display = false;
                                } else {
                                    $break = true;
                                    $display = true;
                                }
                            }
                        }
                    } else {
                        list($dependentField, $valueDependentField) = explode("!=", $optionsField);
                        if($dataSource == "session"){
                            $arrayValueDependentField = explode("|", $valueDependentField);
                            for($i = 0; $i < count($arrayValueDependentField); $i++){
                                if($_SESSION[$dependentField] == trim($arrayValueDependentField[$i]) && !$break){
                                    $display = false;
                                } else {
                                    $break = true;
                                    $display = true;
                                }
                            }
                        }
                    }
                }            
            }
        }
        
        return $display;
    }
    
	
	
    /**
     * Cria o script para manipulação dos campos que dependem do valor de outros para serem exibidos<br>
     * É realizado um laço nos campos do arquivo de configuração yaml que possuem setados os atributos showIf e hideIf
     *
     * @return Script
     */
    protected function writeItensActionsScript($label, $field){
        $this->actionsScript.= '';
        $showIf_array = array(
            'showIf'
        );
        foreach ($showIf_array as $showIf) {
            if(@$field[$showIf]) {
                list($dataSource, $optionsField) = explode("@", $field[$showIf]);
                $comparationScript = '';
                if (strpos($optionsField, '!=') === false) {
                    list($dependentField, $valueDependentField) = explode("=", $optionsField);
                    $arrayValueDependentField = explode("|", $valueDependentField);
                    for($i=0; $i < count($arrayValueDependentField); $i++){
                        if($i > 0){
                            $comparationScript.= " || ";
                        }
                        if ($dataSource == "value") {
                            $comparationScript.= "$(this).val() == '".$arrayValueDependentField[$i]."'";
                        } else if ($dataSource == "checked") {
                            $comparationScript.= "$('#".$dependentField."').is(':checked') == ".$arrayValueDependentField[$i];
                        }
                    }
                } else {
                    list($dependentField, $valueDependentField) = explode("!=", $optionsField);
                    $arrayValueDependentField = explode("|", $valueDependentField);
                    for($i=0; $i < count($arrayValueDependentField); $i++){
                        if($i > 0){
                            $comparationScript.= " || ";
                        }
                        if ($dataSource == "value") {
                            $comparationScript.= "$(this).val() != '".$arrayValueDependentField[$i]."'";
                        } else if ($dataSource == "checked") {
                            $comparationScript.= "$('#".$dependentField."').is(':checked') != ".$arrayValueDependentField[$i];
                        }  
                    }
                }
                if($dataSource == "value") {
                    $this->actionsScript.= '$("#'.$dependentField.'").on("change", function(){';
                    $this->actionsScript.= '    if('.$comparationScript.'){';
                    $this->actionsScript.= '        $("#form-item-'.$label.'").show(150);';
                    $this->actionsScript.= '        if($("#'.$label.'").is(".select2")) {';
                    $this->actionsScript.= '            $(".select2-container").css( "width", "100%" );';
                    $this->actionsScript.= '        }';
                    $this->actionsScript.= '        $("#'.$label.'").rules( "add", {';
                    $this->actionsScript.= '            required: true';
                    $this->actionsScript.= '        });';
                    $this->actionsScript.= '    } else { ';
                    $this->actionsScript.= '        $("#form-item-'.$label.'").hide(150);';
                    $this->actionsScript.= '        $("#'.$label.'").rules( "remove" );';
                    $this->actionsScript.= '    }';
                    $this->actionsScript.= '});';
                } else if($dataSource == "checked") {
                    $this->actionsScript.= '$("#'.$dependentField.'").on("change", function () {';
                    $this->actionsScript.= '    if('.$comparationScript.'){';
                    if (@$field['required']) {
                        $this->actionsScript.= '    $("#'.$label.'").rules( "add", {';
                        $this->actionsScript.= '        required: true';
                        $this->actionsScript.= '    });';                            
                    }
                    $this->actionsScript.= '        $("#form-item-'.$label.'").show();';
                    $this->actionsScript.= '    } else { ';
                    $this->actionsScript.= '        $("#form-item-'.$label.'").hide();';
                    $this->actionsScript.= '        $("#'.$label.'").rules( "remove" );';
                    $this->actionsScript.= '    }';
                    $this->actionsScript.= '});';
                }
            }
        }        
    }
    
	
	
    /**
     * Cria o script para validação do campo
     *
     * @return Script
     */
    protected function writeItensValidationScript($label, $field){
        if (strtolower($field['type']) != 'checkbox' && strtolower($field['type']) != 'checkboxes') {
            $validateRules = $label .":{";
                if (@$field['required']) { $validateRules.= 'required : true,'; }
                if (@$field['additionalValidationMethod']) { $validateRules.= @$field['additionalValidationMethod'].' : true,'; }
                if (@$field['email']) { $validateRules.= 'email : true,'; }
                if (@$field['cnpj']) { $validateRules.= 'cnpjBR : true,'; }
                if (@$field['cpf']) { $validateRules.= 'cpfBR : true,'; }
                if (@$field['cep']) { $validateRules.= 'cepBR : true,'; }
                if (@$field['number']) { $validateRules.= 'number : true,  digits: false, min: 1,'; }
                if (@$field['type'] == "number") {
                    $validateRules .= 'number: true,';
                
                    if (@$field['min'] !== null) {
                        $validateRules .= 'min: ' . @$field['min'] . ',';
                    } else {
                        $validateRules .= 'min: 0,';
                    }
                
                    if (@$field['max'] !== null) {
                        $validateRules .= 'max: ' . @$field['max'] . ',';
                    }
                   
                    if (@$field['step'] !== null) {
                        $validateRules .= 'step: ' . @$field['step'] . ',';
                    }
                
                    if (@$field['digits'] !== null) {
                        $validateRules .= 'digits: true,';
                    }
                }
                if (@$field['type'] == "password") { $validateRules.= 'password : true,'; }
                if (@$field['url']) { $validateRules.= 'url : true,'; }
                if (@$field['creditcard']) { $validateRules.= 'creditcard : true,'; }
                if (@$field['equalTo']) { $validateRules.= 'equalTo : "#'.$field['equalTo'].'",'; }
                if (@$field['minlength']) { $validateRules.= 'minlength : '.@$field['minlength'].','; }
                if (@$field['maxlength']) { $validateRules.= 'maxlength : '.@$field['maxlength'].','; }
            $validateRules.= "},";
        } else {
            $validateRules = "'".$label ."[]':{";
                if (@$field['required']) { $validateRules.= 'required : true,'; }
            $validateRules.= "},";
        }        
        return $validateRules;
    }
    
	
	
    /**
     * Faz a construção do HTML para a área de seleção de Permissões.<br/>
     * Método instanciado exclusivamente no formulário dos Usuários
     *
     * @return String
     */      
    function getHTMLPermissions() {
        __loadCMS("PermissionCtrl");
        $functions = new CMSFunctions();
        if(isset($this->id) && $this->data !== null) {
            $permission = new PermissionCtrl($this->data->getPermissions(), true);
        } else {
            $permission = new PermissionCtrl(array(), true);
        }
        $htmlPermissions = '';
        $htmlTabs = '';
        $htmlContent = '';
        $countTab = 0;
        foreach($this->CMSMenu->getAreas() as $areas) {
            foreach($areas as $tab => $links) {
                $writeTab = false;
                foreach($links['subItens'] as $subMenu => $value) {
                    if ($this->CMSMenu->isDisplayedItemMenu($value)) {
                        if ($value['mode'] != 'Report') {
                            $writeTab = true;
                            break;
                        }
                    }
                }
                if ($writeTab) {
                    $htmlTempContent = '<div class="tab-pane fade show '.($writeTab == true ? $countTab == 0 ? 'active' : '' : '').'" id="permission_'.removeSeparators($tab).'" role="tabpanel">';
                        $htmlTempContent.= '<div class="row">';
                            foreach($links['subItens'] as $subMenu => $value) {
                                if ($this->CMSMenu->isDisplayedItemMenu($value)) { 
                                    if ($value['mode'] != 'Report') {
                                        $htmlTempContent.= '<div class="col-xl-2">';
                                            $htmlTempContent.= '<div class="form-group">';
                                                $htmlTempContent.= '<label><strong>'.$value['name'].'</strong></label>';
                                                $htmlTempContent.= '<div class="checkbox-list">';
                                                    $value['actions'] = explode(',', $value['actions']);
                                                    foreach($value['actions'] as $action) {
                                                        $action = trim($action);
                                                        $checked = $permission->getPermissionArea($subMenu, $action) ? 'checked' : '';
                                                        $htmlTempContent.= '<label class="checkbox">';
                                                            $htmlTempContent.= '<input type="checkbox" class="'.$subMenu.'" name="Areas['.$subMenu.'][]" value="'.$action.'" '.$checked.'>';
                                                            $htmlTempContent.= '<span></span>';
                                                            $htmlTempContent.= $functions->translateAction($action);
                                                        $htmlTempContent.= '</label>';
                                                    }
                                                $htmlTempContent.= '</div>';
                                            $htmlTempContent.= '</div>';
                                        $htmlTempContent.= '</div>';
                                    }
                                }
                            }                            
                        $htmlTempContent.= '</div>';
                    $htmlTempContent.= '</div>';
                    $htmlTempTab = '<li class="nav-item">';
                        $htmlTempTab.= '<a class="nav-link '.($countTab == 0 ? 'active' : '').'" data-toggle="tab" href="#permission_'.removeSeparators($tab).'">';
                            $htmlTempTab.= '<span class="nav-icon">';
                                $htmlTempTab.= '<i class="fad '.$links['icon'].'"></i>';
                            $htmlTempTab.= '</span>';
                            $htmlTempTab.= '<span class="nav-text">';
                                $htmlTempTab.= '&nbsp;'.$tab;
                            $htmlTempTab.= '</span>';
                        $htmlTempTab.= '</a>';
                    $htmlTempTab.= '</li>';
                    $countTab++;
                    
                    $htmlTabs.= $htmlTempTab;
                    $htmlContent.= $htmlTempContent;
                }
            }
        }
        $htmlPermissions.= '<div class="col-lg-12">';
            $htmlPermissions.= '<div class="card card-custom gutter-b example example-compact">';
                $htmlPermissions.= '<div class="card-header">';
                    $htmlPermissions.= '<h3 class="card-title">';
                        $htmlPermissions.= 'Permissões Gerais';
                    $htmlPermissions.= '</h3>';
                $htmlPermissions.= '</div>';
                $htmlPermissions.= '<div class="card-body">';
                    $htmlPermissions.= '<ul class="nav nav-tabs nav-tabs-line">';
                        $htmlPermissions.= $htmlTabs;
                    $htmlPermissions.= '</ul>';
                    $htmlPermissions.= '<div class="tab-content mt-5">';
                        $htmlPermissions.= $htmlContent;
                    $htmlPermissions.= '</div>';
                $htmlPermissions.= '</div>';
            $htmlPermissions.= '</div>';
        $htmlPermissions.= '</div>';
        $htmlTabs = '';
        $htmlContent = '';
        $countTab = 0;
        $report = false;
        foreach($this->CMSMenu->getAreas() as $areas) {
            foreach($areas as $tab => $links) {
                $writeTab = false;
                foreach($links['subItens'] as $subMenu => $value) {
                    if ($this->CMSMenu->isDisplayedItemMenu($value)) {
                        if ($value['mode'] == 'Report') {
                            $writeTab = true;
                            $report = true;
                            break;
                        }
                    }
                }
                if ($writeTab) {
                    $htmlTempContent = '<div class="tab-pane fade show '.($writeTab == true ? $countTab == 0 ? 'active' : '' : '').'" id="report_'.$tab.'" role="tabpanel">';
                        $htmlTempContent.= '<div class="row">';
                            foreach($links['subItens'] as $subMenu => $value) {
                                if ($this->CMSMenu->isDisplayedItemMenu($value)) {
                                    if ($value['mode'] == 'Report') {
                                        $htmlTempContent.= '<div class="col-xl-2">';
                                            $htmlTempContent.= '<div class="form-group">';
                                                $htmlTempContent.= '<label>'.$value['name'].'</label>';
                                                $htmlTempContent.= '<div class="checkbox-list">';
                                                    $value['actions'] = explode(',', $value['actions']);
                                                    foreach($value['actions'] as $action) {
                                                        $action = trim($action);
                                                        $checked = $permission->getPermissionArea($subMenu, $action) ? 'checked' : '';
                                                        $htmlTempContent.= '<label class="checkbox">';
                                                            $htmlTempContent.= '<input type="checkbox" class="'.$subMenu.'" name="Areas['.$subMenu.'][]" value="'.$action.'" '.$checked.'>';
                                                            $htmlTempContent.= '<span></span>';
                                                            $htmlTempContent.= $action;
                                                        $htmlTempContent.= '</label>';
                                                    }
                                                $htmlTempContent.= '</div>';
                                            $htmlTempContent.= '</div>';
                                        $htmlTempContent.= '</div>';
                                    }
                                }
                            }                            
                        $htmlTempContent.= '</div>';
                    $htmlTempContent.= '</div>';
                
                    $htmlTempTab = '<li class="nav-item">';
                        $htmlTempTab.= '<a class="nav-link '.($countTab == 0 ? 'active' : '').'" data-toggle="tab" href="#report_'.$tab.'">';
                            $htmlTempTab.= '<span class="nav-icon">';
                                $htmlTempTab.= '<i class="fad '.$links['icon'].'"></i>';
                            $htmlTempTab.= '</span>';
                            $htmlTempTab.= '<span class="nav-text">';
                                $htmlTempTab.= '&nbsp;'.$tab;
                            $htmlTempTab.= '</span>';
                        $htmlTempTab.= '</a>';
                    $htmlTempTab.= '</li>';
                    $countTab++;
                    $htmlTabs.= $htmlTempTab;
                    $htmlContent.= $htmlTempContent;
                }
            }
        }
        if ($report) {
            $htmlPermissions.= '<div class="col-lg-12">';
                $htmlPermissions.= '<div class="card card-custom gutter-b example example-compact">';
                    $htmlPermissions.= '<div class="card-header">';
                        $htmlPermissions.= '<h3 class="card-title">';
                            $htmlPermissions.= 'Relatórios';
                        $htmlPermissions.= '</h3>';
                    $htmlPermissions.= '</div>';
                    $htmlPermissions.= '<div class="card-body">';
                        $htmlPermissions.= '<ul class="nav nav-tabs nav-tabs-line">';
                            $htmlPermissions.= $htmlTabs;
                        $htmlPermissions.= '</ul>';
                        $htmlPermissions.= '<div class="tab-content mt-5">';
                            $htmlPermissions.= $htmlContent;
                        $htmlPermissions.= '</div>';
                    $htmlPermissions.= '</div>';
                $htmlPermissions.= '</div>';
            $htmlPermissions.= '</div>';
        }
        return $htmlPermissions;
    }


     /**
     * Faz a construção do HTML para a área de seleção de Permissões.<br/>
     * Método instanciado exclusivamente no formulário dos Usuários
     *
     * @return String
     */      
    function getHTMLUserPermissions() {
        __loadCMS("PermissionCtrl");
        $functions = new CMSFunctions();
        if(isset($this->id) && $this->data !== null) {
            $permission = new PermissionCtrl($this->data->getUserPermissions(), true);
        } else {
            $permission = new PermissionCtrl(array(), true);
        }
        $htmlPermissions = '';
        $htmlTabs = '';
        $htmlContent = '';
        $countTab = 0;
        $isUserAdmin = false;
    
        foreach($this->CMSMenu->getAreas() as $areas) { 
            foreach($areas as $tab => $links) {
                $writeTab = false;
                foreach($links['subItens'] as $subMenu => $value) { 
                    if ($this->CMSMenu->isDisplayedItemMenu($value)) {
                        if($this->data !== null){
                            if ($permission->hasPermissionForArea($this->data->getProfile()->__toArrayPermissions(), $subMenu) ) {
                                if ($value['mode'] != 'Report') {
                                    $writeTab = true;
                                    break;
                                }
                            }
                        }else{
                            if ($value['mode'] != 'Report') {
                                $writeTab = true;
                                break;
                            }
                        }   
                    }
                }
                if ($writeTab) {
                    $htmlTempContent = '<div class="tab-pane fade show '.($writeTab == true ? $countTab == 0 ? 'active' : '' : '').'" id="permission_'.removeSeparators($tab).'" role="tabpanel">';
                        $htmlTempContent.= '<div class="row">';
                            foreach($links['subItens'] as $subMenu => $value) {
                                if ($this->CMSMenu->isDisplayedItemMenu($value)) { 
                                    if ($value['mode'] != 'Report') {
                                        if ($permission->hasPermissionForArea($this->data->getProfile()->__toArrayPermissions(), $subMenu) ) {
                                            $htmlTempContent.= '<div class="col-xl-2">';
                                                $htmlTempContent.= '<div class="form-group">';
                                                    $htmlTempContent.= '<label><strong>'.$value['name'].'</strong></label>';
                                                    $htmlTempContent.= '<div class="checkbox-list">';
                                                        $value['actions'] = explode(',', $value['actions']);
                                                        foreach($value['actions'] as $action) { 
                                                            
                                                            $action = trim($action);
                                                            if($permission->hasPermissionForAreaAndAction($this->data->getProfile()->__toArrayPermissions(), $subMenu, $action)){
                                                                $checked = $permission->getPermissionArea($subMenu, $action) ? 'checked' : '';
                                                                $checked = $isUserAdmin ? 'checked disabled' : $checked;
                                                                $htmlTempContent.= '<label class="checkbox">';
                                                                    $htmlTempContent.= '<input type="checkbox" class="'.$subMenu.'" name="Areas['.$subMenu.'][]" value="'.$action.'" '.$checked.'  >';
                                                                    $htmlTempContent.= '<span></span>';
                                                                    $htmlTempContent.= $functions->translateAction($action);
                                                                $htmlTempContent.= '</label>';
                                                            }
                                                            
                                                        }
                                                    $htmlTempContent.= '</div>';
                                                $htmlTempContent.= '</div>';
                                            $htmlTempContent.= '</div>';
                                                }
                                    }
                                }
                            }                            
                        $htmlTempContent.= '</div>';
                    $htmlTempContent.= '</div>';
                    $htmlTempTab = '<li class="nav-item">';
                        $htmlTempTab.= '<a class="nav-link '.($countTab == 0 ? 'active' : '').'" data-toggle="tab" href="#permission_'.removeSeparators($tab).'">';
                            $htmlTempTab.= '<span class="nav-icon">';
                                $htmlTempTab.= '<i class="fad '.$links['icon'].'"></i>';
                            $htmlTempTab.= '</span>';
                            $htmlTempTab.= '<span class="nav-text">';
                                $htmlTempTab.= '&nbsp;'.$tab;
                            $htmlTempTab.= '</span>';
                        $htmlTempTab.= '</a>';
                    $htmlTempTab.= '</li>';
                    $countTab++;
                    
                    $htmlTabs.= $htmlTempTab;
                    $htmlContent.= $htmlTempContent;
                }
            }
        }
        $htmlPermissions.= '<div class="col-lg-12">';
            $htmlPermissions.= '<div class="card card-custom gutter-b example example-compact">';
                $htmlPermissions.= '<div class="card-header">';
                    $htmlPermissions.= '<h3 class="card-title">';
                        $htmlPermissions.= 'Permissões Gerais';
                    $htmlPermissions.= '</h3>';
                $htmlPermissions.= '</div>';
                $htmlPermissions.= '<div class="card-body">';
                    
                    $htmlPermissions.= '<ul class="nav nav-tabs nav-tabs-line">';
                        $htmlPermissions.= $htmlTabs;
                    $htmlPermissions.= '</ul>';
                    $htmlPermissions.= '<div class="tab-content mt-5">';
                        $htmlPermissions.= $htmlContent;
                    $htmlPermissions.= '</div>';
                    if($isUserAdmin){
                        $htmlPermissions.= '<div class="alert alert-custom alert-notice alert-light-danger fade show" role="alert">';
                            $htmlPermissions.= '<div class="alert-icon"><i class="fad fa-exclamation-circle"></i></div>';
                            $htmlPermissions.= '<div class="alert-text">Não é possível modificar permissões em um usuário do tipo Administrador.</div>';                    
                        $htmlPermissions.= '</div>';
                    }
                $htmlPermissions.= '</div>';
            $htmlPermissions.= '</div>';
        $htmlPermissions.= '</div>';
        $htmlTabs = '';
        $htmlContent = '';
        $countTab = 0;
        $report = false;
        foreach($this->CMSMenu->getAreas() as $areas) {
            foreach($areas as $tab => $links) {
                $writeTab = false;
                foreach($links['subItens'] as $subMenu => $value) {
                    if ($this->CMSMenu->isDisplayedItemMenu($value)) {
                    
                        if($this->data !== null){
                            if ($permission->hasPermissionForArea($this->data->getProfile()->__toArrayPermissions(), $subMenu) ) {
                                if ($value['mode'] == 'Report') {
                                    $writeTab = true;
                                    $report = true;
                                    break;
                                }
                            }
                        }else{
                            if ($value['mode'] == 'Report') {
                                $writeTab = true;
                                $report = true;
                                break;
                            }
                        }
                    }
                }
                if ($writeTab) {
                    $htmlTempContent = '<div class="tab-pane fade show '.($writeTab == true ? $countTab == 0 ? 'active' : '' : '').'" id="report_'.$tab.'" role="tabpanel">';
                        $htmlTempContent.= '<div class="row">';
                            foreach($links['subItens'] as $subMenu => $value) {
                                if ($this->CMSMenu->isDisplayedItemMenu($value)) {
                                    if ($value['mode'] == 'Report') {
                                        $htmlTempContent.= '<div class="col-xl-2">';
                                            $htmlTempContent.= '<div class="form-group">';
                                                $htmlTempContent.= '<label>'.$value['name'].'</label>';
                                                $htmlTempContent.= '<div class="checkbox-list">';
                                                    $value['actions'] = explode(',', $value['actions']);
                                                    foreach($value['actions'] as $action) {
                                                        $action = trim($action);
                                                        $checked = $permission->getPermissionArea($subMenu, $action) ? 'checked' : '';
                                                        $htmlTempContent.= '<label class="checkbox">';
                                                            $htmlTempContent.= '<input type="checkbox" class="'.$subMenu.'" name="Areas['.$subMenu.'][]" value="'.$action.'" '.$checked.'>';
                                                            $htmlTempContent.= '<span></span>';
                                                            $htmlTempContent.= $action;
                                                        $htmlTempContent.= '</label>';
                                                    }
                                                $htmlTempContent.= '</div>';
                                            $htmlTempContent.= '</div>';
                                        $htmlTempContent.= '</div>';
                                    }
                                }
                            }                            
                        $htmlTempContent.= '</div>';
                    $htmlTempContent.= '</div>';
                
                    $htmlTempTab = '<li class="nav-item">';
                        $htmlTempTab.= '<a class="nav-link '.($countTab == 0 ? 'active' : '').'" data-toggle="tab" href="#report_'.$tab.'">';
                            $htmlTempTab.= '<span class="nav-icon">';
                                $htmlTempTab.= '<i class="fad '.$links['icon'].'"></i>';
                            $htmlTempTab.= '</span>';
                            $htmlTempTab.= '<span class="nav-text">';
                                $htmlTempTab.= '&nbsp;'.$tab;
                            $htmlTempTab.= '</span>';
                        $htmlTempTab.= '</a>';
                    $htmlTempTab.= '</li>';
                    $countTab++;
                    $htmlTabs.= $htmlTempTab;
                    $htmlContent.= $htmlTempContent;
                }
            }
        }
        if ($report) {
            $htmlPermissions.= '<div class="col-lg-12">';
                $htmlPermissions.= '<div class="card card-custom gutter-b example example-compact">';
                    $htmlPermissions.= '<div class="card-header">';
                        $htmlPermissions.= '<h3 class="card-title">';
                            $htmlPermissions.= 'Relatórios';
                        $htmlPermissions.= '</h3>';
                    $htmlPermissions.= '</div>';
                    $htmlPermissions.= '<div class="card-body">';
                        $htmlPermissions.= '<ul class="nav nav-tabs nav-tabs-line">';
                            $htmlPermissions.= $htmlTabs;
                        $htmlPermissions.= '</ul>';
                        $htmlPermissions.= '<div class="tab-content mt-5">';
                            $htmlPermissions.= $htmlContent;
                        $htmlPermissions.= '</div>';
                    $htmlPermissions.= '</div>';
                $htmlPermissions.= '</div>';
            $htmlPermissions.= '</div>';
        }
        return $htmlPermissions;
    }
    


    function getScripsValidation() {
        return $this->validateRules;
    }
    


    function getActionsScript() {
        return $this->actionsScript;
    }
}
