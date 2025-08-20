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
            <div id="impInstructions" class="alert alert-custom alert-white fade show" role="alert">
                <div class="alert-icon"> <i class="fad fa-exclamation-triangle text-warning"></i></div>
              
                <div class="alert-text text-dark-50">
                    <strong class="text-">Instruções para importação de dados</strong></br></br>
                    <p>Para garantir uma importação de dados bem-sucedida no SIGARP, é importante que o seu arquivo CSV esteja em conformidade com o layout definido. Por favor, confira o modelo de referência disponível nos formatos XLSX ou XLS antes de iniciar a importação. Isso é crucial para assegurar que os dados do seu arquivo estejam alinhados com o padrão requerido pelo nosso sistema. Dê atenção especial ao nome das colunas dos modelos, e evite o uso de acentuações e caracteres especiais no nome do arquivo.</p>
                    <p>Uma vez que tenha confirmado que o modelo está correto, proceda com a conversão para o formato CSV. Para usuários do Microsoft Excel, essa conversão pode ser realizada seguindo estes passos: escolha <em class="text-dark-75"> <u>Salvar como</u></em>, selecione o <em class="text-dark-75"><u>Tipo</u></em> de arquivo desejado e opte por <em class="text-dark-75"><u>CSV UTF-8 (*.csv)</u></em>.</p>
                    <p class="font-weight-bold">Exemplos de Layout</p>
                  
                    <a href="<?php echo base_url('assets/docs/itens_exemplo_importacao.csv');?>" target="_blank" class="btn btn-light btn-text-primary btn-hover-text-primary font-weight-bold mr-2">
                        <i class="fad fa-file-excel text-primary"></i> Itens
                    </a>
                  
                    <a href="<?php echo base_url('assets/docs/fornecedores_exemplo_importacao.csv'); ?>" target="_blank" class="btn btn-light btn-text-primary btn-hover-text-primary font-weight-bold">
                        <i class="fad fa-file-excel text-primary"></i> Fornecedores
                    </a>
                </div>
                <div class="alert-close">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span   span aria-hidden="true"><i class="ki ki-close text-danger"></i></span>
                    </button>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card card-custom">
                        <div class="card-body p-0">
                            <!--begin::Wizard-->
                            <div class="wizard wizard-1" id="kt_wizard" data-wizard-state="step-first" data-wizard-clickable="false">
                                <!--begin::Wizard Nav-->
                                <div class="wizard-nav border-bottom">
                                    <div class="wizard-steps p-8 p-lg-10">
                                        <!--begin::Wizard Step 1 Nav-->
                                        <div class="wizard-step" data-wizard-type="step" data-wizard-state="current">
                                            <div class="wizard-label">
                                                <i class="wizard-icon fad fa-cloud-upload"></i>
                                                <h3 class="wizard-title">1. Informações e Upload</h3>
                                                <h5 class="wizard-desc text-dark-50 font-size-sm">Informações sobre os dados que serão importados e upload do arquivo.</h5>
                                            </div>
                                            <span class="svg-icon svg-icon-xl wizard-arrow">
                                                <i class="fad fa-arrow-right wizard-arrow"></i>
                                            </span>
                                        </div>
                                        <!--end::Wizard Step 1 Nav-->

                                        <!--begin::Wizard Step 2 Nav-->
                                        <div class="wizard-step" data-wizard-type="step" data-wizard-state="">
                                            <div class="wizard-label">
                                                <i class="wizard-icon fad fa-tasks"></i>
                                                <h3 class="wizard-title">2. Análise dos Dados</h3>
                                                <h5 class="wizard-desc text-dark-50 font-size-sm">Análise dos dados importados via CSV e efetivação da importação.</h5>
                                            </div>
                                            <span class="svg-icon svg-icon-xl wizard-arrow">
                                                <i class="fad fa-arrow-right wizard-arrow"></i>
                                            </span>
                                        </div>
                                        <!--end::Wizard Step 2 Nav-->
                                    
                                        <!--begin::Wizard Step 3 Nav-->
                                        <div class="wizard-step" data-wizard-type="step" data-wizard-state="">
                                            <div class="wizard-label">
                                                <i class="wizard-icon fad fa-check-circle"></i>
                                                <h3 class="wizard-title">3. Resultado</h3>
                                                <h5 class="wizard-desc text-dark-50 font-size-sm">Resultado da importação dos dados.</h5>
                                            </div>

                                        </div>
                                        <!--end::Wizard Step 3 Nav-->

                                    </div>
                                </div>
                                <!--end::Wizard Nav-->
                                <!--begin::Wizard Body-->
                                <div class="row justify-content-center my-10 px-8 my-lg-15 px-lg-10">
                                    <div class="col-xl-12 col-xxl-10">
                                        
                                        <!--begin::Wizard Step 1-->
                                        <div class="pb-5" data-wizard-type="step-content" data-wizard-state="current">

                                            <form class="row" id="formImport"  action="<?php echo base_url('Import')?>"  method="POST" enctype="multipart/form-data">
  
                                                <div class="col-12 ">
                                                    <div class="form-row">
                                                        <?php echo $form->getHTMLForm(); ?>
                                                    </div>
                                                </div>

                                                <div class="col-12">
                                                    <label for="entity" class="form-control-label">
                                                        <strong>Compatibilidade:</strong><span class="text-danger font-weight-bold"> *</span>
                                                    </label>
                                                    <select class="form-control m-input form-control selectExercicio" name="compatibility"  required>
                                                        <option value="excel" selected > CSV gerado via Excel (delimitado por  ; ) </option>
                                                        <option value="libre_office" > CSV gerado via LibreOffice (delimitado por  , ) </option>
                                                    </select>
                                                </div>

                                                <div class="col-12 mt-6 text-right">
                                                    <button type="submit" class="btn btn-light-primary font-weight-bold"><i class="fad fa-file-import"></i> Enviar</button>
                                                </div>
                                                
                                                <input type="hidden" name="_step" value="importation">
                                                <input type="hidden" name="_id" id="_id" value="<?php echo (isset($id) ? $id : '0') ?>" />
                                                <input type="hidden" name="_lc" value="<?php echo $_local ?>" />
                                                <input type="hidden" name="_timestamp" value="<?php echo $timestamp ?>" />
                                                <input type="hidden" name="_base_url" id="_base_url" value="<?php echo base_url() ?>" />
                                            </form>
                                        </div>
                                        <!--end::Wizard Step 1-->

                                        <!--begin::Wizard Step 2-->
                                        <div class="pb-5" data-wizard-type="step-content" data-wizard-state="">
                                            <form class="row form" id="formConfirm"  action="<?php echo base_url('Import')?>"  method="POST" enctype="multipart/form-data">
                                                <div class="col-12" id="scope-content">
                                                    <input type="hidden" name="importationId" value="">
                                                    <input type="hidden" name="_step" value="">
                                                </div>
                                                <div class="col-12" >
                                                    <div class="table-responsive" id="table-processed-data" >

                                                    </div>
                                                </div>
                                                <div class="col-12 mt-6 text-right">
                                                    <button type="submit" class="btn btn-light-primary wizard-action-button font-weight-bolder">  <i class="fad fa-upload"></i> Importar</button>
                                                </div>
                                            </form>      
                                        </div>
                                        <!--end::Wizard Step 2-->
                                        
                                        <!--begin::Wizard Step 3-->
                                        <div class="pb-5" data-wizard-type="step-content" data-wizard-state="">
                                            <div class="row">
                                                <div class="col-12" id="scope-content-resume">
                                                    <input type="hidden" name="importationId" value="">
                                                    <input type="hidden" name="_step" value="">
                                                </div>
                                                <div class="col-12">
                                                    <div class="table-responsive" id="table-resume-data" >

                                                    </div>
                                                </div>
                                                <div class="col-12 mt-6 text-right">
                                                    <a href="<?php  echo base_url('admin/Importation/List')?>" class="btn btn-light-primary wizard-action-button font-weight-bolder mr-4"><i class="fad fa-undo"></i> Voltar</a>
                                                    <a href="<?php  echo base_url('admin/Importation/Form')?>" class="btn btn-light-success wizard-action-button font-weight-bolder"><i class="fad fa-layer-plus"></i> Nova Importação</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!--end::Wizard Step 3-->

                                     
                                        
                                        <!--end::Wizard Form-->
                                    </div>
                                </div>
                                <!--end::Wizard Body-->
                            </div>
                            <!--end::Wizard-->
                        </div>
                        <!--end::Wizard-->
                    </div>
                </div>
            </div>


        
            <style>
                .form-group .text-muted {
                    color: #ffa800 !important;
                    font-style: italic;
                }
                
            </style>
            <script>
                $(document).ready(function () {
                    $("#nextButton").hide();
                    var form = $('#formImport');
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
                            console.log('teste    ')
                            // Evitar submissão tradicional do formulário
                            event.preventDefault();

                            // Configurações para quando estiver processando a requisição
                            success.hide();
                            error.hide();
                            $('#btSalve').hide();
                            KTApp.blockPage({
                                overlayColor: "#000000",
                                state: "danger",
                                message: "Processando ..."
                            });

                            // Cria um objeto FormData e adiciona todos os campos do formulário
                            var formData = new FormData(form);
                          
                            $.ajax({
                                url: $(form).attr('action'), 
                                type: 'POST',
                                data: formData,
                                contentType: false, 
                                processData: false,
                                cache: false,
                                dataType: "json",
                                success: function(response) {
                                    if(response.status){ 
                                        $("#scope-content").html(templateScopeData(response.scopeData))
                                        $("#table-processed-data").html(templateData(response.scopeData.columnsPreview, response.scopeData.columns, response.data, 'preview'));
                                        $("#impInstructions").hide();
                                        nextStep();
                                    }else{
                                        createAlert('Oops..', response.message, 'error');
                                    }

                                    KTApp.unblockPage();
                                    success.text('Sucesso!').show(); // Mensagem de sucesso
                                    $('#btSalve').show();
                                },
                                error: function(jqXHR, textStatus, errorThrown) {
                                    // Tratamento de erros da requisição
                                    KTApp.unblockPage();
                                    error.text('Erro ao processar. Tente novamente.').show(); // Mensagem de erro
                                    $('#btSalve').show();
                                }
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
            <script src="<?php echo base_url('assets/js/stepImportation.js?v='.JS_VERSION.'') ?>"></script>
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