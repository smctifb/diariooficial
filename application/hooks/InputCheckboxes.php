<?php

__loadCMS("Input");

class InputCheckboxes implements Input {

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
        $this->input .= '<div class="checkbox-inline">';
            if (@$tags['options']) {
                $options = explode(",", $tags['options']);
                foreach ($options as $op) {
                    if (strpos($op, '=>') === false) {
                        $op = trim($op);
                        $checked = '';
                        if ($value != null) {
                            $value = explode(";", $value);
                            foreach ($value as $v) {
                                $checked = ($v == $op) ? 'checked="checked"' : '';
                            }
                        }
                        $this->input .= '<label class="checkbox checkbox-outline checkbox-outline-2x checkbox-primary">';
                            $this->input .= '<input type="checkbox" value="'.$op.'" name="'.$name.'[]" '.$checked.' />';
                            $this->input .= '<span></span>';
                            $this->input .=  $op;
                        $this->input .= '</label>';                        
                    } else {
                        $op = explode("=>", $op);
                        
                        $checked = '';
                        if ($value != null) {
                            $value = explode(";", $value);
                            foreach ($value as $v) {
                                $checked = ($v == trim($op[0])) ? 'checked="checked"' : '';
                            }
                        }
                        $this->input .= '<label class="checkbox checkbox-outline checkbox-outline-2x checkbox-primary">';
                            $this->input .= '<input type="checkbox" value="'.trim($op[0]).'" name="'.$name.'[]" '.$checked.' />';
                            $this->input .= '<span></span>';
                            $this->input .=  $op[1];
                        $this->input .= '</label>';
                    }
                }
            } else if(@$tags['relation']) {
                $dao = new GenericCtrl($tags['relation']);
            
                $values = null;
                if (@$tags['condition']) {
                    $condition = explode("=>", $tags['condition']);
                    $values = $dao->getObjectByField($condition[0], $condition[1]);
                } else {
                    $values = $dao->getAllObjectsCMS();
                }
                $class = "Entity\\".@$tags['relation'];
                $instance = new $class();        
                $reflectionClass = new \ReflectionClass($instance);
                
                foreach ($values as $v) {
                    $checked = '';
                    $valueProperty = $reflectionClass->getProperty(@$tags['relationField']);
                    $valueProperty->setAccessible(true);

                    $labelProperty = $reflectionClass->getProperty(@$tags['labelField']);
                    $labelProperty->setAccessible(true);

                    if ($value != null) {
                        $valores = explode(";", $value);
                        foreach ($valores as $object) {
                            if ($checked != 'checked="checked"') {
                                $checked = ($object == $valueProperty->getValue($v)) ? 'checked="checked"' : '';
                            }
                        }
                    }
                    $this->input .= '<label class="checkbox checkbox-outline checkbox-outline-2x checkbox-primary">';
                        $this->input .= '<input type="checkbox" value="'.$valueProperty->getValue($v).'" name="'.$name.'[]" '.$checked.' />';
                        $this->input .= '<span></span>';
                        $this->input .=  strtoupper($labelProperty->getValue($v));
                    $this->input .= '</label>';
                }             
            }
        $this->input .= '</div>';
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