<?php

__loadCMS("Input");
__loadCMS("GenericCtrl");

/**
 * Classe para constrção do INPUT de select multiplo
 */
class InputMultiSelect implements Input {

    private $input;



    /**
     * Construtor padrão<br>
     * Montagem do html do campo
     *
     * @param string $name
     * @param Array $tags
     * @param string|Object $value
     * @param string $md
     */
    public function __construct($name, $tags, $value, $md = 'Form') {        
        if (@$tags['options']) {
            $this->input .= '<select class="form-control select2" id="' . $name . '" name="' . $name . '[]" multiple="multiple"';
                
                if (@$tags['updateRemoteField']) {
                    $this->input .= ' onchange="updateSelectField(this.value, \'' . trim($tags['remoteRelation']) . '\', \'' . trim($tags['updateRemoteField']) . '\', \'' . trim($tags['valueFormField']) . '\', \'' . trim($tags['labelFormField']) . '\', \'' . trim($tags['typeRemoteField']) . '\', \'' . trim($tags['compareRemoteField']) . '\')"';
                    $this->input .= ' onkeyup="updateSelectField(this.value, \'' . trim($tags['remoteRelation']) . '\', \'' . trim($tags['updateRemoteField']) . '\', \'' . trim($tags['valueFormField']) . '\', \'' . trim($tags['labelFormField']) . '\', \'' . trim($tags['typeRemoteField']) . '\', \'' . trim($tags['compareRemoteField']) . '\')"';
                }

                $this->input .= '>';

                $this->input .= '<option value="">Selecione</option>';
                
                $options = explode(",", $tags['options']);
                foreach ($options as $op) {
                    if (strpos($op, '=>') === false) {
                        $op = trim($op);
                        $selected = '';
                        if ($value != null) {
                            $value = explode(";", $value);
                            foreach ($value as $v) {
                                $selected = ($v == $op) ? 'selected' : '';
                            }
                        }
                        $this->input .= '<option ' . $selected . ' value="' . $op . '">' . $op . '</option>';
                    } else {
                        $op = explode("=>", $op);
                        
                        $selected = '';
                        if ($value != null) {
                            $value = explode(";", $value);
                            foreach ($value as $v) {
                                $selected = ($v == trim($op[0])) ? 'selected' : '';
                            }
                        }
                        $this->input .= '<option ' . $selected . ' value="' . trim($op[0]) . '">' . $op[1] . '</option>';
                    }
                }
            $this->input .= '</select>';
        } else if (@$tags['relation']) {
            $dao = new GenericCtrl($tags['relation']);
            $values = null;
            if (@$tags['condition']) {
                $condition = explode("=>", $tags['condition']);
                $values = $dao->getObjectByField($condition[0], $condition[1]);
            } else {
                $values = $dao->getAllObjectsCMS();
            }

            $class = "Entity\\" . @$tags['relation'];
            $instance = new $class();
            $reflectionClass = new \ReflectionClass($instance);

            $this->input .= '<select class="form-control select2" id="' . $name . '" name="' . $name . '[]" multiple="multiple"';
            
            if (@$tags['updateRemoteField']) {
                $this->input .= ' onchange="updateSelectField(this.value, \'' . trim($tags['remoteRelation']) . '\', \'' . trim($tags['updateRemoteField']) . '\', \'' . trim($tags['valueFormField']) . '\', \'' . trim($tags['labelFormField']) . '\', \'' . trim($tags['typeRemoteField']) . '\', \'' . trim($tags['compareRemoteField']) . '\')"';
                $this->input .= ' onkeyup="updateSelectField(this.value, \'' . trim($tags['remoteRelation']) . '\', \'' . trim($tags['updateRemoteField']) . '\', \'' . trim($tags['valueFormField']) . '\', \'' . trim($tags['labelFormField']) . '\', \'' . trim($tags['typeRemoteField']) . '\', \'' . trim($tags['compareRemoteField']) . '\')"';
            }

            $this->input .= '>';
            $this->input .= '<option value="">Selecione</option>';

            $fillOnStart = true;
            if (array_key_exists('fillOnStart', $tags) && boolval($tags['fillOnStart']) == false) {
                $fillOnStart = false;
            }
            if ($fillOnStart) {
                foreach ($values as $v) {
                    $selected = '';
                    $valueProperty = $reflectionClass->getProperty(@$tags['relationField']);
                    $valueProperty->setAccessible(true);

                    $labelProperty = $reflectionClass->getProperty(@$tags['labelField']);
                    $labelProperty->setAccessible(true);
                        
                    if ($value != null) {
                        foreach($value as $object) {
                            if ($selected != 'selected') {
                                $selected = ($valueProperty->getValue($object) == $valueProperty->getValue($v)) ? 'selected' : '';
                            }
                        }
                    }
                    $this->input.='<option '.$selected.' value="'.$valueProperty->getValue($v).'">'. strtoupper($labelProperty->getValue($v)).'</option>';
                }
            }
            $this->input .= '</select>';
        }
        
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

