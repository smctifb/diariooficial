<?php

class CMSApp {

    private $yaml;
    private $fields;
    private $uploadFolder;
    private $options = array();
    private $additionalSingleActions;

    function getFields() {
        return $this->fields;
    }

    function getUploadFolder() {
        return $this->uploadFolder;
    }

    public function getOptionValue($option) {
        foreach ($this->options as $opt) {
            if ($opt['label'] == $option) {
                return $opt['value'];
            }
        }
        return false;
    }

    public function getAdditionalSingleActions(){
        return $this->additionalSingleActions;
    }


    /**
     * Construtor padrão
     *
     * @param string $local
     * @param boolean $report
     */
    public function __construct($local = '', $report = false) {
        $local = str_replace("Entity\\", "", $local);
        if ($report) {
            $this->yaml = Spyc::YAMLLoad(CONFIGPATH.'Reports'.DIRECTORY_SEPARATOR. $local . '.yaml');
        } else {
            $this->yaml = Spyc::YAMLLoad(CONFIGPATH . $local . '.yaml');
        }
        foreach ($this->yaml as $values) {
            foreach ($values as $label => $value) {
                if ($label == 'fields') {
                    $this->fields = $value;
                } else if ($label == 'uploads') {
                    $this->uploadFolder = $value['folder'];
                } else if($label == 'additionalSingleActions')  {
                    $this->additionalSingleActions = $value;
                }else{
                    $option = array('label' => $label, 'value' => $value);
                    array_push($this->options, $option);
                }
            }
        }
    }
}
?>