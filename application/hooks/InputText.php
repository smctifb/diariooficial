<?php

__loadCMS("Input");

class InputText implements Input {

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
        $this->input = '';
        $this->input.= '<textarea class="text-input" name="'.$name.'"' . 'id="'.$name.'" placeholder="' . @$tags['placeholder'] . '">'.$value.'</textarea>';
        if (@$tags['obsform']) {
            $this->input .= '<span class="form-text text-muted">';
                $this->input .= $tags['obsform'];
            $this->input .= '</span>';
        }
        $this->input.= '<script>';
        /*
           $this->input.= 'var editor;';
            $this->input.= 'ClassicEditor.create(document.querySelector(".text-input")).then((e => {';
                $this->input.= 'editor = e;';
            $this->input.= '})).catch((e => {';
                $this->input.= 'console.error(e);';
            $this->input.= '}));';
*/

$this->input.= "tinymce.init({
  selector: 'textarea#".$name."',
  license_key: 'gpl',
  height: 500,
  plugins: [
    'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
    'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
    'insertdatetime', 'media', 'table', 'help', 'wordcount'
  ],
  toolbar: 'undo redo | ' +
  'fontsize bold italic backcolor | alignleft aligncenter ' +
  'alignright alignjustify | bullist numlist outdent indent | ' +
  'removeformat | help',
  content_style: 'body { font-family:Arial,Helvetica,sans-serif; font-size:8pt }'
});";
  
            $this->input.= '</script>';
                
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

