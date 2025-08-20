<?php
__loadCMS("Input");
__loadCMS("GenericCtrl");

class InputRemoteSelect implements Input {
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
      
        $origin = ($md == 'Form') ? 'form' : 'search';

        $specificConfig = @$tags['remoteSelectConfig'][$origin];

        $sendData = '';
        $arrayRequiredFields = array();
       
        if (isset($specificConfig['additionalFields']) && is_array($specificConfig['additionalFields']) && count($specificConfig['additionalFields']) > 0) {
            foreach($specificConfig['additionalFields'] as $field) {   
                if($field['type'] == 'element'){
                    $sendData.= $field['name'].': $("#'.$field['name'].'").val(), ';
                    if($field['required']){
                        $arrayRequiredFields[] = [
                            'name' => $field['name'],
                            'label' => $field['label'],
                        ];
                    }
                }else if($field['type'] == 'constant'){
                    $sendData.= $field['name'].": '".$field['value']."', ";
                }
            } 
        } 

        $arrayRequiredFields = json_encode($arrayRequiredFields);

        if(@$tags['relation']) {
            $this->input = '';
            
            $this->input.= '<select class="form-control select2" id="' . $name . '" name="' . $name . '"';
                if(@$tags['updateRemoteField']) {
                    $this->input.= 'onchange="updateSelectField(this.value, \''. trim($tags['remoteRelation']).'\', \''. trim($tags['updateRemoteField']).'\', \''. trim($tags['valueFormField']).'\', \''. trim($tags['labelFormField']).'\', \''. trim($tags['typeRemoteField']).'\', \''. trim($tags['compareRemoteField']).'\')"';
                    $this->input.= 'onkeyup="updateSelectField(this.value, \''. trim($tags['remoteRelation']).'\', \''. trim($tags['updateRemoteField']).'\', \''. trim($tags['valueFormField']).'\', \''. trim($tags['labelFormField']).'\', \''. trim($tags['typeRemoteField']).'\', \''. trim($tags['compareRemoteField']).'\')"';
                }
            $this->input.= '>';
                if ($value != null) {
                    $dao = new GenericCtrl(@$tags['relation']);
                    $v = $dao->getObject($value);

                    $class = "Entity\\".@$tags['relation'];
                    $instance = new $class();        
                    $reflectionClass = new \ReflectionClass($instance);
                    
                    $valueProperty = $reflectionClass->getProperty(@$tags['relationField']);
                    $valueProperty->setAccessible(true);

                    $labelProperty = $reflectionClass->getProperty(@$tags['labelField']);
                    $labelProperty->setAccessible(true);
                    
                    $this->input.='<option selected value="'.$valueProperty->getValue($v).'">'. strtoupper($labelProperty->getValue($v)).'</option>';
                }
            $this->input.= '</select>';
            if (@$tags['observations'][$origin]) {
                $this->input .= '<span class="form-text text-muted">';
                    $this->input .= @$tags['observations'][$origin];
                $this->input .= '</span>';
            }
            
          
            $url = base_url('ajax/remoteSelect');
            $this->input.='<script>
                $(document).ready(function() {
                    var requiredFields'.ucfirst($name).' = '. $arrayRequiredFields.';
                    
                    function checkFields'.ucfirst($name).'() {
                        let fieldFailed = "";
                        
                        requiredFields'.ucfirst($name).'.forEach(function(field) {
                            var $elementField = $("#"+field.name);
                            console.log($elementField.val(), field.label);
                            if (!$elementField.val()) {
                                fieldFailed = field.label;
                            }

                            $elementField.change(function() {
                                $("#'.$name.'").val(null).trigger("change");
                             
                            });
                        });
                        return fieldFailed;
                    }

                    

                    $("#'.$name.'").on("select2:opening", function(e) {
                        
                        let fieldsCheck = checkFields'.ucfirst($name).'();

                        if (fieldsCheck !== "") {
                            e.preventDefault(); 
                            if ($("#student-error").length === 0) {
                                $("#'.$name.'").next(".select2-container").addClass("is-invalid");
                                $("#'.$name.'").next(".select2-container").after("<div id=\"student-error\" class=\"invalid-feedback\">O campo "+fieldsCheck+" precisa ser preenchido primeiro.</div>");
                            }   
                        }else{
                            if ($("#'.$name.'").next(".select2-container").hasClass("is-invalid")) {
                                $("#'.$name.'").next(".select2-container").removeClass("is-invalid")
                            }
                        }    
                    });

                    $("#'.$name.'").select2({
                        placeholder: "' . $tags['placeholder'] . '",
                        minimumInputLength: 3,
                        ajax: {
                            url: "'.$url.'",
                            dataType: "json", 
                            quietMillis: 500,
                            type: "POST",
                            data: function (term) {
                                return {
                                    _action: "'.$specificConfig['action'].'",
                                    q: term,
                                    field: "'.$tags['labelField'].'",
                                    relation: "'.$tags['relation'].'",
                                    returnFields: "'.$tags['returnFields'].'",
                                    relationField: "'.$tags['relationField'].'",'.$sendData.'
                                };
                            },
                            processResults: function (data) {
                                var results = [];
                                if (data.status) {
                                    $.each(data.itens, function (index, item) {
                                         results.push({
                                            id: item.'.$tags['relationField'].', 
                                            text: item.'.$tags['labelField'].', 
                                            field1: '.(!empty($tags['labelField2']) ? 'item.'.$tags['labelField2'] : 'null').',
                                            field2: '.(!empty($tags['labelField3']) ? 'item.'.$tags['labelField3'] : 'null').'
                                        });
                                    });
                                }  
                                return {results: results};
                            },
                        },
                        formatSelection: function (object) {
                            return object.text
                        },
                        templateResult: function (data) {
                            if (!data.id) {
                                return data.text;
                            }
                            var resultHtml = "<span>" + data.text + "</span>";
        
                            if (data.field1 || data.field2) {
                                resultHtml += "<div style=\'font-size: small; color: grey;\'>";
                                if (data.field1) {
                                    resultHtml += "<div>" + data.field1 + "</div>";
                                }
                                if (data.field2) {
                                    resultHtml += "<div>" + data.field2 + "</div>";
                                }
                                resultHtml += "</div>";
                            }

                            return $(resultHtml);
                        }                    
                    });
                });
            </script>';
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

