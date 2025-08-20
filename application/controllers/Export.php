<?php
header('Content-Type: application/force-download');  
header('Content-disposition: attachment; filename=export.xls');  
defined('BASEPATH') or exit('No direct script access allowed');
require_once APPPATH . "controllers/dao/GenericCtrl.php";


class Export extends CI_Controller
{
    public $output;
    public $objects;

    
    public function __construct($output=null, $objects=null)
    {
        parent::__construct();
        $this->output = $output;
        $this->objects = $objects; 
        $this->load->library('auth');
    }



    public function exportForm($id)
    {
        //header('Content-Type: application/force-download');  
        //header('Content-disposition: attachment; filename=export.xls');  
        // Fix for crappy IE bug in download.  
        //header("Pragma: ");  
        //header("Cache-Control: ");  
        __loadCMS("GenericCtrl");
        $formDataCtrl = new GenericCtrl(\Entity\FormData::class);
        $dependentCtrl = new GenericCtrl(\Entity\Dependent::class);
        $formData = $formDataCtrl->getObjectByField("formId", $id);
        $url = base_url();
        $maxDependents = 0;
        foreach($formData as $f){
            $maxDependents = ($f->getNumDependents() > $maxDependents) ? $f->getNumDependents() : $maxDependents;
        }
        echo "<table>";
        echo    "<tr>";
        echo        "<td>NOME</td>";
        echo        "<td>CPF</td>";
        echo        "<td>NASCIMENTO</td>";
        echo        "<td>ESTADO CIVIL</td>";
        echo        "<td>DOC TITULAR</td>";
        echo        "<td>CONJUGE</td>";
        echo        "<td>CPF CONJUGE</td>";
        echo        "<td>NASCIMENTO CONJUGE</td>";
        echo        "<td>DOC CONJUGE</td>";
        echo        "<td>CARGO</td>";
        echo        "<td>DEPARTAMENTO</td>";
        echo        "<td>RUA</td>";
        echo        "<td>NÚMERO</td>";
        echo        "<td>BAIRRO</td>";
        echo        "<td>COMPLEMENTO</td>";
        echo        "<td>CEP</td>";
        echo        "<td>CIDADE</td>";
        echo        "<td>ESTADO</td>";
        echo        "<td>TELEFONE</td>";
        echo        "<td>EMAIL</td>";
        echo        "<td>CADASTRO</td>";
        for($i=0; $i < $maxDependents; $i++){
            echo        "<td>DEPENDENTE " . $i."</td>";
            echo        "<td>PARENTESCO DEPENDENTE " . $i."</td>";
            echo        "<td>CPF DEPENDENTE " . $i."</td>";
            echo        "<td>NASCIMENTO DEPENDENTE " . $i."</td>";
            echo        "<td>DOC DEPENDENTE " . $i."</td>";
        }
        echo        "</tr>";

        foreach($formData as $f){
            $dependents = $dependentCtrl->getObjectByField("formDataId", $f->getId());
            echo    "<tr>";
            echo        "<td>".$f->getName()."</td>";
            echo        "<td>".$f->getDocument()."</td>";
            echo        "<td>".$f->getBirthDate()->format("d/m/Y")."</td>";
            echo        "<td>".$f->getMaritalStatus()."</td>";
            echo        "<td>".$url . $f->getFile()."</td>";
            echo        "<td>".$f->getConsortName()."</td>";
            echo        "<td>".$f->getConsortBirthDate()."</td>";
            echo        "<td>".$f->getConsortDocument()."</td>";
            echo        "<td>".$url . $f->getConsortFile()."</td>";
            echo        "<td>".$f->getRole()."</td>";
            echo        "<td>".$f->getWorkplace()."</td>";
            echo        "<td>".$f->getStreet()."</td>";
            echo        "<td>".$f->getNumber()."</td>";
            echo        "<td>".$f->getNeighborhood()."</td>";
            echo        "<td>".$f->getComplement()."</td>";
            echo        "<td>".$f->getPostalCode()."</td>";
            echo        "<td>".$f->getCity()."</td>";
            echo        "<td>".$f->getState()."</td>";
            echo        "<td>".$f->getPhone()."</td>";
            echo        "<td>".$f->getEmail()."</td>";
            echo        "<td>".$f->getCreatedAt()->format("d/m/Y")."</td>";
            foreach($dependents as $d){
                echo        "<td>". $d->getName()."</td>";
                echo        "<td>". $d->getRelationship()."</td>";
                echo        "<td>". $d->getDocument()."</td>";
                echo        "<td>". $f->getBirthDate()->format("d/m/Y")."</td>";
                echo        "<td>". $url . $d->getFile()."</td>";
            }
            echo   "</tr>";
        }
        echo "</table>";
    }
}
?>
