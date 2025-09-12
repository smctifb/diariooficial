<?php 
    $navLocation = 'register'; 
    $date = new \DateTime();

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <?php include 'mod_head.php' ?>
</head>

<body class="landing-page">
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
                            <!-- Conteúdo -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="separator separator-bottom separator-skew zindex-100">
                <svg x="0" y="0" viewBox="0 0 2560 100" preserveAspectRatio="none" version="1.1"
                    xmlns="http://www.w3.org/2000/svg">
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
                                    <!-- Dados Gerais -->
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <h4 class="display-4 mb-0"><?php echo $intentionRegisterPrice->getName() ?></h4>
                                            <p class="mt-0 text-muted">Número do IRP: <?php echo $intentionRegisterPrice->getNumber() ?></p>
                                            <hr class="line-primary mt-2">
                                        </div>
                                    </div>
                                    <div class="row mt-4 card-body-floating card-body-arp">

                                        <div class="col-12">
                                            <div class="form-group">
                                                <label>Descrição</label>
                                                <div class="form-control-detail-text">
                                                    <p><?php echo strip_tags($intentionRegisterPrice->getDescription())?></p>
                                                </div>
                                            </div>    
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group">
                                                <label>Objetivo</label>
                                                <div class="form-control-detail-text">
                                                    <p><?php echo $intentionRegisterPrice->getObjective()?></p> 
                                                </div>
                                            </div>    
                                        </div>
                                    
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label>Consórcio</label>
                                                <p class="form-control-detail"><?php echo $intentionRegisterPrice->getConsortium()->getName() ?></p>
                                            </div>
                                        </div>
                                
                                        <div class="col-lg-4 col-md-6 col-sm-1">
                                            <label>Data da Abertura</label>
                                            <p class="form-control-detail"><?php echo convertDateSQLtoDateBR($intentionRegisterPrice->getDateInit()) ?></p>
                                        </div>

                                        <div class="col-lg-4 col-md-6 col-sm-1">
                                            <label>Data Limite de Manifestação</label>
                                            <p class="form-control-detail"><?php echo convertDateSQLtoDateBR($intentionRegisterPrice->getDateEnd()) ?></p>
                                        </div>

                                        <div class="col-12">
                                            <hr class="line-primary mt-2">
                                            <h5>Arquivos</h5>
                                        </div>

                                        <div class="col-12">
                                            <div class="row">
                                                <?php if(!empty($intentionRegisterPrice->getFile()) && !is_null($intentionRegisterPrice->getFile())){?>
                                                    <div class="col-xl-2 col-lg-6 col-md-6 col-sm-6">	
                                                        <div class="card mb-3">
                                                            <div class="card-body p-2">
                                                                <a href="<?php echo base_url('uploads/irp/'.$intentionRegisterPrice->getId().'/'.$intentionRegisterPrice->getFile()) ?>" target="_blank" class="d-flex flex-column align-items-center text-center">
                                                                    <i class="fad fa-file-alt text-primary fa-3x mt-2"></i>
                                                                    <div class="min-h-65 d-flex flex-column  justify-content-center align-items-center text-center ">
                                                                        <small class="mt-2 text-light-grey">Comunicado de IRP</small>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php }?>
                                                
                                                <?php if(!empty($intentionRegisterPrice->getFileTr()) && !is_null($intentionRegisterPrice->getFileTr())){?>
                                                    <div class="col-xl-2 col-lg-6 col-md-6 col-sm-6">	
                                                        <div class="card mb-3">
                                                            <div class="card-body p-2">
                                                                <a href="<?php echo base_url('uploads/irp/'.$intentionRegisterPrice->getId().'/'. $intentionRegisterPrice->getFileTr()) ?>" target="_blank" class="d-flex flex-column align-items-center text-center">
                                                                    <i class="fad fa-file-invoice text-primary fa-3x mt-2"></i>
                                                                    <div class="min-h-65 d-flex flex-column  justify-content-center align-items-center text-center ">
                                                                        <small class="mt-2 text-light-grey">Termo de Referência (TR)</small>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php }?>
                                                
                                                <?php if(!empty($intentionRegisterPrice->getFileEtp()) && !is_null($intentionRegisterPrice->getFileEtp())){?>
                                                    <div class="col-xl-2 col-lg-6 col-md-6 col-sm-6">	
                                                        <div class="card mb-3">
                                                            <div class="card-body p-2">
                                                                <a href="<?php echo base_url('uploads/irp/'.$intentionRegisterPrice->getId().'/'. $intentionRegisterPrice->getFileEtp()) ?>" target="_blank" class="d-flex flex-column align-items-center text-center">
                                                                    <i class="fad fa-file-chart-pie text-primary fa-3x mt-2"></i>
                                                                    <div class="min-h-65 d-flex flex-column  justify-content-center align-items-center text-center ">
                                                                        <small class="mt-2 text-light-grey"> Estudo Técnico Preliminar (ETP)</small>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php }?>
                                                
                                                <?php if(!empty($intentionRegisterPrice->getFileRiskMap()) && !is_null($intentionRegisterPrice->getFileRiskMap())){?>
                                                    <div class="col-xl-2 col-lg-6 col-md-6 col-sm-6">	
                                                        <div class="card mb-3">
                                                            <div class="card-body p-2">
                                                                <a href="<?php echo base_url('uploads/irp/'.$intentionRegisterPrice->getId().'/'. $intentionRegisterPrice->getFileRiskMap()) ?>" target="_blank" class="d-flex flex-column align-items-center text-center">
                                                                    <i class="fad fa-file-spreadsheet fa-3x mt-2"></i>
                                                                    <div class="min-h-65 d-flex flex-column  justify-content-center align-items-center text-center ">
                                                                        <small class="mt-2 text-light-grey"> Matriz de Gerenciamento de Riscos</small>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php }?>

                                                <?php if(!empty($intentionRegisterPrice->getFileMinutesMeeting()) && !is_null($intentionRegisterPrice->getFileMinutesMeeting())){?>
                                                    <div class="col-xl-2 col-lg-6 col-md-6 col-sm-6 ">	
                                                        <div class="card mb-3">
                                                            <div class="card-body p-2">
                                                                <a href="<?php echo base_url('uploads/irp/'.$intentionRegisterPrice->getId().'/'. $intentionRegisterPrice->getFileMinutesMeeting()) ?>" target="_blank" class="d-flex flex-column align-items-center text-center">
                                                                    <i class="fad fa-file-contract text-primary fa-3x mt-2""></i>
                                                                    <div class="min-h-65 d-flex flex-column  justify-content-center align-items-center text-center ">
                                                                        <small class="mt-2 text-light-grey"> Ata de Assembleia</small>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php }?>
                                            </div>
                                        </div>
                                        <?php
                                            $dateInit = $intentionRegisterPrice->getDateInit()->format('Y-m-d');
                                            $dateEnd = $intentionRegisterPrice->getDateEnd()->format('Y-m-d');
                                            $currentDate = date('Y-m-d');

                                            //echo  convertDateSQLtoDateBR($currentDate);
                                        ?>
                                        <?php if(($dateInit > $currentDate) && ($dateEnd >= $currentDate)) {?>
                                            <div class="col-12">
                                                <div class="alert alert-info-light alert-dismissible alert-secondary fade show" role="alert">
                                                    <span class="alert-inner--icon">
                                                        <i class="fad fa-exclamation-triangle fa-2x"></i>
                                                    </span>
                                                    <span class="alert-inner--text">
                                                        <strong>Aguarde</strong> A abertura desta IRP está prevista para <b><?php echo convertDateSQLtoDateBR($intentionRegisterPrice->getDateInit())?></b>.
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
                                                        <strong>Atenção</strong> A data limite para manifestações nesta IRP era <b><?php echo convertDateSQLtoDateBR($intentionRegisterPrice->getDateEnd())?></b>.
                                                    </span>
                                                </div>
                                            </div>
                                        <?php }else{ ?>

                                            <div class="col-12 text-right">
                                                <button class="btn btn-primary pull-right" id="requestLink" 
                                                    data-is-logged-in="<?php echo ($this->session->level == Entity\User::LEVEL_ADMINISTRATOR || $this->session->level == Entity\User::LEVEL_PUBLIC_AGENCY) ?1:0 ?>" 
                                                    data-object-type="irp" 
                                                    data-object-id="<?php echo $intentionRegisterPrice->getId()?>"
                                                    data-href="<?php echo  base_url('admin/Intention/Form/')?>">
                                                    <i class="fad fa-handshake"></i> Manifestar Intenção
                                                </button>
                                            </div>
                                        <?php }?>

                                        <!-- Itens Vinculados -->
                                        <div class="col-12">
                                            <hr class="line-primary mt-2">
                                            <h5>Itens Vinculados</h5>
                                            <div class="table-responsive">
                                                <table class="table align-middle mb-0 bg-white" style="min-width: 860px;">
                                                    <thead class="bg-primary text-white">
                                                        <tr>
                                                            <th>Item</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if (is_null($intentionRegisterPrice->getItems()) || empty($intentionRegisterPrice->getItems())) { ?>
                                                            <tr>
                                                                <td colspan="1" class="text-center">Sem Itens Vinculados.</td>
                                                            </tr>
                                                        <?php } else { ?>
                                                            <?php foreach ($intentionRegisterPrice->getItems() as $itemIRP) { ?>
                                                                <tr>
                                                                    <td>
                                                                        <div class="d-flex align-items-center">
                                                                            <?php if(!empty($itemIRP->getItem()->getImage())){?>
                                                                                <div class="item-default-arp mr-3">
                                                                                    <img src="<?php echo mountImageUploadUrl($itemIRP->getItem()->getImage(),'items', $itemIRP->getItem()->getId())?>" 
                                                                                        alt="<?php echo $itemIRP->getItem()->getName()?>"
                                                                                        style="width: 45px !important; height: 45px"
                                                                                        class="rounded"/>
                                                                                </div>    
                                                                            <?php }else{ ?>
                                                                                <div class="item-default-arp mr-3" style="width: 70px;">
                                                                                    <i class="fad fa-pallet text-primary"></i>
                                                                                </div>

                                                                                
                                                                            <?php } ?>        
                                                                            <div class="ms-3">
                                                                                <p class="font-size-sm fw-bold mb-0 item-arp-title"><?php echo $itemIRP->getItem()->getName()?></p>
                                                                                <div class="text-muted mb-0 item-arp-subtitle"><?php echo summarizeText($itemIRP->getItem()->getDescription(),180)?></div>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            <?php } ?>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div> <!-- fim da card-body -->
                            </div> <!-- fim da col-lg-12 -->
                        </div> <!-- fim da row -->
                    </div> <!-- fim da px-4 -->
                </div> <!-- fim da card -->
            </div> <!-- fim da container -->
        </div> <!-- fim da section -->

        <?php include 'mod_footer.php' ?>
    </div> <!-- fim da wrapper -->

    <!--   Core JS Files   -->
    <?php include 'mod_script.php' ?>
</body>

</html>