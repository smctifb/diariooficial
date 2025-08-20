<!--begin::Subheader-->
<div class="subheader py-2 py-lg-6 subheader-transparent d-print-none" id="kt_subheader">
    <div class="container d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Info-->
        <div class="d-flex align-items-center flex-wrap mr-1">
            <!--begin::Page Heading-->
            <div class="d-flex align-items-baseline flex-wrap mr-5">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold my-1 mr-5">
                    <?php if ($_local == 'Init') { 
                        echo 'Página Inicial';
                    } else {
                        echo $CMSMenu->getCurrentTab(); 
                    }?>
                </h5>
                <!--end::Page Title-->
                <!--begin::Breadcrumb-->
                <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
                    <li class="breadcrumb-item no-after pr-5">
                        <i class="fas fa-angle-double-right"></i>
                    </li>
                    <style>
                        .no-after:after {
                            display: none;
                        }
                    </style>                        
                    <?php if ($_local != 'Init' && $_local != 'Support' && $_local != 'Faq' && $_local != 'Quantitative') { ?>
                        <li class="breadcrumb-item">
                            <?php if ($md != 'Profile') { ?>
                                <a href="<?php echo base_url('admin/' . $_local . '/List') ?>" class="text-muted"><?php echo $CMSMenu->getCurrentName(); ?></a>
                            <?php } else { ?>
                                <a class="text-muted">
                                    Configurações da Conta
                                </a>
                            <?php } ?>
                        </li>
                        <li class="breadcrumb-item">
                            <a class="text-muted">
                                <?php
                                    if ($md == 'List') {
                                        echo 'Listagem';
                                    } else if ($md == 'Form') {
                                        echo 'Formulário';
                                    } else if ($md == 'Report') {
                                        echo 'Geração de Relatório';
                                    } else if ($md == 'Crop') {
                                        echo 'Recorte de Imagens';
                                    } else if ($md == 'Profile') {
                                        echo 'Perfil';
                                    } else if ($md == 'Config') {
                                        echo 'Configurações';
                                    } else if ($md == 'Detail') {
                                        echo 'Detail';
                                    }
                                ?>
                            </a>
                        </li>
                    <?php } else if ($_local == 'Supporte') { ?>
                        <li class="breadcrumb-item">
                            <a href="<?php echo base_url('admin/Support') ?>" class="text-muted">Suporte</a>
                        </li>
                    <?php } else if ($_local == 'Faq') { ?>
                        <li class="breadcrumb-item">
                            <a href="<?php echo base_url('admin/Faq') ?>" class="text-muted">Dúvidas Frequentes</a>
                        </li>
                    <?php } else if ($_local == 'LinkStudent') { ?>
                        <li class="breadcrumb-item">
                            <a href="<?php echo base_url('admin/LinkStudent') ?>" class="text-muted">Vínculo do Estudante</a>
                        </li>
                    <?php } else { ?>
                        <li class="breadcrumb-item">
                            <a href="<?php echo base_url('admin/Init') ?>" class="text-muted">Inicio</a>
                        </li>
                    <?php }?>
                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Page Heading-->
        </div>
        <!--end::Info-->
    </div>
</div>
<!--end::Subheader-->