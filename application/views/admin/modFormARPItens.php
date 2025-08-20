<?php 
    //Este modulo é responsável por exibir o formulário de cadastro de quantitativo de uma ARP

    $priceAgreement = $daoCtrl->getObject($id);
    $itens = $priceAgreement->getItems();

    $firstRegistration = false;
    $disabledSaveButton = false;

    
    if($priceAgreement->getPreviousProcessType() ==  Entity\PriceAgreement::PROCESS_TYPE_IRP){
        __loadCMS('IntentionCtrl');
        $intentionCtrl = new IntentionCtrl();
        if(count($itens) == 0){
            $itens = $priceAgreement->getIntentionRegisterPrice()->getItems();
            $firstRegistration = true;
        }
    }
    
?>

<form id="formItensArp" method="post">
    <div class="d-flex">
        <div class="flex-shrink-0 mr-7 mt-lg-0 mt-3">
            <div class="mt-6">
                <i class="fad fa-file-certificate text-primary fa-3x"></i>
            </div>
        </div>
        <div class="flex-grow-1">
            <div class="d-flex align-items-center justify-content-between flex-wrap">
                <div class="mr-3">
                    <span class="d-flex align-items-center text-dark text-hover-primary font-size-h5 font-weight-bold mr-3">
                        Cadastro de Quantitativo de Itens - <?php echo $priceAgreement->getName()?>
                    </span>
                </div>
            </div>
            <div class="d-flex align-items-center flex-wrap justify-content-between">
                <div class="flex-grow-1 font-weight-bold text-dark-50 py-5 py-lg-2 mr-5">
                    <?php 
                        if($priceAgreement->getPreviousProcessType() ==  Entity\PriceAgreement::PROCESS_TYPE_MANUAL){
                            $textHelper = 'Esta ARP não possui uma IRP vinculada, portanto, os seus itens, marcas, quantitativos e respectivos fornecedores devem ser informados manualmente de forma manual.';
                        }else{
                            $textHelper = 'Esta ARP possui vinculo com a IRP <b>('.$priceAgreement->getIntentionRegisterPrice()->getName().')</b> , portanto, os itens e quantitativos são trazidos automaticamente da IRP, estes por sua vez não podem sofrer alterações. <br>';
                            $textHelper.= 'É necessário apenar informa o valor e fornecedor de cada item.';
                        }
                    ?>

                    <?php echo $textHelper?>
                </div>
            </div>
        </div>
        <!--end: Info-->
    </div>
    <?php if($priceAgreement->getPreviousProcessType() ==  Entity\PriceAgreement::PROCESS_TYPE_IRP){?>
        <?php if($priceAgreement->getIntentionRegisterPrice()->isValid()){ $disabledSaveButton = true;?>
            <div class="col-12">     
                <div class="alert alert-custom alert-notice alert-light-danger fade show" role="alert">
                    <div class="alert-icon">
                        <i class="fad fa-exclamation-triangle"></i>
                    </div>
                    <div class="alert-text">
                        <b>Atenção!</b> 
                        Esta ARP está vinculada a uma IRP que ainda está aberta para receber intenções de adesão. 
                        Nesse sentido, não é possível realizar o vínculo dos itens, uma vez que os quantitativos podem sofrer alterações. 
                        A data limite para manifestação de adesão à IRP é <b><?php echo convertDateSQLtoDateBR($priceAgreement->getIntentionRegisterPrice()->getDateEnd())?></b>.
                    </div>
                    <div class="alert-close">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true"><i class="ki ki-close"></i></span>
                        </button>
                    </div>
                </div>
            </div>
        <?php }?>
    <?php }?>

    <div class="separator separator-solid my-7"></div>
    <div id="gridItens">
        <?php foreach($itens as $relationItem){ 
                $item = $relationItem->getItem(); 
                if($priceAgreement->getPreviousProcessType() ==  Entity\PriceAgreement::PROCESS_TYPE_IRP){
                    $quantItem = $intentionCtrl->getQuantitativeTotalByItem($priceAgreement->getIntentionRegisterPrice()->getId(),$item->getId());
                    $disabledQuant = true;
                    $disabledDelete = true;
                    $disabledItem = true;
                }else{
                    $quantItem = $relationItem->getInitialQuantity();
                    $disabledItem = false;
                    $disabledQuant = false;
                    $disabledDelete = false;
                }
            ?>
            <div class="option bg-gray-100 mb-6 pb-0">
                <div class="form-row row-item mb-3" id="grid-item-<?php echo $item->getId() ?>">

                    <div class="col-md-8">
                        <div class="form-group">
                            <label class="form-control-label font-weight-bold  text-dark-50">Item</label>
                            <?php if(!$disabledItem){?>
                                <select class="form-control form-control-solid form-control-sm select2-link-entity supplier-select" 
                                        data-remote-placeholder="Busque por fornecedor" 
                                        data-remote-entity="Item" 
                                        data-remote-fields="name,id" 
                                        name="items[itemId][<?php echo $item->getId()?>]"  <?php echo ($disabledItem)?'disabled':''?> required>
                                    <option value="">Selecione...</option>
                                    <?php if(!$firstRegistration){ ?>
                                        <option value="<?php echo $relationItem->getItem()->getId() ?>" selected>
                                            <?php echo $relationItem->getItem()->getName() ?>
                                        </option>
                                    <?php } ?>    
                                </select>
                            <?php }else{ ?>
                                <input class="form-control <?php echo ($disabledQuant)?'readonly':''?>" 
                                name="items[name][<?php echo $item->getId()?>]" type="text" 
                                value="<?php echo $relationItem->getItem()->getName()?>"  readonly >
                                <input type="hidden" name="items[itemId][<?php echo $item->getId()?>]" value="<?php echo $item->getId()?>">
                            <?php } ?>    
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-control-label font-size-sm text-dark-50">Marca</label>
                            <select class="form-control form-control-solid form-control-sm select2-link-entity brand-select" 
                                    data-remote-placeholder="Busque por marca" 
                                    data-remote-entity="Brand" 
                                    data-remote-fields="name,id" 
                                    name="items[brand][<?php echo $item->getId()?>]" required>
                                <option value="">Selecione...</option>
                                <?php if(!$firstRegistration){ ?>
                                    <option value="<?php echo $relationItem->getBrand()->getId() ?>" selected>
                                        <?php echo $relationItem->getBrand()->getName() ?>
                                    </option>
                                <?php } ?>   
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-control-label font-size-sm text-dark-50">Fornecedor</label>
                            <select class="form-control form-control-solid select2-link-entity supplier-select" 
                                    data-remote-placeholder="Busque por fornecedor" 
                                    data-remote-entity="Supplier" 
                                    data-remote-fields="name,cnpj" 
                                    name="items[supplier][<?php echo $item->getId()?>]" required>
                                <option value="">Selecione...</option>
                                <?php if(!$firstRegistration){ ?>
                                    <option value="<?php echo $relationItem->getSupplier()->getId() ?>" selected>
                                        <?php echo $relationItem->getSupplier()->getName() ?>
                                    </option>
                                <?php } ?>    
                            </select>
                        </div>
                    </div>    

                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-control-label text-dark-50">Valor Unitário</label>
                            <input name="items[amount][<?php echo $item->getId()?>]" type="text" 
                                value="<?php echo (!$firstRegistration)?formatReal($relationItem->getCurrentAmount()):'' ?>" 
                                class="form-control money" autocomplete="off"  required>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-control-label font-size-sm text-dark-50">Quantidade</label>
                            <?php if($priceAgreement->getPreviousProcessType() ==  Entity\PriceAgreement::PROCESS_TYPE_IRP){?>
                                <input class="form-control <?php echo ($disabledQuant)?'readonly':''?>" 
                                    name="items[quant][<?php echo $item->getId()?>]" 
                                    data-item-id="<?php echo $item->getId()?>" 
                                    type="number" 
                                    value="<?php echo $quantItem?>" 
                                    autocomplete="off" inputmode="numeric" <?php echo ($disabledQuant)?'readonly':''?> >
                            <?php }else{?>
                                <input class="form-control quant-touch-spin <?php echo ($disabledQuant) ? 'readonly' : '' ?>" 
                                    name="items[quant][<?php echo $item->getId()?>]" 
                                    data-item-id="<?php echo $item->getId()?>" 
                                    data-min="0" data-max="999999" data-step="1" 
                                    type="text" 
                                    value="<?php echo $relationItem->getInitialQuantity() ?>" 
                                    autocomplete="off" inputmode="numeric" <?php echo ($disabledQuant) ? 'readonly' : '' ?> >
                            <?php } ?>    
                                
                        </div>

                        <!-- Hidden inputs -->
                        <input type="hidden" name="items[itemPriceAgreementId][<?php echo $item->getId()?>]" 
                            value="<?php echo (!$firstRegistration) ? $relationItem->getId() : 0 ?>" />
                        <input type="hidden" name="items[isNew][<?php echo $item->getId()?>]" value="false">
                        <input type="hidden" name="itemsKey[]" value="<?php echo $item->getId() ?>" />
                    </div>

                    <div class="col-md-2 text-right">
                        <button class="btn btn-light-danger font-weight-bold del-item mt-8"  
                            data-item-price-agreement-id="<?php echo $relationItem->getId()?>"
                            data-item-id="<?php echo $item->getId()?>"
                            data-item-saved="true"
                            <?php echo ($disabledDelete)?'disabled':''?>  >
                            <i class="fad fa-file-times"></i> Remover 
                        </button>
                    </div>

                </div>
            </div>    
        <?php } ?>    
    </div>
    <input type="hidden" name="priceAgreementId" value="<?php echo $priceAgreement->getId()?>" />
    <input type="hidden" name="countNewItens" id="countNewItens" value="0">
    <?php if($priceAgreement->getPreviousProcessType() ==  Entity\PriceAgreement::PROCESS_TYPE_MANUAL){?>
        <div class="col-lg-12 text-right">
            <button id="addItem" class="btn btn-light-primary btn-sm font-weight-bold"><i class="fad fa-plus"></i> Adicionar Item</button>
        </div>
    <?php }?>
    <div class="separator separator-solid my-7"></div>                                   

    <div class="col-lg-12">
        <div class="text-right mt-6">
        
            <a href="<?php echo base_url('admin/' . $_local . '/List') ?>" class="btn btn-link-danger font-weight-bold mr-4"><i class="fad fa-undo"></i> Cancelar</a>
                                                
            <button type="submit" id="btSalve" class="btn btn-light-primary font-weight-bold"  <?php echo ($disabledSaveButton)?'disabled':'' ?> ><i class="fad fa-check-circle"></i> Salvar</button>
        </div>
    </div>
</form>
   
