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
    <h2 class="text-center"; style="color: white"><?php echo $title ?></h2>
      <h4 class="text-center"; style="color: white"><?php echo $subtitle ?></h4>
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
            <div class="row align-items-center justify-content-center"></div>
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
                        <div class="alert <?php echo $status ? "alert-success" : "alert-danger" ?> col-lg-12 ">
                            <h4 class="display-4 mb-0"><?php echo $message01 ?></h4>
                            <span class="mt-0"><?php echo $message02 ?></span>
                            <hr class="line-primary mt-2">
                        </div>
                    </div>
                    <div class="row mt-6">
                        <div class="col-md-12 text-center mt-4">
                            <a class="btn btn-primary pull-right" style="color: white" >Ir para o site da Prefeitura Municipl de Francisco Beltrão</a>
                        </div>
                    </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--   Core JS Files   -->
  <?php include 'mod_script.php' ?>
</body>
</html>