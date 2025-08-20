<?php

__loadCMS("Input");

class InputTime implements Input {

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
        $this->input.= '<div class="input-group time input-medium">';
            $this->input.= '<div class="input-group-append">';
                $this->input.= '<span class="input-group-text">';
                    $this->input.= '<i class="fad fa-clock"></i>'; 
                $this->input.= '</span>';
            $this->input.= '</div>';
            $this->input.= '<input type="text" style="max-width: 280px" class="form-control time-input" name="'.$name.'" id="'.$name.'" value="'.$value.'" placeholder="00:00" />';  // Mudança no placeholder
            $this->input .= '<script>';
                $this->input .= '$("#' . $name . '").mask("00:00");';  // Mudança na máscara para o formato de hora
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
?>
