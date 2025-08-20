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
                                    <?php echo $form->getHTMLForm(); $totalGuest=0;?>
                                    <div class="col-12">
                                        <div class="separator separator-solid my-7 border-primary"></div>
                                    </div>
                                    <div class="col-12">
                                        <h3 class="text-dark font-weight-bold mb-10">Convidados</h3>
                                    </div>
                                   
                                    <div class="col-12 mt-4" id="div_itens">

                                    <div class="alert alert-custom alert-default msg-empty-guest" role="alert">
                                        <div class="alert-icon">
                                            <span class="svg-icon svg-icon-primary svg-icon-xl">
                                                <i class="fad fa-inbox fa-4x text-primary"></i>
                                            </span>
                                        </div>
                                        <div class="alert-text">
                                            <h5 class="text-primary">Nenhum convidado adicionado</h5>
                                            <p>Adicione convidados para a audiência pública.</p>
                                        </div>
                                    </div>
                                    <div id="gridGuests">
                                    <?php if(isset($id)){?>
                                        <?php foreach($value->getGuests() as $guest){?>
                                            <div class="grid-guest-option" >
                                                <label class="option bg-gray-100 mb-4">
                                                    <div class="symbol symbol-50 symbol-2 by3  flex-shrink-0 mr-4 m-auto">
                                                        <div class="symbol-label bg-gray-200 mt-auto mb-auto mr-5">
                                                        <i class="fad fa-user text-primary"></i>
                                                        </div>
                                                    </div>
                                                    <span class="option-label">
                                                        <span class="option-head">
                                                            <span class="option-title">
                                                                <h6 class="text-primary"><?php echo $guest->getName()?></h6>
                                                            </span>
                                                        </span>
                                                        <div class="d-flex flex-wrap my-2">

                                                            <!-- Email -->
                                                            <div class="text-muted text-hover-primary font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                                                <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
                                                                    <i class="fad fa-industry"></i>
                                                                </span>
                                                                <?php echo guestType($guest->getType())?>
                                                            </div>
                                                            
                                                            <!-- Email -->
                                                            <div class="text-muted text-hover-primary font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                                                <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
                                                                    <i class="fad fa-envelope-open-text"></i>
                                                                </span>
                                                                <?php echo $guest->getEmail()?>
                                                            </div>
                                                            
                                                            <!-- Telefone -->
                                                            <div class="text-muted text-hover-primary font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                                                <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
                                                                    <i class="fad fa-phone-alt"></i>
                                                                </span>
                                                                <?php echo formatPhone($guest->getPhone())?>
                                                            </div>                                                       

                                                        </div>
                                                        <div class="d-flex flex-wrap my-2 mt-2">
                                                            <div class="text-muted text-hover-primary font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                                                <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
                                                                    <i class="fad fa-building"></i>
                                                                </span>
                                                                <?php echo $guest->getEntityName()?> - CNPJ: <?php echo formatCpfCnpj($guest->getCnpj())?>
                                                            </div>
                                                            <div class="text-muted text-hover-primary font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                                                <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
                                                                    <i class="fad fa-map-marker-alt"></i>
                                                                </span>
                                                                <?php echo $guest->getCity()->getName()?>/<?php echo $guest->getCity()->getUf()?> -<?php echo $guest->getAddress()?>
                                                            </div>
                                                        </div>

                                                    </span>
                                                    <span class="option-control m-auto">
                                                        <button  class="btn btn-icon btn-light-danger btn-hover-danger btn-sm ml-2 mt-auto mb-auto guest-remove" 
                                                            data-guest-saved="true" 
                                                            data-guest-id="<?php echo $guest->getId(); ?>" 
                                                            data-guest-name="<?php echo $guest->getName(); ?>">
                                                            <span aria-hidden="true"><i class="fad fa-trash-alt text-danger"></i></span>
                                                        </button>
                                                    </span>
                                                    
                                                    
                                                    <input type="hidden" name="guest[id][<?php echo $totalGuest;?>]" value="<?php echo $guest->getId(); ?>">
                                                    <input type="hidden" name="guest[name][<?php echo $totalGuest;?>]" value="<?php echo $guest->getName(); ?>">
                                                    <input type="hidden" name="guest[type][<?php echo $totalGuest;?>]" value="<?php echo $guest->getType(); ?>">
                                                    <input type="hidden" name="guest[email][<?php echo $totalGuest;?>]" value="<?php echo $guest->getEmail(); ?>">
                                                    <input type="hidden" name="guest[phone][<?php echo $totalGuest;?>]" value="<?php echo $guest->getPhone(); ?>">
                                                    <input type="hidden" name="guest[entityName][<?php echo $totalGuest;?>]" value="<?php echo $guest->getEntityName(); ?>">
                                                    <input type="hidden" name="guest[cnpj][<?php echo $totalGuest;?>]" value="<?php echo $guest->getCnpj(); ?>">
                                                    <input type="hidden" name="guest[city][<?php echo $totalGuest;?>]" value="<?php echo $guest->getCity()->getId(); ?>"></input>
                                                    <input type="hidden" name="guest[address][<?php echo $totalGuest;?>]" value="<?php echo $guest->getAddress(); ?>">

                                                </label>
                                            </div>
                                        <?php } ?>   
                                    <?php } ?>    
                                    </div>
                                       
                                    </div>
                                    <div class="col-12 mt-4 group-options ">
                                        <div class="separator separator-solid my-7 border-primary"></div>
                                        <div class="text-right">
                                            <button id="btnAddGuest" class="btn font-weight-bolder btn-light-primary" >
                                                <i class="fad fa-user-plus"></i> Adiciona Convidado 
                                            </button>
                                        </div>
                                        <input type="hidden" id="totalGuests" name="totalGuests" value="0">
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
             <!-- Modal -->
            <div class="modal fade" id="modalGuest" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog modal-dialog-centered modal-xl" role="document">
                    <div class="modal-content">
                        <form id="guestForm" class="form" action="#" method="POST" enctype="multipart/form-data">
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="fad fa-user-plus text-info"></i> Convidados
                                </h5>
                                
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <i class="fad fa-times-circle text-danger fa-1x"></i>
                                </button>
                            </div>
                            <div class="modal-body">
                                <!-- Formulário -->
                                <div class="row" >
                                    <div class="col-4">
                                        <div class="form-group" >
                                            <label for="user-level" class="form-control-label" for="item">
                                                <strong>Tipo</strong>
                                            </label>
                                            <select class="form-control form-control-solid" name="guestType" id="guestType" >
                                                <option value="">Selecione o tipo</option>
                                                <option value="supplier">Empresa</option>
                                                <option value="publicAgency">Órgão Publico (Interessado)</option>
                                                <option value="publicAgencyAuditor">Órgão Publico (Auditor)</option>
                                            </select>
                                            <span class="form-text text-dark-50">Selecione qual o tipo da entidade que o convidado representa.</span>
                                        </div> 
                                    </div>

                                    <div class="col-8">
                                        <div class="form-group" >
                                            <label for="user-level" class="form-control-label" >
                                                <strong>Nome Completo</strong>
                                            </label>
                                            <input type="text" class="form-control" name="guestName" id="guestName">
                                            <span class="form-text text-dark-50">Nome completo do representante legal do Órgão Publico ou Empresa.</span>
                                        </div> 
                                    </div>

                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="email" class="form-control-label">
                                                <strong>E-mail</strong>
                                            </label>
                                            <input type="email" class="form-control" name="guestEmail" id="guestEmail">
                                            <span class="form-text text-dark-50">E-mail de contato do representante.</span>
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="phone" class="form-control-label">
                                                <strong>Telefone</strong>
                                            </label>
                                            <input type="text" class="form-control phone" name="guestPhone" id="guestPhone">
                                            <span class="form-text text-dark-50">Número de telefone de contato.</span>
                                        </div>
                                    </div>

                                    <div class="col-8">
                                        <div class="form-group">
                                            <label for="entity-name" class="form-control-label">
                                                <strong>Nome da Entidade</strong>
                                            </label>
                                            <input type="text" class="form-control" name="guestEntityName" id="guestEntityName">
                                            <span class="form-text text-dark-50">Nome da empresa ou órgão público.</span>
                                        </div>
                                    </div>

                                    <div class="col-4">
                                        <div class="form-group">
                                            <label for="cnpj" class="form-control-label">
                                                <strong>CNPJ</strong>
                                            </label>
                                            <input type="text" class="form-control cnpjBR cnpj" name="guestCnpj" id="guestCnpj">
                                            <span class="form-text text-dark-50">CNPJ da empresa ou órgão público.</span>
                                        </div>
                                    </div>

                                    <div class="col-4">
                                        <div class="form-group">
                                            <label for="state" class="form-control-label" >
                                                <strong>Estado</strong>
                                            </label>
                                            <select class="form-control select2" name="guestState" id="guestState" required>
                                                <option value="">Selecione o Estado</option>
                                                <option value="AC">Acre</option>
                                                <option value="AL">Alagoas</option>
                                                <option value="AP">Amapá</option>
                                                <option value="AM">Amazonas</option>
                                                <option value="BA">Bahia</option>
                                                <option value="CE">Ceará</option>
                                                <option value="DF">Distrito Federal</option>
                                                <option value="ES">Espírito Santo</option>
                                                <option value="GO">Goiás</option>
                                                <option value="MA">Maranhão</option>
                                                <option value="MT">Mato Grosso</option>
                                                <option value="MS">Mato Grosso do Sul</option>
                                                <option value="MG">Minas Gerais</option>
                                                <option value="PA">Pará</option>
                                                <option value="PB">Paraíba</option>
                                                <option value="PR">Paraná</option>
                                                <option value="PE">Pernambuco</option>
                                                <option value="PI">Piauí</option>
                                                <option value="RJ">Rio de Janeiro</option>
                                                <option value="RN">Rio Grande do Norte</option>
                                                <option value="RS">Rio Grande do Sul</option>
                                                <option value="RO">Rondônia</option>
                                                <option value="RR">Roraima</option>
                                                <option value="SC">Santa Catarina</option>
                                                <option value="SP">São Paulo</option>
                                                <option value="SE">Sergipe</option>
                                                <option value="TO">Tocantins</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="col-8">
                                        <div class="form-group">
                                            <label for="city" class="form-control-label" >
                                                <strong>Cidade</strong>
                                            </label>
                                            <select class="form-control" name="guestCity" id="guestCity"  required>
                                                <option value="">Selecione a cidade</option>
                                            </select>  
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="address" class="form-control-label">
                                                <strong>Endereço</strong>
                                            </label>
                                            <input type="text" class="form-control" name="guestAddress" id="guestAddress" required>
                                            <span class="form-text text-dark-50">Endereço completo da entidade.</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
                                <button type="submit" class="btn btn-primary" >Salvar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <style>
                .form-group .text-muted {
                    color: #ffa800 !important;
                    font-style: italic;
                    font-size: 0.9rem;
                    font-weight: 400;
                }

                .form-group .text-dark-50 {
                    color:  #c5c5c5 !important;
                    font-style: italic;
                    font-size: 0.9rem;
                    font-weight: 400;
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
<script src="<?php echo base_url('assets/js/initFunctionPublicHearing.js?v='.JS_VERSION.'') ?>"></script>
<!--end::Entry-->