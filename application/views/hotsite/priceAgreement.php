<?php $navLocation = 'register';?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <?php include 'mod_head.php'?>
</head>

<body class="landing-page" >
    <!-- Navbar -->
    <?php include 'mod_nav.php' ?>
    <!-- End Navbar -->
    <div class="wrapper">
        <div class="section section-hero-short section-shaped">
            <div class="shape shape-style-1 shape-primary">
                <span class="span-150"></span>
                <span class="span-50"></span>
                <span class="span-75"></span>
                <span class="span-100"></span>
                <span class="span-75"></span>
                <span class="span-150"></span>
                <span class="span-50"></span>
                <span class="span-100"></span>
            </div>
            <div class="page-header">
                <div class="container shape-container d-flex align-items-center py-lg">
                <div class="col px-0">
                    <div class="row align-items-center justify-content-center">
                
                    </div>
                </div>
                </div>
            </div>
            <div class="separator separator-bottom separator-skew zindex-100">
                <svg x="0" y="0" viewBox="0 0 2560 100" preserveAspectRatio="none" version="1.1" xmlns="http://www.w3.org/2000/svg">
                <polygon class="fill-white" points="2560 0 2560 100 0 100"></polygon>
                </svg>
            </div>
        </div>

        <div class="section features-6">
            <div class="container">
                <div class="card card-profile shadow mt--300">
                    <div class="px-4">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-12 ">
                                            <h4 class="display-4 mb-0"><?php echo $priceAgreement->getName()?></h4>
                                            <p class="mt-0 text-muted"><?php echo $priceAgreement->getConsortium()->getName()?></p>
                                            <hr class="line-primary mt-2">
                                        </div>
                                    </div>
                                    <div class="row mt-4 card-body-floating card-body-arp">
                                    
                                        <!-- Número do Ata -->
                                        <div class="col-lg-4 col-md-6 col-sm-12">
                                            <div class="form-group">
                                                <label>Número do Ata</label>
                                                <p class="form-control-detail d-inline-block text-truncate"><?php echo $priceAgreement->getNumber();?></p>
                                            </div>    
                                        </div>

                                        <!-- Número do Processo Administrativo -->
                                        <div class="col-lg-4 col-md-6 col-sm-12">
                                            <div class="form-group">
                                                <label>Número do Processo Administrativo</label>
                                                <p class="form-control-detail d-inline-block text-truncate"><?php echo $priceAgreement->getProcessNumber();?></p>
                                            </div>    
                                        </div>

                                        <!-- Número do Edital -->
                                        <div class="col-lg-4 col-md-6 col-sm-12">
                                            <div class="form-group">
                                                <label>Número do Edital</label>
                                                <p class="form-control-detail d-inline-block text-truncate"><?php echo $priceAgreement->getNoticeNumber() ?></p>
                                            </div>    
                                        </div>
                                        
                                        <!-- Data de Assinatura -->
                                        <div class="col-lg-4 col-md-6 col-sm-12">
                                            <div class="form-group">
                                                <label>Data de Assinatura</label>
                                                <p class="form-control-detail d-inline-block text-truncate"><?php echo convertDateSQLtoDateBR($priceAgreement->getDateSignature()) ?></p>
                                            </div>    
                                        </div>

                                        <!-- Data Inicial de Vigência -->
                                        <div class="col-lg-4 col-md-6 col-sm-12">
                                            <div class="form-group">
                                                <label>Data Inicial de Vigência</label>
                                                <p class="form-control-detail d-inline-block text-truncate"><?php echo convertDateSQLtoDateBR($priceAgreement->getDateInit()) ?></p>
                                            </div>    
                                        </div>

                                        <!-- Data Final de Vigência -->
                                        <div class="col-lg-4 col-md-6 col-sm-12">
                                            <div class="form-group">
                                                <label>Data Final de Vigência</label>
                                                <p class="form-control-detail d-inline-block text-truncate"><?php echo convertDateSQLtoDateBR($priceAgreement->getDateEnd())?></p>
                                            </div>    
                                        </div>


                                        <!-- Objetivo -->
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label>Objetivo</label>
                                                <div class="form-control-detail-text">
                                                    <p><?php echo $priceAgreement->getObjective()?></p> 
                                                </div>
                                            </div>    
                                        </div>
                                        
                                        <!-- Descrição -->
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label>Descrição</label>
                                                <div class="form-control-detail-text">
                                                    <p><?php echo strip_tags($priceAgreement->getDescription())?></p>
                                                </div>
                                            </div>    
                                        </div>
                                        <?php
                                            $dateInit = $priceAgreement->getDateInit()->format('Y-m-d');
                                            $dateEnd = $priceAgreement->getDateEnd()->format('Y-m-d');
                                            $currentDate = date('Y-m-d');
                                        ?>

                                        <?php if(($dateInit > $currentDate) && ($dateEnd >= $currentDate)) {?>
                                            <div class="col-12">
                                                <div class="alert alert-info-light alert-dismissible alert-secondary fade show" role="alert">
                                                    <span class="alert-inner--icon">
                                                        <i class="fad fa-exclamation-triangle fa-2x"></i>
                                                    </span>
                                                    <span class="alert-inner--text">
                                                        <strong>Aguarde</strong> A abertura desta ARP está prevista para <b><?php echo convertDateSQLtoDateBR($priceAgreement->getDateInit())?></b>.
                                                    </span>
                                                </div>
                                            </div>
                                        <?php } else if($dateEnd < $currentDate){ ?>
                                        
                                            <div class="col-12">
                                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                                    <span class="alert-inner--icon">
                                                        <i class="fad fa-exclamation-triangle fa-2x"></i>
                                                    </span>
                                                    <span class="alert-inner--text">
                                                        <strong>Atenção</strong> A data limite para manifestações nesta ARP era <b><?php echo convertDateSQLtoDateBR($priceAgreement->getDateEnd())?></b>.
                                                    </span>
                                                </div>
                                            </div>
                                        <?php }else{ ?>

                                        
                                            <div class="col-12 text-right">
                                                <button class="btn btn-primary pull-right" id="requestLink" 
                                                    data-is-logged-in="<?php echo ($this->session->level == Entity\User::LEVEL_ADMINISTRATOR || $this->session->level == Entity\User::LEVEL_PUBLIC_AGENCY) ?1:0 ?>" 
                                                    data-object-type="arp" 
                                                    data-object-id="<?php echo $priceAgreement->getId()?>"
                                                    data-href="<?php echo  base_url('admin/Request/Form/')?>">
                                                    <i class="fad fa-handshake"></i>  Solicitar Adesão ou Carona
                                                </button>
                                            </div>
                                        <?php }?>
                                        <div class="col-12 mt-4">
                                            <hr class="line-primary mt-2">   
                                        </div>

                                        <div class="col-12">
                                            <div class="table-responsive">
                                                <table class="table align-middle mb-0 bg-white" style="min-width: 860px;">
                                                    <thead class="bg-primary text-white">
                                                        <tr>
                                                            <th>Item</th>
                                                            <th>Quantidade</th>
                                                            <th>Valor</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if(is_null($priceAgreement->getItems()) || empty($priceAgreement->getItems())){?>
                                                            <div class="row bg-light rounded-lg mr-1 ml-1 pt-2 mb-12">
                                                                <div class="text-center w-100 m-4">
                                                                    <h5 class="text-dark-50">Sem Itens Vinculados.</h5>
                                                                </div>
                                                            </div>
                                                        <?php }else{?>    
                                                            <?php foreach($priceAgreement->getItems() as $item){?>
                                                                    <tr>
                                                                        <td>
                                                                            <div class="d-flex align-items-center">
                                                                                <?php if(!empty($item->getItem()->getImage())){?>
                                                                                    <div class="item-default-arp mr-3">
                                                                                        <img src="<?php echo mountImageUploadUrl($item->getItem()->getImage(),'items', $item->getItem()->getId())?>" 
                                                                                            alt="<?php echo $item->getItem()->getName()?>"
                                                                                            style="width: 45px; height: 45px"
                                                                                            class="rounded"/>
                                                                                    </div>    
                                                                                <?php }else{ ?>
                                                                                    <div class="item-default-arp mr-3">
                                                                                        <i class="fad fa-pallet text-primary"></i>
                                                                                    </div>

                                                                                    
                                                                                <?php } ?>        
                                                                                <div class="ms-3">
                                                                                    <p class="font-size-sm fw-bold mb-0 item-arp-title"><?php echo $item->getItem()->getName()?></p>
                                                                                    <p class="text-muted mb-0 item-arp-subtitle"><?php echo $item->getSupplier()->getName()?></p>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <span class="label-item text-primary">
                                                                                <?php echo $item->getInitialQuantity()?> un.
                                                                            </span>
                                                                        </td>
                                                                        <td>
                                                                            <span class="label-item text-primary">
                                                                                R$ <?php echo formatMoney($item->getCurrentAmount())?>
                                                                            </span>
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
                    </div>
                </div>
            </div>
        </div>

        <?php include 'mod_footer.php'?>
    
    </div>
    <!--   Core JS Files   -->
    <?php include 'mod_script.php' ?>

</body>

</html>