<?php 
    $publicAgencyId = $_SESSION['person']->representedAgent->id;
    $publicAgencyName = $_SESSION['person']->representedAgent->name;
?>

<div class="card-body" id="<?php echo 'form-body-'.$_local ?>">
    <div class="form-row">
        <?php if(!isset($id)){?>
            <div class="col-12">
                <div class="form-group mb-8">
                    <div class="alert alert-custom alert-default" role="alert">
                        <div class="alert-icon">
                            <span class="svg-icon svg-icon-primary svg-icon-xl">
                                <i class="fad fa-info-circle text-primary"></i>
                            </span>
                        </div>
                        <div class="alert-text">Selecione uma Ata de Registro de Preços (ARP). Em seguida, o SIGARP exibirá os itens vinculados à ARP selecionada. Com base no seu vínculo com o Consórcio, o SIGARP classificará automaticamente sua solicitação como Adesão ou Carona.</div>
                    </div>
                </div>
            </div>
        <?php } ?>
        
        
        <!--
        <div class="col-12">
            <div class="separator separator-solid my-7"></div>
        </div> -->
        

        <div class="col-6" id="form-item-priceAgreement">
            <div class="form-group" >
                <label class="form-control-label font-weight-bolder text-dark-50">Ata de Registro de Preços - ARP <span class="text-danger font-weight-bold">*</span></label>
                <select class="form-control form-control-solid select2 priceAgreement" id="priceAgreement"  name="priceAgreement" <?php echo isset($id)? 'readonly':''?>  required>
                    <?php if(isset($id)){?>
                        <option value="<?php echo  $value->getPriceAgreement()->getId()?>" selected ><?php echo $value->getPriceAgreement()->getNumber().' - '.$value->getPriceAgreement()->getName()?></option>
                    <?php }else{ ?>
                        <option value="">Selecione a ARP</option>
                        <?php foreach($priceAgreements as $priceAgreement ){?>
                            <option value="<?php echo  $priceAgreement->getId()?>"><?php echo $priceAgreement->getNumber().' - '.$priceAgreement->getName()?></option>
                        <?php } ?>    
                    <?php } ?>   
                </select>
                <span class="form-text text-muted">Selecione a ata de registro de preços para a qual deseja realizar o vinculo.</span>
            </div> 
        </div>
        
        <?php if($_SESSION['level'] != Entity\User::LEVEL_PUBLIC_AGENCY) { ?>
            <div class="col-6" id="form-item-publicAgency">
                <div class="form-group" >
                    <label class="form-control-label font-weight-bolder text-dark-50">Órgão Público  <span class="text-danger font-weight-bold">*</span></label>
                    <select class="form-control form-control-solid form-control-sm select2-link-entity supplier-select" 
                            data-remote-placeholder="Selecione o Órgão Público" 
                            data-remote-entity="PublicAgency" 
                            data-remote-fields="name,cnpj" id="publicAgency" 
                            name="publicAgency" <?php echo isset($id)? 'readonly':''?> required>
                        <option value="">Selecione...</option>

                        <?php if(isset($id)){?>
                            <option value="<?php echo  $value->getPublicAgency()->getId()?>" selected ><?php echo $value->getPublicAgency()->getId().' - '. $value->getPublicAgency()->getName()?></option>
                        <?php } ?>
                            
                    </select>
                    <span class="form-text text-muted">Selecione um órgão público para vincular ao consorcio.</span>
                </div>
            </div>
        <?php } else { ?>
            <div class="col-6"  id="form-item-publicAgency">
                <div class="form-group">
                    <label class="form-control-label font-weight-bolder text-dark-50">Órgão Público  <span class="text-danger font-weight-bold">*</span></label>
                    <select class="form-control form-control-solid form-control-sm select2-link-entity supplier-select" 
                        data-remote-placeholder="Selecione o Órgão Público" 
                        data-remote-entity="PublicAgency" 
                        data-remote-fields="name,cnpj" 
                        id="publicAgency" 
                        name="publicAgency" 
                        required
                        disabled
                        >
                        <option value="<?php echo $publicAgencyId ?>" selected><?php echo $publicAgencyId ?> - <?php echo $publicAgencyName ?></option>
                    </select>
                    <span class="form-text text-muted">Selecione um órgão público para vincular ao consorcio.</span>
                </div>
            </div>
        <?php } ?>

        <?php if(isset($id)){ ?>
            <?php if($value->getStatus() != Entity\Request::STATUS_CANCELED){

                $blockItemCommitted = $requestCtrl->checkAnyItemCommitted($value->getId())
                
            ?>
                <div class="col-12" id="grid-request-actions">
                    <div class="alert alert-custom bg-light gutter-b mt-4" role="alert">
                        <div class="alert-icon">
                            <span class="svg-icon svg-icon-primary svg-icon-2x">
                                <!--<i class="fad fa-exclamation-circle text-primary fa-2x"></i>-->
                                <i class="fad fa-cogs fa-2x text-primary"></i>
                            </span>
                        </div>
                        <div class="alert-text">
                            <h5 class="alert-heading text-primary">Ações</h5>
                            <p class="mb-1">O Status atual desta solicitação é <b><?php echo $functions->composeTextActionRequest($value->getStatus()) ?></b></b>
                            
                            
                            <div class="border-bottom border-grey opacity-20 mb-3 mt-3 "></div>
                            <p class="mb-2 font-size-sm text-dark-50">Seleciona a ação que você pretende tomar em relação a esta solicitação.</p>
                            <span>  
                                <?php if(($value->getStatus() == Entity\Request::STATUS_COMMITTED) && !empty($value->getCommittedFile())){?>
                                    <a class="btn btn-light-success font-weight-bolder btn-sm mr-2" target="_blank" href="<?php echo  base_url('uploads/committed/'.$value->getId().'/'.$value->getCommittedFile())?>" ><i class="fad fa-file-check"></i> Visualizar Empenho</a>
                                <?php }else{?>    
                                    <?php if($value->getStatus() == Entity\Request::STATUS_CONFIRMED && $requestCtrl->checkAllItensConfirmed($value->getId())){?>
                                        <button class="btn btn-light-success font-weight-bolder btn-sm mr-2 committed-all" <?php echo ($blockItemCommitted)?'disabled':''?> ><i class="fad fa-file-invoice-dollar"></i> Empenho Geral</button>
                                    <?php } ?>    
                                    <?php if($value->getStatus() == Entity\Request::STATUS_PENDING && $this->session->person->user->level != Entity\User::LEVEL_PUBLIC_AGENCY){?>
                                        <button class="btn btn-light-primary font-weight-bolder btn-sm mr-2 request-action"  data-request-action="confirmed" <?php echo ($blockItemCommitted)?'disabled':''?> ><i class="fad fa-file-check"></i>Confirmar</button>
                                    <?php } ?>
                                    <?php if($value->getStatus() == Entity\Request::STATUS_PENDING || $value->getStatus() == Entity\Request::STATUS_CONFIRMED){?>
                                        <button class="btn btn-light-danger font-weight-bolder btn-sm mr-2 request-action"  data-request-action="canceled" <?php echo ($blockItemCommitted)?'disabled':''?>><i class="fad fa-file-times"></i>Cancelar</button>
                                    <?php } ?>  
                                <?php } ?>
                                <?php if($blockItemCommitted){?>
                                    <p class="font-size-sm text-dark-50 mt-2"> <b class="text-danger">Atenção:</b> Esta solicitação já possui um item empenhado de forma individual, com isso não é possível mais cancelar a solicitação, e nem realizar o empenho geral. </p>
                                <?php } ?>    
                            </span>
                        </div>
                    </div>
                </div>
            <?php }else{ ?>
                <div class="col-12">
                    <div class="alert alert-custom bg-gray-100 gutter-b mt-4" role="alert">
                        <div class="alert-icon">
                            <span class="svg-icon svg-icon-danger svg-icon-2x">
                                <i class="fad fa-file-times text-danger fa-2x"></i>
                            </span>
                        </div>
                        <div class="alert-text">
                            <h5 class="alert-heading text-danger">Cancelada</h5>
                            <p class="mb-0">Esta solicitação foi cancelada. para visualizar mais detalhes veja o ofício de cancelamento</p>
                        </div>
                    </div>
                </div>
            <?php } ?>    
        <?php }?>
    </div>
</div>

<div class="col-lg-12">
    <div class="card card-custom gutter-b example example-compact">
        <div class="card-footer text-right">
            <input type="hidden" name="status" id="status" value="<?php echo isset($id)?$value->getStatus():''?>">
            <a href="<?php echo base_url('admin/' . $_local . '/List') ?>" class="btn btn-link-danger font-weight-bold mr-4"><i class="fad fa-undo"></i> Cancelar</a> 
            <button type="submit" id="btSalve" class="btn btn-light-primary font-weight-bold"><i class="fad fa-check-circle"></i> Salvar</button>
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
<script src="<?php echo base_url('assets/js/initFunctionRequest.js?v='.JS_VERSION.'') ?>"></script>