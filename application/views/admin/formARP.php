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
        $isEdition = true;
    } else {
        $isEdition = false;
        $visualize = true;
    }

    $activeTab = "";
    if(isset($_GET["tab"]) && $_GET["tab"] != "") {
        $activeTab = $_GET["tab"];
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
                
            <div class="card card-custom">
                <div class="card-header jc-normal">
                    <div class="card-title">
                        <h3 class="card-label">Ata de Registro de Preços (ARP)</h3>
                    </div>
                    <div class="card-toolbar">
                        <ul class="nav nav-light-primary nav-bold nav-pills">
                            <li class="nav-item">
                                <a class="nav-link active" id="tab_arp_0_button" data-toggle="tab" href="#tab_arp_0">
                                    <span class="nav-icon"><i class="fad fa-info-circle"></i></span>
                                    <span class="nav-text">Informações Básicas</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo (!$isEdition)?'disabled':''?> " id="tab_arp_1_button" data-toggle="tab" href="#tab_arp_1" aria-disabled="<?php echo (!$isEdition)?'true':''?>">
                                    <span class="nav-icon"><i class="fad fa-pallet"></i></span>
                                    <span class="nav-text">Itens</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo (!$isEdition)?'disabled':''?> nav-documents" id="tab_arp_2_button" data-toggle="tab" href="#tab_arp_2" aria-disabled="<?php echo (!$isEdition)?'true':''?>">
                                    <span class="nav-icon"><i class="fad fa-file-alt"></i></span>
                                    <span class="nav-text">Documentos</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="tab_arp_0" role="tabpanel" aria-labelledby="tab_arp_0">
                            <form class="form" action="<?php echo base_url('Form')?>" id="formDefault" method="POST" enctype="multipart/form-data"> 
                                <div class="form-row">
                                

                                    <?php echo $form->getHTMLForm(); ?>

                                    <?php if($isEdition){?>
                                        <input type="hidden" name="previousProcessType" id="previousProcessType" value="<?php echo $value->getPreviousProcessType()?>" />
                                        <?php if( $value->getPreviousProcessType() == Entity\PriceAgreement::PROCESS_TYPE_IRP){?>
                                            <input type="hidden" name="intentionRegisterPrice" id="intentionRegisterPrice" value="<?php echo $value->getIntentionRegisterPrice()->getId()?>" />
                                        <?php }?>
                                    <?php }?>    

                                    <input type="hidden" name="_action" value="form" />
                                    <input type="hidden" name="_id" id="_id" value="<?php echo (isset($id) ? $id : '0') ?>" />
                                    <input type="hidden" name="_lc" id="_lc" value="<?php echo $_local ?>" />
                                    <input type="hidden" name="_redirect" value="<?php echo $_redirect ?>" />
                                    <input type="hidden" name="_timestamp" value="<?php echo $timestamp ?>" />
                                    <input type="hidden" name="_base_url" id="_base_url" value="<?php echo base_url() ?>" />
                                    <input type="hidden" name="userCurrentLevel" id="userCurrentLevel" value="<?php echo $_SESSION['level'] ?>" />
                                    <input type="hidden" name="activeTab" id="activeTab" value="<?php echo $activeTab ?>" />

                                </div>

                                <div class="col-12"> 
                                    <div class="separator separator-solid my-7"></div> 
                                </div>
                            
                                <div class="col-lg-12 text-right">
                                    <a href="<?php echo base_url('admin/' . $_local . '/List') ?>" class="btn btn-link-danger font-weight-bold mr-4"><i class="fad fa-undo"></i> Cancelar</a>
                                    <button type="submit" id="btSalve" class="btn btn-light-primary font-weight-bold"><i class="fad fa-check-circle"></i> Salvar</button>  
                                </div>
                            </form>   
                        </div>

                        <div class="tab-pane fade" id="tab_arp_1" role="tabpanel" aria-labelledby="tab_arp_1"> 
                            <?php if($isEdition){
                               // ($value->getPreviousProcessType() ==  Entity\PriceAgreement::PROCESS_TYPE_IRP) ? include 'modFormARPItens.php' : include 'modFormARPItensManual.php';
                               include 'modFormARPItens.php' ;
                             } ?>    
                        </div>

                        <div class="tab-pane fade" id="tab_arp_2" role="tabpanel" aria-labelledby="tab_arp_2">
                            <?php if ($isEdition) include 'modFormARPDocuments.php'; ?>
                        </div>
                        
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
<script src="<?php echo base_url('assets/js/initFunctionARP.js?v='.JS_VERSION.'') ?>"></script>