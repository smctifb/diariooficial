<div id="kt_quick_user" class="offcanvas offcanvas-right p-10">
    <!--begin::Header-->
    <div class="offcanvas-header d-flex align-items-center justify-content-between pb-5">
        <h3 class="font-weight-bold m-0">
            Perfil do Usuário
        </h3>
        <a href="#" class="btn btn-xs btn-icon btn-light btn-hover-primary" id="kt_quick_user_close">
            <i class="ki ki-close icon-xs text-muted"></i>
        </a>
    </div>
    <!--end::Header-->
    <!--begin::Content-->
    <div class="offcanvas-content pr-5 mr-n5">
        <!--begin::Header-->

        <!--begin::User-->
        <div class="d-flex align-items-center mb-5 mt-5">
            <!--begin::Pic-->
            <div class="flex-shrink-0 mr-4 mt-lg-0 mt-3">
                <div class="symbol symbol-lg-75 symbol-info">
                    <span class="symbol-label font-size-h3 font-weight-boldest text-white"><?php echo getFirstAndLastNameInitials($this->session->person->name) ?></span>
                </div>
            </div>
            <!--end::Pic-->
            <!--begin::Title-->
            <div class="d-flex flex-column">
                <a href="<?php echo base_url('admin/Init')?>" class="text-dark font-weight-bold text-hover-primary font-size-lg mb-0"><?php echo $this->session->person->name ?></a>
                
                <div class="navi mt-1 font-weight-bold">
                    <span class="label label-light-primary font-weight-bold label-inline">
                        <?php echo getStringAccessLevel($this->session->level) ?>
                    </span>
                </div>
                <div class="navi mt-1 ">
                    <a href="#" class="navi-item">
                        <span class="navi-link p-0 pb-2">
                            <span class="navi-icon">
                                <i class="fad fa-university"></i>					
                            </span>
                            <span class="navi-text text-muted font-weight-bold text-hover-primary"><?php echo $this->session->person->name ?></span>
                        </span>
                    </a>
                </div>
            </div>
            <!--end::Title-->
        </div>

        <!--end::User-->
        <!--begin::Separator-->
        <div class="separator separator-dashed mt-8 mb-5"></div>
        <!--end::Separator-->
        <!--begin::Nav-->
        <div class="navi navi-spacer-x-0 p-0">
            <!--begin::Item-->
            <a href="<?php echo base_url('admin/Profile/Profile') ?>" class="navi-item mb-4">
                <div class="navi-link">
                    <div class="symbol symbol-40 bg-light mr-3">
                        <div class="symbol-label">
                            <span class="svg-icon svg-icon-md svg-icon-success">
                                <i class="fad fa-user-circle text-success"></i>
                            </span>
                        </div>
                    </div>
                    <div class="navi-text">
                        <div class="font-weight-bold">
                            Meu Perfil
                        </div>
                        <div class="text-muted">
                            Configurações do seu perfil
                        </div>
                    </div>
                </div>
            </a>

            <a href="<?php echo base_url('logoff') ?>" class="navi-item mb-4">
                <div class="navi-link">
                    <div class="symbol symbol-40 bg-danger-o-50 mr-3">
                        <div class="symbol-label">
                            <span class="svg-icon svg-icon-md svg-icon-danger">
                                <i class="fad fa-sign-out text-danger"></i>
                            </span>
                        </div>
                    </div>
                    <div class="navi-text">
                        <div class="font-weight-bold text-dark-75">
                            Sair
                        </div>
                        <div class="text-muted">
                            Desconectar do sistema
                        </div>
                    </div>
                </div>
            </a>
            
        </div>
        <!--end::Nav-->
        <!--begin::Separator-->
        <div class="separator separator-dashed my-7"></div>
        <!--end::Separator-->
    </div>
    <!--end::Content-->
</div>