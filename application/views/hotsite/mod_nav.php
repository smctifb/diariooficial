<nav id="navbar-main" class="navbar navbar-main navbar-expand-lg bg-white navbar-light position-sticky top-0 shadow py-2">
  <div class="container">
    <a class="navbar-brand mr-lg-5" href="<?php echo base_url()?>">
      <img src="<?php echo base_url('assets/media/logo_blue_single.png') ?>">
    </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar_global" aria-controls="navbar_global" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="navbar-collapse collapse" id="navbar_global">
      <div class="navbar-collapse-header">
        <div class="row">
          <div class="col-6 collapse-brand">
            <a href="<?php echo base_url()?>">
              <img class="opacity-90" src="<?php echo base_url('assets/media/logo_blue_single.png') ?>">
            </a>
          </div>
          <div class="col-6 collapse-close">
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbar_global" aria-controls="navbar_global" aria-expanded="false" aria-label="Toggle navigation">
              <span></span>
              <span></span>
            </button>
          </div>
        </div>
      </div>
      <ul class="navbar-nav navbar-nav-hover align-items-lg-center">
        <li class="nav-item">
          <a href="<?php echo base_url().'#sobre' ?>" class="nav-link <?php echo ($navLocation == 'init')? 're-scroll ':'' ?>">
            <i class="fad fa-arrow-right text-primary d-lg-none"></i>
            <span class="nav-link-inner--text">Nossa Solução</span>
          </a>
        </li>
      
        <li class="nav-item">
          <a href="<?php echo base_url().'#vantagens' ?>" class="nav-link  <?php echo ($navLocation == 'init')? 're-scroll ':'' ?>">
          <i class="fad fa-arrow-right text-primary d-lg-none"></i>
            <span class="nav-link-inner--text">Vantagens</span>
          </a>
        </li>

        <li class="nav-item">
          <a href="<?php echo base_url().'#funcionalidades' ?>" class="nav-link  <?php echo ($navLocation == 'init')? 're-scroll ':'' ?>">
            <i class="fad fa-arrow-right text-primary d-lg-none"></i>
            <span class="nav-link-inner--text">Como Funciona</span>
          </a>
        </li>

        <li class="nav-item">
          <a href="<?php echo base_url('cadastro/orgao-publico') ?>" class="nav-link ">
            <i class="fad fa-arrow-right text-primary d-lg-none"></i>
            <span class="nav-link-inner--text">Cadastre-se</span>
          </a>
        </li>

        <li class="nav-item">
          <a href="<?php echo base_url().'#contato' ?>" class="nav-link  <?php echo ($navLocation == 'init')? 're-scroll ':'' ?>">
            <i class="fad fa-arrow-right text-primary d-lg-none"></i>
            <span class="nav-link-inner--text">Contato</span>
          </a>
        </li>

      </ul>
      <ul class="navbar-nav align-items-lg-center ml-lg-auto">
      
        <li class="nav-item">
          <a class="nav-link nav-link-icon" href="#" target="_blank" data-toggle="tooltip" title="Siga nos Instagran">
            <i class="fab fa-instagram text-primary"></i>
            <span class="nav-link-inner--text d-lg-none">Instagram</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link nav-link-icon" href="#" target="_blank" data-toggle="tooltip" title="Siga nos Facebook ">
            <i class="fab fa-facebook text-primary"></i>
            <span class="nav-link-inner--text d-lg-none">Facebook</span>
          </a>
        </li>
      

        <li class="nav-item ">
          <a href="<?php echo base_url('login') ?>"  class="btn btn-neutral btn-icon">
            <span class="btn-inner--icon">
              <i class="fad fa-sign-in"></i>
            </span>
            <span class="nav-link-inner--text">Login</span>
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>