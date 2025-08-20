<?php
$visualize = false;
if (isset($id)) {
    __loadCMS('GenericCtrl');
    $daoCtrl = new GenericCtrl($_local);
    $class = "Entity\\" . $_local;
    $instance = new $class();
    $value = $daoCtrl->getObjectFromCMS($id);

    if ($value instanceof $class) {
        $visualize = true;
    }
} else {
    $visualize = true;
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
                <div class="alert-text">
                    Atente para os campos em <span class="text-danger font-weight-bold">*negrito</span>, eles são de preenchimento obrigatório.
                </div>
            </div>

            <form class="form" action="<?php echo base_url('Form')?>" id="formDefault" method="POST" enctype="multipart/form-data">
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
                                        <h3 class="text-dark font-weight-bold mb-10">Itens Vinculados</h3>
                                    </div>

                                    <div class="col-8">
                                        <div class="form-group" id="form-item-public-agency">
                                            <label for="user-level" class="form-control-label" for="item">
                                                <strong>Itens</strong>
                                            </label>
                                            <select class="form-control form-control-solid select2-link-entity public-agency" id="item" data-remote-placeholder="Busque por um Item" data-remote-entity="Item" data-remote-fields="name,id" name="item" >
                                                <option value="">Busque por itens</option>
                                            </select>
                                            <span class="form-text text-muted">Selecione faram parte da Intenção de Registro de Preços (IRP).</span>
                                        </div> 
                                    </div>
                                    <div class="col-4">
                                        <div class="form-group mt-8" >
                                            <button id="btnAddItem" class="btn font-weight-bolder btn-light-primary" >
                                                <i class="fad fa-plus"></i>Vincular 
                                            </button>
                                        </div> 
                                    </div>
                                    <div class="col-12">
                                        <div class="table-responsive">
                                            <table class="table table-head-custom table-head-bg  table-vertical-center table-hover">
                                                <thead>
                                                    <tr class="text-left text-uppercase">
                                                        <th class="min-w-200px pl-5">Item</th>
                                                        <th class="text-center">Remover</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="grid-itens">
                                                    <?php if(isset($id)){?>
                                                        <?php foreach($value->getItems() as $item ){ ?>
                                                            <tr class="row-item grid-item grid-item-<?php echo $item->getItem()->getId()?>" >
                                                                <td class="pl-4 py-6">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="symbol symbol-50 symbol-light mr-4">
                                                                            <span class="symbol-label">
                                                                            <i class="fad fa-pallet text-primary"></i>
                                                                            </span>
                                                                        </div>
                                                                        <div>
                                                                            <a href="#" class="text-dark-75 font-weight-bolder text-hover-primary mb-1 font-size-sm"><?php echo $item->getItem()->getName()?></a>
                                                                            <span class="text-muted font-weight-bold d-block font-size-sm"><?php echo summarizeText($item->getItem()->getDescription(), 50)?></span>
                                                                            <input type="hidden" name="item[]" value="<?php echo $item->getItem()->getId()?>">
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right align-items-center font-weight-bolder text-center font-size-lg">
                                                                    <button class="btn btn-sm btn-light-danger font-weight-bold mr-2 item-remove" data-item-saved="true" data-item-id="<?php echo $item->getItem()->getId()?>" data-item-entity-link="IRP"><i class="fad fa-file-times"></i> Deletar</button>
                                                                </td>
                                                            </tr>
                                                        <?php } ?>
                                                    <?php } ?>    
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
                              
                                <a href="<?php echo base_url('admin/' . $_local . '/List') ?>" class="btn btn-link-danger font-weight-bold mr-4"><i class="fad fa-undo"></i> Cancelar</a>
                               
                                <button type="submit" id="btSalve" class="btn btn-light-primary font-weight-bold"><i class="fad fa-check-circle"></i> Salvar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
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
                                    if(response.status == true){
                                        createAlertFormTop(response.message);
                                        setTimeout(function() {
                                            location.href = response.redirect;
                                        },1000);
                                    }else{
                                        setTimeout(function() {
                                            createAlert('Lamento !',response.message, 'error');
                                            location.href = response.redirect;
                                        }, 2500);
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

                 
                    
                    <?php echo $form->getActionsScript(); ?>
                
                    <?php
                        if ($CMSApp->getOptionValue("initForm") != null) {
                            echo $CMSApp->getOptionValue("initForm") . "();";
                        }
                    ?>


                    
                });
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
<script src="<?php echo base_url('assets/js/initFunctionIRP.js?v='.JS_VERSION.'') ?>"></script>