<?php $navLocation = 'privacy'; ?>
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
                                <form role="form" id="formDefault" action="<?php echo base_url('save/responsible') ?>" method="post">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-lg-12 ">
                                                <h4 class="display-4 mb-0">Política de Privacidade</h4>
                                                <hr class="line-primary mt-2">
                                                <nav aria-label="breadcrumb">
                                                    <ol class="breadcrumb">
                                                        <li class="breadcrumb-item"><a href="<?php echo  base_url() ?>">Inicio</a></li>
                                                        <li class="breadcrumb-item active" aria-current="page">Política de Privacidade</li>
                                                    </ol>
                                                </nav>
                                            </div>
                                        </div>
                                        <div class="row mt-4">
                                            <div class="col-md-12 text-justify">

                                                <p>Última atualização: 01/07/2024</p>
                                                <hr class="mt-2">
                                                <p>O SIGARP é uma plataforma de gestão de atas de registro de preços, desenvolvida e mantida pela empresa Sollos - Soluções e Inovações para Gestão, comprometida com a privacidade e proteção dos dados dos usuários da nossa aplicação e site.</p>
                                                <p>Esta política de privacidade descreve como coletamos, usamos, armazenamos e protegemos as informações pessoais dos usuários. Ao utilizar a aplicação SIGARP ou acessar nosso site, você concorda com os termos e práticas descritos nesta política.</p>

                                                <h6 class="mb-2 mt-1 font-weight-bold">Coleta de Informações</h6>
                                                <p>Podemos coletar informações pessoais identificáveis, como nome, endereço de e-mail, informações de contato, informações de entrega, e outros dados fornecidos voluntariamente pelos usuários durante o uso da aplicação ou site.</p>

                                                <h6 class="mb-2 mt-1 font-weight-bold">Uso de Informações</h6>
                                                <p>Utilizamos as informações coletadas para fornecer, manter, personalizar e melhorar nossos serviços, incluindo a gestão de atas de registro de preços. As informações também podem ser utilizadas para comunicações com os usuários, suporte ao cliente, e para cumprir requisitos legais.</p>

                                                <h6 class="mb-2 mt-1 font-weight-bold">Compartilhamento de Informações</h6>
                                                <p>Não compartilhamos, vendemos ou alugamos suas informações pessoais a terceiros, exceto quando necessário para fornecer os serviços solicitados por você, ou quando exigido por lei.</p>

                                                <h6 class="mb-2 mt-1 font-weight-bold">Proteção de Dados</h6>
                                                <p>Adotamos medidas de segurança adequadas para proteger suas informações pessoais contra acesso não autorizado, alteração, divulgação ou destruição.</p>

                                                <h6 class="mb-2 mt-1 font-weight-bold">Lei Geral de Proteção de Dados (LGPD)</h6>
                                                <p>Nosso aplicativo e site estão em conformidade com a Lei Federal n. 13.709/2018 - Lei Geral de Proteção de Dados Pessoais (LGPD) do Brasil, garantindo a privacidade e segurança dos dados pessoais dos usuários.</p>

                                                <!-- Seção restante do texto -->
                                                <p>Contato: <a href="mailto:contato@sigarp.com.br">contato@sigarp.com.br</a></p>
                                            </div>
                                        </div>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include 'mod_footer.php' ?>

    </div>
    <!--   Core JS Files   -->
    <?php include 'mod_script.php' ?>

</body>

</html>