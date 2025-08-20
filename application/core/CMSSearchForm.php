<?php

__loadCMS("CMSFormDefault");

class CMSSearchForm extends CMSFormDefault {

    private $fields;
    private $local;
    private $md;



    /**
     * Construtor padrão
     *
     * @param Object $fields
     * @param string $local
     */
    public function __construct($fields, $local) {
        parent::__construct($fields, $local, null);
        $this->fields = $fields;
        $this->local = $local;
    }



    /**
     * Gera o formulário de pesquisa
     *
     * @return string
     */
    public function getSearchForm() {
        $html = '';
        foreach ($this->fields as $label => $field) {
            if (@$field['search']) {
                if (@$field['accessLevel'] == null || substr_count($field['accessLevel'], $_SESSION['level']) > 0) {
                    if ($field['type'] != "hidden") {
                        $html .= '<div class="col-lg-6 mb-4" id="form-item-' . $label . '">';
                        $html .= '<label for="' . $label . '"';
                        $html .= '<strong>';
                        $html .= $field['name'] . ":";
                        $html .= '</strong>';
                        $html .= '</label>';
                        if ($field['type'] == "date") {
                            $html .= '<div class="input-daterange input-group rangeDate">';
                            $html .= '<input type="text" class="form-control" name="' . $label . '_INI" id="' . $label . '_INI" />';
                            $html .= '<div class="input-group-append">';
                            $html .= '<span class="input-group-text"><i class="fad fa-ellipsis-h"></i></span>';
                            $html .= '</div>';
                            $html .= '<input type="text" class="form-control" name="' . $label . '_END" id="' . $label . '_END"/>';
                            $html .= '</div>';
                        } else {
                            $html .= $this->getInputField($label, $field, 'List');
                        }
                        $html .= '</div>';
                    }
                }
            }
        }
        return $html;
    }
}
?>