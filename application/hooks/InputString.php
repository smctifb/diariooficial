<?php

__loadCMS("Input");

/**
 * Classe para constrção do INPUT de type=text
 */
class InputString implements Input {

    private $input;

    
    /**
     * Construtor padrão<br>
     * Montagem do html do campo
     *
     * @param string $name
     * @param Array $tags
     * @param Object $value
     * @param string $md
     */
    public function __construct($name, $tags, $value, $md = 'Form') {
        $this->input = '';
        $this->input .= '<input name="' . $name . '" id="' . $name . '" type="text" class="form-control" placeholder="' . @$tags['placeholder'] . '" value="' . $value . '" '.(@$tags['maxlength'] ? ' maxlength="'.$tags['maxlength'].'"' : '').' autocomplete="off" '.(@$tags['minlength'] ? ' minlength="'.$tags['minlength'].'"' : '').' />';
        if (@$tags['obsform']) {
            $this->input .= '<span class="form-text text-muted">';
                $this->input .= $tags['obsform'];
            $this->input .= '</span>';
        }
        if (@$tags['mask']) {
            $this->input .= '<script>';
                $this->input .= '$("#' . $name . '").mask("' . $tags['mask'] . '");';
            $this->input .= '</script>';
        }
        if (@$tags['maxlength']) {
            $this->input .= '<script>';
                $this->input .= '$("#' . $name . '").maxlength({';
                    $this->input .= 'warningClass: "label label-light-primary label-pill label-inline",';
                    $this->input .= 'limitReachedClass: "label label-light-danger label-rounded label-inline",';
                $this->input.= '});';    
            $this->input .= '</script>';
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
