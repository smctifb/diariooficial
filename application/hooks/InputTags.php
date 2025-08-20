<?php

__loadCMS("Input");

/**
 * Classe para constrção do INPUT de type=tags
 */
class InputTags implements Input {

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
        $this->input .= '<input name="' . $name . '" id="' . $name . '" type="text" class="form-control tagify tagify-input" placeholder="' . @$tags['placeholder'] . '" value="' . $value . '" />';
        $this->input .= '<span class="form-text text-success"> Insira um valor e pressione ENTER para adicionar <b>'.@$tags['name'].'</b>.</span>';
             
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
