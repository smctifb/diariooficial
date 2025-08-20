function initIntention(){
    if($("#_id").val() != '0'){
        $("#intentionRegisterPrice, #publicAgency").select2("enable", false);
      
        getItemsIRP($("#_id").val(), 0, 0);
      
    }else{
       
        if($("#userLevel").val() != 'PublicAgency'){
            $('#form-item-status').remove();
            $("#publicAgency").change(async function(){
                var publicAgency = $(this).select2('data')[0];
                var intentionRegisterPrice = $("#intentionRegisterPrice").select2('data')[0];
                let isUniqueIntentionOpen = await checkOpenIntention(publicAgency.id, intentionRegisterPrice.id);
                if(isUniqueIntentionOpen){
                    getItemsIRP(0, publicAgency.id, intentionRegisterPrice.id);
                }else{
                    createAlert('Oops!', 'Já existe uma solicitação em aberto para esta IRP e Órgão Publico.', 'error');
                }
            });
        } else{
            checkSigTrigger();
            
            $("#intentionRegisterPrice").change(async function(){
                var intentionRegisterPrice = $("#intentionRegisterPrice").select2('data')[0];
                let isUniqueIntentionOpen = await checkOpenIntention(0, intentionRegisterPrice.id);
                if(isUniqueIntentionOpen){
                    getItemsIRP(0, 0, intentionRegisterPrice.id);
                }else{
                    createAlert('Oops!', 'Já existe uma solicitação em aberto para esta IRP e Órgão Publico.', 'error');
                }
            });
            
        } 
    }

    async function checkSigTrigger() {
        var sigTrigger = localStorage.getItem('sigTrigger');;
          
        if (typeof sigTrigger != 'undefined' && sigTrigger != null && sigTrigger != '') {
            sigTrigger = JSON.parse(sigTrigger);
            if(sigTrigger.objectType == 'irp'){
                $('#intentionRegisterPrice').val(sigTrigger.objectId).trigger('change');

                let isUniqueIntentionOpen = await checkOpenIntention(0, sigTrigger.objectId);
                if(isUniqueIntentionOpen){
                    getItemsIRP(0, 0, sigTrigger.objectId);
                    localStorage.removeItem('sigTrigger');
                }else{
                    createAlert('Oops!', 'Já existe uma solicitação em aberto para esta IRP e Órgão Publico.', 'error');
                }
            }
        }  
    }
    

    function getItemsIRP(intentionId, publicAgencyId, intentionRegisterPriceId){
        createLoad('Obtendo Intens...');
        $.ajax({
            url: appBaseUrl + "ajax/remoteUtil",
            dataType: "json",
            quietMillis: 500,
            type: "POST",
            data: { 
                _action: "getItemsIntentionIRP",
                intentionId: intentionId, 
                intentionRegisterPriceId: intentionRegisterPriceId,
                publicAgencyId: publicAgencyId
            }
        }).done(function (result){
            if(result.status){ 
                $(".grid-itens-intention").remove();
                $("#form-body-Intention .form-row").append(templateIntentionIRPs(result.intention,result.items));
                loadEventsTemplatesItensIRPs();
                if(!result.intention.isValid){
                    $("#btSalve").prop('disabled', true);
                }

            }else{
                createAlert('Oops!','Falha ao obter itens vinculados a ARP','error');
            }
        }).fail(function (){
            createAlert('Oops!','Falha ao obter itens vinculados a ARP','error');
        }).always(function(){
            $.unblockUI();
        });
        
    }

    async function checkOpenIntention(publicAgencyId, intentionRegisterPriceId) {
        const url = appBaseUrl + '/ajax/additionalValidationMethod';
        const data = {
            _action: "checkOpenIntention",
            publicAgencyId: publicAgencyId,
            intentionRegisterPriceId: intentionRegisterPriceId,
            id: $('#_id').val()
        };
    
        return new Promise((resolve, reject) => {
            $.ajax({
                type: "POST",
                cache: false,
                url: url,
                dataType: "json",
                data: data,
                success: function (retorno) {
                    if (retorno.status) {
                        resolve(retorno.unique);
                    } else {
                        createAlert('Oops!', 'Algo não saiu como esperado, recarregue a pagina e tente novamente.', 'error');
                        resolve(false);
                    }
                },
                error: function () {
                    createAlert('Oops!', 'Erro ao validar o vinculo já existente.', 'error');
                    resolve(false);
                }
            });
        });
    }

    function loadEventsTemplatesItensIRPs(){
        $(".quant-touch-spin").TouchSpin(
            {
            buttondown_class: 'btn btn-light-success btn-circle font-weight-bold',
            buttonup_class: 'btn btn-light-success  btn-circle font-weight-bold',
           }
        );
    }

}

function initRelRequest() {
    if($("#userLevel").val() == "PublicAgency") {
        updateGenericSelectField(null, "priceAgreementId", "get_price_agreement_by_public_agency");
    }
}

function loadEventsActionsItemRequest(){
    $(".item-request-action").click(function(e){
        e.preventDefault();
        var action = $(this).data("item-request-action");
        var itemRequestId = $(this).data("item-request-id");
        var status = $(this).data("item-request-status");
      
        
        if(itemRequestId == '' && itemRequestId != undefined){
            createAlert('Lamento!','Sua solicitação ainda está pendente. Aguarde a confirmação do gestor do consórcio para então, realizar o empenho.','warning');
        } else if(status == 'pending'){ 
            createAlert('Atenção','Este item ainda está aguardando a confirmação do fornecedor, após a confirmação, o envio do empenho será liberado.','warning');
        }else{    
            Swal.fire({
                title: "Atenção!",
                text: "Você realmente deseja mudar o status da solicitação para: " + getStatusPt(action) + "? Isso gerará um ofício que será encaminhado "+getTextActionArp(action)+".",
                icon: "warning",
                showCancelButton: true,
                buttonsStyling: false,
                reverseButtons: true,
                confirmButtonText: "Sim, confirmar!",
                cancelButtonText: "Cancelar",
                customClass: {
                    confirmButton: "btn font-weight-bold btn-primary",
                    cancelButton: "btn font-weight-bold btn-default text-primary"
                }
            }).then(function (result) {
                if (result.value) {
                    if(action == 'canceled'){
                        justifyCancelRequest(itemRequestId, 'item');  
                    }else if(action == 'confirmed'){
                        const formData = new FormData();
                        formData.append('_action', "actionItemRequest");
                        formData.append('itemRequestId', itemRequestId);
                        formData.append('requestAction', 'confirmed');
                    
                        sendRequest(formData);
                    }else if(action == 'committed'){
                        committedRequest($('#_id').val(), itemRequestId, 'item');
                    }    
                } 
            });
        }
    });
}

function loadEventsActionsRequest(){
    $(".request-action").click(function(e){
        e.preventDefault();
        var action = $(this).data("request-action");
        var requestId = $("#_id").val();
        var status = $("#status").val();

        if(status == 'pending' && action == 'committed'){
            createAlert('Lamento!','Sua solicitação ainda está pendente. Aguarde a confirmação do gestor do consórcio para, então, realizar o empenho.','warning');
        } else{    
            Swal.fire({
                title: "Atenção!",
                text: "Você realmente deseja mudar o status da solicitação para: " + getStatusPt(action) + "? Isso gerará um ofício que será encaminhado "+getTextActionArp(action)+".",
                icon: "warning",
                showCancelButton: true,
                buttonsStyling: false,
                reverseButtons: true,
                confirmButtonText: "Sim, confirmar!",
                cancelButtonText: "Cancelar",
                customClass: {
                    confirmButton: "btn font-weight-bold btn-primary",
                    cancelButton: "btn font-weight-bold btn-default text-primary"
                }
            }).then(function (result) {
                if (result.value) {
                    if(action == 'canceled'){
                        justifyCancelRequest(requestId, 'all');  
                    }else if(action == 'committed'){
                        committedRequest(requestId, 0, 'all');
                    }else if(action == 'confirmed'){
                        confirmedRequest(requestId);
                    }
                } 
            });
        }
    });
}

function confirmedRequest(requestId){
    const formData = new FormData();
    formData.append('_action', "actionRequest");
    formData.append('requestId', requestId);
    formData.append('requestAction', 'confirmed');

    sendRequest(formData);
}

function committedRequest(requestId, itemRequestId, type){
    Swal.fire({
        title: "Upload do Empenho",
        icon: "info",
        showCancelButton: true,
        buttonsStyling: false,
        reverseButtons: true,
        confirmButtonText: "Enviar",
        cancelButtonText: "Voltar",
        customClass: {
            confirmButton: "btn font-weight-bold btn-primary",
            cancelButton: "btn font-weight-bold btn-default text-primary"
        },
        html: `
            <div id="swal2-content" class="swal2-html-container" style="display: block;">
                Realize o upload do documento que comprove o empenho desta solicitação.
            </div>
            <input type="file" id="fileCommitted" class="swal2-file" accept=".pdf,.doc,.docx,.odt" required>
        `,
        preConfirm: () => {
            const fileInput = Swal.getPopup().querySelector('#fileCommitted');
            const file = fileInput.files[0];
            
            if (!file) {
                Swal.showValidationMessage('O upload do documento é obrigatório.');
                return false;
            }
            
            const allowedExtensions = ['pdf', 'doc', 'docx', 'odt'];
            const fileExtension = file.name.split('.').pop().toLowerCase();
            
            if (!allowedExtensions.includes(fileExtension)) {
                Swal.showValidationMessage('O arquivo deve ser do tipo: PDF, DOC, DOCX, ou ODT.');
                return false;
            }
            
            return { committedFile: file };
        }
    }).then(function (result) {
        if (result.isConfirmed) {
            const formData = new FormData();
            if(type == 'all'){
                formData.append('_action', "actionRequest");
                formData.append('requestId', requestId);
            }else{
                formData.append('_action', "actionItemRequest");
                formData.append('itemRequestId', itemRequestId);
            }
        
            formData.append('requestAction', 'committed');
            formData.append('committedFile', result.value.committedFile);
    
            sendRequest(formData);
        }
    });
    
}

function justifyCancelRequest(objectId, origin){
    Swal.fire({
        title: "Justificativa",
        icon: "question",
        showCancelButton: true,
        buttonsStyling: false,
        reverseButtons: true,
        confirmButtonText: "Confirmar",
        cancelButtonText: "Voltar",
        customClass: {
            confirmButton: "btn font-weight-bold btn-primary",
            cancelButton: "btn font-weight-bold btn-default text-primary"
        },
        html:`<div id="swal2-content" class="swal2-html-container" style="display: block;">Por favor, justifique o motivo desta solicitação de cancelamento.</div>
            <textarea id="justification" class="swal2-textarea" placeholder="Insira a justificativa aqui" required></textarea>`,
        preConfirm: () => {
            const justification = Swal.getPopup().querySelector('#justification').value;
            if (!justification) {
                Swal.showValidationMessage('A justification é obrigatória');
            }
            if (justification.length < 20) {
                Swal.showValidationMessage('A justificativa deve conter no mínimo 20 caracteres.');
                return false;
            }
            return { justification: justification };
        }
    }).then(function (result) {
        const formData = new FormData();
        if(origin == 'all'){
            formData.append('_action', "actionRequest");
            formData.append('requestId',  objectId);
        }else if(origin == 'item'){
            formData.append('_action', "actionItemRequest");
            formData.append('itemRequestId', objectId);
        }
        formData.append('requestAction', 'canceled');
        formData.append('justification', result.value.justification);
        if (result.isConfirmed) {
            sendRequest(formData);
        }
    });
}

function sendRequest(data){
    createLoad('Carregando...');
    $.ajax({
        url: appBaseUrl + "ajax/remoteUtil",
        dataType: "json",
        quietMillis: 1500,
        type: "POST",
        processData: false, 
        contentType: false, 
        data: data,
      
    }).done(function (result){
        if(result.status){
            createAlertFormTop(result.message);
            setTimeout(function() {
                location.href = result.redirect;
            },1000);
        }else{
            createAlert('Lamento!',result.message,'error');
        }
    }).fail(function (){
        createAlert('Lamento!','Houve uma falha ao realizar a ação.','error');
    }).always(function(){
        $.unblockUI();
    });
}

function getStatusPt(status) {
    var statusMap = {
        'pending': 'Pendente',
        'committed': 'Empenhado',
        'canceled': 'Cancelado',
        'finished': 'Finalizado',
        'confirmed': 'Confirmado'
    };

    return statusMap[status] || ''; // Retorna a tradução ou uma string vazia se o status não for encontrado
}

function getTextActionArp(status){
    var statusMap = {
        'pending': 'ao responsável pela ARP',
        'committed': 'aos envolvidos na solicitação',
        'canceled': 'aos envolvidos na solicitação',
        'finished': 'aos envolvidos na solicitação',
        'confirmed': 'aos envolvidos na solicitação'
    };

    return statusMap[status] || ''; 
}

function initRelItemRequest(){
    if( $("#userCurrentLevel").val() == 'Admin' ){
        $("#entity").change(function(){
            updateGenericSelectField($(this).val(), 'kit','get_kits_for_entity_report');
        });

        $("#kit").change(function(){
            updateGenericSelectField($(this).val(), 'establishment','get_relation_all_establishment_for_kit');
        });

    }else if($("#userCurrentLevel").val() == 'Establishment'){
       
        updateGenericSelectField(null, 'kit','get_relation_kit_for_establishment');
        updateSelectField(null, 'Institution', 'institution', 'id', 'name', 'subselect', 'entity.id','entityId')
    
    }else{
        $("#kit").change(function(){
            updateGenericSelectField($(this).val(), 'establishment','get_relation_all_establishment_for_kit');
        });

    }

    if($('#userCurrentLevel').val() == 'Institution'){
        updateGenericSelectField(null, 'grade','get_grade_for_institution')
    }
}
