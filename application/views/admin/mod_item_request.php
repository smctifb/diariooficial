<!--begin::Wizard-->
<div class="wizard wizard-1" id="kt_wizard" data-wizard-state="step-first" data-wizard-clickable="false">
    <!--begin::Wizard Nav-->
    <div class="wizard-nav border-bottom">
        <div class="wizard-steps p-2 p-lg-10" data-request-status="<?php echo $request->getStatus(); ?>" data-item-request-status="<?php echo $itemRequest->getStatus(); ?>">
            <!--begin::Wizard Step 1 Nav-->
            <div class="wizard-step" data-wizard-type="step" data-wizard-state="">
                <div class="wizard-label">
                    <i class="wizard-icon fad fa-file-plus"></i>
                    <h3 class="wizard-title">1. Solicitação</h3>
                    <h5 class="wizard-desc text-dark-50 font-size-sm">Órgão Público solicitou o esse item na Ata.</h5>
                </div>
                <span class="svg-icon svg-icon-xl wizard-arrow">
                    <i class="fad fa-arrow-right wizard-arrow"></i>
                </span>
            </div>
            <!--end::Wizard Step 1 Nav-->

            <!--begin::Wizard Step 2 Nav-->
            <div class="wizard-step" data-wizard-type="step" data-wizard-state="">
                <div class="wizard-label">
                    <i class="wizard-icon fad fa-file-check"></i>
                    <h3 class="wizard-title">2. Confirmação do Consórcio</h3>
                    <h5 class="wizard-desc text-dark-50 font-size-sm">O Consórcio autorizou a solicitação do Item</h5>
                </div>
                <span class="svg-icon svg-icon-xl wizard-arrow">
                    <i class="fad fa-arrow-right wizard-arrow"></i>
                </span>
            </div>
            <!--end::Wizard Step 2 Nav-->
        
            <!--begin::Wizard Step 3 Nav-->
            <div class="wizard-step" data-wizard-type="step" data-wizard-state="">
                <div class="wizard-label">
                    <i class="wizard-icon fad fa-industry"></i>
                    <h3 class="wizard-title">3. Confirmação do Estabelecimento</h3>
                    <h5 class="wizard-desc text-dark-50 font-size-sm">Você confirmou a solicitação do Item.</h5>
                </div>
                <span class="svg-icon svg-icon-xl wizard-arrow">
                    <i class="fad fa-arrow-right wizard-arrow"></i>
                </span>
            </div>
            <!--end::Wizard Step 3 Nav-->

            <?php if($itemRequest->getStatus() == \Entity\ItemRequest::STATUS_CANCELED) { ?>
                <!--begin::Wizard Step 4 Nav-->
                <div class="wizard-step" data-wizard-type="step" data-wizard-state="">
                    <div class="wizard-label">
                        <i class="wizard-icon fad fa-times-octagon"></i>
                        <h3 class="wizard-title">4. Cancelado</h3>
                        <h5 class="wizard-desc text-dark-50 font-size-sm">A Solicitação foi cancelada pelo <?php echo getStringAccessLevel($itemRequest->getCancelledBy()) ?></h5>
                    </div>
                </div>
                <!--end::Wizard Step 4 Nav-->
            <?php } else { ?>
                <!--begin::Wizard Step 4 Nav-->
                <div class="wizard-step" data-wizard-type="step" data-wizard-state="">
                    <div class="wizard-label">
                        <i class="wizard-icon fad fa-money-bill-wave"></i>
                        <h3 class="wizard-title">4. Empenhado</h3>
                        <h5 class="wizard-desc text-dark-50 font-size-sm">O Item foi empenhado</h5>
                    </div>
                </div>
                <span class="svg-icon svg-icon-xl wizard-arrow">
                    <i class="fad fa-arrow-right wizard-arrow"></i>
                </span>
                <!--end::Wizard Step 4 Nav-->

                <!--begin::Wizard Step 5 Nav-->
                <div class="wizard-step" data-wizard-type="step" data-wizard-state="">
                    <div class="wizard-label">
                        <i class=" wizard-icon fad fa-box-check"></i>
                        <h3 class="wizard-title">5. Finalizado</h3>
                        <h5 class="wizard-desc text-dark-50 font-size-sm">Esta Solicitação de item foi finalizada.</h5>
                    </div>
                </div>
                <!--end::Wizard Step 5 Nav-->
            <?php } ?>
        </div>
    </div>
    <!--end::Wizard Nav-->
</div>
<!--end::Wizard-->

<div class="card-body" id="<?php echo 'form-body-'.$_local ?>">
    <div class="row">
        <div class="col-lg-4 col-md-4 col-sm-12">
            <div class="form-group">
                <label>Ata</label>
                <p class="form-control-detail d-inline-block text-truncate"><?php echo $itemRequest->getRequest()->getPriceAgreement()->getName()?></p>
            </div>
        </div>

        <div class="col-lg-8 col-md-8 col-sm-12">
            <div class="form-group">
                <label>Item</label>
                <p class="form-control-detail d-inline-block text-truncate"><?php echo $itemRequest->getItem()->getName()?></p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4 col-md-4 col-sm-12">
            <div class="form-group">
                <label>Tipo da Solicitação</label>
                <p class="form-control-detail d-inline-block text-truncate"><?php echo getTypeRequest($itemRequest->getRequest()->getType());?></p>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-12">
            <div class="form-group">
                <label>Quantidade</label>
                <p class="form-control-detail d-inline-block text-truncate"><?php echo $itemRequest->getQuantity()?>x</p>
            </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-12">
            <div class="form-group">
                <label>Valor Total</label>
                <p class="form-control-detail d-inline-block text-truncate font-weight-bold"><?php echo formatMoney($itemRequest->getQuantity()*$itemRequest->getItemPriceAgreement()->getCurrentAmount())?></p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="separator separator-solid my-7"></div>
        </div>
        <div class="col-10">
            <h4 class="text-dark font-weight-bold mb-10">Órgão Requerente</h4>
        </div>
        <div class="col-2 text-right">
            <div class="form-group" >
                <button class="btn btn-text-primary btn-hover-light-primary font-weight-bold mr-2 detail-public-agency">
                    <i class="fad fa-plus text-primary"></i> Detalhes
                </button>
            </div> 
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 col-md-8 col-sm-12">
            <div class="form-group">
                <label>Órgão</label>
                <p class="form-control-detail d-inline-block text-truncate"><?php echo $itemRequest->getRequest()->getPublicAgency()->getName()?></p>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-12">
            <div class="form-group">
                <label>CNPJ</label>
                <p class="form-control-detail d-inline-block text-truncate"><?php echo formatCpfCnpj($itemRequest->getRequest()->getPublicAgency()->getCnpj())?></p>
            </div>
        </div>
    </div>

    
    <div class="public-agency-detail">
        <div class="row">
            <div class="col-lg-4 col-md-4 col-sm-12">
                <div class="form-group">
                    <label>Telefone</label>
                    <p class="form-control-detail d-inline-block text-truncate"><?php echo formatPhone($itemRequest->getRequest()->getPublicAgency()->getPhone())?></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-12">
                <div class="form-group">
                    <label>E-mail</label>
                    <p class="form-control-detail d-inline-block text-truncate"><?php echo $itemRequest->getRequest()->getPublicAgency()->getEmail()?></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-12">
                <div class="form-group">
                    <label>Nome do Responsável</label>
                    <p class="form-control-detail d-inline-block text-truncate"><?php echo $itemRequest->getRequest()->getPublicAgency()->getPerson()->getName()?></p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 col-md-8 col-sm-12">
                <div class="form-group">
                    <label>Logradouro</label>
                    <p class="form-control-detail d-inline-block text-truncate"><?php echo $itemRequest->getRequest()->getPublicAgency()->getStreet() .' Nº'.$itemRequest->getRequest()->getPublicAgency()->getNumber() ?></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-12">
                <div class="form-group">
                    <label>Bairro</label>
                    <p class="form-control-detail d-inline-block text-truncate"><?php echo $itemRequest->getRequest()->getPublicAgency()->getNeighborhood()?></p>
                </div>
            </div>
        </div>

        <div class="row">
        
            <div class="col-lg-4 col-md-4 col-sm-12">
                <div class="form-group">
                    <label>Bairro</label>
                    <p class="form-control-detail d-inline-block text-truncate"><?php echo $itemRequest->getRequest()->getPublicAgency()->getNeighborhood()?></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-12">
                <div class="form-group">
                    <label>Cidade</label>
                    <p class="form-control-detail d-inline-block text-truncate"><?php echo $itemRequest->getRequest()->getPublicAgency()->getCity()->getName().' - '.$itemRequest->getRequest()->getPublicAgency()->getCity()->getUf()?></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-12">
                <div class="form-group">
                    <label>CEP</label>
                    <p class="form-control-detail d-inline-block text-truncate"><?php echo formatPostalCode($itemRequest->getRequest()->getPublicAgency()->getPostalCode())?></p>
                </div>
            </div>
        </div>
    </div>


    <?php if($itemRequest->getRequest()->getStatus() === Entity\Request::STATUS_CANCELED || $itemRequest->getStatus() === Entity\ItemRequest::STATUS_CANCELED){?>
        <div class="row">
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
        </div>
    <?php } else if($itemRequest->getStatus() === Entity\ItemRequest::STATUS_FINISHED) { ?>    
        <div class="row">
            <div class="col-12">
                <div class="alert alert-custom bg-gray-100 gutter-b mt-4" role="alert">
                    <div class="alert-icon">
                        <span class="svg-icon svg-icon-success svg-icon-2x">
                            <i class="fad fa-file-check text-success fa-2x"></i>
                        </span>
                    </div>
                    <div class="alert-text">
                        <h5 class="alert-heading text-success">Concluído</h5>
                        <p class="mb-0">Esta solicitação foi marcada como concluída.</p>
                    </div>
                </div>
            </div>
        </div>
    <?php } else if($itemRequest->getStatus() === Entity\ItemRequest::STATUS_COMMITTED || $itemRequest->getStatus() === Entity\ItemRequest::STATUS_FINISHED){ 
        if($itemRequest->getCommittedFile() != null){
            $committedFile = base_url('uploads/committed/'.$itemRequest->getRequest()->getId().'/'.$itemRequest->getId().'/'.$itemRequest->getCommittedFile());
        }else{
            $committedFile = base_url('uploads/committed/'.$itemRequest->getRequest()->getId().'/'.$itemRequest->getRequest()->getCommittedFile());
        }
    ?>
        <div class="row">
            <div class="col-12">
                <div class="alert alert-custom bg-gray-100 gutter-b mt-4" role="alert">
                    <div class="alert-icon">
                        <span class="svg-icon svg-icon-success svg-icon-2x">
                            <i class="fad fa-file-check fa-2x text-success"></i>
                        </span>
                    </div>
                    <div class="alert-text">
                        <h5 class="alert-heading text-success">Empenhado</h5>
                        <p class="mb-0">O órgão publico realizou empenho referente a esta solicitação em <b><?php echo convertDateSQLtoDateBR($itemRequest->getCommittedIn())?></b></p>
                        <div class="border-bottom border-grey opacity-20 mb-3 mt-3"></div>
                        <span>
                            <a class="btn btn-light-success font-weight-bolder btn-sm mr-2" href="<?php echo $committedFile ?>"  target="_blank"><i class="fad fa-file-invoice-dollar"></i> Ver Empenho</a>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    <?php } else {?>
        <div class="row">
            <div class="col-12">
                <div class="alert alert-custom bg-light gutter-b mt-4" role="alert">
                    <div class="alert-icon">
                        <span class="svg-icon svg-icon-primary svg-icon-2x">
                            <i class="fad fa-cogs fa-2x text-primary"></i>
                        </span>
                    </div>
                    <div class="alert-text">
                        <h5 class="alert-heading text-primary">Ações</h5>
                        <?php if($itemRequest->getRequest()->getStatus() === Entity\Request::STATUS_CONFIRMED && $itemRequest->getStatus() === Entity\ItemRequest::STATUS_PENDING ){?>
                            <p class="mb-1">Esta solicitação já foi <b class="text-primary">confirmada</b> pelo consórcio gestor. Agora, é necessário que você também a confirme-a, para dar andamento ao processo.</p>
                            <p class="mb-0">Seleciona a ação que você pretende tomar em relação a esta solicitação.</p>
                        <?php }else if($itemRequest->getRequest()->getStatus() === Entity\Request::STATUS_PENDING ){?>
                            <p class="mb-1">Esta solicitação está <b class="text-warning">pendente</b>, ou seja, o consórcio gestor da Ata ainda não confirmou a solicitação feita pelo órgão público. </p>
                            <p class="mb-0">As ações serão liberadas assim que o gestor da Ata se manifestar.</p>
                        <?php }else if($itemRequest->getStatus() === Entity\ItemRequest::STATUS_CONFIRMED){?>
                            <p class="mb-1">Esta solicitação está <b class="text-primary">confirmada</b> pelo consórcio gestor da Ata e por você. Aguarde o emprenho que será realizado pelo órgão público.</p>
                            <p class="mb-0">Seleciona a ação que você pretende tomar em relação a esta solicitação.</p>
                        <?php }?>         
                        <p class="mt-4 text-warning">O Órgão Público tem até <?php echo convertDateSQLtoDateBR($request->getDeadline()) ?> para efetuar o empenho dessa solicitação.</p>
                        <div class="border-bottom border-grey opacity-20 mb-3 mt-3 "></div>
                        <span>
                            <button class="btn btn-light-success font-weight-bolder btn-sm mr-2 request-action" 
                                data-item-request-action="confirmed" 
                                data-item-request-id="<?php echo $itemRequest->getId()?>"
                            <?php echo ($itemRequest->getRequest()->getStatus() === Entity\Request::STATUS_CONFIRMED && $itemRequest->getStatus() === Entity\ItemRequest::STATUS_PENDING ) ?'':'disabled' ?>>
                                <i class="fad fa-file-check"></i>Confirmar
                            </button>
                            <button class="btn btn-light-danger font-weight-bolder btn-sm mr-2 request-action" 
                                data-item-request-action="canceled"  
                                data-item-request-id="<?php echo $itemRequest->getId()?>" 
                            <?php echo ($itemRequest->getRequest()->getStatus() === Entity\Request::STATUS_PENDING && ($itemRequest->getStatus() != Entity\ItemRequest::STATUS_COMMITTED && Entity\ItemRequest::STATUS_FINISHED )) ?'disabled':'' ?>>
                                <i class="fad fa-file-times"></i>Cancelar
                            </button>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>    
</div>