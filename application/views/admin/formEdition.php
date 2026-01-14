<?php
$visualize = false;
__loadCMS('EditionCtrl');
$daoCtrl = new EditionCtrl();
$documentsWaiting = $daoCtrl->getDocumentsByStatus(\Entity\Document::STATUS_WAITING_APPROVAL);
$documentsSelected = [];
$isPublished = false;
$hasUnpublishedEdition = false;
$infoNextEdition = $daoCtrl->getInfoNextEdition();
if (isset($id)) {
    $edition = $daoCtrl->getObjectFromCMS($id);
    if ($edition instanceof \Entity\Edition) {
        $visualize = true;
    }
    $relDocuments = $daoCtrl->getDocumentsByEdition($id);
    $isPublished = ($edition->getStatus() == \Entity\Edition::STATUS_PUBLISHED);
    $type = $edition->getType();

} else {
    $lastEdition = $daoCtrl->getLastObject();
    $hasUnpublishedEdition = ($lastEdition instanceof \Entity\Edition && $lastEdition->getStatus() == \Entity\Edition::STATUS_WAITING_PUBLICATION);
    $type = $infoNextEdition->type;
    $visualize = true;
    $relDocuments = [];
}
?>
<!--begin::Entry-->
<div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class="container">
        <?php if ($visualize) { ?>
            <?php
            __loadCMS("CMSFormDefault");
            $form = new CMSFormDefault($CMSApp->getFields(), $_local, $id);
            ?>            
            <div class="alert alert-custom alert-white alert-shadow gutter-b" role="alert">
                <div class="alert-icon">
                    <span class="svg-icon svg-icon-warning svg-icon-2x">
                        <i class="fad fa-exclamation-triangle text-warning fa-2x"></i>
                    </span>
                </div>
                <?php if($isPublished){ ?>
                    <div class="alert-text">
                        <strong>Atenção!</strong><br>
                        Esta edição já foi publicada e não pode ser alterada.
                    </div>
               <?php } elseif($hasUnpublishedEdition) { ?>
                    <div class="alert-text">
                        <strong>Atenção!</strong><br>
                        Existe uma edição não publicada (<em><?php echo $lastEdition->getTitle() ?></em>), é necessário publicar a edição em aberto antes de gerar um novo registro.
                    </div>
                <?php } else { ?>
                    <div class="alert-text">
                        Atente para os campos em <span class="text-danger font-weight-bold">*negrito</span>, eles são de preenchimento obrigatório.
                    </div>
                <?php } ?>    
            </div>
            <?php if(!$isPublished && !$hasUnpublishedEdition){ ?>
                <form class="form" action="<?php echo base_url('Form') ?>" id="formDefault" method="POST" enctype="multipart/form-data">
                    <div class="alert alert-custom alert-notice alert-light-success mb-5" style="display: none">
                        <div class="alert-icon">
                            <i class="flaticon-like"></i>
                        </div>
                        <div class="alert-text">
                            A validação do seu formulário foi bem-sucedida!
                        </div>
                    </div>
                    <div class="alert alert-custom alert-notice alert-light-danger hide mb-5" style="display: none">
                        <div class="alert-icon">
                            <i class="flaticon-warning"></i>
                        </div>
                        <div class="alert-text">
                            Você tem alguns erros no formulário. Verifique abaixo para poder prosseguir.
                        </div>
                    </div>
                    <input type="hidden" name="_action" value="form" />
                    <input type="hidden" name="_id" id="_id" value="<?php echo (isset($id) ? $id : '0') ?>" />
                    <input type="hidden" name="_lc" id="_lc" value="<?php echo $_local ?>" />
                    <input type="hidden" name="_redirect" value="<?php echo $_redirect ?>" />
                    <input type="hidden" name="_timestamp" value="<?php echo $timestamp ?>" />
                    <input type="hidden" name="_base_url" id="_base_url" value="<?php echo base_url() ?>" />
                    <input type="hidden" name="type_temp" id="type_temp" value="<?php echo $type ?>" />

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card card-custom gutter-b example example-compact">
                                <div class="card-header">
                                    <h3 class="card-title">Formulário para Criação de <?php echo $CMSMenu->getCurrentName(); ?></h3>
                                    <div class="card-toolbar">
                                        <a href="<?php echo base_url('admin/' . $_local . '/List') ?>" class="btn btn-sm btn-icon btn-light-primary" title="Retornar a Lista" alt="Retornar a Lista">
                                            <i class="fas fa-undo-alt"></i>
                                        </a>
                                    </div>
                                </div>
                                <!--begin::Form-->
                                <div class="card-body" id="<?php echo 'form-body-'.$_local ?>">
                                    <div class="form-row">
                                        <?php echo $form->getHTMLForm(); ?>
                                        <div class="col-12">
                                            <div class="separator separator-solid my-7 border-primary"></div>
                                        </div>
                                        <div class="col-12">
                                            <h3 class="text-dark font-weight-bold mb-10">Documentos Aguardando Homologação</h3>
                                        </div>

                                        <div class="col-12">
                                            <div class="table-responsive">
                                                <table class="table table-head-custom table-head-bg  table-vertical-center table-hover">
                                                    <thead>
                                                        <tr class="text-left text-uppercase">
                                                            <th></th>
                                                            <th>Setor/Orgão</th>
                                                            <th>Tipo</th>
                                                            <th>Título</th>
                                                            <th></th>
                                                            <th></th>
                                                            <th></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        foreach($documentsWaiting as $d){
                                                            echo "<tr id=\"document_" . $d->getId(). "\">";
                                                                echo "<td><input name=\"document[]\" type=\"checkbox\" class=\"checkbox document\" value=\"" . $d->getId() . "\"/></td>";
                                                                echo "<td>" . $d->getDepartment()->getName() . "<br><em class=\"text-muted\">Autor: " . $d->getCreatedBy()->getPerson()->getName(). "<br>Criado em ". $d->getCreatedAt()->format("d/m/Y H:i")."</em></td>";
                                                                echo "<td>" . $d->getType()->getName() . "<br><em class=\"text-muted\">" . ($d->getDepartment()->getPower() == "E" ? "Poder Executivo" : "Poder Legislativo"). "</em></td>";
                                                                echo "<td>" . $d->getTitle() . "</td>";
                                                                echo "<td><a href=\"javascript:;\" title=\"Rejeitar Documento\" title=\"Rejeitar Documento\" documentId=\"" . $d->getId() . "\" class=\"reject\"><i class=\"fas fa-ban text-danger\"></i></a></td>";
                                                                echo "<td><a href=\"".base_url("admin/Document/Form/".$d->getId())."\" target=\"_blank\" title=\"Editar\" title=\"Editar\"><i class=\"fas fa-edit text-primary\"></i></a></td>";
                                                                echo "<td><a href=\"".base_url("show-document/".$d->getHash())."\" target=\"_blank\" title=\"Visualizar\" title=\"Visualizar\"><i class=\"fas fa-file-pdf text-info\"></i></a></td>";
                                                            echo "</tr>";
                                                        }

                                                        foreach($relDocuments as $d){
                                                            echo "<tr id=\"document_" . $d->getId(). "\">";
                                                                echo "<td><input name=\"document[]\" type=\"checkbox\" class=\"checkbox document\" value=\"" . $d->getId() . "\" checked/></td>";
                                                                echo "<td>" . $d->getDepartment()->getName() . "<br><em class=\"text-muted\">Autor: " . $d->getCreatedBy()->getPerson()->getName(). "<br>Criado em ". $d->getCreatedAt()->format("d/m/Y H:i")."</em></td>";
                                                                echo "<td>" . $d->getType()->getName() . "<br><em class=\"text-muted\">" . ($d->getDepartment()->getPower() == "E" ? "Poder Executivo" : "Poder Legislativo"). "</em></td>";
                                                                echo "<td>" . $d->getTitle() . "</td>";
                                                                echo "<td><a href=\"javascript:;\" title=\"Rejeitar Documento\" title=\"Rejeitar Documento\" documentId=\"" . $d->getId() . "\" class=\"reject\"><i class=\"fas fa-ban text-danger\"></i></a></td>";
                                                                echo "<td><a href=\"".base_url("admin/Document/Form/".$d->getId())."\" target=\"_blank\" title=\"Editar\" title=\"Editar\"><i class=\"fas fa-edit text-primary\"></i></a></td>";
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
                        </div>

                        <div class="col-lg-12">
                            <div class="card card-custom gutter-b example example-compact">
                                <div class="card-footer text-right">
                                    <a href="<?php echo base_url('admin/' . $_local . '/List') ?>" class="btn btn-link-danger font-weight-bold mr-4 float-left"><i class="fad fa-undo"></i> Cancelar</a>
                                    <button type="button" id="btSave" class="btn btn-light-primary font-weight-bold"><i class="fad fa-check-circle"></i> Salvar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            <?php } ?>
            <style>
                .form-group .text-muted {
                    color: #ffa800 !important;
                    font-style: italic;
                }
                
            </style>
            <script>
                jQuery(document).ready(function () {
                    var form = $('#formDefault');
                    var error = $('.alert-light-danger', form);
                    var success = $('.alert-light-success', form);
                    var password = "";
                    form.validate({
                        errorElement: 'div',
                        focusInvalid: true,
                        errorClass: "invalid-feedback",
                        validClass: "valid-feedback",
                        rules:  <?php echo '{'.$form->getScripsValidation().'}'; ?>,
                        errorPlacement: function (error, element) {
                            error.removeClass('valid-feedback');
                            error.addClass('invalid-feedback');
                            element.closest('.form-group').append(error);
                            element.closest('.form-control').addClass('is-invalid');
                        },
                        invalidHandler: function (event, validator) {
                            success.hide();
                            error.show();
                        },
                        highlight: function (element, errorClass, validClass) {
                            $(element).closest('.form-control').removeClass('is-valid').addClass('is-invalid');
                        },
                        unhighlight: function (element) {
                            $(element).removeClass('is-invalid').addClass('is-valid');
                        },
                        submitHandler: function (form) {
                            createLoad('Carregando...');
                            var formData = new FormData(form);
                            $.ajax({
                                url: $(form).attr('action'), 
                                type: 'POST',
                                data: formData, 
                                processData: false, 
                                contentType: false, 
                                dataType: 'json',
                                success: function (response) {
                                    if(response.status){
                                        createAlertFormTop(response.message);
                                        setTimeout(function() {
                                            location.href = appBaseUrl + 'admin/Edition/Detail/' + response.id;
                                        },1000);
                                    }else{
                                        Swal.showValidationMessage(response.message);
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
                    
                    $('input', form).change(function () {
                        form.validate().element($(this));
                    });

                    $('.select2', form).change(function () {
                        form.validate().element($(this));
                    });

                    $('.date-input').change(function () {
                        form.validate().element($(this));
                    });

                    $("#type").html("<option value=\"" + $("#type_temp").val() + "\" selected>" + ($("#type_temp").val() == "O" ? "Ordinária" : "Extraordinária") + "</value>");

                    $("#btSave").on("click", function(){
                        if(isDocumentSelected()){
                            $("#formDefault").submit();
                        } else {
                            createAlert('Lamento !', "É preciso selecionar ao menos um documento para continuar", 'error');
                        }
                    });

                    $(".reject").on("click", function(){
                        var documentId = $(this).attr("documentId");
                        var editionId = $("#_id").val();
                        Swal.fire({
                            title: "Atenção!",
                            html: "Você está prestes a rejeitar este documento.<br>" +
                                "O usuário que realizou o cadastro será notificado e poderá realizar os ajustes necessários para futura pubicação.<br><br>" + 
                                "<span class=\"text-danger\">Uma vez rejeitado,será necessário que o autor acesse a área de documentos, edite as informações necessárias e submeta o documento novamente para homologação.<br></span><br><br>Caso deseje continuar, informe o motivo da recusa e clique em \"Confirmar\"",
                            icon: "warning",
                            input: 'text',
                            width: 800,
                            inputAttributes: {
                                autocapitalize: 'off',
                                autocorrect: 'off'
                            },
                            showCancelButton: true,
                            confirmButtonText: "Confirmar",
                            cancelButtonText: "Cancelar",
                            reverseButtons: false,
                            customClass: {
                                confirmButton: "btn font-weight-bold btn-light-info",
                                cancelButton: "btn font-weight-bold btn-light"
                            },
                            preConfirm: (reason) => {
                                if (reason.length < 5) {
                                    createAlert('Lamento !', "É preciso informar o motivo da recusa deste documento.", 'error');
                                }
                                return reason;
                            },
                        }).then(function (result) {
                            if (result.isConfirmed) {
                                reason = result.value;
                                createLoad('Processando...');
                                $.ajax({
                                    url: appBaseUrl + 'ajax/remoteUtil',
                                    type: 'POST',
                                    data: { _action: "rejectDocument", reason: reason, documentId: documentId, editionId: editionId },
                                    dataType: 'json',
                                    success: function (response) {
                                        if(response.status){
                                            createAlertFormTop("Documento marcado como rejeitado.");
                                            setTimeout(function() {
                                                $("#document_" + documentId).remove();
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
                    });




                    <?php echo $form->getActionsScript(); ?>
                    <?php
                        if ($CMSApp->getOptionValue("initForm") != null) {
                            echo $CMSApp->getOptionValue("initForm") . "();";
                        }
                    ?>
                });



                function isDocumentSelected(){
                    var isSelected = false;
                    $(".document").each(function() {
                        isSelected = $(this).is(":checked") ? true : isSelected;
                    });
                    return isSelected;
                }

            </script>
        <?php } else { ?>
            <div class="row">
                <div class="col-lg-12">
                    <div class="alert alert-custom alert-light-danger fade show mb-5" role="alert">
                        <div class="alert-icon"><i class="flaticon-warning"></i></div>
                        <div class="alert-text">
                            Você não possui autorização para editar esse Registro!
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
    <!--end::Container-->
</div>
<!--end::Entry-->