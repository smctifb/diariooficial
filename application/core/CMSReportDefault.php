<?php
__loadCMS("CMSFormDefault");


class CMSReportDefault extends CMSFormDefault {
    

    public $CMSMenu;
    public $fields;
    public $local;



    /**
     * Construtor padrão
     *
     * @param Object $fields
     * @param string $local
     */
    public function __construct($fields, $local = "") {
        $this->CMSMenu = new CMSMenu();
        $this->fields = $fields;
        $this->local = $local;
    }
    


    /**
     * Método responsável pela construção do Formulário.<br/>
     * Dispõe os atríbutos baseados no arquivo de configuração yaml<br/>
     * 
     * @return string
     */
    function getHTMLForm() {
        $functions = new CMSFunctions();
        $formGroup = array();        
        $html = '';
        foreach ($this->fields  as $label => $field) {
            if(@$field['form']) {
                $this->writeItensActionsScript($label, $field);
                
                $display = "block";
                if (!$this->isDisplayedItemForm($label, $field)) {
                    $display = "none";
                }
                if(@$field['accessLevel'] == null || substr_count($field['accessLevel'], $_SESSION['level']) > 0) {
                    $sizeColumn = $functions->getColumnSizePerTypeInput($field['type']);
                    $input = '<div class="form-group '.$sizeColumn.'" style="display: '.$display.'" id="form-item-'.$label.'">';
                        $input.= '<label for="'.$label.'" class="form-control-label">';
                            if (@$field['required']) {
                                $input.= '<strong>';
                                    $input.= $field['name'].":";
                                $input.= '</strong>';
                                $input.= '<span class="text-danger font-weight-bold"> *</span>';
                            } else {
                                $input.= $field['name'].":";
                            }
                        $input.= '</label>';
                        if ($field['type'] == "date") {
                            $input.= '<div class="input-daterange input-group" id="kt_'.$label.'">';
                                $input.= '<div class="input-group-append">';
                                    $input.= '<span class="input-group-text">';
                                        $input.= '<i class="fad fa-calendar"></i>';
                                    $input.= '</span>';
                                $input.= '</div>';
                                $input.= '<input type="text" class="form-control" name="'.$label.'_INI" id="'.$label.'_INI" autocomplete="off" placeholder="DE">';
                                $input.= '<div class="input-group-append">';
                                    $input.= '<span class="input-group-text">';
                                        $input.= '<i class="fad fa-ellipsis-h"></i>';
                                    $input.= '</span>';
                                $input.= '</div>';
                                $input.= '<input type="text" class="form-control" name="'.$label.'_END" id="'.$label.'_END" autocomplete="off" placeholder="ATÉ">';
                                $input.= '<div class="input-group-append">';
                                    $input.= '<span class="input-group-text">';
                                        $input.= '<i class="fad fa-calendar"></i>';
                                    $input.= '</span>';
                                $input.= '</div>';
                            $input.= '</div>';
                            $input .= '<script>';
                                $input .= '$("#kt_'.$label.'").datepicker({
                                    rtl: KTUtil.isRTL(),
                                    todayHighlight: true,
                                    language:"pt-BR",
                                });';
                            $input .= '</script>';
                            
                            if (@$field['obsform']) {
                                $input.='<span class="help-block">';
                                    $input.=@$field['obsform'];
                                $input.='</span>';
                            }
                            
                            $this->validateRules.= $this->writeItensValidationScript($label.'_INI', $field);
                            $this->validateRules.= $this->writeItensValidationScript($label.'_END', $field);
                        } else {
                            $input.= $this->getInputField($label, $field);
                            $this->validateRules.= $this->writeItensValidationScript($label, $field);
                        }
                    $input.= '</div>';
                        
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
     * Gera os campos de entrada
     *
     * @param string $label
     * @param Object $field
     * @param string $mode
     * @return string
     */
    public function getInputField($label, $field, $mode="Report") {
        $html = '';
        $class = 'Input'.ucfirst($field['type']);
        __loadCMS($class);
        $input = new $class($label, $field, null);
        $html.= $input->getInput();
        return $html;
    }
}

?>
