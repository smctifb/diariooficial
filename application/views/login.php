<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8" />
    <title>Login | CRONOS</title>
    <meta name="description" content="Página de Login" />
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
                                    <img src="<?php echo base_url('assets/media/logo.png') ?>" class="max-h-65px d-none d-md-block" alt="">
                                </a>    
                            </div>
                            <!--end: Aside header-->

                             <!--begin: Aside content-->
                            <div class="col-12 mt-md-20">
                                <div class="flex-column-fluid d-flex flex-column justify-content-center">
                                    <h3 class="text-center font-size-h1 mb-5 text-white">Bem-vindo ao CRONOS!</h3>
                                    <p class="text-center font-size-h5 text-white line-height-md opacity-90 ">
                                        Repositório de utilitários e ferramentas de gestão e otimização de processos.
                                    </p>
                                </div>
                                <!--end: Aside content-->
                            </div>
                        </div>
                    </div>
                    

                    <!--begin: Aside footer for desktop-->
                    <div class="d-none flex-column-auto d-lg-flex justify-content-between mt-10">
                        <a href="https://franciscobeltrao.pr.gov.br/" target="_blank" class="opacity-90 font-weight-bold text-white">
                            © <?php echo date("Y") ?> P. M. Francisco Beltrão - SMCTI
                        </a>
                        
                        <div class="d-flex">
                           <!-- <a href="<?php  echo base_url('/privacidade') ?>" class="text-white">Privacidade</a> 
                            <a href="<?php echo base_url('/#contact') ?>" class="text-white ml-10">Contato</a>-->
                        </div>
                    </div>
                    <!--end: Aside footer for desktop-->
                </div>
                
            </div>
            <div class="login-content flex-row-fluid d-flex flex-column p-10">
                
                <div class="d-flex flex-column-fluid flex-center mt-md-30 mt-lg-0 ">



                    <div class="login-form login-signin">
                        <form class="form" action="<?php echo base_url('login/validate')?>" id="kt_login_singin_form">
                            <a href="#" class="d-flex justify-content-center align-items-center d-md-none mb-20">
                                <img src="<?php echo base_url('assets/media/logo_blue_single_2.png') ?>" class="max-h-50px " alt="">
                            </a>  
                            <div class="text-center mb-10 mb-lg-20">
                                <h3 class="font-size-h1 text-primary font-weight-bold mb-8 ">Login</h3>
                                <p class="font-weight-bold opacity-90 ">
                                    Acesso exclusivo para gestores cadastrados.<br>
                                    Informe seu e-mail e senha cadastrados na plataforma e clique em "Entrar".
                                </p>
                            </div>

                            <input type="hidden" name="type" value="user" >
                            <div class="form-group grid-email">
                                <label for="inputEmail">E-mail</label>
                                <div class="input-group input-group-lg">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fad fa-id-card"></i>
                                        </span>
                                    </div>
                                    <input class="form-control" type="email" name="email" id="email" required="required" autocomplete="off" placeholder="Informa seu e-mail">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inputPassword">Senha</label>
                                
                                <div class="input-group input-group-lg">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fad fa-lock"></i>
                                        </span>
                                    </div>
                                    <input type="password" class="form-control" type="password" name="password" id="password" required="required" autocomplete="off" placeholder="Insira sua senha para realizar o login.">
                                    <div class="input-group-append">
                                        <span class="input-group-text toggle-password">
                                            <i class="fad fa-eye-slash"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                              
                                <div class="col-lg-6">
                                    <a href="forgot" class="text-primary font-size-h7 text-hover-primary pt-5">Esqueceu a senha?</a>
                                    
                                </div>
                                <div class="col-lg-6 text-right">
                                    <input type="hidden" name="_action" value="_login" />
                                    <input type="hidden" name="recaptcha" id="recaptcha" />
                                    <button type="submit" class="btn btn-primary btn-lg font-weight-bolder mb-10"><i class="fad fa-sign-in"></i> Entrar</button>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mt-2 justify-content-center text-center">
                                        <span class="font-weight-bold text-dark-50">Ainda não possui uma conta?</span>
                                        <a href="<?php echo base_url("/contact")?>" class="font-weight-bold ml-2" id="kt_login_signup">Entre em contato!</a>
                                    </div>
                                </div>
                            </div>
                        </form>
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
    <script src="<?php echo base_url('assets/js/login.js?v='.JS_PLUGINS_VERSION.'') ?>"></script>
</body>

</html>