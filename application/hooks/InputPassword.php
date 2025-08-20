<?php

__loadCMS("Input");

class InputPassword implements Input {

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

        $placeholder = @$tags['placeholder'];
        $required    = (@$tags['required'] ? 'required' : '');

        $this->input = "<div class=\"input-group\">
                            <div class=\"input-group-prepend\">
                                <span class=\"input-group-text\">
                                    <i class=\"fad fa-lock\"></i>
                                </span>
                            </div>
                            <input type=\"password\" class=\"form-control\" name=\"{$name}\" id=\"{$name}\" value=\"{$value}\" placeholder=\"{$placeholder}\" {$required} autocomplete=\"off\">
                            <div class=\"input-group-append\">
                                <span class=\"input-group-text toggle-password\">
                                    <i class=\"fad fa-eye-slash\"></i>
                                </span>
                            </div>
                        </div>";

        if (@$tags['obsform']) {
            $this->input .= "<span class=\"form-text text-muted\">{$tags['obsform']}</span>";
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

