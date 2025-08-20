<?php

__loadCMS("Input");

/**
 * Classe para constrção do INPUT de select
 */
class InputSelect implements Input {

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
        if (@$tags['options']) {
            $this->input.= '<select class="form-control select2" id="' . $name . '" name="' . $name . '"';
                if (@$tags['updateRemoteField']) {
                $this->input .= 'onchange="updateSelectField(this.value, \'' . trim($tags['remoteRelation']) . '\', \'' . trim($tags['updateRemoteField']) . '\', \'' . trim($tags['valueFormField']) . '\', \'' . trim($tags['labelFormField']) . '\', \'' . trim($tags['typeRemoteField']) . '\', \'' . trim($tags['compareRemoteField']) . '\')"';
                $this->input .= 'onkeyup="updateSelectField(this.value, \'' . trim($tags['remoteRelation']) . '\', \'' . trim($tags['updateRemoteField']) . '\', \'' . trim($tags['valueFormField']) . '\', \'' . trim($tags['labelFormField']) . '\', \'' . trim($tags['typeRemoteField']) . '\', \'' . trim($tags['compareRemoteField']) . '\')"';
            }
            $this->input .= ' >';
            if (!@$tags['defaultValue']) {
                    $this->input .= '<option value="">Selecione</option>';
                }
                $options = explode(",", $tags['options']);

                foreach ($options as $op) {
                    if (strpos($op, '=>') === false) {
                        $op = trim($op);
                        $selected = '';
                        if ($value != null) {
                            $selected = ($value == $op) ? 'selected' : '';
                        } else if (@$tags['defaultValue']) {
                            $selected = (trim($tags['defaultValue']) == $op) ? 'selected' : '';
                        }

                        $this->input .= '<option ' . $selected . ' value="' . $op . '">' . $op . '</option>';
                    } else {
                        $op = explode("=>", $op);

                        $selected = '';
                        if ($value != null) {
                            $selected = ($value == trim($op[0])) ? 'selected' : '';
                        } else if (@$tags['defaultValue']) {
                            $selected = (trim($tags['defaultValue']) == $op[0]) ? 'selected' : '';
                        }

                        $this->input .= '<option ' . $selected . ' value="' . trim($op[0]) . '">' . $op[1] . '</option>';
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

