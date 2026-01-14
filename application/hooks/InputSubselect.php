<?php

__loadCMS("Input");
__loadCMS("GenericCtrl");

class InputSubSelect implements Input {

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
        if(@$tags['relation']) {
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
            
            $this->input.= '<select class="form-control select2" id="' . $name . '" name="' . $name . '"';
                if(@$tags['updateRemoteField']) {
                    $this->input.= 'onchange="updateSelectField(this.value, \''. trim($tags['remoteRelation']).'\', \''. trim($tags['updateRemoteField']).'\', \''. trim($tags['valueFormField']).'\', \''. trim($tags['labelFormField']).'\', \''. trim($tags['typeRemoteField']).'\', \''. trim($tags['compareRemoteField']).'\')"';
                    $this->input.= 'onkeyup="updateSelectField(this.value, \''. trim($tags['remoteRelation']).'\', \''. trim($tags['updateRemoteField']).'\', \''. trim($tags['valueFormField']).'\', \''. trim($tags['labelFormField']).'\', \''. trim($tags['typeRemoteField']).'\', \''. trim($tags['compareRemoteField']).'\')"';
                }
            $this->input.= '>';
                $this->input .= '<option value="">Selecione</option>';

                $fillOnStart = true;
                $ignoreEditGetValue = false;

                if (array_key_exists('fillOnStart', $tags) && boolval($tags['fillOnStart']) == false) {
                    $fillOnStart = false;
                }
                if(array_key_exists('ignoreEditGetValue', $tags) && boolval($tags['ignoreEditGetValue']) == true){
                    $ignoreEditGetValue = true;
                }

                if($fillOnStart) {
                    foreach ($values as $v) {
                        $selected = '';
                        $valueProperty = $reflectionClass->getProperty(@$tags['relationField']);
                        $valueProperty->setAccessible(true);
                        if ($value != null) {
                            $selected = ($valueProperty->getValue($value) == $valueProperty->getValue($v)) ? 'selected' : '';
                        }
                        if(array_key_exists('rendererLabelFunction', $tags)){
                            $label = $tags['rendererLabelFunction']($v);
                        } else {
                            $labelProperty = $reflectionClass->getProperty(@$tags['labelField']);
                            $labelProperty->setAccessible(true);
                            if ($labelProperty->getValue($v) instanceof DateTime) {
                                $label = $labelProperty->getValue($v)->format('d/m/Y');
                            } else {
                                $label = $labelProperty->getValue($v);
                            }
                        }
                        $this->input.='<option '.$selected.' value="'.$valueProperty->getValue($v).'">'. $label.'</option>';
                    }                    
                } else {
                    if (($value != null) && ($ignoreEditGetValue == false)) {
                  
                        $v = $dao->getObject($value);
                        $valueProperty = $reflectionClass->getProperty(@$tags['relationField']);
                        $valueProperty->setAccessible(true);

                        $labelProperty = $reflectionClass->getProperty(@$tags['labelField']);
                        $labelProperty->setAccessible(true);

                        $this->input.='<option selected value="'.$valueProperty->getValue($v).'">'. $labelProperty->getValue($v).'</option>';
                        
                    }
                }
            $this->input.= '</select>';
            
            if (@$tags['obsform']) {
                $this->input .= '<span class="form-text text-muted">';
                    $this->input .= $tags['obsform'];
                $this->input .= '</span>';
            }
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

