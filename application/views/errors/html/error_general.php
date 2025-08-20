<!DOCTYPE html>
<html lang="pt-BR">
    <!--begin::Head-->
    <head>
        <meta charset="utf-8" />
        <title>
            <?php echo $heading; ?>
        </title>
        <meta name="description" content="Erro no Sistema" />
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
        <link href="<?php echo base_url('assets/css/error-3.css?v='.CSS_PLUGINS_VERSION.'')?>" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url('assets/css/plugins/plugins.bundle.css?v='.CSS_PLUGINS_VERSION.'')?>" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url('assets/css/plugins/prismjs.bundle.css?v='.CSS_PLUGINS_VERSION.'')?>" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url('assets/css/plugins/style.bundle.css?v='.CSS_PLUGINS_VERSION.'')?>" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/css/font-awesome-pro-master.min.css?v='.CSS_PLUGINS_VERSION.'') ?>" />
        <link rel="icon" type="image/png" href="<?php echo base_url('assets/media/favicon.png')?>"> 
    </head>
    <body id="kt_body" class="header-fixed header-mobile-fixed header-bottom-enabled subheader-enabled page-loading">
        <div class="d-flex flex-column flex-root">
            <div class="error error-3 d-flex flex-row-fluid bgi-size-cover bgi-position-center" 
                style="background-position: right bottom; 
                        background-size:40%; 
                        background-repeat: no-repeat;  
                        background-image: url(<?php echo base_url('assets/img/illustration_3.png')?>);">
                <div class="px-10 px-md-30 py-10 py-md-0 d-flex flex-column justify-content-md-center">
                    <h1 class="error-title display-1 font-weight-bold text-warning">Oops!</h1></br>
                    <p class="display-4 font-weight-bold text-primary mb-12"> <?php echo $heading; ?></p>
                    <p class="font-size-h1 font-weight-boldest text-dark-75"> <?php echo $message; ?></p>

                    <p class="mt-6">
                        <a href="<?php echo base_url()?>" class="btn btn-light-primary font-weight-bolder font-size-h3 px-12 py-3 mr-2"><i class="fad fa-house-return"></i> Voltar ao Inicio</a>
                    </p>
                </div>
            </div>
        </div>
        <script>var KTAppSettings = { "breakpoints": { "sm": 576, "md": 768, "lg": 992, "xl": 1200, "xxl": 1200 }, "colors": { "theme": { "base": { "white": "#ffffff", "primary": "#6993FF", "secondary": "#E5EAEE", "success": "#1BC5BD", "info": "#8950FC", "warning": "#FFA800", "danger": "#F64E60", "light": "#F3F6F9", "dark": "#212121" }, "light": { "white": "#ffffff", "primary": "#E1E9FF", "secondary": "#ECF0F3", "success": "#C9F7F5", "info": "#EEE5FF", "warning": "#FFF4DE", "danger": "#FFE2E5", "light": "#F3F6F9", "dark": "#D6D6E0" }, "inverse": { "white": "#ffffff", "primary": "#ffffff", "secondary": "#212121", "success": "#ffffff", "info": "#ffffff", "warning": "#ffffff", "danger": "#ffffff", "light": "#464E5F", "dark": "#ffffff" } }, "gray": { "gray-100": "#F3F6F9", "gray-200": "#ECF0F3", "gray-300": "#E5EAEE", "gray-400": "#D6D6E0", "gray-500": "#B5B5C3", "gray-600": "#80808F", "gray-700": "#464E5F", "gray-800": "#1B283F", "gray-900": "#212121" } }, "font-family": "Poppins" };</script>
        <script src="assets/js/plugins/plugins.bundle.js"></script>
        <script src="assets/js/plugins/prismjs.bundle.js"></script>
        <script src="assets/js/plugins/scripts.bundle.js"></script>
    </body>
</html>