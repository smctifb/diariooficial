<?php $navLocation = 'register';?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <?php include 'mod_head.php'?>
</head>

<body class="landing-page" >
  <!-- Navbar -->
  <?php //include 'mod_nav.php' ?>
  <!-- End Navbar -->
  <div class="wrapper">
    <div class="section section-hero-short section-shaped">
      <h2 class="text-center"; style="color: white">Ferramentas Gerais</h2>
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
              <div class="col-lg-12 text-center">
                <img src="<?php echo base_url() ?>assets/img/logo.png"/>
                <h4 class="text-center">Ferramenta de ajustes/formatação de arquivos de exportação</h4>
              </div>
              <div class="col-lg-12">

              <form role="form" id="formTools" enctype="multipart/form-data" action="<?php echo base_url('process-tools')?>" method="POST">
              <div class="card-body">
                    



                    

                    

                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Tipo de Arquivo</label>
                          <select class="form-control" name="layout" id="layout" required>
                            <option value="">Selecione o layout do arquivo</option>
                            <option value="Receita_Arrecadada">Receitas Arrecadadas</option>
                            <option value="Saldo_Despesa">Saldo de Despesa Orçamentária</option>
                          </select>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                          <div class="form-group">
                            <label>Arquivo</label>
                            <input class="form-control" name="file" id="file" type="file"  required/>
                            <small class="form-text text-muted">Selecione o arquivo correspondente</small>
                          </div>
                        </div>
                      </div>


                    <div class="row mt-6">
                      <div class="col-md-6">
                        <div class="g-recaptcha" data-sitekey="6LdNyxoqAAAAAJkSDCEGGNBp2my3qgYv-r31WJfq" ></div>        
                      </div>
                      <div class="col-md-6 text-right mt-4">
                        <button type="submit" class="btn btn-primary pull-right"><i class="fad fa-check-circle"></i> Confirmar </button>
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

    <?php //include 'mod_footer.php'?>
  
  </div>
  <!--   Core JS Files   -->
  <?php include 'mod_script.php' ?>

</body>

</html>