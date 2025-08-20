<?php 
    __loadCMS("SuporteIMAXIS");
    $faqCtrl = new SuporteIMAXIS();
    $faq = $faqCtrl->getFAQ();
?>
<style>
    #kt_subheader {
        display: none !important;
    }
    .accordion img {
        max-width: 100% !important;
        border-radius: 10px;
        border: 1px solid #ebedf3;
    }
</style>
<div class="d-flex flex-row-fluid bgi-size-cover bgi-position-top" style="background-image: url('<?php echo base_url('assets/media/bg-9.jpg') ?>')">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center pt-25 pb-35">
            <h3 class="font-weight-bolder text-dark mb-0">
                Dúvidas Frequentes
            </h3>
            <div class="d-flex">
                <a href="<?php echo base_url('admin/Suporte') ?>" class="font-size-h4 font-weight-bold">
                    Suporte Sigarp
                </a>
            </div>
        </div>
    </div>
</div>
<div class="container mt-n15">
    <div class="card mb-8">
        <div class="card-body p-10">
            <div class="row">
                <div class="col-lg-3">
                    <ul class="navi navi-link-rounded navi-accent navi-hover navi-active nav flex-column mb-8 mb-lg-0" role="tablist">
                        <li class="navi-item mb-2">
                            <a class="navi-link active" data-toggle="tab" href="#geral">
                                <span class="navi-text text-dark-50 font-size-h5 font-weight-bold">
                                    Dúvidas Gerais
                                </span>
                            </a>
                        </li>
                        <?php if ($_SESSION['level'] == 'MedicoConsultor') { ?>
                            <li class="navi-item mb-2">
                                <a class="navi-link" data-toggle="tab" href="#consultor">
                                    <span class="navi-text text-dark-50 font-size-h5 font-weight-bold">
                                        Médico Consultor
                                    </span>
                                </a>
                            </li>
                        <?php } ?>
                        <?php if ($_SESSION['level'] == 'MedicoAssistente') { ?>    
                            <li class="navi-item mb-2">
                                <a class="navi-link" data-toggle="tab" href="#assistente">
                                    <span class="navi-text text-dark-50 font-size-h5 font-weight-bold">
                                        Médico Assistente
                                    </span>
                                </a>
                            </li>
                        <?php } ?>
                        <?php if ($_SESSION['level'] == 'Administrador') { ?>
                            <li class="navi-item mb-2">
                                <a class="navi-link" data-toggle="tab" href="#administrador">
                                    <span class="navi-text text-dark-50 font-size-h5 font-weight-bold">
                                        Administrador
                                    </span>
                                </a>
                            </li>
                        <?php } ?>
                        <?php if ($_SESSION['level'] == 'Entidade') { ?>
                            <li class="navi-item mb-2">
                                <a class="navi-link" data-toggle="tab" href="#entidade">
                                    <span class="navi-text text-dark-50 font-size-h5 font-weight-bold">
                                        Entidade
                                    </span>
                                </a>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
                <div class="col-lg-9">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="geral" role="tabpanel">
                            <div class="accordion accordion-light accordion-light-borderless accordion-svg-toggle" id="accordionGeral">
                                <?php $a = 'AGILIZAMED'; ?>
                                <?php if (isset($faq->$a) && count($faq->$a) > 0) { ?>
                                    <?php $i = 0; foreach ($faq->$a as $f) { ?>
                                        <div class="card">
                                            <div class="card-header">
                                                <div class="card-title collapsed" data-toggle="collapse" data-target="#accordionGeral_<?php echo $i?>">
                                                    <span class="svg-icon svg-icon-primary">
                                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                                                <path d="M12.2928955,6.70710318 C11.9023712,6.31657888 11.9023712,5.68341391 12.2928955,5.29288961 C12.6834198,4.90236532 13.3165848,4.90236532 13.7071091,5.29288961 L19.7071091,11.2928896 C20.085688,11.6714686 20.0989336,12.281055 19.7371564,12.675721 L14.2371564,18.675721 C13.863964,19.08284 13.2313966,19.1103429 12.8242777,18.7371505 C12.4171587,18.3639581 12.3896557,17.7313908 12.7628481,17.3242718 L17.6158645,12.0300721 L12.2928955,6.70710318 Z" fill="#000000" fill-rule="nonzero"></path>
                                                                <path d="M3.70710678,15.7071068 C3.31658249,16.0976311 2.68341751,16.0976311 2.29289322,15.7071068 C1.90236893,15.3165825 1.90236893,14.6834175 2.29289322,14.2928932 L8.29289322,8.29289322 C8.67147216,7.91431428 9.28105859,7.90106866 9.67572463,8.26284586 L15.6757246,13.7628459 C16.0828436,14.1360383 16.1103465,14.7686056 15.7371541,15.1757246 C15.3639617,15.5828436 14.7313944,15.6103465 14.3242754,15.2371541 L9.03007575,10.3841378 L3.70710678,15.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(9.000003, 11.999999) rotate(-270.000000) translate(-9.000003, -11.999999)"></path>
                                                            </g>
                                                        </svg>
                                                    </span>
                                                    <div class="card-label pl-4">
                                                        <?php echo $f->titulo ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="accordionGeral_<?php echo $i?>" class="collapse" data-parent="#accordionGeral">
                                                <div class="card-body pl-12">
                                                    <strong>
                                                        <?php echo $f->update ?>
                                                    </strong>
                                                    <br/><br/>
                                                    <?php echo $f->descricao ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php $i++; } ?>
                                <?php } else { ?>
                                        <div class="alert alert-custom alert-light-primary fade show mb-5" role="alert">
                                            <div class="alert-icon">
                                                <i class="flaticon-warning"></i>
                                            </div>
                                            <div class="alert-text">
                                                Não foram encontradas Dúvidas Frequentes para esse Tópico!
                                            </div>
                                        </div>
                                    <?php } ?>
                            </div>
                        </div>
                        <?php if ($_SESSION['level'] == 'MedicoConsultor') { ?>
                            <div class="tab-pane fade show" id="consultor" role="tabpanel">
                                <div class="accordion accordion-light accordion-light-borderless accordion-svg-toggle" id="accordionConsultor">
                                    <?php $a = 'Médico Consultor'; ?>
                                    <?php if (isset($faq->$a) && count($faq->$a) > 0) { ?>
                                        <?php $i = 0; foreach ($faq->$a as $f) { ?>
                                            <div class="card">
                                                <div class="card-header">
                                                    <div class="card-title collapsed" data-toggle="collapse" data-target="#accordionConsultor_<?php echo $i?>">
                                                        <span class="svg-icon svg-icon-primary">
                                                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                                                    <path d="M12.2928955,6.70710318 C11.9023712,6.31657888 11.9023712,5.68341391 12.2928955,5.29288961 C12.6834198,4.90236532 13.3165848,4.90236532 13.7071091,5.29288961 L19.7071091,11.2928896 C20.085688,11.6714686 20.0989336,12.281055 19.7371564,12.675721 L14.2371564,18.675721 C13.863964,19.08284 13.2313966,19.1103429 12.8242777,18.7371505 C12.4171587,18.3639581 12.3896557,17.7313908 12.7628481,17.3242718 L17.6158645,12.0300721 L12.2928955,6.70710318 Z" fill="#000000" fill-rule="nonzero"></path>
                                                                    <path d="M3.70710678,15.7071068 C3.31658249,16.0976311 2.68341751,16.0976311 2.29289322,15.7071068 C1.90236893,15.3165825 1.90236893,14.6834175 2.29289322,14.2928932 L8.29289322,8.29289322 C8.67147216,7.91431428 9.28105859,7.90106866 9.67572463,8.26284586 L15.6757246,13.7628459 C16.0828436,14.1360383 16.1103465,14.7686056 15.7371541,15.1757246 C15.3639617,15.5828436 14.7313944,15.6103465 14.3242754,15.2371541 L9.03007575,10.3841378 L3.70710678,15.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(9.000003, 11.999999) rotate(-270.000000) translate(-9.000003, -11.999999)"></path>
                                                                </g>
                                                            </svg>
                                                        </span>
                                                        <div class="card-label pl-4">
                                                            <?php echo $f->titulo ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="accordionConsultor_<?php echo $i?>" class="collapse" data-parent="#accordionConsultor">
                                                    <div class="card-body pl-12">
                                                        <strong>
                                                            <?php echo $f->update ?>
                                                        </strong>
                                                        <br/><br/>
                                                        <?php echo $f->descricao ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php $i++; } ?>
                                    <?php } else { ?>
                                        <div class="alert alert-custom alert-light-primary fade show mb-5" role="alert">
                                            <div class="alert-icon">
                                                <i class="flaticon-warning"></i>
                                            </div>
                                            <div class="alert-text">
                                                Não foram encontradas Dúvidas Frequentes para esse Tópico!
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php } ?>
                        <?php if ($_SESSION['level'] == 'MedicoAssistente') { ?>
                            <div class="tab-pane fade show" id="assistente" role="tabpanel">
                                <div class="accordion accordion-light accordion-light-borderless accordion-svg-toggle" id="accordionAssistente">
                                    <?php $a = 'Médico Assistente'; ?>
                                    <?php if (isset($faq->$a) && count($faq->$a) > 0) { ?>
                                        <?php $i = 0; foreach ($faq->$a as $f) { ?>
                                            <div class="card">
                                                <div class="card-header">
                                                    <div class="card-title collapsed" data-toggle="collapse" data-target="#accordionAssistente_<?php echo $i?>">
                                                        <span class="svg-icon svg-icon-primary">
                                                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                                                    <path d="M12.2928955,6.70710318 C11.9023712,6.31657888 11.9023712,5.68341391 12.2928955,5.29288961 C12.6834198,4.90236532 13.3165848,4.90236532 13.7071091,5.29288961 L19.7071091,11.2928896 C20.085688,11.6714686 20.0989336,12.281055 19.7371564,12.675721 L14.2371564,18.675721 C13.863964,19.08284 13.2313966,19.1103429 12.8242777,18.7371505 C12.4171587,18.3639581 12.3896557,17.7313908 12.7628481,17.3242718 L17.6158645,12.0300721 L12.2928955,6.70710318 Z" fill="#000000" fill-rule="nonzero"></path>
                                                                    <path d="M3.70710678,15.7071068 C3.31658249,16.0976311 2.68341751,16.0976311 2.29289322,15.7071068 C1.90236893,15.3165825 1.90236893,14.6834175 2.29289322,14.2928932 L8.29289322,8.29289322 C8.67147216,7.91431428 9.28105859,7.90106866 9.67572463,8.26284586 L15.6757246,13.7628459 C16.0828436,14.1360383 16.1103465,14.7686056 15.7371541,15.1757246 C15.3639617,15.5828436 14.7313944,15.6103465 14.3242754,15.2371541 L9.03007575,10.3841378 L3.70710678,15.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(9.000003, 11.999999) rotate(-270.000000) translate(-9.000003, -11.999999)"></path>
                                                                </g>
                                                            </svg>
                                                        </span>
                                                        <div class="card-label pl-4">
                                                            <?php echo $f->titulo ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="accordionAssistente_<?php echo $i?>" class="collapse" data-parent="#accordionAssistente">
                                                    <div class="card-body pl-12">
                                                        <strong>
                                                            <?php echo $f->update ?>
                                                        </strong>
                                                        <br/><br/>
                                                        <?php echo $f->descricao ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php $i++; } ?>
                                    <?php } else { ?>
                                        <div class="alert alert-custom alert-light-primary fade show mb-5" role="alert">
                                            <div class="alert-icon">
                                                <i class="flaticon-warning"></i>
                                            </div>
                                            <div class="alert-text">
                                                Não foram encontradas Dúvidas Frequentes para esse Tópico!
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php } ?>
                        <?php if ($_SESSION['level'] == 'Administrador') { ?>
                            <div class="tab-pane fade show" id="administrador" role="tabpanel">
                                <div class="accordion accordion-light accordion-light-borderless accordion-svg-toggle" id="accordionAdministrador">
                                    <?php $a = 'Administrador'; ?>
                                    <?php if (isset($faq->$a) && count($faq->$a) > 0) { ?>
                                        <?php $i = 0; foreach ($faq->$a as $f) { ?>
                                            <div class="card">
                                                <div class="card-header">
                                                    <div class="card-title collapsed" data-toggle="collapse" data-target="#accordionAdministrador_<?php echo $i?>">
                                                        <span class="svg-icon svg-icon-primary">
                                                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                                                    <path d="M12.2928955,6.70710318 C11.9023712,6.31657888 11.9023712,5.68341391 12.2928955,5.29288961 C12.6834198,4.90236532 13.3165848,4.90236532 13.7071091,5.29288961 L19.7071091,11.2928896 C20.085688,11.6714686 20.0989336,12.281055 19.7371564,12.675721 L14.2371564,18.675721 C13.863964,19.08284 13.2313966,19.1103429 12.8242777,18.7371505 C12.4171587,18.3639581 12.3896557,17.7313908 12.7628481,17.3242718 L17.6158645,12.0300721 L12.2928955,6.70710318 Z" fill="#000000" fill-rule="nonzero"></path>
                                                                    <path d="M3.70710678,15.7071068 C3.31658249,16.0976311 2.68341751,16.0976311 2.29289322,15.7071068 C1.90236893,15.3165825 1.90236893,14.6834175 2.29289322,14.2928932 L8.29289322,8.29289322 C8.67147216,7.91431428 9.28105859,7.90106866 9.67572463,8.26284586 L15.6757246,13.7628459 C16.0828436,14.1360383 16.1103465,14.7686056 15.7371541,15.1757246 C15.3639617,15.5828436 14.7313944,15.6103465 14.3242754,15.2371541 L9.03007575,10.3841378 L3.70710678,15.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(9.000003, 11.999999) rotate(-270.000000) translate(-9.000003, -11.999999)"></path>
                                                                </g>
                                                            </svg>
                                                        </span>
                                                        <div class="card-label pl-4">
                                                            <?php echo $f->titulo ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="accordionAdministrador_<?php echo $i?>" class="collapse" data-parent="#accordionAdministrador">
                                                    <div class="card-body pl-12">
                                                        <strong>
                                                            <?php echo $f->update ?>
                                                        </strong>
                                                        <br/><br/>
                                                        <?php echo $f->descricao ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php $i++; } ?>
                                    <?php } else { ?>
                                        <div class="alert alert-custom alert-light-primary fade show mb-5" role="alert">
                                            <div class="alert-icon">
                                                <i class="flaticon-warning"></i>
                                            </div>
                                            <div class="alert-text">
                                                Não foram encontradas Dúvidas Frequentes para esse Tópico!
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php } ?>
                        <?php if ($_SESSION['level'] == 'Entidade') { ?>
                            <div class="tab-pane fade show" id="entidade" role="tabpanel">
                                <div class="accordion accordion-light accordion-light-borderless accordion-svg-toggle" id="accordionEntidade">
                                    <?php $a = 'Entidade'; ?>
                                    <?php if (isset($faq->$a) && count($faq->$a) > 0) { ?>
                                        <?php $i = 0; foreach ($faq->$a as $f) { ?>
                                            <div class="card">
                                                <div class="card-header">
                                                    <div class="card-title collapsed" data-toggle="collapse" data-target="#accordionEntidade_<?php echo $i?>">
                                                        <span class="svg-icon svg-icon-primary">
                                                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                                                    <path d="M12.2928955,6.70710318 C11.9023712,6.31657888 11.9023712,5.68341391 12.2928955,5.29288961 C12.6834198,4.90236532 13.3165848,4.90236532 13.7071091,5.29288961 L19.7071091,11.2928896 C20.085688,11.6714686 20.0989336,12.281055 19.7371564,12.675721 L14.2371564,18.675721 C13.863964,19.08284 13.2313966,19.1103429 12.8242777,18.7371505 C12.4171587,18.3639581 12.3896557,17.7313908 12.7628481,17.3242718 L17.6158645,12.0300721 L12.2928955,6.70710318 Z" fill="#000000" fill-rule="nonzero"></path>
                                                                    <path d="M3.70710678,15.7071068 C3.31658249,16.0976311 2.68341751,16.0976311 2.29289322,15.7071068 C1.90236893,15.3165825 1.90236893,14.6834175 2.29289322,14.2928932 L8.29289322,8.29289322 C8.67147216,7.91431428 9.28105859,7.90106866 9.67572463,8.26284586 L15.6757246,13.7628459 C16.0828436,14.1360383 16.1103465,14.7686056 15.7371541,15.1757246 C15.3639617,15.5828436 14.7313944,15.6103465 14.3242754,15.2371541 L9.03007575,10.3841378 L3.70710678,15.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(9.000003, 11.999999) rotate(-270.000000) translate(-9.000003, -11.999999)"></path>
                                                                </g>
                                                            </svg>
                                                        </span>
                                                        <div class="card-label pl-4">
                                                            <?php echo $f->titulo ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="accordionEntidade_<?php echo $i?>" class="collapse" data-parent="#accordionEntidade">
                                                    <div class="card-body pl-12">
                                                        <strong>
                                                            <?php echo $f->update ?>
                                                        </strong>
                                                        <br/><br/>
                                                        <?php echo $f->descricao ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php $i++; } ?>
                                    <?php } else { ?>
                                        <div class="alert alert-custom alert-light-primary fade show mb-5" role="alert">
                                            <div class="alert-icon">
                                                <i class="flaticon-warning"></i>
                                            </div>
                                            <div class="alert-text">
                                                Não foram encontradas Dúvidas Frequentes para esse Tópico!
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>