<?php

$visualize = false;

__loadCMS('GenericCtrl');
__loadCMS('RequestCtrl');
__loadCMS('CMSFunctions');
__loadCMS('CMSListHtmlRendering');

$functions = new CMSFunctions();
$requestCtrl = new RequestCtrl();
$cmsListRenderingHTML = new CMSListHtmlRendering();

if (isset($id)) {
    $daoCtrl = new GenericCtrl($_local);
    $class = "Entity\\" . $_local;
    $instance = new $class();
    $value = $daoCtrl->getObjectFromCMS($id);
    if ($value instanceof $class) {
        $visualize = true;
    }

    $timelineArray = $requestCtrl->getRequestTimeline($value->getId());
    $timelineHeader = "Linha do tempo da Solicitação N° " . $value->getId();

} else {
    $visualize = true;

    __loadCMS('PriceAgreementCtrl');
    $priceAgreementCtrl = new PriceAgreementCtrl();
    if($this->session->person->user->level == Entity\User::LEVEL_CONSORTIUM){
        $priceAgreements = $priceAgreementCtrl->getPriceAgreementsActiveToRequest($this->session->representedAgentId);
    }else{
        $priceAgreements = $priceAgreementCtrl->getPriceAgreementsActiveToRequest();
    }
    
}
?>
<!--begin::Entry-->
<div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class="container">
        <?php if ($visualize) { ?>
            <?php
            __loadCMS("CMSFormDefault");
            $form = new CMSFormDefault($CMSApp->getFields(), $_local, $id);
            ?>            
        
            <form class="form" action="<?php echo base_url('Form')?>" id="formDefault" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="_action" value="form" />
                <input type="hidden" name="_id" id="_id" value="<?php echo (isset($id) ? $id : '0') ?>" />
                <input type="hidden" name="_lc" id="_lc" value="<?php echo $_local ?>" />
                <input type="hidden" name="_redirect" value="<?php echo $_redirect ?>" />
                <input type="hidden" name="_timestamp" value="<?php echo $timestamp ?>" />
                <input type="hidden" name="_base_url" id="_base_url" value="<?php echo base_url() ?>" />
                <input type="hidden" name="userLevel" id="userLevel" value="<?php echo $_SESSION['level'] ?>" />

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card card-custom gutter-b example example-compact">
                            <div class="card-header jc-normal">
                                <div class="card-title">
                                    <h3 class="card-label">Formulário de Solicitação</h3>
                                </div>
                                <div class="card-toolbar">
                                    <ul class="nav nav-light-primary nav-bold nav-pills">
                                        <li class="nav-item">
                                            <a class="nav-link active" data-toggle="tab" href="#tab_request_0">
                                                <span class="nav-icon"><i class="fad fa-info-circle"></i></span>
                                                <span class="nav-text">Informações Básicas</span>
                                            </a>
                                        </li>
                                        <?php if(isset($id)) { ?>
                                            <li class="nav-item">
                                                <a class="nav-link" data-toggle="tab" href="#tab_request_1">
                                                    <span class="nav-icon"><i class="fad fa-file-signature"></i></span>
                                                    <span class="nav-text">Ofícios da Solicitação N° <?php echo $value->getId(); ?></span>
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" data-toggle="tab" href="#tab_request_2">
                                                    <span class="nav-icon"><i class="fad fa-calendar"></i></span>
                                                    <span class="nav-text">Linha do Tempo da Solicitação N° <?php echo $value->getId() ?></span>
                                                </a>
                                            </li>
                                        <?php } ?>
                                    </ul>
                                </div>
                            </div>
                            
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="tab_request_0" role="tabpanel" aria-labelledby="tab_request_0"> 
                                    <?php include "mod_form_request.php" ?>
                                </div>

                                <div class="tab-pane fade" id="tab_request_1" role="tabpanel" aria-labelledby="tab_request_1"> 
                                    <div class="card-body">
                                        <?php include "mod_request_official_letters.php" ?>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="tab_request_2" role="tabpanel" aria-labelledby="tab_request_2"> 
                                    <div class="card-body">
                                        <?php include "mod_request_timeline.php" ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>                    
                </div>
            </form>
        <?php } else { ?>
            <div class="row">
                <div class="col-lg-12">
                    <div class="alert alert-custom alert-light-danger fade show mb-5" role="alert">
                        <div class="alert-icon"><i class="flaticon-warning"></i></div>
                        <div class="alert-text">
                            Você não possui autorização para editar esse Registro!
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
    <!--end::Container-->
</div>
<!--end::Entry-->