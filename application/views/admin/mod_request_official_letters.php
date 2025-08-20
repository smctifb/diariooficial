<?php 
    $requestOfficialLetters = $requestCtrl->getAllOfficialLettersFromRequest($value->getId());
    $requestOfficialLetters = array_reverse($requestOfficialLetters);
    $officialLetters = array();

    if(isset($requestOfficialLetters)) {
        foreach ($requestOfficialLetters as $key => $itr) {
            $officialLetters[] = $itr->__toArray();
        }
    }
?>

<div class="column">
    <div class="card-title">
        <h4>Ofícios Relacionados a Solicitação N° <?php echo $value->getId()?></h4>
    </div>
    <?php if (count($officialLetters) > 0): ?>
        <?php foreach ($officialLetters as $ofc): ?>
            <div class="row">
                <div class="card card-custom gutter-b cursor-pointer w-100" onclick="window.location.href='<?php echo base_url('admin/OfficialLetter/Detail/') . $ofc['id']; ?>'">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="option bg-white mb-4 p-4">
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-50 mr-4">
                                            <div class="symbol-label">
                                                <i class="fad fa-file-signature text-primary"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <p class="text-dark-60 font-weight-bolder font-size-m mb-2">
                                                <?php echo htmlspecialchars(abbreviateText($ofc['name'], 155)); ?>
                                            </p>
                                            <p class="mb-0 text-muted font-weight-bold text-hover-primary font-size-xs">
                                                <?php echo abbreviateText($ofc['description'], 190) ?>
                                            </p>
                                            <p class="mt-5 font-size-xs">
                                                <?php echo $cmsListRenderingHTML->getOfficialLetterTypeRenderHtml($ofc['type']) ?>
                                                <?php if(isset($ofc['signedObject'])): ?>
                                                    <span class="label label-lg label-light-info label-inline font-weight-bold py-2 ml-4">
                                                        <i class="fad fa-signature text-info"></i>&nbsp;Assinado em: <?php echo convertDateSQLtoDateBR($ofc['signedAt']) ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="label label-lg label-light-warning label-inline font-weight-bold py-2 ml-4">
                                                        <i class="fad fa-signature text-warning"></i>&nbsp;Aguardando Assinatura
                                                    </span>
                                                <?php endif; ?>
                                                <span class="label label-lg label-light-success label-inline font-weight-bold py-2 ml-4">
                                                    <i class="fad fa-calendar text-success"></i>&nbsp;Criado Em <?php echo convertDateSQLtoDateBR($ofc['createdAt']) ?>
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <h6>Sem nenhum ofício vinculado a essa solicitação de item</h6>
    <?php endif; ?>
</div>