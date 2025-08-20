<?php

__loadCMS("Input");

/**
 * Classe para constrção do INPUT de telefone
 */
class InputPhone implements Input {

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
        $this->input = '';
        $this->input.= '<div class="input-group">';
            $this->input.= '<div class="input-group-prepend">';
                $this->input.= '<span class="input-group-text">';
                    $this->input.= '<i class="fas fa-phone-alt"></i>';
                $this->input.= '</span>';
            $this->input.= '</div>';
            
            $this->input .= '<input name="' . $name . '" id="' . $name . '" type="text" '
                        . 'class="form-control" placeholder="' . @$tags['placeholder'] . '" '
                        . 'value="' . $value . '" autocomplete="off" '.(@$tags['required'] ? 'required' : '').' inputmode="numeric" />';
            $this->input .= '<script>';
               // $this->input .= '$("#' . $name . '").mask("(00) 0000-0000");';
                $this->input .= '$("#' . $name . '").inputmask(\'(99) 9999[9]-9999\')';
            $this->input .= '</script>';
        $this->input.= '</div>';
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
