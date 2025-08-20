<?php
    __loadCMS("TripleDES");
    $triplesDES = new TripleDES();

    if($mode != 'setPassword'){
        $pageTitle = 'Recuperar Senha | Sigarp';
        $pageDescription = 'Página de recuperação de senha';
        $titleMessage = 'Redefinir sua senha';
        $descriptionMessage = 'Crie uma nova senha para sua conta. Se você tiver problemas para redefinir sua senha, entre em contato com o suporte.';
        $passLabel = 'Nova Senha';
        $passPlaceholder = 'Insira a nova senha.';
                                    
    }else{
        $pageTitle = 'Defina sua Senha | Sigarp';
        $pageDescription = 'Página de definição de senha';
        $titleMessage = 'Defina sua senha';
        $descriptionMessage = 'Defina sua senha para acessar o Sigarp. Se você tiver problemas para definir sua senha, entre em contato com o suporte.';
        $passLabel = 'Senha';
        $passPlaceholder = 'Insira a nova';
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
                                    <img src="<?php echo base_url('assets/media/logo.png') ?>" class="max-h-60px d-none d-md-block" alt="">
                                </a>    
                            </div>
                            <!--end: Aside header-->

                             <!--begin: Aside content-->
                            <div class="col-12 mt-md-20">
                                <div class="flex-column-fluid d-flex flex-column justify-content-center">
                                    <h3 class="text-center font-size-h1 mb-5 text-white">Bem-vindo ao Sigarp!</h3>
                                    <p class="text-center font-size-h5 text-white line-height-md opacity-90 ">
                                        Sistema de gestão de uniformes e kits escolares 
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
                        <form class="form " id="kt_pass_form" action="<?php echo base_url('recover/validate')?>">
                            <a href="#" class="d-flex justify-content-center align-items-center d-md-none mb-20">
                                <img src="<?php echo base_url('assets/media/logo.png') ?>" class="max-h-50px " alt="">
                            </a>  
                            <div class="text-center mb-10 mb-lg-20">
                                <h3 class="font-size-h1 text-primary font-weight-bold mb-8 "><?php echo $titleMessage?></h3>
                                <p class="font-weight-bold opacity-90 "><?php echo $descriptionMessage?></p>
                            </div>
                            <?php if($status){?>
                                <div class="row">
                                    <div class="col-12">
                                        <!--begin::Stats Widget 4-->
                                        <div class="card card-custom card-stretch gutter-b">
                                            <!--begin::Body-->
                                            <div class="card-body d-flex align-items-center py-0 mt-4 mb-4">
                                                <div class="d-flex flex-column flex-grow-1 py-2 py-lg-5">
                                                    <span class="card-title font-weight-bolder text-dark-50 font-size-lg mb-2 text-hover-primary"><?php echo $user->getPerson()->getName()?></span>
                                                    <span class="font-weight-bold text-muted  font-size-sm"><?php echo formatCpfCnpj($user->getPerson()->getCpf())?></span>
                                                </div>
                                            
                                                <i class="fad fa-user-circle text-primary fa-4x mt-1"></i>
                                            </div>
                                            <!--end::Body-->
                                        </div>
                                        <!--end::Stats Widget 4-->
                                    </div>
                                </div>
                            <?php } else {?>
                                <div class="alert alert-custom alert-notice alert-light-danger fade show mt-0 mb-10" role="alert">
                                    <div class="alert-icon"><i class="fad fa-exclamation-triangle"></i></div>
                                    <div class="alert-text"><?php echo  $message ?></div>
                                </div>
                            <?php } ?>

                            <div class="form-group">
                                <label for="inputPassword"><?php echo $passLabel ?></label>
                                <div class="input-group input-group-lg">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fad fa-lock"></i>
                                        </span>
                                    </div>
                                    <input type="password" class="form-control" type="password" name="newPassword" id="newPassword" required="required" autocomplete="off" placeholder="<?php echo $passPlaceholder; ?>">
                                    <div class="input-group-append">
                                        <span class="input-group-text toggle-password">
                                            <i class="fad fa-eye-slash"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inputPassword">Confirme a Senha</label>
                                
                                <div class="input-group input-group-lg">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fad fa-lock"></i>
                                        </span>
                                    </div>
                                    <input type="password" class="form-control" type="password" name="confirmPassword" id="confirmPassword" required="required" autocomplete="off" placeholder="Confirme a <?php echo $passLabel; ?>">
                                    <div class="input-group-append">
                                        <span class="input-group-text toggle-password">
                                            <i class="fad fa-eye-slash"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                              
                                <div class="col-lg-6">
                                    <a href="login" class="text-primary font-size-h7 text-hover-primary pt-5">Voltar ao login</a>
                                </div>
                                <div class="col-lg-6 text-right">
                                    <input type="hidden" name="_action" value="recover" id="_action" />
                                    <input type="hidden" name="hash" value="<?php echo ($status)? $triplesDES->encrypt($user->getId().'|'.date('d-m-Y H:i:s', strtotime('+2 hours')).'|'.$user->getPerson()->getCpf()):''?>" />
                                    <input type="hidden" name="mode" value="<?php echo $mode?>" />
                                    <input type="hidden" name="recaptcha" id="recaptcha" />
                                    <button type="submit" class="btn btn-primary btn-lg font-weight-bolder mb-20" <?php echo (!$status)?' disabled':''?> >
                                        <i class="fad fa-check-circle"></i> Salvar
                                    </button>
                                </div>
                            </div>    
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        var KTAppSettings = {
            "breakpoints": {
                "sm": 576,
                "md": 768,
                "lg": 992,
                "xl": 1200,
                "xxl": 1200
            },
            "colors": {
                "theme": {
                    "base": {
                        "white": "#ffffff",
                        "primary": "#6993FF",
                        "secondary": "#E5EAEE",
                        "success": "#1BC5BD",
                        "info": "#8950FC",
                        "warning": "#FFA800",
                        "danger": "#F64E60",
                        "light": "#F3F6F9",
                        "dark": "#212121"
                    },
                    "light": {
                        "white": "#ffffff",
                        "primary": "#E1E9FF",
                        "secondary": "#ECF0F3",
                        "success": "#C9F7F5",
                        "info": "#EEE5FF",
                        "warning": "#FFF4DE",
                        "danger": "#FFE2E5",
                        "light": "#F3F6F9",
                        "dark": "#D6D6E0"
                    },
                    "inverse": {
                        "white": "#ffffff",
                        "primary": "#ffffff",
                        "secondary": "#212121",
                        "success": "#ffffff",
                        "info": "#ffffff",
                        "warning": "#ffffff",
                        "danger": "#ffffff",
                        "light": "#464E5F",
                        "dark": "#ffffff"
                    }
                },
                "gray": {
                    "gray-100": "#F3F6F9",
                    "gray-200": "#ECF0F3",
                    "gray-300": "#E5EAEE",
                    "gray-400": "#D6D6E0",
                    "gray-500": "#B5B5C3",
                    "gray-600": "#80808F",
                    "gray-700": "#464E5F",
                    "gray-800": "#1B283F",
                    "gray-900": "#212121"
                }
            },
            "font-family": "Poppins"
        };
    </script>
    <script>var appBaseUrl = '<?php echo base_url()?>';</script>
    <script src="<?php echo base_url('assets/js/plugins/plugins.bundle.js?v='.JS_PLUGINS_VERSION.'') ?>"></script>
    <script src="<?php echo base_url('assets/js/plugins/prismjs.bundle.js?v='.JS_PLUGINS_VERSION.'') ?>"></script>
    <script src="<?php echo base_url('assets/js/plugins/scripts.bundle.js?v='.JS_PLUGINS_VERSION.'') ?>"></script>
    <script src="<?php echo base_url('assets/js/plugins/jquery.validate.js?v='.JS_PLUGINS_VERSION.'') ?>"></script>
    <script src="<?php echo base_url('assets/js/inputmask.js?v='.JS_PLUGINS_VERSION.'') ?>"></script>
    <script src="<?php echo base_url('assets/js/forgot.js?v='.JS_VERSION.'') ?>"></script>
</body>

</html>