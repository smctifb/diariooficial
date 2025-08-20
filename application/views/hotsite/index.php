<?php $navLocation = 'init';?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <?php include 'mod_head.php'?>
</head>

<body class="landing-page">
  <!-- Navbar -->
  <?php include 'mod_nav.php' ?>
  <!-- End Navbar -->
  <div class="wrapper">
    <div class="section section-hero section-shaped">
      <div class="shape shape-style-1 shape-primary">
        <span class="span-150"></span>
        <span class="span-50"></span>
        <span class="span-50"></span>
        <span class="span-75"></span>
        <span class="span-100"></span>
        <span class="span-75"></span>
        <span class="span-50"></span>
        <span class="span-100"></span>
        <span class="span-50"></span>
        <span class="span-100"></span>
      </div>
      <div class="page-header">
        <div class="container shape-container d-flex align-items-center py-lg">
          <div class="col px-0">
            <div class="row align-items-center justify-content-center">
              <div class="col-lg-6 text-center">
                <img src="<?php echo base_url('assets/media/logo_gray_single_3.png') ?>" style="width: 320px;" class="img-fluid">
                <p class="text-init-subtitle font-weight-bolder text-white mt-5">Sistema de Gestão de Atas de Registro de Preços</p>
                <!--<p class=" text-white font-weight-light mb-2">Realizamos todos os serviços e trabalhos acessórios para os servidores dos órgãos e consórcios públicos, eliminando as despesas geradas em todos esses processos.</p>-->
                
                <div class="btn-wrapper mt-5">
                  <a href="<?php echo base_url('atas')?>" class="btn btn-white btn-icon mb-3 mb-sm-0 ">
                    <span class="btn-inner--icon text-primary"><i class="fad fa-file-certificate"></i></span>
                    <span class="btn-inner--text text-info">ARPs Disponíveis</span>
                  </a>
                  <a href="<?php echo base_url('irps')?>" class="btn btn-white btn-icon mb-3 mb-sm-0 ">
                    <span class="btn-inner--icon text-primary"><i class="fad fa-money-check-edit-alt"></i></span>
                    <span class="btn-inner--text text-info">IRPs Disponíveis</span>
                  </a>
                </div>
                <div class="mt-5 opacity-40">
                  <img class="" src="<?php echo base_url('assets/media/grupo-sollos-white.png')?>" style="height: 28px;">
                </div>
              </div>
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
       <img src="<?php echo base_url('assets/media/logo_resumid_bg.png') ?>"  alt="Logo" class="bg-logo-Sigarp">
        <div class="row justify-content-center" id="sobre">
          <div class="col-lg-12">
            <h3 class="display-3">
              O que é o SIGARP?
            </h3>
            <hr class="line-primary">
            <div class="text-justify mt-5">
              <p class="lead">
                O SIGARP (Sistema de Gestão de Adesão e Carona em ARPs) é uma solução completa para a gestão eficiente de atas de registro de preços. Projetado especificamente para atender às necessidades dos órgãos e consórcios públicos, o SIGARP simplifica e automatiza processos administrativos, eliminando despesas desnecessárias e otimizando a utilização de recursos.
              </p>
              <p class="lead">
                Com o SIGARP, a gestão de atas de registro de preços se torna descomplicada. Nosso sistema realiza todos os serviços e trabalhos necessários, desde a administração de rotinas até a comunicação entre as partes interessadas, garantindo a eliminação de despesas geradas durante esses processos.
              </p>
            </div>
          </div>
        </div>

        <div class="row align-items-center mt-5" id="vantagens"> 
          <div class="col-lg-12 mb-2">
            <h3 class="display-3">Vantagens</h3>
            <hr class="line-primary"> 
            <div class="text-justify mt-5">
              <p class="lead">
                O SIGARP oferece diversas funcionalidades para otimizar a operação dos consórcios públicos, resultando em uma eficiência operacional que, consequentemente, gera uma redução significativa nas despesas.<br><br>
                Conheça algumas das vantagens de utilizar o SIGARP:
              </p>
            </div> 
          </div>
          

          <div class="col-12">
            <div class="row">

              <div class="col-lg-6 col-md-6 col-sm-12 d-flex align-items-stretch">
                  <div class="info bg-soft-primary info-horizontal success-hover-primary mt-5">
                      <div class="icon icon-shape icon-shape-primary rounded-circle">
                          <i class="fad fa-funnel-dollar text-white"></i>
                      </div>
                      <div class="description pl-4">
                          <h5 class="title">Redução de Despesas Administrativas</h5>
                          <p>Com o SIGARP, é possível reduzir significativamente as despesas administrativas e de comunicação. Isso inclui a simplificação das rotinas administrativas e a eficiência na comunicação entre as partes interessadas.</p>
                      </div>
                  </div>
              </div>

              <div class="col-lg-6 col-md-6 col-sm-12 d-flex align-items-stretch">
                  <div class="info bg-soft-primary info-horizontal success-hover-primary mt-5">
                      <div class="icon icon-shape icon-shape-primary rounded-circle ">
                          <i class="fad fa-cabinet-filing text-white"></i>
                      </div>
                      <div class="description pl-4">
                          <h5 class="title">Custos com Sistemas e Arquivamento</h5>
                          <p>Com o SIGARP, os custos relacionados a sistemas de memória digital e arquivamento físico são minimizados. O sistema centraliza todas as informações digitalmente, reduzindo a dependência de armazenamento físico e os custos associados.</p>
                      </div>
                  </div>
              </div>

              <div class="col-lg-6 col-md-6 col-sm-12 d-flex align-items-stretch">
                  <div class="info bg-soft-primary info-horizontal success-hover-primary mt-5">
                      <div class="icon icon-shape icon-shape-primary rounded-circle">
                          <i class="fad fa-file-invoice text-white"></i>
                      </div>
                      <div class="description pl-4">
                          <h5 class="title">Gestão de Atas e Processos Licitatórios</h5>
                          <p>O SIGARP oferece funcionalidades para o cadastro de atas e itens de processos licitatórios, facilitando a gestão e acompanhamento desses documentos de maneira eficiente e organizada.</p>
                      </div>
                  </div>
              </div>

              <div class="col-lg-6 col-md-6 col-sm-12 d-flex align-items-stretch">
                  <div class="info bg-soft-primary info-horizontal success-hover-primary mt-5">
                      <div class="icon icon-shape icon-shape-primary rounded-circle">
                          <i class="fad fa-hands-helping text-white"></i>
                      </div>
                      <div class="description pl-4">
                          <h5 class="title">Limitação e Controle de Caronas</h5>
                          <p>Nosso sistema permite uma limitação rigorosa do quantitativo geral de caronas, garantindo que os processos sejam realizados dentro dos limites estabelecidos e com total transparência.</p>
                      </div>
                  </div>
              </div>

              <div class="col-lg-6 col-md-6 col-sm-12 d-flex align-items-stretch">
                  <div class="info bg-soft-primary info-horizontal success-hover-primary mt-5">
                      <div class="icon icon-shape icon-shape-primary rounded-circle">
                          <i class="fad fa-sliders-h-square  text-white"></i>
                      </div>
                      <div class="description pl-4">
                          <h5 class="title">Controle de Solicitações e Limites</h5>
                          <p>O sistema permite o controle detalhado de recebimento e devolução de solicitações por e-mail, além da gestão de adesões e limites de solicitação. Isso garante uma operação fluída e eficiente, reduzindo o tempo gasto em tarefas administrativas.</p>
                      </div>
                  </div>
              </div>

              <div class="col-lg-6 col-md-6 col-sm-12 d-flex align-items-stretch">
                  <div class="info bg-soft-primary info-horizontal success-hover-primary mt-5">
                      <div class="icon icon-shape icon-shape-primary rounded-circle">
                        <i class="fad fa-file-contract text-white"></i>
                      </div>
                      <div class="description pl-4">
                        <h5 class="title">Emissão de Ofícios e Autorizações</h5>
                        <p>O SIGARP automatiza a emissão de modelos de ofícios para autorizações, controlando prazos e tempo de duração dos registros de preços. Isso assegura que todas as etapas sejam documentadas e realizadas conforme as normativas vigentes.</p>
                      </div>
                  </div>
              </div>


            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- como funciona -->
    <?php include 'mod_it_works.php'?>
    <!--  -->

    <!-- -->
    <div class="section contactus-1">
      <div class="container" id="contato">
        <div class="row">
          <div class="col-lg-12 ">
            <h3 class="display-3">Contato</h3>
            <hr class="line-primary">
            <p class="lead">Tem alguma dúvida ou precisa de mais informações? Entre em contato conosco, estamos aqui para ajudar.</p>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-5 col-md-7 mt-5 mb-5">
            <div class="card card-success shadow border-0">
              <form role="form" id="formDefault" action="<?php echo base_url('contato')?>"  method="post">
                <div class="card-header  text-center">
                  <h4 class="card-title"><i class="fad fa-mail-bulk"></i> Envia sua mensagem</h4>
                </div>
                <div class="card-body">
                  <div class="row">

                    <div class="col-md-12">
                      <div class="form-group">
                        <label>Nome</label>
                        <input name="name" id="contact-name" type="text" class="form-control" placeholder="Nome completo" maxlength="120" autocomplete="off" minlength="4" required />
                      </div>
                    </div>

                    <div class="col-md-12">
                      <div class="form-group">
                        <label>Telefone</label>
                        <input name="phone" id="contact-phone" type="tel" class="form-control phone" placeholder="Telefone" aria-label="Telefone" required />
                      </div>
                    </div>

                    <div class="col-md-12">
                      <div class="form-group">
                        <label>E-mail</label>
                        <input name="email" id="contact-email" type="email" class="form-control email" placeholder="E-mail de contato" aria-label="E-mail de contato" required/>
                      </div>
                    </div>

                    <div class="col-md-12">
                      <div class="form-group">
                        <label>Sua mensagem </label>
                        <textarea name="message" class="form-control" id="message" minlength="20" maxlength="140" required></textarea>
                      </div>
                    </div>
                  </div>
                 
                  <div class="row">
                    <div class="col-md-6 mb-2">
                      <div class="g-recaptcha" data-sitekey="6LdNyxoqAAAAAJkSDCEGGNBp2my3qgYv-r31WJfq" ></div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-12 text-right">
                      <button type="submit" class="btn btn-primary pull-right"><i class="fad fa-paper-plane"></i> Enviar</button>
                    </div>
                  </div>

                </div>
              </form>
            </div>
          </div>
          <div class="col-lg-5 col-md-5 mt-5 mb-5 ml-auto mr-auto  d-flex justify-content flex-column">
        
            <div class="info info-horizontal">
              <div class="icon icon-shape icon-shape-primary rounded-circle text-success">
                <i class="fad fa-map-marked-alt text-white"></i>
               
              </div>
              <div class="description pl-4">
                <h5 class="title">Endereço </h5>
                <p>Av. Mauá, Nº 2011, 7º andar - Centro Histórico<br>Porto Alegre - RS, 90.030-080.</p>
              </div>
            </div>
            <div class="info info-horizontal">
              <div class="icon icon-shape icon-shape-primary rounded-circle text-success">
                <i class="fad fa-mobile-alt text-white"></i>
              </div>
              <div class="description pl-4">
                <h5 class="title">Contato </h5>
                <p>Telefone: (51) 3105-8482 <br>E-mail: administracao@sollosinovacao.com </p>
              </div>
            </div>

            <div class="col-lg-10 col-10 mt-5 mx-md-auto" >
              <img class="mr-auto ml-auto" src="<?php echo base_url('assets/site/img/illustration_5.png') ?>" width="100%">
            </div>
          </div>
        </div>
      </div>
    </div>  
    <!-- -->
    <?php include 'mod_footer.php'?>
  
  </div>
  <!--   Core JS Files   -->
  <?php include 'mod_script.php' ?>

</body>
</html>