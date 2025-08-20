<?php
__loadCMS("CMSReportDefault");
$report = new CMSReportDefault($CMSApp->getFields(), $_local);
?>

<div class="d-flex flex-column-fluid">
    <div class="container">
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

        <form class="form" action="<?php echo base_url('Report') ?>" id="formDefault" target="_blank" method="POST" enctype="multipart/form-data">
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
            <input type="hidden" name="_action" value="report" />
            <input type="hidden" name="_lc" value="<?php echo $_local ?>" />            
            <input type="hidden" name="_timestamp" value="<?php echo $timestamp ?>" />

            <div class="row">
                <div class="col-lg-12">
                    <div class="card card-custom gutter-b example example-compact">
                        <div class="card-header">
                            <h3 class="card-title">Formulário para Geração do Relatório de <?php echo $CMSMenu->getCurrentName(); ?></h3>
                        </div>  
                        <div class="card-body">
                            <div class="form-row">
                                <?php echo $report->getHTMLForm(); ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-12">
                    <div class="card card-custom gutter-b example example-compact">
                        <div class="card-footer text-right">
                            
                            <a href="<?php echo base_url('admin/Init')?>" class="btn btn-link-danger font-weight-bold mr-4"><i class="fad fa-undo"></i> Cancelar</a>
                            
                            <button type="submit" id="btGerar" class="btn btn-light-primary font-weight-bold"><i class="fad fa-file-check"></i> Gerar</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    .form-group .text-muted, .form-group .help-block {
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
            rules:<?php echo '{'.$report->getScripsValidation().'}';?>,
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
                success.show();
                error.hide();

                <?php if ($CMSApp->getOptionValue("submitFormFunction") != null) { ?>
                    if (<?php echo $CMSApp->getOptionValue("submitFormFunction") . "()"; ?>) {
                        form.submit();
                    }
                <?php } else { ?>
                    /*$('#btGerar').hide();
                    KTApp.blockPage({
                        overlayColor: "#000000",
                        state: "danger",
                        message: "Processando ..."
                    });*/
                    form.submit();
                <?php } ?>
                return false;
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

        <?php echo $report->getActionsScript(); ?>

        <?php
            if ($CMSApp->getOptionValue("initForm") != null) {
                echo $CMSApp->getOptionValue("initForm") . "();";
            }
        ?>

    });
</script>