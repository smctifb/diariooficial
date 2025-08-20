<?php 
    //Este modulo é responsável por exibir o formulário de cadastro de quantitativo de uma ARP

    $priceAgreement = $daoCtrl->getObject($id);
    $itens = $priceAgreement->getItems();

    $firstRegistration = false;
    $disabledSaveButton = false;
    
    
?>

<form id="formDocumentsArp" method="post">
    
    <div class="col-12" id="gridDocuments">

    </div>

    
    <div class="col-12">
        <div class="dropzone dropzone-multi" id="kt_dropzone_4">
            <div class="dropzone-panel mb-lg-0 mb-2">
                <a class="dropzone-select btn btn-light-primary font-weight-bold btn-sm mr-2">
                    <i class="fad fa-paperclip"></i> Anexar arquivos
                </a>
                <a class="dropzone-upload btn btn-light-success font-weight-bold btn-sm mr-2">
                    <i class="fad fa-cloud-upload-alt"></i> Enviar Todos
                </a>
                <a class="dropzone-remove-all btn btn-light-danger font-weight-bold btn-sm">
                    <i class="fad fa-trash-alt"></i> Remover Todos
                </a>
            </div>

            <div class="dropzone-items">
                <div class="dropzone-item" style="display: block">
                    <div class="dropzone-file">
                        <!-- Nome do arquivo com tamanho -->
                        <div class="dropzone-filename" title="nome_do_arquivo.jpg">
                            <span data-dz-name=""></span>
                            <strong>(<span data-dz-size=""></span>)</strong>
                        </div>
                        <!-- Exibição de erros -->
                        <div class="dropzone-error text-danger" data-dz-errormessage=""></div>
                    </div>
                    
                    <!-- Barra de progresso do upload -->
                    <div class="dropzone-progress">
                        <div class="progress">
                            <div class="progress-bar bg-primary" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" data-dz-uploadprogress=""></div>
                        </div>
                    </div>

                    <!-- Ferramentas de controle de upload -->
                    <div class="dropzone-toolbar">
                        
                        <!-- Botão para iniciar o upload de um único arquivo -->
                        <span class="dropzone-start" style="display: none;" >
                            <i class="fad fa-play"></i>
                        </span>
                        <!-- Botão para cancelar o upload (aparece durante o envio) -->
                        <span class="dropzone-cancel" data-dz-remove="" style="display: none;">
                            <i class="fad fa-times-circle"></i>
                        </span>
                        <!-- Botão para excluir o arquivo selecionado -->
                        <span class="dropzone-delete" data-dz-remove="">
                            <i class="fad fa-trash-alt"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</form>
   
