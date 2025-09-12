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
                                            <h4 class="display-4 mb-0">Atas</h4>
                                            <p class="mt-0 text-muted">Relação de atas de registro de preços disponíveis no SIGARP.</p>
                                            <hr class="line-primary mt-2">
                                        </div>
                                    </div>
                                    <div class="row mt-4 card-body-floating">
                                        <div class="col-md-12">
                                            <?php if(!is_null($priceAgreements)){?>
                                                <?php foreach($priceAgreements as $priceAgreement){?>
                                                    <div class="card mb-2">
                                                        <div class="row no-gutters align-items-center bg-secondary">
                                                            <div class="col-auto p-3">
                                                                <div class="icon icon-shape icon-shape-primary rounded-circle text-primary">
                                                                    <i class="fad fa-file-certificate text-white"></i>
                                                                </div>
                                                            </div>
                                                            <div class="col">
                                                                <div class="card-body card-arp pl-1">
                                                                    <h5 class="card-title mb-2"><?php echo $priceAgreement->getName()?></h5>
                                                                    <h6 class="card-subtitle mb-2 text-muted"><?php echo $priceAgreement->getConsortium()->getName()?></h6>
                                                                    <a href="<?php echo base_url('ata/'.$functions->generateFriendlyUrl($priceAgreement->getId(), $priceAgreement->getName()))?>" class="card-link"><i class="fad fa-external-link-alt"></i> Mais Informações </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>                               
                                                <?php } ?>
                                            <?php }else{ ?>
                                                <div class="alert alert-info alert-dismissible fade show" role="alert">
                                                    <span class="alert-inner--icon">
                                                        <i class="fad fa-inbox"></i>
                                                    </span>
                                                    <span class="alert-inner--text">
                                                        Não existem Intenções de Registro de Preço para serem listadas.
                                                    </span>
                                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                        <span aria-hidden="true">×</span>
                                                    </button>
                                                </div>
                                            <?php }?>  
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