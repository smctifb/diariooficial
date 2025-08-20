<?php

__loadCMS("Input");

class InputCheckbox implements Input {

    private $input;



    /**
     * Construtor padrão<br>
     * Montagem do html do campo
     *
     * @param string $name
     * @param Array $tags
     * @param Object $value
     * @param string $md
     * 
     */
    public function __construct($name, $tags, $value, $md = 'Form') {
        $checked = ($value) ? 'checked="checked"' : '';
        $this->input.= '<span class="switch switch-lg switch-outline switch-icon switch-success">';
            $this->input.= '<label>';
                $this->input.= '<input type="checkbox" '.$checked.' name="'.$name.'" id="'.$name.'"  />';
                $this->input.= '<span></span>';
            $this->input.= '</label>';
        $this->input.= '</span>';
        if (@$tags['obsform']) {
            $this->input .= '<span class="form-text text-muted">';
                $this->input .= $tags['obsform'];
            $this->input .= '</span>';
        }
    }



    /**
     * Retorna o html do campo 
     *
     * @return string
     */
    public function getInput() {
        return $this->input;
    }

}
?>

