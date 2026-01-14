<?php
__loadCMS('EditionCtrl');
__loadCMS('CMSFunctions');
__loadCMS('ActionLogCtrl');

$daoCtrl = new EditionCtrl();
$class = "Entity\\" . $_local;
$instance = new $class();
$reflectionClass = new \ReflectionClass($instance);
$functions = new CMSFunctions();
$value = $daoCtrl->getObjectFromCMS($id);
$visualize = false;
$documents = $daoCtrl->getDocumentsByEdition($id);
$groups = [];
foreach ($CMSApp->getFields() as  $label => $field) { 
    if($label != 'id'){ 
        if(@$field['detail'] == true) { 
            $field['label'] = $label;
            $group = $field['formGroup'] ?? 'Dados Gerais'; 
            $groups[$group][] = $field;
        }
    }
}

if ($value instanceof $class) {
    $visualize = true;
}    

?>
<div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class="container">
        <?php if ($visualize) { ?>
            <div class="row">
                <div class="col-12">
                    <!--begin::Card-->
                    <div class="card card-custom gutter-b">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label">
                                <?php echo '<b>'.$id.'</b> - ' ?> Detalhes do Registro: <?php echo $value->getTitle(); ?>
                                </h3>
                            </div>
                            <div class="card-toolbar">
                                <?php if($CMSApp->getOptionValue('showEditButton') &&  $permission->getPermissionArea($_local, \Entity\Permission::PERMISSION_CONSULT)){?>
                                    <a href="<?php echo  base_url('admin/'.$_local.'/Form/'.$id) ?>" class="btn btn-icon btn-light btn-hover-info btn-sm mr-4" title="Edit">
                                        <i class="fad fa-edit text-info"></i>
                                    </a>
                                <?php } ?>

                                <a href="<?php echo base_url('admin/'.$_local.'/List') ?>" class="btn btn-sm btn-icon btn-light-primary" title="Retornar a Lista" alt="Retornar a Lista">
                                    <i class="fas fa-undo-alt"></i>
                                </a>

                                <a href="<?php echo base_url('show-edition/' . $value->getHash()) ?>" target="_blank" class="btn btn-light-info btn-hover-info ml-4 p-2" title="Preview" alt="Preview">
                                    <i class="fas fa-eye"></i> Preview
                                </a>

                                <?php if($permission->getPermissionArea($_local, \Entity\Permission::PERMISSION_PUBLISH) && $value->getStatus() == \Entity\Edition::STATUS_WAITING_PUBLICATION){ ?>
                                    <a href="javascript:;" id="btPublicar" class="btn btn-light-success btn-hover-success ml-4 p-2" title="Publicar" alt="Publicar">
                                        <i class="fas fa-check-circle"></i> Publicar
                                    </a>
                                <?php } ?>  

                                <?php if($permission->getPermissionArea($_local, \Entity\Permission::PERMISSION_PUBLISH) && $value->getStatus() == \Entity\Edition::STATUS_PUBLISHED){ ?>
                                    <button class="btn btn-light-success btn-hover-success ml-4 p-2" disabled title="Edição já publicada" alt="Edição já publicada">
                                        <i class="fas fa-check-circle"></i> Publicar
                                </button>
                                <?php } ?>  

                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <!-- Exemplo de Dado -->
                                <?php foreach ($groups as $group => $fields){?>
                                    <div class="col-12 ">
                                        <h3 class="text-dark font-weight-bold mb-10">
                                            <?php echo $group; ?>
                                        </h3>  
                                    </div>
                                    
                                    <?php foreach ($fields as $field){?>
                                        <?php if (isset($field['detail']) && $field['detail'] && (@$field['accessLevel'] == null || substr_count($field['accessLevel'], $this->session->level) > 0)) { ?>
                                          
                                                <?php
                                                    
                                                    $typeProperty = $reflectionClass->getProperty($field['label']);
                                                    $typeProperty->setAccessible(true);

                                                    $renderLabel = '<label>'.$field['name'].'</label>';
                                                    $valueField = '';
                                                    

                                                    if (@$field['listFunction']) {
                                                        if(@$field['useObject']){
                                                            $listFunction = $field['listFunction'];
                                                            $valueField = $functions->$listFunction($value);
                                                        }else{
                                                            $listFunction = $field['listFunction'];
                                                            $valueField = $functions->$listFunction($typeProperty->getValue($value));
                                                        }
                                                    } else   if (@$field['transientView']) {                                       
                                                        $valueField = $functions->getRelationWithObject(@$field['transientView'], $value);

                                                        if(@$field['listFunctionTransient']){
                                                            $listFunctionTransient = $field['listFunctionTransient'];
                                                            $valueField = $functions->$listFunctionTransient($valueField);
                                                        }
                                                    }else if (@$field['relation']) {
                                                        $relationClass = "Entity\\" . $field['relation'];
                                                        $relationInstance = new $relationClass();
                                                        $relationReflectionClass = new \ReflectionClass($relationInstance);
                                                        
                                                        $relationTypeProperty = $relationReflectionClass->getProperty($field['labelField']);
                                                        $relationTypeProperty->setAccessible(true);

                                                        $relationObject = $typeProperty->getValue($value);
                                                        $method = "get" . ucfirst($field['labelField']);

                                                        if ($relationObject != null) {
                                                            $valueField = call_user_func_array(array($relationObject, $method), array());
                                                        }

                                                    } else{
                                                        $valueField = $typeProperty->getValue($value);
                                                    }
                                            
                                                    switch($field['type']){
                                                        case 'password':
                                                            __loadCMS('TripleDES');
                                                            $tripleDES = new TripleDES();
                                                            $sizeGrid    = 'col-lg-4 col-md-6 col-sm-12';
                                                            $renderField = 
                                                            '<div class="input-group">
                                                                <input type="password" class="form-control"  value="'.$tripleDES->decrypt($valueField).'" disabled>
                                                                <div class="input-group-append">
                                                                    <span class="input-group-text toggle-password">
                                                                        <i class="fad fa-eye-slash"></i>
                                                                    </span>
                                                                </div>
                                                            </div>';
                                                        break;

                                                        case 'image':
                                                            $sizeGrid    = 'col-lg-4 col-md-6 col-sm-12';
                                                            $renderField = '<div class="d-flex justify-content-center align-items-center" style="mim-width:32%;"><img src="'.mountImageUploadUrl($valueField, $CMSApp->getUploadFolder(), $id).'" class="img-thumbnail img-fluid" ></div>';
                                                        break;  

                                                        case 'text':
                                                            $sizeGrid    = 'col-lg-12 col-sm-12';
                                                            $renderField = '<div class="form-control-detail-text ">'.$valueField.'</div>';
                                                        break; 
                                                        
                                                        case 'hidden':
                                                            $sizeGrid    = 'col-lg-4 col-md-6 col-sm-12';
                                                            if(empty($field['name'])){
                                                                $renderLabel = '';
                                                            }
                                                            $renderField = $valueField;
                                                        break;  

                                                        case 'file':
                                                            $sizeGrid    = 'col-lg-4 col-md-6 col-sm-12';
                                                           
                                                            if(empty($valueField) || $valueField == null){
                                                                $renderField = '<div class="form-control-detail-text ">Sem Registro</div>';
                                                            }else{
                                                                $renderField = '<div class="input-group">
                                                                                    <div class="input-group-prepend">
                                                                                        <span class="input-group-text">
                                                                                            <i class="fad '.getIconByExtension($valueField).' text-primary"></i>
                                                                                        </span>
                                                                                    </div>
                                                                                    <input type="text" class="form-control"  value="'.$valueField.'" disabled>
                                                                                    <div class="input-group-append">
                                                                                        <a href="'.base_url('uploads/'.$CMSApp->getUploadFolder().'/'.$id.'/'.$valueField).'" target="_blank" class="input-group-text">
                                                                                            <i class="fad fa-download text-success"></i>
                                                                                        </a>
                                                                                    </div>
                                                                                </div>';
                                                            }
                                                           

                                                        break;  

                                                        default: 
                                                            $sizeGrid    = 'col-lg-4 col-md-6 col-sm-12';
                                                            $renderField = '<p class="form-control-detail d-inline-block text-truncate">'.$valueField.'</p>';
                                                        break;
                                                    }
                                                    if(@$field['sizeGridDerail']){
                                                        $sizeGrid = $field['sizeGridDerail'];
                                                    }

                                                    $renderGrid = '<div class="'.$sizeGrid.'">';
                                                    $renderGrid.= '<div class="form-group">';
                                                    $renderGrid.= $renderLabel;
                                                    $renderGrid.= $renderField;
                                                    $renderGrid.= '</div>';
                                                    $renderGrid.= '</div>';

                                                    echo $renderGrid; 
                                                ?>
                                        <?php } ?>    
                                    <?php } ?>
                                <?php } ?>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <h3 class="text-dark font-weight-bold mb-10">Documentos Vinculados</h3>
                                </div>

                                <div class="col-12">
                                    <div class="table-responsive">
                                        <table class="table table-head-custom table-head-bg  table-vertical-center table-hover">
                                            <thead>
                                                <tr class="text-left text-uppercase">
                                                    <th>Setor/Orgão</th>
                                                    <th>Tipo</th>
                                                    <th>Título</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                    foreach($documents as $d){
                                                        echo "<tr>";
                                                            echo "<td>" . $d->getDepartment()->getName() . "<br><em class=\"text-muted\">Autor: " . $d->getCreatedBy()->getPerson()->getName(). "<br>Criado em ". $d->getCreatedAt()->format("d/m/Y H:i")."</em></td>";
                                                            echo "<td>" . $d->getType()->getName() . "<br><em class=\"text-muted\">" . ($d->getDepartment()->getPower() == "E" ? "Poder Executivo" : "Poder Legislativo"). "</em></td>";
                                                            echo "<td>" . $d->getTitle() . "</td>";
                                                            echo "<td><a href=\"".base_url("show-document/".$d->getHash())."\" target=\"_blank\" title=\"Visualizar\" title=\"Visualizar\"><i class=\"fas fa-file-pdf text-info\"></i></a></td>";
                                                        echo "</tr>";
                                                    }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Card-->
                </div>
            </div>
<script>
$(document).ready(function() {
    var editionId = $("#_id").val();
    $("#btPublicar").on("click", function(){
        Swal.fire({
            title: "Confirmação!",
            html: "Você está prestes a publicar uma nova edição no diário oficial do município.<br><br><span class=\"text-danger\">Ressalta-se que este processo é irreversível.</span><br><br>Caso deseje continuar, informe a senha de seu certificado digital e clique em \"publicar\"",
            icon: "warning",
            input: 'password',
            inputAttributes: {
                autocapitalize: 'off',
                autocorrect: 'off'
            },
            showCancelButton: true,
            confirmButtonText: "Publicar",
            cancelButtonText: "Cancelar",
            reverseButtons: false,
            customClass: {
                confirmButton: "btn font-weight-bold btn-light-info",
                cancelButton: "btn font-weight-bold btn-light"
            },
            preConfirm: (password) => {
                if (password.length < 2) {
                    //Swal.showValidationMessage('É preciso informar a senha de seu certificado digital');
                    createAlert('Lamento !', "É preciso informar a senha de seu certificado digital", 'error');
                }
                return password;
            },
        }).then(function (result) {
            if (result.isConfirmed) {
                password = result.value;
                createLoad('Processando...');
                $.ajax({
                    url: appBaseUrl + 'ajax/remoteUtil',
                    type: 'POST',
                    data: { _action: "publishEdition", password: password, editionId: <?php echo $id ?> },
                    dataType: 'json',
                    success: function (response) {
                        if(response.status){
                            createAlertFormTop("Edição publicada com sucesso.");
                            setTimeout(function() {
                                location.href = appBaseUrl + 'admin/Edition/List';
                            }, 1000);
                        }else{
                            createAlert('Lamento !', response.message, 'error');
                        }                     
                    },
                    error: function (err) {
                        createAlert('Lamento !','Algo não saiu como esperado.', 'error');
                    }
                }).always(function() {
                    $.unblockUI();
                });
            }
        });
    })
});
</script>

        <?php } else { ?>
            <div class="row">
                <div class="col-lg-12">
                    <div class="alert alert-custom alert-light-danger fade show mb-5" role="alert">
                        <div class="alert-icon"><i class="flaticon-warning"></i></div>
                        <div class="alert-text">
                            Você não possui autorização para visualizar esse Registro!
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
    <!--end::Container-->
</div>