<?php
__loadCMS("Input");

class InputNumberDecimal implements Input {
    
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
    public function __construct($name , $tags, $value, $md='Form') {
        $this->input = '';        
        $this->input.= '<input name="'.$name.'" id="'.$name.'" type="number" value="'.$value.'" '
                . 'class="form-control input-medium" autocomplete="off" inputmode="numeric" step="0.01" min="0" style="max-width: 200px" />';
        
        if (@$tags['obsform']) {
            $this->input .= '<span class="form-text text-muted">';
                $this->input .= $tags['obsform'];
            $this->input .= '</span>';
        }
        $this->input.= '</script>';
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

