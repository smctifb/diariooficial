<?php
    __loadCMS("TripleDES");
    $triplesDES = new TripleDES();

    if($mode == 'officialLetter'){
                            
        $pageTitle = 'SIGARP | Autentificação de Ofício';
        $pageDescription = 'Página de autentificação de Ofício';
      
        if($status){
            $titleMessage = 'Ofício Encontrado!';
            $descriptionMessage = 'Este ofício foi encontrado em nosso sistema, por favor, verifique se as informações estão correspondentes com o ofício original.';
        } else {
            $titleMessage = 'Ofício não encontrado!';
            $descriptionMessage = 'Este ofício não foi encontrado em nosso sistema, por favor, verifique se as informações estão corretas.';
        }
       
    }    
         

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8" />
    <title><?php echo $pageTitle?></title>
    <meta name="description" content="<?php echo $pageDescription?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <link href="<?php echo base_url('assets/css/login-3.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url('assets/css/plugins/plugins.bundle.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url('assets/css/plugins/prismjs.bundle.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url('assets/css/plugins/style.bundle.css') ?>" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/css/app.css?v='.CSS_VERSION.'') ?>" />
    <link rel="shortcut icon" href="<?php echo base_url('assets/media/favicon.png') ?>" />
    <link rel="apple-touch-icon" sizes="76x76" href="<?php echo base_url('assets/media/favicon.png') ?>">
    <link rel="icon" type="image/png" href="<?php echo base_url('assets/media/favicon.png') ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/css/font-awesome-pro-master.min.css?v='.CSS_PLUGINS_VERSION.'') ?>" />
    <link rel="shortcut icon" href="<?php echo base_url('assets/media/favicon.png') ?>" />
    <link rel="apple-touch-icon" sizes="76x76" href="<?php echo base_url('assets/media/favicon.png') ?>">
    <link rel="icon" href="<?php echo base_url('assets/media/favicon.png') ?>" media="(prefers-color-scheme: light)" type="image/png">
    <link rel="icon" href="<?php echo base_url('assets/media/favicon-dark.png') ?>" media="(prefers-color-scheme: dark)" type="image/png">

    <script src="https://www.google.com/recaptcha/api.js?render=6LcZPwEaAAAAAKcwIk2R4gUcTtOfkmSW78dNuI9M"></script>
</head>

<body id="kt_body" class="header-fixed header-mobile-fixed header-bottom-enabled subheader-enabled page-loading">
    <div class="d-flex flex-column flex-root">
        <div class="login login-3 wizard d-flex flex-column flex-lg-row flex-column-fluid">
            <div class="login-aside d-flex flex-row-auto p-10 p-lg-10 gradient-sigarp" >
                <div class="d-flex flex-row-fluid flex-column justify-content-between ">
                    <div class="d-flex flex-column-fluid flex-center mt-md-30 mt-lg-0">
                        <div class="row">
                            <!--begin: Aside header-->
                            <div class="col-12 ">
                                <a href="#" class="d-flex justify-content-center align-items-center ">
                                    <img src="<?php echo base_url('assets/media/logo_gray_single_3.png') ?>" class="max-h-65px d-none d-md-block" alt="">
                                </a>    
                            </div>
                            <!--end: Aside header-->

                             <!--begin: Aside content-->
                            <div class="col-12 mt-md-20">
                                <div class="flex-column-fluid d-flex flex-column justify-content-center">
                                    <h3 class="text-center font-size-h1 mb-5 text-white">Bem-vindo ao SIGARP!</h3>
                                    <p class="text-center font-size-h5 text-white line-height-md opacity-90 ">
                                        Sistema de Gestão de Atas de Registro de Preços
                                    </p>
                                </div>
                                <!--end: Aside content-->
                            </div>
                        </div>
                    </div>
                    

                    <!--begin: Aside footer for desktop-->
                    <div class="d-none flex-column-auto d-lg-flex justify-content-between mt-10">
                        <a href="https://www.gruposollos.com.br/" target="_blank" class="opacity-90 text-center font-weight-bold text-white">
                            © 2024 Sollos 
                        </a>
                        <div class="d-flex">
                            <a href="<?php echo base_url('/privacidade') ?>" class="text-white">Privacidade</a>
                            <a href="<?php echo base_url('/#contato') ?>" class="text-white ml-10">Contato</a>
                        </div>
                    </div>
                    <!--end: Aside footer for desktop-->
                </div>
                
            </div>
            <div class="login-content flex-row-fluid d-flex flex-column p-10">
                <div class="d-flex flex-column-fluid flex-center mt-md-30 mt-lg-0 ">
                    <div class="login-form">
                       
                            <a href="#" class="d-flex justify-content-center align-items-center d-md-none mb-20">
                                <img src="<?php echo base_url('assets/media/logo.png') ?>" class="max-h-50px " alt="">
                            </a>  
                            <div class="text-center mb-8 mb-lg-20">
                                <?php if($status){?>
                                    <i class="fad fa-shield-check text-success fa-5x mt-1 mb-8"></i>
                                    <h3 class="font-size-h1 text-primary font-weight-bold mb-8 "><?php echo $titleMessage?></h3>
                                <?php }else{?>
                                    <i class="fad fa-times-circle text-danger fa-5x mt-1 mb-8"></i>
                                    <h3 class="font-size-h1 text-danger font-weight-bold mb-8 "><?php echo $titleMessage?></h3>
                                <?php }?>        
                                <p class="font-weight-bold opacity-90 "><?php echo $descriptionMessage?></p>
                            </div>
                            <?php if($status){?>
                                <div class="row">
                                    <div class="col-12">
                                        <!--begin::Stats Widget 4-->
                                        <div class="card card-custom card-stretch gutter-b mb-10">
                                            <!--begin::Body-->
                                            <div class="card-body d-flex align-items-center py-0 mt-4 mb-4">
                                                <div class="d-flex flex-column flex-grow-1 py-2 py-lg-5">
                                                    <span class="card-title font-weight-bolder text-dark-50 text-center font-size-lg mb-2 text-hover-primary"><?php echo $document->getNumber()?></span>
                                                    <span class="font-weight-bold text-dark-50 text-center font-size-sm"><?php echo $document->getName()?></span>
                                                    <p class="font-weight-bold text-muted text-justify font-size-sm mt-8"><?php echo $document->getDescription()?></p>
                                                </div>
                                            </div>
                                            <!--end::Body-->
                                        </div>
                                        <!--end::Stats Widget 4-->
                                    </div>
                                </div>
                            <?php } ?>

                            <?php if($status){?>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <a href="<?php echo $linkOriginalDocument ?>" target="_blank" class="btn btn-primary btn-lg btn-block font-weight-bolder mt-10"  >
                                            <i class="fad fa-file-search"></i> Ver Documento Original
                                        </a>
                                    </div>
                                </div> 
                            <?php } ?>   

                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>var appBaseUrl = '<?php echo base_url()?>';</script>
    <script src="<?php echo base_url('assets/js/plugins/plugins.bundle.js?v='.JS_PLUGINS_VERSION.'') ?>"></script>
    <script src="<?php echo base_url('assets/js/plugins/prismjs.bundle.js?v='.JS_PLUGINS_VERSION.'') ?>"></script>
    <script src="<?php echo base_url('assets/js/plugins/scripts.bundle.js?v='.JS_PLUGINS_VERSION.'') ?>"></script>
    <script src="<?php echo base_url('assets/js/plugins/jquery.validate.js?v='.JS_PLUGINS_VERSION.'') ?>"></script>
    <script src="<?php echo base_url('assets/js/inputmask.js?v='.JS_PLUGINS_VERSION.'') ?>"></script>
    <script src="<?php echo base_url('assets/js/forgot.js?v='.JS_VERSION.'') ?>"></script>
</body>

</html>