<?php
__loadCMS("Input");

class InputMoney implements Input {
    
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
    public function __construct($name , $tags, $value, $md='Form') {        
        $this->input = '<div class="input-inline input-short">';
            $this->input.= '<input name="'.$name.'" id="'.$name.'" type="text"  value="'.$value.'"  class="form-control money" style="width: auto !important" autocomplete="off">';
        $this->input.= '</div>';
        if (@$tags['obsform']) {
            $this->input.='<span class="form-text text-muted">';
                $this->input.=@$tags['obsform'];
            $this->input.='</span>';
        }
        /*$this->input.= '<script>';
            $this->input.= '$("#'.$name.'").TouchSpin({';
                $this->input.= 'buttondown_class: "btn btn-danger text-white",';
                $this->input.= 'buttonup_class: "btn btn-primary text-white",';
                $this->input.= 'min: '.(isset($tags['min']) ? $tags['min'] : 0).',';
                $this->input.= 'max: '.(isset($tags['max']) ? $tags['max'] : 1000000000).',';
                $this->input.= 'step: '.(isset($tags['interval']) ? $tags['interval'] : 0.01).',';
                $this->input.= 'decimals: 2,';
                $this->input.= 'prefix: "R$"';
            $this->input.= '});';
        $this->input.= '</script>';*/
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

