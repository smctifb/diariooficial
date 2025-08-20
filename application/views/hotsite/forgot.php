<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="utf-8" />
        <title>Recuperação de Senha | Sigarp</title>
        <meta name="description" content="Página de Login" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
        <link href="<?php echo base_url('assets/css/login-3.css') ?>" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url('assets/css/plugins/plugins.bundle.css') ?>" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url('assets/css/plugins/prismjs.bundle.css') ?>" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url('assets/css/plugins/style.bundle.css') ?>" rel="stylesheet" type="text/css" />
        <link rel="shortcut icon" href="favicon.ico" />
    </head>
    <body id="kt_body" class="header-fixed header-mobile-fixed header-bottom-enabled subheader-enabled page-loading">
        <div class="d-flex flex-column flex-root">
            <div class="login login-3 wizard d-flex flex-column flex-lg-row flex-column-fluid">
                <div class="login-aside d-flex flex-column flex-row-auto flex-center" style="background-color: #19a48b">
                    <div class="d-flex flex-column-auto flex-column pt-lg-40 pt-15">
                        <h3 class="font-weight-bolder text-center font-size-h4 text-white line-height-xl">
                            <br>Sistema de gestão de <br>Uniformes e kits Escolares <br>
                        </h3>
                        <h4 class="text-center font-size-h5 text-white line-height-xl">
                            2023 ©Sollos - Soluções e Inovações para Gestão
                        </h4>
                    </div>
                </div>
                <div class="login-content flex-row-fluid d-flex flex-column p-10">
                    <div class="d-flex flex-row-fluid flex-center">
                        <div class="login-form">
                            <div class="d-flex flex-row-fluid flex-center" style="align-items: start !important">
                                <div class="login-form">
                                <div class="d-flex flex-column-auto flex-column pt-lg-40 pb-30">
                                <a href="<?php echo base_url() ?>" class="login-logo text-center">
                                    <img src="<?php echo base_url('assets/media/logo.png') ?>" style="max-width: 350px" alt="Sigarp" />
                                </a>
                            </div>
                            <form class="form" id="kt_login_forgot_form" action="">
                                <div class="pb-5 pb-lg-15">
                                    <h3 class="font-weight-bolder text-dark font-size-h2 font-size-h1-lg">
                                        Esqueceu sua senha?
                                    </h3>
                                    <p class="text-muted font-weight-bold">
                                        Insira seu e-mail ou Cpf/Cnpj para recuperar sua senha
                                    </p>
                                </div>
                                <div class="form-group">
                                    <input class="form-control h-auto py-7 px-6 border-0 rounded-lg font-size-h6" type="email" placeholder="Informe o seu e-mail ou Cpf/Cnpj de cadastro." name="email" id="email" autocomplete="off" />
                                </div>
                                <div class="form-group d-flex flex-wrap">
                                    <button type="submit" id="kt_login_forgot_form_submit_button" class="btn btn-success font-weight-bolder font-size-h6 px-8 py-4 my-3 mr-4">
                                        Enviar
                                    </button>
                                    <a href="login" id="kt_login_forgot_cancel" class="btn btn-light-success font-weight-bolder font-size-h6 px-8 py-4 my-3">
                                        Cancelar
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>var KTAppSettings = { "breakpoints": { "sm": 576, "md": 768, "lg": 992, "xl": 1200, "xxl": 1200 }, "colors": { "theme": { "base": { "white": "#ffffff", "primary": "#6993FF", "secondary": "#E5EAEE", "success": "#1BC5BD", "info": "#8950FC", "warning": "#FFA800", "danger": "#F64E60", "light": "#F3F6F9", "dark": "#212121" }, "light": { "white": "#ffffff", "primary": "#E1E9FF", "secondary": "#ECF0F3", "success": "#C9F7F5", "info": "#EEE5FF", "warning": "#FFF4DE", "danger": "#FFE2E5", "light": "#F3F6F9", "dark": "#D6D6E0" }, "inverse": { "white": "#ffffff", "primary": "#ffffff", "secondary": "#212121", "success": "#ffffff", "info": "#ffffff", "warning": "#ffffff", "danger": "#ffffff", "light": "#464E5F", "dark": "#ffffff" } }, "gray": { "gray-100": "#F3F6F9", "gray-200": "#ECF0F3", "gray-300": "#E5EAEE", "gray-400": "#D6D6E0", "gray-500": "#B5B5C3", "gray-600": "#80808F", "gray-700": "#464E5F", "gray-800": "#1B283F", "gray-900": "#212121" } }, "font-family": "Poppins" };</script>
        <script src="<?php echo base_url('assets/js/plugins/plugins.bundle.js') ?>"></script>
        <script src="<?php echo base_url('assets/js/plugins/prismjs.bundle.js') ?>"></script>
        <script src="<?php echo base_url('assets/js/plugins/scripts.bundle.js') ?>"></script>
        <script src="<?php echo base_url('assets/js/login.js') ?>"></script>
    </body>
</html>