<?php
$visualize = false;

if ($this->session->person->level== \Entity\User::LEVEL_ADMINISTRATOR) {
    __loadCMS("CMSFormDefault");
    $form = new CMSFormDefault($CMSApp->getFields(), $_local, $id);
    $visualize = true;
}
?>
<!--begin::Entry-->
<div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class="container">
        <?php if ($visualize) { ?>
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

            <form class="form" action="<?php echo base_url('Form') ?>" id="formDefault" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="_action" value="form" />
                <input type="hidden" name="_id" id="_id" value="<?php echo (isset($id) ? $id : '0') ?>" />
                <input type="hidden" name="_lc" value="<?php echo $_local ?>" />
                <input type="hidden" name="_timestamp" value="<?php echo $timestamp ?>" />

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card card-custom gutter-b example example-compact">
                            <div class="card-header">
                                <h3 class="card-title">Formulário para Criação de <?php echo $CMSMenu->getCurrentName(); ?></h3>
                            </div>
                            <!--begin::Form-->
                            <div class="card-body">

                                <?php echo $form->getHTMLForm(); ?>

                                <div class="alert alert-custom alert-light-success fade show mb-5" role="alert">
                                    <div class="alert-icon"><i class="flaticon-warning"></i></div>
                                    <div class="alert-text">
                                        Abaixo selecione as áreas e permissões de acesso que esse Perfil terá!
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php echo $form->getHTMLPermissions(); ?>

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
                        rules: <?php echo '{'.$form->getScripsValidation().'}'; ?>,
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

                            setTimeout(function() {
                                $.unblockUI();
                            }, 3000);
                            
                            $.ajax({
                                url: $(form).attr('action'), 
                                type: 'POST',
                                data: $(form).serialize(), 
                                dataType: 'json',
                                success: function (response) {
                                    if(response.status == true){
                                        createAlertFormTop(response.message);
                                        setTimeout(function() {
                                            location.href = response.redirect;
                                        },1100);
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

                    <?php
                    if ($CMSApp->getOptionValue("initForm") != null) {
                        echo $CMSApp->getOptionValue("initForm") . "();";
                    }
                    ?>

                    $('input', form).change(function () {
                        form.validate().element($(this));
                    });

                    $('.select2', form).change(function () {
                        form.validate().element($(this));
                    });
                    $('.date-input').change(function () {
                        form.validate().element($(this));
                    });

                    var t;
                    t = KTUtil.isRTL() ? {
                        leftArrow: '<i class="la la-angle-right"></i>',
                        rightArrow: '<i class="la la-angle-left"></i>'
                    } : {
                        leftArrow: '<i class="la la-angle-left"></i>',
                        rightArrow: '<i class="la la-angle-right"></i>'
                    };
                    $(".date-input").datepicker({
                        rtl: KTUtil.isRTL(),
                        todayHighlight: !0,
                        language: 'pt-BR',
                        orientation: "bottom left",
                        templates: t
                    });
                    $("[data-switch=true]").bootstrapSwitch();
                    $(".select2").select2();

                    <?php echo $form->getActionsScript(); ?>
                });
            </script>
        <?php } else { ?>
            <div class="row">
                <div class="col-lg-12">
                    <div class="alert alert-custom alert-light-danger fade show mb-5" role="alert">
                        <div class="alert-icon"><i class="flaticon-warning"></i></div>
                        <div class="alert-text">
                            Você não possui autorização para acessar essa área!
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
    <!--end::Container-->
</div>
<!--end::Entry-->