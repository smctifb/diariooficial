<form role="form" id="contact-form" method="post">
  <div class="card-body">
    <div class="row">
      <div class="col-lg-12 ">
        <h4 class="display-4 mb-0">Cadastro</h4>
        <p class="mt-0 text-muted">Faça parte do SIGARP cadastre-se em nossa plataforma.</p>
        <hr class="line-primary mt-2">
      </div>
    </div>
    <div class="row mt-4 card-body-floating">
      <div class="col-md-6">
        <a href="<?php echo base_url('cadastro/fornecedor')?>">
          <div class="info bg-soft-primary register-card info-horizontal success-hover-primary">
            <div class="icon icon-shape icon-shape-primary rounded-circle">
              <i class="fad fa-store-alt text-white"></i>
            </div>
            <div class="description pl-4">
              <h5 class="title">Fornecedor</h5>
              <p>Você é um fornecedor de produtos para órgãos públicos? cadastra-se em nossa plataforma.</p>
            </div>
          </div>
        </a>
    
        <a href="<?php echo base_url('#contato')?>">
          <div class="info bg-soft-primary register-card info-horizontal success-hover-primary mt-4">
            <div class="icon icon-shape icon-shape-primary rounded-circle">
              <i class="fad fa-university text-white"></i>
            </div>
            <div class="description pl-4">
              <h5 class="title">Órgão publico</h5>
              <p>Você é gestor de um órgão público? Entre em contato com nosso time e iremos orientá-lo em todos os passos para aderir ao SIGARP.</p>
            </div>
          </div>
        </a>
      </div>
      <div class="col-lg-6 col-6 mx-md-auto d-none d-md-block align-img-end">
        <img class="ml-lg-5 " src="<?php echo base_url('assets/site/img/illustration_2.png') ?>" width="100%">
      </div>
    </div>
  </div>
</form>
