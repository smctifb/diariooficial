<?php

__loadCMS("Input");

/**
 * Classe para constrção do INPUT de type=text
 */
class InputSelectLinkEntity implements Input {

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

        $setOption = '';
        if (($value != null) && (@$tags['relation'])) {
            $dao = new GenericCtrl(@$tags['relation']);
            $v = $dao->getObject($value);

            $class = "Entity\\".@$tags['relation'];
            $instance = new $class();        
            $reflectionClass = new \ReflectionClass($instance);
            
            $valueProperty = $reflectionClass->getProperty(@$tags['relationField']);
            $valueProperty->setAccessible(true);

            $labelProperty = $reflectionClass->getProperty(@$tags['labelField']);
            $labelProperty->setAccessible(true);
            
            $setOption ='<option selected value="'.$valueProperty->getValue($v).'">'. strtoupper($labelProperty->getValue($v)).'</option>';
        }else{
            $setOption ='';
        }

        $this->input =  '<div class="row">';
        $this->input .= '<div class="col-8">';
        $this->input .= '   <div class="form-group" >';
      
        $this->input .= '    <select class="form-control select2-link-entity" 
                                data-remote-entity="'.$tags['remoteRelation'].'" 
                                data-remote-fields="'.$tags['remoteFieldsSearch'].'"  
                                data-placeholder="'.$tags['placeholder'].'"
                                id="'.$name.'" 
                                name="'.$name.'" >';
        $this->input .= '        <option value="">Selecione...</option>';
        $this->input .=          $setOption;                        
        $this->input .= '      </select>';
        if (@$tags['obsform']) {
        $this->input .= '      <span class="form-text text-muted">'.$tags['obsform'].'</span>';
        }
        $this->input .= '    </div> ';
        $this->input .= '</div>';
        $this->input .= '<div class="col-4">';
        $this->input .= '   <div class="form-group" >';
        $this->input .= '     <a href="'.base_url('admin/'.$tags['remoteRelation'].'/Form').'" target="_blank" class="btn font-weight-bolder btn-light-primary">';
        $this->input .= '        <i class="fad fa-plus"></i> '.$tags['buttonAddEntity'];
        $this->input .= '     </a>';
        $this->input .= '  </div> ';
        $this->input .= '</div>';
        $this->input .= '</div>'; 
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
