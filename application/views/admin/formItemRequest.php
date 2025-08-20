<?php


$visualize = false;
__loadCMS('GenericCtrl');
__loadCMS('RequestCtrl');
__loadCMS('CMSFunctions');
__loadCMS('CMSListHtmlRendering');

if (isset($id)) {
    $daoCtrl = new GenericCtrl($_local);
    $class = "Entity\\" . $_local;
    $instance = new $class();
    $value = $daoCtrl->getObjectFromCMS($id);
    if ($value instanceof $class) {
        $visualize = true;
    }
} else {
    $visualize = true;
}

$requestCtrl = new RequestCtrl();
$itemRequest = $requestCtrl->getItemRequest($id);
$request = $itemRequest->getRequest();

$timelineArray = $requestCtrl->getRequestTimeline($request->getId());
$timelineHeader = "Linha do tempo da Solicitação N° " . $request->getId();

if($itemRequest->getSupplier()->getId() == $this->session->representedAgentId){
    $visualize = true;
}else{
    header('Location: ' . base_url('error/404'));
}

$functions = new CMSFunctions();
$cmsListRenderingHTML = new CMSListHtmlRendering();

function getStepValue($status, $type) {
    if($type == "request") {
        switch ($status) {
            case \Entity\Request::STATUS_PENDING:
                return 1;
            case \Entity\Request::STATUS_CONFIRMED:
                return 2;
            default:
                return 0;
            break;
        }
    } else {
        switch ($status) {
            case \Entity\ItemRequest::STATUS_CONFIRMED:
                return 3;
            case \Entity\ItemRequest::STATUS_COMMITTED:
                return 4;
            default:
                return 0;
                break;
        }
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

            <div class="alert alert-custom alert-notice alert-light-success mb-5" style="display: none">
                <div class="alert-icon">
                    <i class="flaticon-like"></i>
                </div>
                <div class="alert-text">
                    A validação do seu formulário foi bem-sucedida!
                </div>
            </div>
             
            <div class="row">
                <div class="col-lg-12">
                    <div class="card card-custom gutter-b example example-compact">
                        <div class="card-header jc-normal">
                            <div class="card-title">
                                <h3 class="card-label">Solicitação de Item Nº <?php echo $itemRequest->getId() ?></h3>
                            </div>
                            <div class="card-toolbar">
                                <ul class="nav nav-light-primary nav-bold nav-pills">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-toggle="tab" href="#tab_item_request_0">
                                            <span class="nav-icon"><i class="fad fa-info-circle"></i></span>
                                            <span class="nav-text">Informações Básicas</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#tab_item_request_1">
                                            <span class="nav-icon"><i class="fad fa-file-signature"></i></span>
                                            <span class="nav-text">Ofícios do Item N° <?php echo $itemRequest->getId(); ?></span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#tab_item_request_2">
                                            <span class="nav-icon"><i class="fad fa-calendar"></i></span>
                                            <span class="nav-text">Linha do Tempo da Solicitação N° <?php echo $request->getId() ?></span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!--begin::Form-->
                        <div class="card-body">
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="tab_item_request_0" role="tabpanel" aria-labelledby="tab_item_request_0"> 
                                    <?php include "mod_item_request.php" ?>
                                </div>

                                <div class="tab-pane fade" id="tab_item_request_1" role="tabpanel" aria-labelledby="tab_item_request_1"> 
                                    <div class="card-body">
                                        <?php include "mod_item_request_official_letters.php" ?>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="tab_item_request_2" role="tabpanel" aria-labelledby="tab_item_request_2"> 
                                    <div class="card-body">
                                        <?php include "mod_request_timeline.php" ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Form-->
                    </div>
                </div>
            </div>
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
<script src="<?php echo base_url('assets/js/initFunctionItemRequestSupplier.js?v='.JS_VERSION.'') ?>"></script>