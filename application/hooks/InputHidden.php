<?php

__loadCMS("Input");

class InputHidden implements Input {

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
        $this->input = '<input name="' . $name . '" id="' . $name . '" type="hidden" value="' . $value . '" />';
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

